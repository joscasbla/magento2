<?php
declare(strict_types=1);

namespace Iagt\Brand\Ui\Component\Listing\Column;

use Magento\Framework\UrlInterface;
use Magento\Ui\Component\Listing\Columns\Column;

class BrandActions extends Column
{
    private const URL_PATH_EDIT = 'iagt_brand/brand/edit';
    private const URL_PATH_DELETE = 'iagt_brand/brand/delete';

    public function __construct(
        \Magento\Framework\View\Element\UiComponent\ContextInterface $context,
        \Magento\Framework\View\Element\UiComponentFactory $uiComponentFactory,
        private readonly UrlInterface $urlBuilder,
        array $components = [],
        array $data = []
    ) {
        parent::__construct($context, $uiComponentFactory, $components, $data);
    }

    public function prepareDataSource(array $dataSource): array
    {
        if (!isset($dataSource['data']['items'])) {
            return $dataSource;
        }

        foreach ($dataSource['data']['items'] as &$item) {
            if (!isset($item['brand_id'])) {
                continue;
            }

            $name = $this->getData('name');
            $item[$name]['edit'] = [
                'href' => $this->urlBuilder->getUrl(self::URL_PATH_EDIT, ['brand_id' => $item['brand_id']]),
                'label' => __('Edit')
            ];
            $item[$name]['delete'] = [
                'href' => $this->urlBuilder->getUrl(self::URL_PATH_DELETE, ['brand_id' => $item['brand_id']]),
                'label' => __('Delete'),
                'confirm' => [
                    'title' => __('Delete Brand'),
                    'message' => __('Are you sure you want to delete this brand?')
                ]
            ];
        }

        return $dataSource;
    }
}
