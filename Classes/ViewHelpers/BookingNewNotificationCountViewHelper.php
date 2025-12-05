<?php
namespace Jaapp\JaappRentals\ViewHelpers;

use Jaapp\JaappRentals\Domain\Repository\OwnerRepository;
use Jaapp\JaappRentals\Helpers\BookingControllerHelper;
use TYPO3\CMS\Core\Utility\GeneralUtility;
use TYPO3Fluid\Fluid\Core\Rendering\RenderingContextInterface;
use TYPO3Fluid\Fluid\Core\ViewHelper\AbstractViewHelper;
use TYPO3\CMS\Core\Context\Context;

class BookingNewNotificationCountViewHelper extends AbstractViewHelper
{

    public static function renderStatic(
        array $arguments,
        \Closure $renderChildrenClosure,
        RenderingContextInterface $renderingContext
    )
    {
        $context = GeneralUtility::makeInstance(Context::class);
        $bookingControllerHelper = GeneralUtility::makeInstance(BookingControllerHelper::class);
        $ownerRepository = GeneralUtility::makeInstance(OwnerRepository::class);
        $loggedInUserId = $context->getPropertyFromAspect('frontend.user', 'id');
        $userObject = $ownerRepository->findByUid($loggedInUserId);
        $pendingNotificationsCount = $bookingControllerHelper->countNewBookingNotifications($userObject, 'owner');
        $acceptedNotificationsCount = $bookingControllerHelper->countNewBookingNotifications($userObject, 'guest');

        return $acceptedNotificationsCount + $pendingNotificationsCount;
    }
}
