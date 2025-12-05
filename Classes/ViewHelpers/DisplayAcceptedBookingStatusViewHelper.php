<?php
namespace Jaapp\JaappRentals\ViewHelpers;

use TYPO3Fluid\Fluid\Core\Rendering\RenderingContextInterface;
use TYPO3Fluid\Fluid\Core\ViewHelper\AbstractViewHelper;

class DisplayAcceptedBookingStatusViewHelper extends AbstractViewHelper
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

        $currentTimestamp = time();
        $bookingStatus = '';
        if ($currentTimestamp > $booking->getStartTimestamp()  && $currentTimestamp < $booking->getEndTimestamp()){
            $bookingStatus = 'on-going';
        }
        if ($currentTimestamp > $booking->getEndTimestamp()){
            $bookingStatus = 'ended';
        }

        return $bookingStatus;
    }
}
