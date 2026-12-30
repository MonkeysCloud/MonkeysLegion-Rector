<?php

declare(strict_types=1);

namespace MonkeysLegion\Rector\Rector\New_;

use PhpParser\Node;
use PhpParser\Node\Expr\New_;
use PhpParser\Node\Name;
use PhpParser\Node\Name\FullyQualified;
use Rector\Rector\AbstractRector;
use Rector\VersionBonding\Contract\ComposerPackageConstraintInterface;
use Rector\VersionBonding\ValueObject\ComposerPackageConstraint;
use Symplify\RuleDocGenerator\ValueObject\CodeSample\CodeSample;
use Symplify\RuleDocGenerator\ValueObject\RuleDefinition;

final class UseCanonicalSearchEngineRector extends AbstractRector implements ComposerPackageConstraintInterface
{
    private const array ENGINES = [
        'ElasticsearchEngine',
        'MeilisearchEngine',
        'NullEngine',
        'OpenSearchEngine',
        'SolrEngine',
        'TypesenseEngine',
    ];

    public function provideComposerPackageConstraint(): ComposerPackageConstraint
    {
        return new ComposerPackageConstraint('monkeyscloud/monkeyslegion-search', '^1.2');
    }

    public function getRuleDefinition(): RuleDefinition
    {
        return new RuleDefinition('Construct the canonical Search engine instead of its exact PHP class alias', [
            new CodeSample(
                'new \\MonkeysLegion\\Search\\Engine\\NullEngine();',
                'new \\MonkeysLegion\\Search\\Engines\\NullEngine();',
            ),
        ]);
    }

    public function getNodeTypes(): array
    {
        return [New_::class];
    }

    /** @param New_ $node */
    public function refactor(Node $node): ?New_
    {
        if (!$node->class instanceof Name) {
            return null;
        }

        foreach (self::ENGINES as $engine) {
            if (!$this->isName($node->class, 'MonkeysLegion\\Search\\Engine\\' . $engine)) {
                continue;
            }

            // Leave class strings, type declarations and registration keys alone.
            $canonical = new FullyQualified('MonkeysLegion\\Search\\Engines\\' . $engine);
            $this->mirrorComments($canonical, $node->class);
            $node->class = $canonical;
            return $node;
        }

        return null;
    }
}
