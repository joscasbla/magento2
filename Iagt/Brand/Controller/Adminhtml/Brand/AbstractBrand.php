<?php
declare(strict_types=1);

namespace Iagt\Brand\Controller\Adminhtml\Brand;

use Magento\Backend\App\Action;
use Magento\Backend\App\Action\Context;
use Magento\Framework\View\Result\Page;

abstract class AbstractBrand extends Action
{
    public const ADMIN_RESOURCE = 'Iagt_Brand::manage';

    public function __construct(Context $context)
    {
        parent::__construct($context);
    }

    protected function initPage(Page $resultPage): Page
    {
        $resultPage->setActiveMenu('Iagt_Brand::brand_manage');
        $resultPage->getConfig()->getTitle()->prepend(__('Brands'));

        return $resultPage;
    }
}
