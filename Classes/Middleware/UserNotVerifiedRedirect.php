<?php

namespace Jaapp\JaappRentals\Middleware;

use Jaapp\JaappRentals\Domain\Repository\OwnerRepository;
use Jaapp\JaappRentals\Helpers\SmsSender;
use Psr\Http\Message\ResponseInterface;
use Psr\Http\Message\ServerRequestInterface;
use Psr\Http\Server\RequestHandlerInterface;
use TYPO3\CMS\Core\Context\Context;
use TYPO3\CMS\Core\Database\Connection;
use TYPO3\CMS\Core\Database\ConnectionPool;
use TYPO3\CMS\Core\Http\RedirectResponse;
use TYPO3\CMS\Core\Utility\GeneralUtility;
use TYPO3\CMS\Extbase\Configuration\ConfigurationManager;
use TYPO3\CMS\Extbase\Configuration\ConfigurationManagerInterface;
use TYPO3\CMS\Extbase\Mvc\Web\Routing\UriBuilder;

class UserNotVerifiedRedirect implements \Psr\Http\Server\MiddlewareInterface
{

    /**
     * @inheritDoc
     */
    public function process(ServerRequestInterface $request, RequestHandlerInterface $handler): ResponseInterface
    {
        $configurationManager = GeneralUtility::makeInstance(ConfigurationManager::class);
        $typoscriptSettings = $configurationManager->getConfiguration(ConfigurationManagerInterface::CONFIGURATION_TYPE_FULL_TYPOSCRIPT);
        $extensionSettings = $typoscriptSettings['plugin.']['tx_jaapprentals.']['settings.'];

        $listCarFormSlug = $extensionSettings['listCarFormPageSlug'];
        $confirmBookingPageSlug = $extensionSettings['confirmBookingPageSlug'];
        $ownerRepository = GeneralUtility::makeInstance(OwnerRepository::class);
        $userAspect = GeneralUtility::makeInstance(Context::class)->getAspect('frontend.user');
        $userid = $userAspect->get('id');

        if ($userAspect->isLoggedIn()) {
            $requestTarget = $request->getRequestTarget();
            $normalizedParams = $request->getAttribute('normalizedParams');
            $requestHost = $normalizedParams->getRequestHost();
            $carDetailPageSlug = $extensionSettings['carDetailPageSlug'];
            if (
                ($requestTarget == $listCarFormSlug || $requestTarget == $confirmBookingPageSlug) &&
                !$ownerRepository->userIsVerified($userid)
            ) {
                $returnUrl = $listCarFormSlug;
                if ($requestTarget == $confirmBookingPageSlug) {
                    session_start();
                    $returnUrl = $carDetailPageSlug . '/listing/' . $_SESSION['listingId'];
                }
                SmsSender::updateRedirectUrlAfterVerifyShortlink($userid, $requestHost.$returnUrl, $returnUrl);

                $accountVerifyPageUrl = $extensionSettings['verifyAccountPageSlug'] . '/verify';
                return new RedirectResponse($accountVerifyPageUrl);
            }

            if ($requestTarget == $confirmBookingPageSlug && $ownerRepository->userIsVerified($userid)) {
                session_start();
                $returnUrl = $carDetailPageSlug . '/listing/' . $_SESSION['listingId'];
                return new RedirectResponse($returnUrl);
            }
        }

        return $handler->handle($request);
    }
}
