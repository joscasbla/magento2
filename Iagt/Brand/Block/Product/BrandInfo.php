<?php
declare(strict_types=1);

namespace Iagt\Brand\Block\Product;

use Iagt\Brand\Api\BrandRepositoryInterface;
use Iagt\Brand\Model\Brand;
use Magento\Catalog\Model\Product;
use Magento\Framework\Exception\NoSuchEntityException;
use Magento\Framework\Registry;
use Magento\Framework\View\Element\Template;
use Magento\Framework\View\Element\Template\Context;

class BrandInfo extends Template
{
    public function __construct(
        Context $context,
        private readonly Registry $registry,
        private readonly BrandRepositoryInterface $brandRepository,
        array $data = []
    ) {
        parent::__construct($context, $data);
    }

    public function getProduct(): ?Product
    {
        $product = $this->registry->registry('current_product');
        return $product instanceof Product ? $product : null;
    }

    public function getBrand(): ?Brand
    {
        $product = $this->getProduct();
        if (!$product || !$product->getData('brand_id')) {
            return null;
        }

        try {
            $brand = $this->brandRepository->getById((int)$product->getData('brand_id'));
            if (!$brand->getIsActive()) {
                return null;
            }
            return $brand instanceof Brand ? $brand : null;
        } catch (NoSuchEntityException) {
            return null;
        }
    }

    public function getLogoUrl(string $logoPath): string
    {
        return $this->_storeManager->getStore()->getBaseUrl(\Magento\Framework\UrlInterface::URL_TYPE_MEDIA) . ltrim($logoPath, '/');
    }
}
