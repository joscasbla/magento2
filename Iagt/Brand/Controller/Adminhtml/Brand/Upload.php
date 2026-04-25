<?php
declare(strict_types=1);

namespace Iagt\Brand\Controller\Adminhtml\Brand;

use Iagt\Brand\Model\ImageUploader;
use Magento\Framework\Controller\ResultFactory;

class Upload extends AbstractBrand
{
    public function __construct(
        \Magento\Backend\App\Action\Context $context,
        private readonly ImageUploader $imageUploader
    ) {
        parent::__construct($context);
    }

    public function execute()
    {
        try {
            $result = $this->imageUploader->saveFileToTmpDir('logo');
        } catch (\Throwable $exception) {
            $result = ['error' => $exception->getMessage(), 'errorcode' => $exception->getCode()];
        }

        /** @var \Magento\Framework\Controller\Result\Json $jsonResult */
        $jsonResult = $this->resultFactory->create(ResultFactory::TYPE_JSON);
        return $jsonResult->setData($result);
    }
}
