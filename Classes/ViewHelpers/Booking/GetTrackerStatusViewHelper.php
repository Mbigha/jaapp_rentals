<?php

namespace Jaapp\JaappRentals\ViewHelpers\Booking;

use Jaapp\JaappRentals\Helpers\Utility;
use TYPO3\CMS\Core\Utility\GeneralUtility;
use TYPO3Fluid\Fluid\Core\Rendering\RenderingContextInterface;

class GetTrackerStatusViewHelper extends \TYPO3Fluid\Fluid\Core\ViewHelper\AbstractViewHelper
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
        $tracker = '';
        if ($booking->getStartTimestamp() > time()) {
            $tracker = 'upcoming';
        }
        if ($booking->getStartTimestamp() < time() && $booking->getEndTimestamp() > time()) {
            $tracker = 'inProgress';
        }
        if ($booking->getEndTimestamp() < time()) {
            $tracker = 'ended';
        }

        return $tracker;
    }
}
