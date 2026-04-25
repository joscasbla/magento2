<?php
declare(strict_types=1);

namespace Iagt\Brand\Model;

use Iagt\Brand\Api\BrandRepositoryInterface;
use Iagt\Brand\Api\Data\BrandInterface;
use Iagt\Brand\Api\Data\BrandInterfaceFactory;
use Iagt\Brand\Api\Data\BrandSearchResultsInterface;
use Iagt\Brand\Api\Data\BrandSearchResultsInterfaceFactory;
use Iagt\Brand\Model\ResourceModel\Brand as BrandResource;
use Iagt\Brand\Model\ResourceModel\Brand\CollectionFactory;
use Magento\Framework\Api\SearchCriteria\CollectionProcessorInterface;
use Magento\Framework\Api\SearchCriteriaInterface;
use Magento\Framework\Exception\CouldNotDeleteException;
use Magento\Framework\Exception\CouldNotSaveException;
use Magento\Framework\Exception\NoSuchEntityException;

class BrandRepository implements BrandRepositoryInterface
{
    public function __construct(
        private readonly BrandResource $resource,
        private readonly BrandInterfaceFactory $brandFactory,
        private readonly CollectionFactory $collectionFactory,
        private readonly BrandSearchResultsInterfaceFactory $searchResultsFactory,
        private readonly CollectionProcessorInterface $collectionProcessor
    ) {
    }

    public function getById(int $brandId): BrandInterface
    {
        $brand = $this->brandFactory->create();
        $this->resource->load($brand, $brandId);
        if (!$brand->getId()) {
            throw new NoSuchEntityException(__('Brand with id "%1" does not exist.', $brandId));
        }

        return $brand;
    }

    public function save(BrandInterface $brand): BrandInterface
    {
        try {
            $this->resource->save($brand);
        } catch (\Throwable $exception) {
            throw new CouldNotSaveException(__('Could not save brand.'), $exception);
        }

        return $brand;
    }

    public function delete(BrandInterface $brand): bool
    {
        try {
            $this->resource->delete($brand);
        } catch (\Throwable $exception) {
            throw new CouldNotDeleteException(__('Could not delete brand.'), $exception);
        }

        return true;
    }

    public function deleteById(int $brandId): bool
    {
        return $this->delete($this->getById($brandId));
    }

    public function getList(SearchCriteriaInterface $searchCriteria): BrandSearchResultsInterface
    {
        $collection = $this->collectionFactory->create();
        $this->collectionProcessor->process($searchCriteria, $collection);

        /** @var BrandSearchResultsInterface $searchResults */
        $searchResults = $this->searchResultsFactory->create();
        $searchResults->setSearchCriteria($searchCriteria);
        $searchResults->setItems($collection->getItems());
        $searchResults->setTotalCount($collection->getSize());

        return $searchResults;
    }
}
