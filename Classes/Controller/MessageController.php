<?php

declare(strict_types=1);

namespace Jaapp\JaappRentals\Controller;

use TYPO3\CMS\Core\Context\Context;
use TYPO3\CMS\Core\Utility\GeneralUtility;

/***
 *
 * This file is part of the "Jaapp Rentals" Extension for TYPO3 CMS.
 *
 * For the full copyright and license information, please read the
 * LICENSE.txt file that was distributed with this source code.
 *
 *  (c) 2021
 *
 ***/

/**
 * MessageController
 */
class MessageController extends \TYPO3\CMS\Extbase\Mvc\Controller\ActionController
{

    /**
     * messageRepository
     *
     * @var \Jaapp\JaappRentals\Domain\Repository\MessageRepository
     */
    protected $messageRepository = null;

    /**
     * @param \Jaapp\JaappRentals\Domain\Repository\MessageRepository $messageRepository
     */
    public function injectMessageRepository(\Jaapp\JaappRentals\Domain\Repository\MessageRepository $messageRepository)
    {
        $this->messageRepository = $messageRepository;
    }

    /**
     * action updateUnreadMessagesCount
     *
     * @return void
     */
    public function updateUnreadMessagesCountAction()
    {
        $context = GeneralUtility::makeInstance(Context::class);
        $loggedInUserId = $context->getPropertyFromAspect('frontend.user', 'id');
        echo $this->messageRepository->countUnreadMessages($loggedInUserId);
        die;
    }
}
