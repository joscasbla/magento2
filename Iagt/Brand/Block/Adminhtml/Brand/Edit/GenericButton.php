<?php
declare(strict_types=1);

namespace Iagt\Brand\Block\Adminhtml\Brand\Edit;

use Magento\Backend\Block\Widget\Context;

class GenericButton
{
    public function __construct(
        protected Context $context
    ) {
    }

    public function getBrandId(): ?int
    {
        $id = (int)$this->context->getRequest()->getParam('brand_id');
        return $id ?: null;
    }

    public function getUrl(string $route = '', array $params = []): string
    {
        return $this->context->getUrlBuilder()->getUrl($route, $params);
    }
}
