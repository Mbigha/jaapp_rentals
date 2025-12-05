<?php

namespace Jaapp\JaappRentals\ViewHelpers;

use TYPO3Fluid\Fluid\Core\Rendering\RenderingContextInterface;

class InArrayViewHelper extends \TYPO3Fluid\Fluid\Core\ViewHelper\AbstractViewHelper
{
    public function initializeArguments()
    {
        $this->registerArgument('needle', 'mixed', 'Item to check in array', true);
        $this->registerArgument('haystack', 'array', 'Array to search in', true);
    }

    public static function renderStatic(
        array $arguments,
        \Closure $renderChildrenClosure,
        RenderingContextInterface $renderingContext
    )
    {
        $needle = $arguments['needle'];
        $haystack = $arguments['haystack'];
        return in_array($needle, $haystack);
    }
}
