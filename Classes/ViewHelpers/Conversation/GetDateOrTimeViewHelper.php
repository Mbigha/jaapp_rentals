<?php
namespace Jaapp\JaappRentals\ViewHelpers\Conversation;

use TYPO3Fluid\Fluid\Core\Rendering\RenderingContextInterface;
use TYPO3Fluid\Fluid\Core\ViewHelper\AbstractViewHelper;

class GetDateOrTimeViewHelper extends AbstractViewHelper
{
    public function initializeArguments()
    {
        $this->registerArgument('timestamp', 'int', 'Timestamp', true);
    }

    public static function renderStatic(
        array $arguments,
        \Closure $renderChildrenClosure,
        RenderingContextInterface $renderingContext
    )
    {
        $timestamp = $arguments['timestamp'];
        $format = $arguments['format'];
//        $conversationControllerHelper = GeneralUtility::makeInstance(ConversationControllerHelper::class);
//        return $conversationControllerHelper->getTimeAgo($timestamp);

        return date($format, $timestamp);
    }
}
