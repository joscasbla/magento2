<?php
declare(strict_types=1);

namespace Iagt\Brand\Model\Product\Attribute\Source;

use Iagt\Brand\Model\ResourceModel\Brand\CollectionFactory;
use Magento\Eav\Model\Entity\Attribute\Source\AbstractSource;

class Brand extends AbstractSource
{
    public function __construct(
        private readonly CollectionFactory $brandCollectionFactory
    ) {
    }

    public function getAllOptions(): array
    {
        if ($this->_options !== null) {
            return $this->_options;
        }

        $this->_options = [['label' => __('-- Please Select --'), 'value' => '']];
        $collection = $this->brandCollectionFactory->create();
        $collection->addFieldToFilter('is_active', 1);
        $collection->setOrder('name', 'ASC');

        foreach ($collection as $brand) {
            $this->_options[] = [
                'label' => $brand->getData('name'),
                'value' => (int)$brand->getId()
            ];
        }

        return $this->_options;
    }
}
