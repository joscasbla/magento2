<?php
declare(strict_types=1);

namespace Iagt\Brand\Model;

use Iagt\Brand\Api\BrandManagementInterface;
use Iagt\Brand\Api\BrandRepositoryInterface;
use Iagt\Brand\Api\Data\BrandSearchResultsInterface;
use Magento\Framework\Api\SearchCriteriaBuilder;

class BrandManagement implements BrandManagementInterface
{
    public function __construct(
        private readonly BrandRepositoryInterface $brandRepository,
        private readonly SearchCriteriaBuilder $searchCriteriaBuilder
    ) {
    }

    public function getBrands(): BrandSearchResultsInterface
    {
        $searchCriteria = $this->searchCriteriaBuilder
            ->addFilter('is_active', 1)
            ->create();

        return $this->brandRepository->getList($searchCriteria);
    }
}
