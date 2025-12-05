<?php

namespace Jaapp\JaappRentals\ViewHelpers\Listing;

use TYPO3Fluid\Fluid\Core\Rendering\RenderingContextInterface;
use TYPO3Fluid\Fluid\Core\ViewHelper\AbstractViewHelper;

class NumberFormatViewHelper extends AbstractViewHelper
{
    public function initializeArguments()
    {
        $this->registerArgument('number', 'string', 'Number to be formated', true);
        $this->registerArgument('decimals', 'int', 'Number of decimal points', false, 1);
    }

    public static function renderStatic(
        array $arguments,
        \Closure $renderChildrenClosure,
        RenderingContextInterface $renderingContext
    )
    {
        $number = $arguments['number'];
        $decimals = $arguments['decimals'];
        return number_format($number, $decimals);
    }
}
