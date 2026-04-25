<?php
declare(strict_types=1);

namespace Iagt\Brand\Api\Data;

use Magento\Framework\Api\SearchResultsInterface;

interface BrandSearchResultsInterface extends SearchResultsInterface
{
    /**
     * @return \Iagt\Brand\Api\Data\BrandInterface[]
     */
    public function getItems();

    /**
     * @param \Iagt\Brand\Api\Data\BrandInterface[] $items
     */
    public function setItems(array $items);
}
