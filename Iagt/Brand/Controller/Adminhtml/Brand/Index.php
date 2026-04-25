<?php
declare(strict_types=1);

namespace Iagt\Brand\Controller\Adminhtml\Brand;

use Magento\Framework\Controller\ResultFactory;

class Index extends AbstractBrand
{
    public function execute()
    {
        /** @var \Magento\Framework\View\Result\Page $resultPage */
        $resultPage = $this->resultFactory->create(ResultFactory::TYPE_PAGE);
        $this->initPage($resultPage);
        $resultPage->getConfig()->getTitle()->prepend(__('Manage Brands'));

        return $resultPage;
    }
}
