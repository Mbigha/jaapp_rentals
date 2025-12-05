<?php
namespace Jaapp\JaappRentals\ViewHelpers;

use TYPO3Fluid\Fluid\Core\Rendering\RenderingContextInterface;
use TYPO3Fluid\Fluid\Core\ViewHelper\AbstractViewHelper;

class FetchLocationNameFullAdressNameViewHelper extends AbstractViewHelper
{
    public function initializeArguments()
    {
        $this->registerArgument('address', 'string', 'Full address name', true);
    }

    public static function renderStatic(
        array $arguments,
        \Closure $renderChildrenClosure,
        RenderingContextInterface $renderingContext
    )
    {
        $fullAddress = $arguments['address'];
        if ( strpos($fullAddress, ',') !== false ) {
            $stringArray = explode(',', $fullAddress);
            return $stringArray[0] .', ' . $stringArray[1];
        } else {
            return $fullAddress;
        }
    }
}
