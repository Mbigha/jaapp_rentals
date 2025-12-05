<?php
namespace Jaapp\JaappRentals\ViewHelpers;

use TYPO3Fluid\Fluid\Core\Rendering\RenderingContextInterface;
use TYPO3Fluid\Fluid\Core\ViewHelper\AbstractViewHelper;

class GetFirstItemViewHelper extends AbstractViewHelper
{
    public function initializeArguments()
    {
        $this->registerArgument('items', 'mixed', 'Get only the first item from a collection of items', true);
    }

    public static function renderStatic(
        array $arguments,
        \Closure $renderChildrenClosure,
        RenderingContextInterface $renderingContext
    ) {
        $counter = 0;
        foreach ($arguments['items'] as $itemKey => $itemValue){
            if ($counter == 0){
                return $itemValue;
            }
        }
    }
}
