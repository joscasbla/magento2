<?php
declare(strict_types=1);

namespace Iagt\Brand\Api\Data;

interface BrandInterface
{
    public const BRAND_ID = 'brand_id';
    public const NAME = 'name';
    public const DESCRIPTION = 'description';
    public const LOGO = 'logo';
    public const IS_ACTIVE = 'is_active';

    public function getBrandId(): ?int;

    public function setBrandId(int $brandId): self;

    public function getName(): string;

    public function setName(string $name): self;

    public function getDescription(): ?string;

    public function setDescription(?string $description): self;

    public function getLogo(): ?string;

    public function setLogo(?string $logo): self;

    public function getIsActive(): bool;

    public function setIsActive(bool $isActive): self;
}
