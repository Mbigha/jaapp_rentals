<?php

namespace Jaapp\JaappRentals\Helpers;

use Jaapp\JaappRentals\Domain\Model\CarListing;
use TYPO3\CMS\Core\Database\ConnectionPool;
use TYPO3\CMS\Core\Utility\GeneralUtility;

class DashboardControllerHelper
{
    /**
     * @param CarListing $carListing
     */
    public function getVehiclePictures(CarListing $carListing)
    {
        $counter = 0;
        $picturePublicUrls = [];
        foreach ($carListing->getPictures() as $picture) {
            $picturePublicUrls[] = [
                'id' => $counter,
                'src' => '/' . $picture->getOriginalResource()->getPublicUrl(),
                'fileUid' => $picture->getOriginalResource()->getOriginalFile()->getUid(),
                'deleted' => 0,
                'fileReferenceUid' => $picture->getUid(),
                'sortIndex' => $picture->getOriginalResource()->getReferenceProperty('sorting_foreign')
            ];
            $counter++;
        }
        return json_encode($picturePublicUrls);
    }

    /**
     * Update Pictures for a Vehicle listing
     *
     * @param CarListing $carListing
     * @param array $uploadedImagesData
     */
    public function updatePictures(CarListing $carListing, array $uploadedImagesData = [], $preloadedPicturesJson, $newlyUploadedJson)
    {
        $connection = GeneralUtility::makeInstance(ConnectionPool::class)->getConnectionForTable('sys_file_reference');
        $resourceFactory = GeneralUtility::makeInstance(\TYPO3\CMS\Core\Resource\ResourceFactory::class);
        $storage = $resourceFactory->getDefaultStorage();
        $preloadedImages = json_decode($preloadedPicturesJson);
        $newlyuploadedImagesSortData = json_decode($newlyUploadedJson);
        $numberOfAlreadyUploadeImages = count($preloadedImages);
        $fileName = $resourceFactory->getFileObject($preloadedImages[0]->fileUid)->getName();
        $fileIdentifier = $resourceFactory->getFileObject($preloadedImages[0]->fileUid)->getIdentifier();
        $folderIdentifier = str_replace('/' . $fileName, '', $fileIdentifier);

        // Delete already uploaded images which has been deleted in the frontend
        foreach ($preloadedImages as $image) {
            if ($image->deleted == 1) {
                $file = $resourceFactory->getFileObject($image->fileUid);
                $file->getStorage()->deleteFile($file);
                $numberOfAlreadyUploadeImages--;
            } else {
                $connection->update(
                    'sys_file_reference',
                    ['sorting_foreign' => (int) $image->sortIndex],
                    ['uid' => (int) $image->fileReferenceUid]
                );
            }
        }

        // Check if file uploaded
        if (!empty($uploadedImagesData)) {
            if (!$uploadedImagesData["error"][0] == 4) {

                // Insert new pictures
                $counterForArrayIndex = 0;
                foreach ($uploadedImagesData['tmp_name'] as $temporaryLocation) {
                    if ($numberOfAlreadyUploadeImages == 11) {
                        break;
                    } else {
                        $uploadedImageName = $uploadedImagesData['name'][$counterForArrayIndex];
                        $fileObject = $storage->addFile(
                            $temporaryLocation,
                            $storage->getFolder($folderIdentifier),
                            $uploadedImagesData['name'][$counterForArrayIndex]
                        );
                        $connection->insert(
                            'sys_file_reference',
                            [
                                'table_local' => 'sys_file',
                                'uid_local' => (int) $fileObject->getUid(),
                                'tablenames' => 'tx_jaapprentals_domain_model_carlisting',
                                'uid_foreign' => (int) $carListing->getUid(),
                                'fieldname' => 'pictures',
                                'sorting_foreign' => $this->getImageSortIndex($uploadedImageName, $newlyuploadedImagesSortData),
                                'pid' => (int) $carListing->getPid()
                            ]
                        );
                        $numberOfAlreadyUploadeImages++;
                        $counterForArrayIndex++;
                    }
                }
            }
        }
    }

    private function getImageSortIndex(string $name, $uploadedImagesSortData) {
        foreach ($uploadedImagesSortData as $data) {
            if ($data->name == $name) {
                return $data->sortIndex;
            }
        }
    }
}
