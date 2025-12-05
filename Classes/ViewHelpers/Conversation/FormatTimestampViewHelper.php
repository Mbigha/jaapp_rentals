<?php
namespace Jaapp\JaappRentals\ViewHelpers\Conversation;

use TYPO3Fluid\Fluid\Core\Rendering\RenderingContextInterface;
use TYPO3Fluid\Fluid\Core\ViewHelper\AbstractViewHelper;

class FormatTimestampViewHelper extends AbstractViewHelper
{
    public function initializeArguments()
    {
        $this->registerArgument('timestamp', 'int', 'Timestamp', true);
        $this->registerArgument('format', 'string', 'Format to convert timestamp to', false);
    }

    public static function renderStatic(
        array $arguments,
        \Closure $renderChildrenClosure,
        RenderingContextInterface $renderingContext
    )
    {
        $timestamp = $arguments['timestamp'];
        $format = $arguments['format'];
        if ($format == 'timeOrDate') {
            $dateFormat = 'd/m/Y';
            $date = date($dateFormat, $timestamp);
            $todayDate = date($dateFormat);
            $yesterdayDate = date($dateFormat, strtotime("-1 days"));

            $dateToBeReturned = '';
            if ($todayDate == $date) {
                $dateToBeReturned = date('H:s', $timestamp);
            } elseif ($date == $yesterdayDate) {
                $dateToBeReturned = 'Yesterday';
            } else {
                $dateToBeReturned = $date;
            }
            return $dateToBeReturned;
        } else {
            return date($format, $timestamp);
        }
    }
}
