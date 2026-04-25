<?php
declare(strict_types=1);

namespace Iagt\Brand\Model;

use Magento\Framework\App\Filesystem\DirectoryList;
use Magento\Framework\Exception\LocalizedException;
use Magento\Framework\Filesystem;
use Magento\Framework\UrlInterface;
use Magento\MediaStorage\Model\File\UploaderFactory;
use Magento\MediaStorage\Helper\File\Storage\Database;

class ImageUploader
{
    private const BASE_TMP_PATH = 'brand/tmp/logo';
    private const BASE_PATH = 'brand/logo';

    public function __construct(
        private readonly UploaderFactory $uploaderFactory,
        private readonly Filesystem $filesystem,
        private readonly Database $coreFileStorageDatabase,
        private readonly UrlInterface $urlBuilder
    ) {
    }

    public function getBasePath(): string
    {
        return self::BASE_PATH;
    }

    public function getBaseTmpPath(): string
    {
        return self::BASE_TMP_PATH;
    }

    public function moveFileFromTmp(string $imageName): string
    {
        $mediaDirectory = $this->filesystem->getDirectoryWrite(DirectoryList::MEDIA);
        $baseTmpPath = $this->getBaseTmpPath();
        $basePath = $this->getBasePath();

        $mediaDirectory->renameFile(
            $baseTmpPath . '/' . $imageName,
            $basePath . '/' . $imageName
        );

        return $basePath . '/' . $imageName;
    }

    public function saveFileToTmpDir(string $fileId): array
    {
        $baseTmpPath = $this->getBaseTmpPath();
        $uploader = $this->uploaderFactory->create(['fileId' => $fileId]);
        $uploader->setAllowedExtensions(['jpg', 'jpeg', 'gif', 'png', 'svg', 'webp']);
        $uploader->setAllowRenameFiles(true);
        $uploader->setFilesDispersion(false);

        $mediaDirectory = $this->filesystem->getDirectoryWrite(DirectoryList::MEDIA);
        $result = $uploader->save($mediaDirectory->getAbsolutePath($baseTmpPath));
        if (!$result) {
            throw new LocalizedException(__('File cannot be saved to path: %1', $baseTmpPath));
        }

        $result['tmp_name'] = str_replace('\\', '/', $result['tmp_name']);
        $result['path'] = $baseTmpPath;
        $result['url'] = $this->urlBuilder->getBaseUrl(['_type' => UrlInterface::URL_TYPE_MEDIA])
            . $baseTmpPath . '/' . $result['file'];
        $result['name'] = $result['file'];

        if (isset($result['file'])) {
            $relativePath = rtrim($baseTmpPath, '/') . '/' . ltrim($result['file'], '/');
            $this->coreFileStorageDatabase->saveFile($relativePath);
        }

        return $result;
    }
}
