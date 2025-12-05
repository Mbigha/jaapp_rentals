<?php


namespace Jaapp\JaappRentals\Xclass;


use Evoweb\SfRegister\Domain\Model\FrontendUser;
use Hybridauth\Hybridauth;
use Hybridauth\User\Profile;
use Jaapp\JaappRentals\Domain\Repository\OwnerRepository;
use Jaapp\JaappRentals\Helpers\LoginControllerHelper;
use TYPO3\CMS\Core\Messaging\AbstractMessage;
use TYPO3\CMS\Core\Utility\GeneralUtility;
use Evoweb\SfRegister\Controller\Event;
use TYPO3\CMS\Extbase\Utility\LocalizationUtility;
use Jaapp\JaappRentals\Domain\Repository\RegisteredUserRepository;
use Jaapp\JaappRentals\Helpers\SmsSender;

class FeuserCreateController extends \Evoweb\SfRegister\Controller\FeuserCreateController
{

    /**
     * @var RegisteredUserRepository
     */
    protected $registeredUserRepository;

    /**
     * @param RegisteredUserRepository $registeredUserRepository
     */
    public function injectRegisteredUserRepository(RegisteredUserRepository $registeredUserRepository)
    {
        $this->registeredUserRepository = $registeredUserRepository;
    }

    public function signupHomeAction() {

    }

    /**
     * Save action
     *
     * @param \Evoweb\SfRegister\Domain\Model\FrontendUser $user
     *
     * @TYPO3\CMS\Extbase\Annotation\Validate("Evoweb\SfRegister\Validation\Validator\UserValidator", param="user")
     */
    public function saveAction(\Evoweb\SfRegister\Domain\Model\FrontendUser $user)
    {
        $user->setDisable(true);
        $user = $this->changeUsergroup($user, (int) $this->settings['usergroupPostSave']);
        $this->moveTemporaryImage($user);
        $user->setUsername($user->getMobilephone());
        $user->setFirstName($this->removeSpaces($user->getFirstName()));
        $user->setLastName($this->removeSpaces($user->getLastName()));

        $this->eventDispatcher->dispatch(new Event\CreateSaveEvent($user, $this->settings));

        // Persist user to get valid uid
        $plainPassword = $user->getPassword();
        // Avoid plain password being persisted
        $user->setPassword('');
        $this->userRepository->add($user);
        $this->persistAll();

        // Write back plain password
        $user->setPassword($plainPassword);

        // Encrypt plain password
        if ($user->getPassword()) {
            $user->setPassword($this->encryptPassword($user->getPassword()));
        }
        $this->userRepository->update($user);
        $this->persistAll();

        $this->sendCreateVerificationCode($user, $user->getUsername(), 'save');

        /** @var \Evoweb\SfRegister\Services\Session $session */
        $session = GeneralUtility::makeInstance(\Evoweb\SfRegister\Services\Session::class);
        $session->remove('captchaWasValidPreviously');

        $this->redirect('verifyOTP', 'FeuserCreate');
    }

    private function removeSpaces(string $string) {
        return str_replace(' ', '', $string);
    }

    /**
     * Send OTP verification code after creating user
     *
     * @param \Evoweb\SfRegister\Domain\Model\FrontendUser $user
     *
     */
    protected function sendCreateVerificationCode(\Evoweb\SfRegister\Domain\Model\FrontendUser $user, string $phoneNumber, string $action) {
        $otp = rand(1000, 9999);
        $message = $this->getTranslation('verification_code_sent_message', 'JaappRentals') . ': ' . $otp;

        $sessionActionNames = $GLOBALS["TSFE"]->fe_user->getKey("ses", "actionName");
        $updatedActionNames = $sessionActionNames . '' . $action;
        $this->setSessionData('actionName', $updatedActionNames);

        $GLOBALS['TSFE']->fe_user->setKey("ses", "session_otp", $otp);
        $GLOBALS['TSFE']->fe_user->setKey("ses", "userId", $user->getUid());
        $GLOBALS['TSFE']->fe_user->storeSessionData();

        SmsSender::sendSMS("+$phoneNumber", $message);
//        if (
//            substr_count($this->getSessionData('actionName'), $action) == 2 ||
//            $this->getSessionData('actionName') == 'save'
//        ){
//           SmsSender::sendSMS("+$phoneNumber", $message);
//           $this->setSessionData('actionName', '');
//        }
    }

    /**
     * Verify the OTP code for the user creation process.
     *
     * @param string|null $otp
     */
    public function verifyOTPAction(string $otp = null){
        if (empty($otp)) {
            return;
        }

        if ((int)$otp == $GLOBALS["TSFE"]->fe_user->getKey("ses", "session_otp")) {
            $userId = $GLOBALS["TSFE"]->fe_user->getKey("ses", "userId");
            $this->setSessionData('session_otp', NULL);
            $this->setSessionData('userId', NULL);
            $user = $this->userRepository->findByUid($userId);
            $user->setDisable(false);
            $this->userRepository->update($user);
            $this->persistAll();

            $this->autoLogin($user, (int) $this->settings['redirectPostRegistrationPageId']);
        } else {
            $this->view->assign('error', $this->getTranslation('verification_code_error', 'JaappRentals'));
        }
    }

    /**
     * Creates a new user from social-sign in
     *
     */
    public function createSocialSignInUserAction(string $provider = null) {
        if (! $provider || !in_array($provider, ['Google', 'Facebook'])) {
            $this->redirectToPage((int)$this->settings['loginPageId']);
        }

        $config = [
            'callback' => $this->request->getBaseUri() . 'login/createSocialSignInUser/' . $provider,

            // Providers specifics
            'providers' => [
                'Google' => [
                    'enabled' => true,
                    'keys' => [
                        'id' => $this->settings['googleClientId'],
                        'secret' => $this->settings['googleClientSecret']
                    ]
                ],
                'Facebook' => [
                    'enabled' => true,
                    'keys' => [
                        'id' => $this->settings['facebookAppId'],
                        'secret' => $this->settings['facebookClientSecret']
                    ]
                ]
            ]
        ];

        $hybridauth = new Hybridauth($config);
        $adapter = $hybridauth->authenticate($provider);
        $userProfile = $adapter->getUserProfile();

        $this->socialLoginHandler($userProfile);
    }

    // Handles the Login/Signup of a user via Social Login
    private function socialLoginHandler(Profile $userProfile) {
        if (! $this->getSessionData('socialIdentifier')) {
            $this->setSessionData('socialIdentifier', $userProfile->identifier);
            $this->setSessionData('socialUserName', $userProfile->displayName);
        }
//        $socialLoginPage = 9;
        $socialLoginPage = $this->settings['socialLoginStoragePage'];
        $socialIdentifier = $this->getSessionData('socialIdentifier');

        if ($_GET['returnUrl']){
            $this->setSessionData('returnUrl', $_GET['returnUrl']);
        }

        if (! RegisteredUserRepository::socialUserExists($socialIdentifier, '')) {
            $user = GeneralUtility::makeInstance(FrontendUser::class);
            $user->setDisable(true);
            $user->setPid($socialLoginPage);
            $user = $this->changeUsergroup($user, (int) $this->settings['usergroupPostSave']);
            $user->setFirstName($userProfile->firstName);
            $user->setLastName($userProfile->lastName);
            $user->setPassword($this->generatePassword());
            $this->userRepository->add($user);
            $this->persistAll();

            $this->setSessionData('userId', $user->getUid());
            RegisteredUserRepository::insertSocialUserIdentifier($user->getUid(), $socialIdentifier);
            $this->redirect('addPhoneNumberForm');
        }

        if (RegisteredUserRepository::socialUserExists($socialIdentifier, 'andHasNoPhoneNumber')) {
            $userUid = RegisteredUserRepository::getUserUidIdFromSocialIdentifier($socialIdentifier);
            $this->setSessionData('userId', $userUid);
            $this->redirect('addPhoneNumberForm', 'FeuserCreate');
        }

        if (RegisteredUserRepository::socialUserExists($socialIdentifier, 'andhasPhoneNumberButAccountIsDisabled')) {
            $userUid = (int)RegisteredUserRepository::getUserUidIdFromSocialIdentifier($socialIdentifier);
            $this->setSessionData('userId', $userUid);
            $this->redirect('enterPhoneNumberToVerify');
        }

        if (RegisteredUserRepository::socialUserExists($socialIdentifier, 'hasPhoneNumberAndAccountIsNotDisabled')) {
            $userUid = (int)RegisteredUserRepository::getUserUidIdFromSocialIdentifier($socialIdentifier);
            $this->setSessionData('userId', $userUid);
            $user = $this->userRepository->findByUid($userUid);

            $this->autoLogin($user, (int) $this->settings['redirectPostRegistrationPageId']);
        }
    }

    /**
     * Shows form for adding user's phone number to the user record
     *
     */
    public function addPhoneNumberFormAction(){
        if (! $this->getSessionData('userId')){
            $this->redirectToPage($this->settings['loginPageId']);
        }

        // Fix to prevent displaying double flash messages when a phone number already exists
        session_start();
        unset($_SESSION['phoneNumberAlreadyExistsMessageSet']);
    }

    /**
     * Handles saving of entered phone number to the user record.
     */
    public function addPhoneNumberAction(){
        $phoneNumber = $_POST['phone'];
        if (empty($phoneNumber)) {
            $this->redirect('addPhoneNumberForm');
        }
        $countryCode = $_POST['countryPhoneCode_phoneCode'];
        $phoneNumber = "$countryCode$phoneNumber";

        if ( !RegisteredUserRepository::findUserByPhoneNumber($phoneNumber) ) {
            $userId = $GLOBALS["TSFE"]->fe_user->getKey("ses", "userId");
            $user = $this->userRepository->findByUid($userId);
            $user->setUsername($phoneNumber);
            $user->setMobilephone($phoneNumber);
            $this->userRepository->update($user);
            $this->persistAll();

            $this->sendCreateVerificationCode($user, $phoneNumber, 'addPhoneNumber');
            $this->redirect('verifyOTP', 'FeuserCreate');
        } else {
            $this->setSessionData('error', $this->getTranslation('phone_number_already_exists', 'JaappSitePackage', ["+$phoneNumber"]));
            $this->redirect('addPhoneNumberForm');
        }
    }

    /**
     * Shows form for entering user's phone number for verifying the user's account
     */
    public function enterPhoneNumberToVerifyAction(){
        $phoneNumber = $_POST['phone'];
        $userId = $GLOBALS["TSFE"]->fe_user->getKey("ses", "userId");
        if (empty($phoneNumber) || empty($userId)) {
            return;
        }
        $countryCode = $_POST['countryPhoneCode_phoneCode'];
        $phoneNumber = "$countryCode$phoneNumber";

        if ( RegisteredUserRepository::findUserByPhoneNumberAndUid($phoneNumber, $userId) == 1 ) {
            $user = $this->userRepository->findByUid($userId);

            $this->sendCreateVerificationCode($user, $phoneNumber, 'enterPhoneNumberToVerify');
            $this->redirect('verifyOTP', 'FeuserCreate');
        } else {
            $this->setSessionData(
                'error',
                $this->getTranslation('wrong_phone_number', 'JaappSitePackage', ["+$phoneNumber"])
            );
        }
    }

    /**
     * Wrapper to mock LocalizationUtility::translate
     *
     * @param string $key
     * @param string $extensionName
     *
     * @return string
     */
    protected function getTranslation(string $key, string $extensionName = 'felogin', array $arguments = []): string
    {
        return (string)LocalizationUtility::translate($key, $extensionName, $arguments);
    }

    /**
     * Sets a session data
     *
     */
    private function setSessionData(string $sessionKey, $sessionValue){
        $GLOBALS["TSFE"]->fe_user->setKey('ses', $sessionKey, $sessionValue);
        $GLOBALS['TSFE']->fe_user->storeSessionData();
    }

    private function getSessionData(string $key){
        return $GLOBALS["TSFE"]->fe_user->getKey("ses", $key);
    }

    /**
     * Overrides sf_register autoLogin() method, adding possibility to redirect to return_url after signup
     *
     * @param \Evoweb\SfRegister\Domain\Model\FrontendUser $user
     * @param int $redirectPageId
     */
    protected function autoLogin(FrontendUser $user, int $redirectPageId)
    {
        session_start();
        $this->autoLoginTriggered = true;

        $_SESSION['sf-register-user'] = GeneralUtility::hmac('auto-login::' . $user->getUid(), $GLOBALS['EXEC_TIME']);

        /** @var \TYPO3\CMS\Core\Registry $registry */
        $registry = GeneralUtility::makeInstance(\TYPO3\CMS\Core\Registry::class);
        $registry->set('sf-register', $_SESSION['sf-register-user'], $user->getUid());

        // if redirect was empty by now set it to current page
        if (intval($redirectPageId) == 0) {
            $redirectPageId = $this->getTypoScriptFrontendController()->id;
        }

        // get configured redirect page id if given
        $userGroups = $user->getUsergroup();
        /** @var \Evoweb\SfRegister\Domain\Model\FrontendUserGroup $userGroup */
        foreach ($userGroups as $userGroup) {
            if ($userGroup->getFeloginRedirectPid()) {
                $redirectPageId = $userGroup->getFeloginRedirectPid();
                break;
            }
        }

        $returnUrl = $GLOBALS["TSFE"]->fe_user->getKey("ses", "returnUrl");
        $loginControllerHelper = GeneralUtility::makeInstance(LoginControllerHelper::class);
        $ownerRepository = GeneralUtility::makeInstance(OwnerRepository::class);
        if ($returnUrl){
            $returnUrlPageId = $loginControllerHelper->getPageIdFromSlug($returnUrl);

            if (
                !$ownerRepository->userIsVerified($user->getUid()) &&
                in_array($returnUrlPageId, explode(',', $this->settings['verifiedAccessProtectedPages']))
            ) {
                $verifyAccountPageSlug = $loginControllerHelper->getPageInfoFromId((int)$this->settings['accountVerifyPage'], 'slug');
                $returnUrl = $verifyAccountPageSlug . '/verify';
            }

            $this->redirectToUri('/login?logintype=login&return_url=' . $returnUrl);
        } else {
            if ($redirectPageId > 0) {
                $this->redirectToPage((int) $redirectPageId);
            }
        }
    }

    /**
     * Generate random hashed string to be used as Facebook user's password.
     *
     */
    private function generatePassword(){
        $length = 5;
        $chars = "ABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789abcdefghijklmnopqrstuvwxyz@#$&*";
        $size = strlen( $chars );
        $string = '';
        for( $i = 0; $i < $length; $i++ ) {
            $string .= $chars[ rand( 0, $size - 1 ) ];
        }
        return $this->encryptPassword($string);
    }
}
