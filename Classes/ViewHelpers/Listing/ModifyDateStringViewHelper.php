<?php
namespace Jaapp\JaappRentals\ViewHelpers\Listing;

use TYPO3Fluid\Fluid\Core\Rendering\RenderingContextInterface;
use TYPO3Fluid\Fluid\Core\ViewHelper\AbstractViewHelper;

class ModifyDateStringViewHelper extends AbstractViewHelper
{
    public function initializeArguments()
    {
        $this->registerArgument('date', 'string', 'Date string to be restructured', true);
    }

    public static function renderStatic(
        array $arguments,
        \Closure $renderChildrenClosure,
        RenderingContextInterface $renderingContext
    )
    {
        $date = $arguments['date'];
        $stringArray = explode('/', $date);
        return $stringArray[1] . '/' . $stringArray[0] . '/' . $stringArray[2];
    }
}
