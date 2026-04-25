<?php
declare(strict_types=1);

namespace Iagt\Brand\Model;

use Iagt\Brand\Api\Data\BrandSearchResultsInterface;
use Magento\Framework\Api\SearchResults;

class BrandSearchResults extends SearchResults implements BrandSearchResultsInterface
{
}
