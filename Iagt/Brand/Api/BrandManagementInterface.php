<?php
declare(strict_types=1);

namespace Iagt\Brand\Api;

use Iagt\Brand\Api\Data\BrandSearchResultsInterface;

interface BrandManagementInterface
{
    public function getBrands(): BrandSearchResultsInterface;
}
