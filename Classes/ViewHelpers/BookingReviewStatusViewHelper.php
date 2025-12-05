<?php
namespace Jaapp\JaappRentals\ViewHelpers;

use TYPO3Fluid\Fluid\Core\Rendering\RenderingContextInterface;
use TYPO3Fluid\Fluid\Core\ViewHelper\AbstractViewHelper;

class BookingReviewStatusViewHelper extends AbstractViewHelper
{
    public function initializeArguments()
    {
        $this->registerArgument('booking', 'mixed', 'The Booking object', true);
    }

    public static function renderStatic(
        array $arguments,
        \Closure $renderChildrenClosure,
        RenderingContextInterface $renderingContext
    )
    {
        $booking = $arguments['booking'];
        $reviewStatus = '';
        $guestHasWrittenReview = $booking->getGuestHasWrittenReview();
        $ownerHasWrittenReview = $booking->getOwnerHasWrittenReview();

        if ($guestHasWrittenReview == 1 && $ownerHasWrittenReview == 0) {
            $reviewStatus = 'waitingOwner';
        }
        if ($guestHasWrittenReview == 0 && $ownerHasWrittenReview == 1) {
            $reviewStatus = 'waitingGuest';
        }
        if ($guestHasWrittenReview == 0 && $ownerHasWrittenReview == 0) {
            $reviewStatus = 'notReviewed';
        }

        return $reviewStatus;
    }
}
