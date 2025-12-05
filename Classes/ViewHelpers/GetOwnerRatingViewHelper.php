<?php
namespace Jaapp\JaappRentals\ViewHelpers;

use TYPO3Fluid\Fluid\Core\Rendering\RenderingContextInterface;
use TYPO3Fluid\Fluid\Core\ViewHelper\AbstractViewHelper;

class GetOwnerRatingViewHelper extends AbstractViewHelper
{
    public function initializeArguments()
    {
        $this->registerArgument('listings', 'mixed', 'Car Listings for the owner', true);
    }

    public static function renderStatic(
        array $arguments,
        \Closure $renderChildrenClosure,
        RenderingContextInterface $renderingContext
    ) {
        $counter = 0;
        $totalRating = 0;
        foreach ($arguments['listings'] as $listing){
            if ($listing->getRatingValue() > 0) {
                $totalRating += $listing->getRatingValue();
                $counter++;
            }
        }

        $returnValue = 0;
        if ($counter != 0) {
            $returnValue = $totalRating/$counter;
        }
        return $returnValue;
    }
}
