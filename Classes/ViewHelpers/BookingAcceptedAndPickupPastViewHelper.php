<?php
namespace Jaapp\JaappRentals\ViewHelpers;

use TYPO3Fluid\Fluid\Core\Rendering\RenderingContextInterface;
use TYPO3Fluid\Fluid\Core\ViewHelper\AbstractViewHelper;

class BookingAcceptedAndPickupPastViewHelper extends AbstractViewHelper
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

        if ((time() > $booking->getStartTimestamp()) && ($booking->getStatus() == 'accepted')){
            return true;
        } else {
            return false;
        }
    }
}
