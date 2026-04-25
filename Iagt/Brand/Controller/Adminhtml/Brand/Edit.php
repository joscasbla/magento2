<?php
declare(strict_types=1);

namespace Iagt\Brand\Controller\Adminhtml\Brand;

use Iagt\Brand\Model\BrandFactory;
use Iagt\Brand\Model\ResourceModel\Brand as BrandResource;
use Magento\Framework\Controller\ResultFactory;

class Edit extends AbstractBrand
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
        $model = $this->brandFactory->create();

        if ($id) {
            $this->brandResource->load($model, $id);
            if (!$model->getId()) {
                $this->messageManager->addErrorMessage(__('This brand no longer exists.'));
                return $this->resultRedirectFactory->create()->setPath('*/*/index');
            }
        }

        $this->_getSession()->setData('iagt_brand_form_data', $model->getData());

        /** @var \Magento\Framework\View\Result\Page $resultPage */
        $resultPage = $this->resultFactory->create(ResultFactory::TYPE_PAGE);
        $this->initPage($resultPage);
        $resultPage->getConfig()->getTitle()->prepend($id ? __('Edit Brand') : __('New Brand'));

        return $resultPage;
    }
}
