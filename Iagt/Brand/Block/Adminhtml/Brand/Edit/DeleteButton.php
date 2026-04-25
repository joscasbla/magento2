<?php
declare(strict_types=1);

namespace Iagt\Brand\Block\Adminhtml\Brand\Edit;

use Magento\Framework\View\Element\UiComponent\Control\ButtonProviderInterface;

class DeleteButton extends GenericButton implements ButtonProviderInterface
{
    public function getButtonData(): array
    {
        $data = [];
        $brandId = $this->getBrandId();
        if ($brandId) {
            $data = [
                'label' => __('Delete'),
                'class' => 'delete',
                'on_click' => 'deleteConfirm(\'' . __('Are you sure you want to delete this brand?') . '\', \''
                    . $this->getUrl('*/*/delete', ['brand_id' => $brandId]) . '\')',
                'sort_order' => 20
            ];
        }

        return $data;
    }
}
