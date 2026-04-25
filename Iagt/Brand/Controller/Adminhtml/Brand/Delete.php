<?php
declare(strict_types=1);

namespace Iagt\Brand\Controller\Adminhtml\Brand;

use Iagt\Brand\Model\BrandFactory;
use Iagt\Brand\Model\ResourceModel\Brand as BrandResource;

class Delete extends AbstractBrand
{
    public function __construct(
        \Magento\Backend\App\Action\Context $context,
        private readonly BrandFactory $brandFactory,
        private readonly BrandResource $brandResource
    ) {
        parent::__construct($context);
    }

    public function execute()
    {
        $id = (int)$this->getRequest()->getParam('brand_id');
        if (!$id) {
            $this->messageManager->addErrorMessage(__('We can not find a brand to delete.'));
            return $this->resultRedirectFactory->create()->setPath('*/*/index');
        }

        try {
            $model = $this->brandFactory->create();
            $this->brandResource->load($model, $id);
            $this->brandResource->delete($model);
            $this->messageManager->addSuccessMessage(__('The brand has been deleted.'));
        } catch (\Throwable $exception) {
            $this->messageManager->addErrorMessage(__('Could not delete brand: %1', $exception->getMessage()));
            return $this->resultRedirectFactory->create()->setPath('*/*/edit', ['brand_id' => $id]);
        }

        return $this->resultRedirectFactory->create()->setPath('*/*/index');
    }
}
