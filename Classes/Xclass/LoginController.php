<?php

namespace Jaapp\JaappRentals\Xclass;

use Jaapp\JaappRentals\Domain\Repository\OwnerRepository;
use Jaapp\JaappRentals\Helpers\SmsSender;
use TYPO3\CMS\Core\Database\ConnectionPool;
use TYPO3\CMS\Core\Utility\GeneralUtility;

class LoginController extends \TYPO3\CMS\FrontendLogin\Controller\LoginController
{
    private $ownerRepository;

    /**
     * @param OwnerRepository $ownerRepository
     */
    public function injectOwnerRepository(OwnerRepository $ownerRepository)
    {
        $this->ownerRepository = $ownerRepository;
    }

    /**
     * Handle forwards to overview and logout actions from login action
     */
    protected function handleLoginForwards(): void
    {
        if ($this->userAspect->isLoggedIn() && $this->redirectUrl == '') {
            $this->redirectToUri('/');
        }

        // Redirect user to 'Account Verification' page if user account not verified
        $returnUrl = $GLOBALS["TSFE"]->fe_user->getKey("ses","returnUrl");
        if ($this->userAspect->isLoggedIn() && $returnUrl != '')
        {
            $userid = $this->userAspect->get('id');
            $returnUrlPageId = $this->getPageIdFromSlug($returnUrl);
            $ownerRepository = GeneralUtility::makeInstance(OwnerRepository::class);

            if (
                !$ownerRepository->userIsVerified($userid) &&
                in_array($returnUrlPageId, explode(',', $this->settings['verifiedAccessProtectedPages']))
            ) {
                $baseUri = rtrim($this->request->getBaseUri(), '/');
                if ($returnUrl == $this->settings['confirmBookingPageSlug']) {
                    $carDetailPageSlug = $this->settings['carDetailPageSlug'];
                    session_start();
                    $returnUrl = $carDetailPageSlug . '/' . $_SESSION['listingSlug'];
                }
                SmsSender::updateRedirectUrlAfterVerifyShortlink($userid, $baseUri.$returnUrl, $returnUrl);

                $uri = $this->uriBuilder
                    ->setTargetPageUid($this->settings['accountVerifyPage'])
                    ->build();
                $uri = $uri . '/verify/';
                $this->redirectToUri($uri);
            }
        }

        parent::handleLoginForwards();
    }

    private function getPageIdFromSlug(string $returnUrl) {
        $pagesTable = 'pages';
        $resultRow = GeneralUtility::makeInstance(ConnectionPool::class)
            ->getConnectionForTable($pagesTable)
            ->select(
                ['uid'],
                $pagesTable,
                ['slug' => $returnUrl]
            )
            ->fetch();

        return $resultRow['uid'];
    }

    /**
     * Show login form
     */
    public function loginAction(): void
    {
        $returnUrl = $this->redirectHandler->getLoginFormRedirectUrl($this->configuration, $this->isRedirectDisabled());
        if ($returnUrl){
            $GLOBALS["TSFE"]->fe_user->setKey('ses', 'returnUrl', $returnUrl);
            $GLOBALS['TSFE']->fe_user->storeSessionData();
        }
        parent::loginAction();
    }
}
