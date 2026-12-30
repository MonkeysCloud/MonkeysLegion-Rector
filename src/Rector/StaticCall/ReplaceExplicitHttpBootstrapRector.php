<?php

declare(strict_types=1);

namespace MonkeysLegion\Rector\Rector\StaticCall;

use PhpParser\Node;
use PhpParser\Node\Expr\MethodCall;
use PhpParser\Node\Expr\StaticCall;
use PhpParser\Node\Identifier;
use PhpParser\Node\Name;
use PhpParser\Node\Name\FullyQualified;
use PhpParser\Node\Scalar\MagicConst\Dir;
use PhpParser\Node\Scalar\String_;
use Rector\Rector\AbstractRector;
use Rector\VersionBonding\Contract\ComposerPackageConstraintInterface;
use Rector\VersionBonding\ValueObject\ComposerPackageConstraint;
use Symplify\RuleDocGenerator\ValueObject\CodeSample\CodeSample;
use Symplify\RuleDocGenerator\ValueObject\RuleDefinition;

final class ReplaceExplicitHttpBootstrapRector extends AbstractRector implements ComposerPackageConstraintInterface
{
    public function provideComposerPackageConstraint(): ComposerPackageConstraint
    {
        return new ComposerPackageConstraint('monkeyscloud/monkeyslegion', '>=2.2.0 <3.0');
    }

    public function getRuleDefinition(): RuleDefinition
    {
        return new RuleDefinition('Replace legacy HTTP bootstrap calls with an explicit, non-empty base path', [
            new CodeSample(
                '\\MonkeysLegion\\Framework\\HttpBootstrap::run(__DIR__);',
                '\\MonkeysLegion\\Framework\\Application::create(__DIR__)->run();',
            ),
        ]);
    }

    public function getNodeTypes(): array
    {
        return [StaticCall::class];
    }

    /** @param StaticCall $node */
    public function refactor(Node $node): ?MethodCall
    {
        if (!$node->class instanceof Name || !$this->isName($node->class, 'MonkeysLegion\\Framework\\HttpBootstrap')
            || !$node->name instanceof Identifier || !$this->isName($node->name, 'run')
            || $node->isFirstClassCallable() || count($node->getArgs()) !== 1
        ) {
            return null;
        }

        $arg = $node->getArgs()[0];
        if ($arg->unpack || ($arg->name !== null && $arg->name->toString() !== 'basePath')) {
            return null;
        }

        // The shim substitutes a framework-relative path when it receives an empty string.
        // Do not assume a dynamically computed path is non-empty.
        if (!$arg->value instanceof Dir && !($arg->value instanceof String_ && $arg->value->value !== '')) {
            return null;
        }

        $application = new FullyQualified('MonkeysLegion\\Framework\\Application');
        $this->mirrorComments($application, $node->class);
        $create = new StaticCall($application, 'create', [$arg]);
        return new MethodCall($create, $node->name);
    }
}
