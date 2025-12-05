<?php
namespace Jaapp\JaappRentals\ViewHelpers\Booking;

use TYPO3Fluid\Fluid\Core\Rendering\RenderingContextInterface;
use TYPO3Fluid\Fluid\Core\ViewHelper\AbstractViewHelper;

class BookingIsToBeReconfirmedViewHelper extends AbstractViewHelper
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
        return ($booking->getReconfirmationStatus() == 'toBeReconfirmed');
    }
}
