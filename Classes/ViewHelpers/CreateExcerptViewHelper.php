<?php
namespace Jaapp\JaappRentals\ViewHelpers;

use TYPO3Fluid\Fluid\Core\Rendering\RenderingContextInterface;
use TYPO3Fluid\Fluid\Core\ViewHelper\AbstractViewHelper;

class CreateExcerptViewHelper extends AbstractViewHelper
{
    public function initializeArguments()
    {
        $this->registerArgument('text', 'string', 'The string to create the excerpt from', true);
    }

    public static function renderStatic(
        array $arguments,
        \Closure $renderChildrenClosure,
        RenderingContextInterface $renderingContext
    )
    {
        $text = $arguments['text'];
        $text = str_replace(array("\r", "\n"), '', $text);
        if (strlen($text) < 40) {
            return $text;
        } else {
            $new = wordwrap($text, 40);
            $new = explode("\n", $new);

            return $new[0] . '...';
        }
    }
}
