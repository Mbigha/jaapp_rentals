<?php


namespace Jaapp\JaappRentals\Xclass;

use TYPO3\CMS\Core\Utility\GeneralUtility;
use Jaapp\JaappRentals\Domain\Repository\RegisteredUserRepository;
use Jaapp\JaappRentals\Helpers\SmsSender;

class RecoveryService extends \TYPO3\CMS\FrontendLogin\Service\RecoveryService
{
    public function sendRecoveryVerificationCode(string $phoneNumber, $message): void
    {
        $otp = rand(1000, 9999);
        $hash = $this->recoveryConfiguration->getForgotHash();
        $message = $message . $otp;

        $GLOBALS['TSFE']->fe_user->setKey("ses", "session_otp", $otp);
        $GLOBALS['TSFE']->fe_user->setKey("ses", "hash", $hash);
        $GLOBALS['TSFE']->fe_user->storeSessionData();

        RegisteredUserRepository::updateForgotHashForUserByPhoneNumber($phoneNumber, GeneralUtility::hmac($hash));
        SmsSender::sendSMS($phoneNumber, $message);
    }
}
