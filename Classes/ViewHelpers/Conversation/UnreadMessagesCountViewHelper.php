<?php
namespace Jaapp\JaappRentals\ViewHelpers\Conversation;

use TYPO3\CMS\Core\Context\Context;
use TYPO3\CMS\Core\Utility\GeneralUtility;
use TYPO3Fluid\Fluid\Core\Rendering\RenderingContextInterface;
use TYPO3Fluid\Fluid\Core\ViewHelper\AbstractViewHelper;
use Jaapp\JaappRentals\Domain\Repository\MessageRepository;

class UnreadMessagesCountViewHelper extends AbstractViewHelper
{
    public static function renderStatic(
        array $arguments,
        \Closure $renderChildrenClosure,
        RenderingContextInterface $renderingContext
    )
    {
        $context = GeneralUtility::makeInstance(Context::class);
        $loggedInUserId = $context->getPropertyFromAspect('frontend.user', 'id');
        $messageRepository = GeneralUtility::makeInstance(MessageRepository::class);

        $count = $messageRepository->countUnreadMessages($loggedInUserId);
        return $count;
    }
}
