<?php
declare(strict_types=1);

namespace Iagt\Brand\Controller\Adminhtml\Brand;

use Iagt\Brand\Model\BrandFactory;
use Iagt\Brand\Model\ImageUploader;
use Iagt\Brand\Model\ResourceModel\Brand as BrandResource;
use Psr\Log\LoggerInterface;

class Save extends AbstractBrand
{
    public function __construct(
        \Magento\Backend\App\Action\Context $context,
        private readonly BrandFactory $brandFactory,
        private readonly BrandResource $brandResource,
        private readonly ImageUploader $imageUploader,
        private readonly LoggerInterface $logger
    ) {
        parent::__construct($context);
    }

    public function execute()
    {
        $data = $this->normalizeData((array)$this->getRequest()->getPostValue());
        if (!$data) {
            return $this->resultRedirectFactory->create()->setPath('*/*/index');
        }

        $id = !empty($data['brand_id']) ? (int)$data['brand_id'] : null;
        $model = $this->brandFactory->create();

        if ($id) {
            $this->brandResource->load($model, $id);
            if (!$model->getId()) {
                $this->messageManager->addErrorMessage(__('This brand no longer exists.'));
                return $this->resultRedirectFactory->create()->setPath('*/*/index');
            }
        }

        if (!empty($data['logo'][0]['name'])) {
            $data['logo'] = $this->imageUploader->moveFileFromTmp((string)$data['logo'][0]['name']);
        } elseif (isset($data['logo']) && $data['logo'] === '') {
            $data['logo'] = null;
        } else {
            $data['logo'] = $model->getData('logo');
        }

        if (empty($data['name'])) {
            $this->messageManager->addErrorMessage(__('Name is required.'));
            $this->_getSession()->setData('iagt_brand_form_data', $data);
            return $this->resultRedirectFactory->create()->setPath('*/*/edit', ['brand_id' => $id]);
        }

        // Empty PK values from UI form must not be persisted, otherwise Magento may run UPDATE instead of INSERT.
        if (array_key_exists('brand_id', $data) && !$data['brand_id']) {
            unset($data['brand_id']);
        }

        $model->addData($data);
        $this->logger->debug('Iagt_Brand Save payload', ['data' => $data]);

        try {
            $this->brandResource->save($model);
            $this->logger->debug('Iagt_Brand saved', ['brand_id' => $model->getId()]);
            $this->messageManager->addSuccessMessage(__('The brand has been saved.'));
            $this->_getSession()->unsetData('iagt_brand_form_data');

            if ($this->getRequest()->getParam('back')) {
                return $this->resultRedirectFactory->create()->setPath('*/*/edit', ['brand_id' => $model->getId()]);
            }

            return $this->resultRedirectFactory->create()->setPath('*/*/index');
        } catch (\Throwable $exception) {
            $this->logger->error('Iagt_Brand save error', ['exception' => $exception]);
            $this->messageManager->addErrorMessage(__('Could not save brand: %1', $exception->getMessage()));
            $this->_getSession()->setData('iagt_brand_form_data', $data);
            return $this->resultRedirectFactory->create()->setPath('*/*/edit', ['brand_id' => $id]);
        }
    }

    private function normalizeData(array $data): array
    {
        // UI forms can send data nested in "brand", "general" or "data".
        foreach (['brand', 'general', 'data'] as $key) {
            if (isset($data[$key]) && is_array($data[$key])) {
                $data = array_merge($data, $data[$key]);
            }
        }

        unset(
            $data['form_key'],
            $data['key'],
            $data['back'],
            $data['brand'],
            $data['general'],
            $data['data']
        );

        return $data;
    }
}
