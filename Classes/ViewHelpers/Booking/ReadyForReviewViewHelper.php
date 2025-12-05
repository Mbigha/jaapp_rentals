<?php

namespace Jaapp\JaappRentals\ViewHelpers\Booking;

use Jaapp\JaappRentals\Helpers\Utility;
use TYPO3\CMS\Core\Utility\GeneralUtility;
use TYPO3Fluid\Fluid\Core\Rendering\RenderingContextInterface;

class ReadyForReviewViewHelper extends \TYPO3Fluid\Fluid\Core\ViewHelper\AbstractViewHelper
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
        if ($booking->getEndTimestamp() < time()
            && $booking->getStatus() == 'accepted'
            && $booking->getReviewOpen() == 1
            && $booking->getReviewReadyForPosting() == 0
            && $booking->getReviewWindowCloseTimestamp() > time()
        ) {
            return true;
        } else {
            return false;
        }
    }
}
