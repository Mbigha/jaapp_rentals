<?php

namespace Jaapp\JaappRentals\ViewHelpers;

use TYPO3Fluid\Fluid\Core\Rendering\RenderingContextInterface;
use TYPO3Fluid\Fluid\Core\ViewHelper\AbstractViewHelper;

class GetFormElementViewHelper extends AbstractViewHelper
{
    public function initializeArguments()
    {
        $this->registerArgument('elements', 'mixed', 'Form elements', true);
        $this->registerArgument('identifier', 'string', 'Identifier of Form element to get', true);
    }

    public static function renderStatic(
        array $arguments,
        \Closure $renderChildrenClosure,
        RenderingContextInterface $renderingContext
    ) {
        $elements = $arguments['elements'];
        $identifier = $arguments['identifier'];
        $returnElement = '';

        foreach ($elements as $element) {
            if ($element->getIdentifier() == $identifier) {
                $returnElement = $element;
                break;
            }
            if ($element->getType() == 'GridRow') {
                foreach ($element->getElements() as $subElement) {
                    if ($subElement->getIdentifier() == $identifier) {
                        return $subElement;
                    }
                }
            }

            $returnElement = $element;
        }
        return $returnElement;
    }
}
