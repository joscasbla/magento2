<?php
declare(strict_types=1);

namespace Iagt\Brand\Model;

use Iagt\Brand\Api\Data\BrandInterface;
use Magento\Framework\Model\AbstractModel;

class Brand extends AbstractModel implements BrandInterface
{
    protected function _construct(): void
    {
        $this->_init(\Iagt\Brand\Model\ResourceModel\Brand::class);
    }

    public function getBrandId(): ?int
    {
        $value = $this->getData(self::BRAND_ID);
        return $value !== null ? (int)$value : null;
    }

    public function setBrandId(int $brandId): BrandInterface
    {
        return $this->setData(self::BRAND_ID, $brandId);
    }

    public function getName(): string
    {
        return (string)$this->getData(self::NAME);
    }

    public function setName(string $name): BrandInterface
    {
        return $this->setData(self::NAME, $name);
    }

    public function getDescription(): ?string
    {
        $value = $this->getData(self::DESCRIPTION);
        return $value !== null ? (string)$value : null;
    }

    public function setDescription(?string $description): BrandInterface
    {
        return $this->setData(self::DESCRIPTION, $description);
    }

    public function getLogo(): ?string
    {
        $value = $this->getData(self::LOGO);
        return $value !== null ? (string)$value : null;
    }

    public function setLogo(?string $logo): BrandInterface
    {
        return $this->setData(self::LOGO, $logo);
    }

    public function getIsActive(): bool
    {
        return (bool)$this->getData(self::IS_ACTIVE);
    }

    public function setIsActive(bool $isActive): BrandInterface
    {
        return $this->setData(self::IS_ACTIVE, $isActive ? 1 : 0);
    }
}
