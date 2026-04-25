<?php
declare(strict_types=1);

namespace Iagt\Brand\Api;

use Iagt\Brand\Api\Data\BrandInterface;
use Iagt\Brand\Api\Data\BrandSearchResultsInterface;
use Magento\Framework\Api\SearchCriteriaInterface;
use Magento\Framework\Exception\CouldNotDeleteException;
use Magento\Framework\Exception\CouldNotSaveException;
use Magento\Framework\Exception\NoSuchEntityException;

interface BrandRepositoryInterface
{
    /**
     * @throws NoSuchEntityException
     */
    public function getById(int $brandId): BrandInterface;

    /**
     * @throws CouldNotSaveException
     */
    public function save(BrandInterface $brand): BrandInterface;

    /**
     * @throws CouldNotDeleteException
     */
    public function delete(BrandInterface $brand): bool;

    /**
     * @throws CouldNotDeleteException
     * @throws NoSuchEntityException
     */
    public function deleteById(int $brandId): bool;

    public function getList(SearchCriteriaInterface $searchCriteria): BrandSearchResultsInterface;
}
