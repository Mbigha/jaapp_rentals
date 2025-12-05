<?php

declare(strict_types=1);

namespace Jaapp\JaappRentals\Controller;

use Evoweb\SfRegister\Domain\Model\FrontendUser;
use Evoweb\SfRegister\Domain\Repository\FrontendUserGroupRepository;
use Jaapp\JaappRentals\Domain\Model\Owner;
use Jaapp\JaappRentals\Helpers\BookingControllerHelper;
use Jaapp\JaappRentals\Helpers\SmsSender;
use TYPO3\CMS\Core\Context\Context;
use TYPO3\CMS\Core\Crypto\PasswordHashing\PasswordHashFactory;
use TYPO3\CMS\Core\Database\ConnectionPool;
use TYPO3\CMS\Core\Resource\ResourceStorage;
use TYPO3\CMS\Core\Utility\ExtensionManagementUtility;
use TYPO3\CMS\Core\Utility\GeneralUtility;
use TYPO3\CMS\Extbase\Persistence\Generic\PersistenceManager;
use TYPO3\CMS\Extbase\Utility\LocalizationUtility;

/***
 *
 * This file is part of the "Jaapp Rentals" Extension for TYPO3 CMS.
 *
 * For the full copyright and license information, please read the
 * LICENSE.txt file that was distributed with this source code.
 *
 *  (c) 2021
 *
 ***/

/**
 * OwnerController
 */
class OwnerController extends \TYPO3\CMS\Extbase\Mvc\Controller\ActionController
{
    protected $currentLoggedInuserObject = null;

    /**
     * ownerRepository
     *
     * @var \Jaapp\JaappRentals\Domain\Repository\OwnerRepository
     */
    protected $ownerRepository = null;
    protected $vehicleColorRepository = null;
    protected $userGroupRepository = null;
    protected $persistenceManager = null;
    protected $bookingControllerHelper = null;

    /**
     * @param \Jaapp\JaappRentals\Domain\Repository\OwnerRepository $ownerRepository
     */
    public function injectOwnerRepository(\Jaapp\JaappRentals\Domain\Repository\OwnerRepository $ownerRepository)
    {
        $this->ownerRepository = $ownerRepository;
    }

    /**
     * @param FrontendUserGroupRepository $userGroupRepository
     */
    public function injectFrontendUserGroupRepository(FrontendUserGroupRepository $userGroupRepository)
    {
        $this->userGroupRepository = $userGroupRepository;
    }

    /**
     * @param \Jaapp\JaappRentals\Domain\Repository\VehicleColorRepository $vehicleColorRepository
     */
    public function injectVehicleColorRepository(\Jaapp\JaappRentals\Domain\Repository\VehicleColorRepository $vehicleColorRepository)
    {
        $this->vehicleColorRepository = $vehicleColorRepository;
    }

    /**
     * @param BookingControllerHelper $bookingControllerHelper
     */
    public function injectBookingControllerHelper(BookingControllerHelper $bookingControllerHelper)
    {
        $this->bookingControllerHelper = $bookingControllerHelper;
    }

    /**
     * @param PersistenceManager $persistenceManager
     */
    public function injectPersistenceManager(PersistenceManager $persistenceManager)
    {
        $this->persistenceManager = $persistenceManager;
    }
    public function initializeAction()
    {
        $this->context = GeneralUtility::makeInstance(Context::class);
        $userId = $this->context->getPropertyFromAspect('frontend.user', 'id');
        $this->currentLoggedInuserObject = $this->ownerRepository->findByUid($userId);
    }

    /**
     * action verifyUser
     *
     * @return void
     */
    public function verifyUserAction()
    {
        $user = $this->currentLoggedInuserObject;
        $profilePhoto = $user->getImage()->count() ? $user->getImage()->offsetGet(0)->getOriginalResource()->getPublicUrl() : '';
        $nicFrontPage = $user->getNicFrontPage() ? $user->getNicFrontPage()->getOriginalResource()->getPublicUrl() : '';
        $nicBackPage = $user->getNicBackPage() ? $user->getNicBackPage()->getOriginalResource()->getPublicUrl() : '';
        $passportPage = $user->getPassportPage() ? $user->getPassportPage()->getOriginalResource()->getPublicUrl() : '';
        $this->view->assign('profilePhotoUrl', $profilePhoto);
        $this->view->assign('nicFrontPageUrl', $nicFrontPage);
        $this->view->assign('nicBackPageUrl', $nicBackPage);
        $this->view->assign('passportPhotoUrl', $passportPage);
        $this->view->assign('user', $user);
        $this->view->assign('settingsArray', $this->settings);
    }

    /**
     * action verify
     *
     * @return void
     */
    public function verifyAction()
    {
        $resourceFactory = GeneralUtility::makeInstance(\TYPO3\CMS\Core\Resource\ResourceFactory::class);
        $storage = $resourceFactory->getDefaultStorage();
        $usersIdDocumentsStorage = $resourceFactory->getStorageObject(2);
        $loggedInUserData = $GLOBALS['TSFE']->fe_user->user;
        $userFolderIdentifier = strtolower($loggedInUserData['first_name'] . '-' . $loggedInUserData['last_name']);
        $fullFolderIdentifier = 'users' . '/' . $userFolderIdentifier;
        if ($_POST['step'] == 'profilePhoto') {
            if (!$storage->hasFolder($fullFolderIdentifier)) {
                $storage->createFolder($fullFolderIdentifier);
            }
        } else {
            if (!$usersIdDocumentsStorage->hasFolder($fullFolderIdentifier)) {
                $usersIdDocumentsStorage->createFolder($fullFolderIdentifier);
            }
        }
        if ($_POST['step'] == 'profilePhoto') {
            $this->photoUploadAndUpdateHandler(
            'profilePhoto',
            'image',
            $storage,
            $fullFolderIdentifier,
            'profile-photo'
            );
            $currentPageId = $GLOBALS['TSFE']->id;
            $this->cacheService->clearPageCache([$currentPageId]);
        }
        if ($_POST['step'] == 'personalInfo') {
            if ($_POST['idDocument'] == 'nic') {
                $this->photoUploadAndUpdateHandler(
                'idFrontPage',
                'nic_front_page',
                $usersIdDocumentsStorage,
                $fullFolderIdentifier,
                'nic-front-page'
                );
                $this->photoUploadAndUpdateHandler(
                'idBackPage',
                'nic_back_page',
                $usersIdDocumentsStorage,
                $fullFolderIdentifier,
                'nic-back-page'
                );
            } else {
                $this->photoUploadAndUpdateHandler(
                'passport',
                'passport_page',
                $usersIdDocumentsStorage,
                $fullFolderIdentifier,
                'passport-page'
                );
            }
            $this->updateUserData($_POST);
        }
        if ($_POST['step'] == 'confirmation') {
            $environmentContext = \TYPO3\CMS\Core\Core\Environment::getContext();
            $adminUserVerifyPageShortLinkName = '';
            if ($environmentContext == 'Development') {
                $adminUserVerifyPageShortLinkName = $this->settings['adminUserVerifyPageShortlinkName'];
            } else {
                $adminUserVerifyPageShortLinkName = $this->settings['adminUserVerifyPageShortlinkNameLive'];
            }
            $adminUserVerifyPageShortLink = $this->bookingControllerHelper->getShortLink($adminUserVerifyPageShortLinkName);
            $phoneNumbers = explode(',', $this->settings['accountVerifierPhoneNumbers']);
            $message = "You have a new account to be verified.\n   \n Click {$adminUserVerifyPageShortLink} to verify user.";
            foreach ($phoneNumbers as $phoneNumber) {
                SmsSender::sendSMS($phoneNumber, $message);
            }
            $this->currentLoggedInuserObject->setAccountVerificationStatus('in_progress');
            $this->ownerRepository->update($this->currentLoggedInuserObject);
            $this->persistenceManager->persistAll();
        }
        exit;
    }

    /**
     * @param string $fileReferenceTableField
     * @param bool $returnImageObject
     */
    private function photoAlreadyExists(string $fileReferenceTableField, bool $returnImageObject = false)
    {
        $fileRepository = GeneralUtility::makeInstance(\TYPO3\CMS\Core\Resource\FileRepository::class);
        $fileObjects = $fileRepository->findByRelation('fe_users', $fileReferenceTableField, $this->currentLoggedInuserObject->getUid());
        if ($returnImageObject) {
            return $fileObjects[0];
        }
        return (bool) count($fileObjects);
    }

    /**
     * @param string $uploadFieldName
     * @param string $fileReferenceTableField
     * @param ResourceStorage $storage
     * @param string $fullFolderIdentifier
     * @param string $uploadedFileName
     */
    private function photoUploadAndUpdateHandler(
    string $uploadFieldName,
    string $fileReferenceTableField,
    ResourceStorage $storage,
    string $fullFolderIdentifier,
    string $uploadedFileName = ''
    )
    {
        $loggedInUserData = $GLOBALS['TSFE']->fe_user->user;
        if (isset($_FILES[$uploadFieldName]['name'])) {
            if ($this->photoAlreadyExists($fileReferenceTableField)) {
                $imageObject = $this->photoAlreadyExists($fileReferenceTableField, true);
                $fileObject = $imageObject->getOriginalFile();
                $fileObject->getStorage()->deleteFile($fileObject);
            }
            $fileExt = pathinfo($_FILES[$uploadFieldName]['name'], PATHINFO_EXTENSION);
            $finalUploadedFileName = $uploadedFileName . '.' . $fileExt ?: $_FILES[$uploadFieldName]['name'];
            $fileObject = $storage->addFile(
            $_FILES[$uploadFieldName]['tmp_name'],
            $storage->getFolder($fullFolderIdentifier),
            $finalUploadedFileName
            );
            $this->ownerRepository->insertFileReference(
            $fileObject->getUid(),
            $loggedInUserData['uid'],
            $fileReferenceTableField,
            'fe_users',
            $loggedInUserData['pid']
            );
        }
    }

    /**
     * @param $formData
     */
    private function updateUserData($formData)
    {
        $user = $this->currentLoggedInuserObject;
        $firstName = explode(' ', trim($formData['givenNames']));
        $user->setVerifiedLastName(trim($formData['surname']));
        $user->setVerifiedFirstName(trim($firstName[0]));
        $user->setDateOfBirth(\DateTime::createFromFormat('Y-m-d', $formData['dob']));
        $user->setIdDocument($formData['idDocument']);
        if ($formData['idDocument'] == 'nic') {
            $user->setNicNumber($formData['nicNumber']);
        } else {
            $user->setPassportNumber($formData['passportNumber']);
        }
        $this->ownerRepository->update($user);
        $this->persistenceManager->persistAll();
    }

    /**
     * action userList
     *
     * @return void
     */
    public function userListAction()
    {
        $users = $this->ownerRepository->findByAccountVerificationStatus('in_progress');
        $this->view->assign('users', $users);
    }

    /**
     * action showUserToBeVerified
     *
     * @param \Jaapp\JaappRentals\Domain\Model\Owner $user
     * @return void
     */
    public function showUserToBeVerifiedAction(\Jaapp\JaappRentals\Domain\Model\Owner $user)
    {
        $this->view->assign('user', $user);
    }

    /**
     * action adminVerifyUser
     *
     * @return void
     */
    public function adminVerifyUserAction()
    {
        $environmentContext = \TYPO3\CMS\Core\Core\Environment::getContext();
        $languageService = GeneralUtility::makeInstance(LocalizationUtility::class);
        $verificationType = $_POST['type'];
        $user = $this->ownerRepository->findByUid((int) $_POST['userId']);
        $reasonForRejection = trim($_POST['reasonForRejection']);
        if ($verificationType == 'accept') {
            $user->setAccountVerificationStatus('verified');
            $redirectUrlData = explode('|', $user->getRedirectUrlAfterVerify());
            if ($redirectUrlData[2] == $this->settings['listCarFormPageSlug']) {
                $smsMessage = $languageService->translate(
                'continueToListingStepsAfterVerification',
                'JaappSitePackage',
                [$redirectUrlData[0]]
                );

                //                $smsMessage .= "Click {$redirectUrlData[0]} to continue listing your vehicle.";
            } else {
                $smsMessage = $languageService->translate(
                'continueToListingDetailAfterVerification',
                'JaappSitePackage',
                [$redirectUrlData[0]]
                );
            }
        } else {
            $user->setAccountVerificationStatus('rejected');
            if ($environmentContext == 'Development') {
                $userVerificationPageShortLinkName = $this->settings['accountVerificationPageShortlinkName'];
            } else {
                $userVerificationPageShortLinkName = $this->settings['accountVerificationPageShortlinkNameProd'];
            }
            $userVerificationPageShortLink = $this->bookingControllerHelper->getShortLink($userVerificationPageShortLinkName);
            $smsMessage = $languageService->translate(
            'accountVerificationRejectedSMS',
            'JaappSitePackage',
            [$reasonForRejection, $userVerificationPageShortLink]
            );
        }
        $this->ownerRepository->update($user);
        $this->persistenceManager->persistAll();
        SmsSender::sendSMS($user->getUsername(), trim($smsMessage));
        exit;
    }

    /**
     * action importColor
     *
     * @return void
     */
    public function importColorAction()
    {
        $colorsFilePath = ExtensionManagementUtility::extPath('jaapp_rentals') . 'Resources/Public/color-names.json';
        $colorsData = json_decode(file_get_contents($colorsFilePath));
        $this->vehicleColorRepository->insertColors($colorsData, $this->settings['mainDataStoragePid']);
        echo 'Colors inserted successfully';
        die;
    }

    /**
     * action adminCreatedUsers
     *
     * @return string|object|null|void
     */
    public function adminCreatedUsersAction()
    {
        $this->view->assign('users', $this->ownerRepository->findByAdminCreatedUsers());
    }

    /**
     * action adminCreateNew
     *
     * @return string|object|null|void
     */
    public function adminCreateNewAction()
    {
    }

    /**
     * action create
     *
     * @param \Jaapp\JaappRentals\Domain\Model\Owner $newOwner
     * @return string|object|null|void
     */
    public function createAction()
    {
        $data = $_POST;
        $owner = GeneralUtility::makeInstance(Owner::class);

        $countryCode = '237';
//        $countryCode = '49';
        $phoneNumberWithoutCountryCode = str_replace(' ' , '', $data['phoneNumber']);
        $phoneNumber = $countryCode . $phoneNumberWithoutCountryCode;
        $password = trim($data['lastName']) . '@' . mt_rand(1000, 9999);
        $owner->setUsername($phoneNumber);
        $owner->setFirstName(trim($data['firstName']));
        $owner->setLastName(trim($data['lastName']));
        $owner->setVerifiedFirstName(trim($data['firstName']));
        $owner->setVerifiedLastName(trim($data['lastName']));
        $owner->setAccountVerificationStatus('verified');
        $owner->setAdminCreatedUser(1);
        $owner->setUnencryptedPassword($password);
        $owner->setPhonenumberWithoutCountryCode($phoneNumberWithoutCountryCode);
        $owner->setZip($countryCode);
        $owner->setMobilephone($phoneNumber);
        $owner->setPid((int) $this->settings['mainDataStoragePid']);
        $owner->addUsergroup($this->userGroupRepository->findByUid(1));
        $owner->setPassword($this->encryptPassword($password));
        $this->ownerRepository->add($owner);
        $this->persistenceManager->persistAll();
        $this->ownerRepository->addUserImage($owner->getUid());
        if ($data['language'] == 'en') {
            $message = "Your account has been created on rentjaap \n";
            $message .= "Country: " . $countryCode . "\n";
            $message .= "Mobile Number: " . $phoneNumberWithoutCountryCode . "\n";
            $message .= "Password: " . $password . "\n";
            $message .= "Click https://rentjaap.com/login to login";
        } else {
            $message = "Votre compte a été créé sur rentjaap \n";
            $message .= "Pays: " . $countryCode . "\n";
            $message .= "Numéro de portable: " . $phoneNumberWithoutCountryCode . "\n";
            $message .= "Mot de passe: " . $password . "\n";
            $message .= "Cliquez sur https://rentjaap.com/login pour vous connecter";
        }
        SmsSender::sendSMS($phoneNumber, $message);
        $this->addFlashMessage('User was successfully created');
        return $this->redirect('adminCreatedUsers');
    }

    /**
     * @param string $password
     */
    public function encryptPassword(string $password)
    {
        $hashInstance = GeneralUtility::makeInstance(PasswordHashFactory::class)->getDefaultHashInstance('FE');
        return $hashInstance->getHashedPassword($password);
    }
}
