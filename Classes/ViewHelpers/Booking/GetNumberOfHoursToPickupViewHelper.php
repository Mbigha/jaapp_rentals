<?php

namespace Jaapp\JaappRentals\ViewHelpers\Booking;

use Jaapp\JaappRentals\Controller\BookingController;
use Jaapp\JaappRentals\Helpers\BookingControllerHelper;
use TYPO3\CMS\Core\Utility\GeneralUtility;
use TYPO3Fluid\Fluid\Core\Rendering\RenderingContextInterface;

class GetNumberOfHoursToPickupViewHelper extends \TYPO3Fluid\Fluid\Core\ViewHelper\AbstractViewHelper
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
        $helper = GeneralUtility::makeInstance(BookingControllerHelper::class);

        return $helper->numberOfHoursToPickup($booking);
    }
}
