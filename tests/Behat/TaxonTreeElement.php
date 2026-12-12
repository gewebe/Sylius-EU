<?php

declare(strict_types=1);

namespace App\Tests\Behat;

use Behat\Mink\Element\NodeElement;
use Sylius\Behat\Element\Admin\Taxon\TreeElement;
use Sylius\Behat\Service\DriverHelper;
use Webmozart\Assert\Assert;

final class TaxonTreeElement extends TreeElement
{
    /** @param array<string, mixed> $parameters */
    protected function getElement(string $name, array $parameters = []): NodeElement
    {
        if (DriverHelper::isJavascript($this->getDriver())) {
            Assert::true(
                $this->getSession()->wait(10000, "document.querySelector('[data-test-tree-taxons] .infinite-tree-content') !== null"),
                'The taxon tree did not finish loading.',
            );
        }

        return parent::getElement($name, $parameters);
    }
}
