<?php
declare(strict_types=1);

namespace Iagt\Brand\Ui\DataProvider\Brand;

use Iagt\Brand\Model\ResourceModel\Brand\CollectionFactory;
use Magento\Backend\Model\Session;
use Magento\Framework\UrlInterface;
use Magento\Ui\DataProvider\AbstractDataProvider;

class FormDataProvider extends AbstractDataProvider
{
    private ?array $loadedData = null;

    public function __construct(
        string $name,
        string $primaryFieldName,
        string $requestFieldName,
        CollectionFactory $collectionFactory,
        private readonly Session $backendSession,
        private readonly UrlInterface $urlBuilder,
        array $meta = [],
        array $data = []
    ) {
        $this->collection = $collectionFactory->create();
        parent::__construct($name, $primaryFieldName, $requestFieldName, $meta, $data);
    }

    public function getData(): array
    {
        if ($this->loadedData !== null) {
            return $this->loadedData;
        }

        foreach ($this->collection->getItems() as $brand) {
            $data = $brand->getData();
            if (!empty($data['logo'])) {
                $data['logo'] = [[
                    'name' => basename((string)$data['logo']),
                    'url' => $this->urlBuilder->getBaseUrl(['_type' => UrlInterface::URL_TYPE_MEDIA]) . $data['logo']
                ]];
            }
            $this->loadedData[$brand->getId()] = $data;
        }

        $persistedData = $this->backendSession->getData('iagt_brand_form_data');
        if (!empty($persistedData)) {
            $brand = $this->collection->getNewEmptyItem();
            $brand->setData($persistedData);
            $this->loadedData[$brand->getId() ?: 0] = $brand->getData();
            $this->backendSession->unsetData('iagt_brand_form_data');
        }

        return $this->loadedData ?? [];
    }
}
