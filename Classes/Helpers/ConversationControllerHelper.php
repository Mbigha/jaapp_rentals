<?php
namespace Jaapp\JaappRentals\Helpers;

use Jaapp\JaappRentals\Domain\Model\CarListing;
use Jaapp\JaappRentals\Domain\Model\Conversation;
use Jaapp\JaappRentals\Domain\Repository\ConversationRepository;
use Jaapp\JaappRentals\Domain\Repository\MessageRepository;
use Jaapp\JaappRentals\Domain\Repository\OwnerRepository;
use TYPO3\CMS\Core\Context\Context;
use TYPO3\CMS\Core\Utility\GeneralUtility;

class ConversationControllerHelper
{
    private $conversationRepository = null;
    private $loggedInUserId;
    private $messageRepository = null;

    public function __construct(ConversationRepository $conversationRepository, MessageRepository $messageRepository) {
        $this->conversationRepository = $conversationRepository;
        $this->messageRepository = $messageRepository;
        $context = GeneralUtility::makeInstance(Context::class);
        $this->loggedInUserId = $context->getPropertyFromAspect('frontend.user', 'id');
    }

    public function getTimeAgo(int $timestamp) {
        $now = time();
        $datediff = $now - $timestamp;

        $second = ' second';
        $minute = ' minute';
        $hour = ' hour';
        $day = ' day';
        $ago = ' ago';

        if ($datediff < 60) {
            return ($datediff == 1) ? $datediff . $second . $ago : $datediff . $second . 's' . $ago;
        }
        $minutes = round($datediff / 60);
        if ($minutes >= 1 && $minutes < 60) {
            return ($minutes == 1) ? $minutes . $minute . $ago : $minutes . $minute . 's' . $ago;
        }
        $hours = round($datediff / (60 * 60));
        if ($hours >= 1 && $hours < 24) {
            return ($hours == 1) ? $hours . $hour . $ago : $hours . $hour . 's' . $ago;
        }
        $days = round($datediff / (60 * 60 * 24));
        if ($days >= 1 && $days <=5 ) {
            return ($days == 1) ? $days . $day . $ago : $days . $day . 's' . $ago;
        }
        if ($days > 5) {
            return date('d.m.Y', $timestamp);
        }
    }

    // Checks if a conversation exists for a logged in user and a listing
    public function conversationExists(CarListing $listing, string $type = 'isExist')
    {
        $context = GeneralUtility::makeInstance(Context::class);
        $loggedInUserId = $context->getPropertyFromAspect('frontend.user', 'id');
        $ownerRepository = GeneralUtility::makeInstance(OwnerRepository::class);
        $conversationRepository = GeneralUtility::makeInstance(ConversationRepository::class);

        $loggedInUserObject = $ownerRepository->findByUid($loggedInUserId);
        if ($loggedInUserObject) {
            return $conversationRepository->conversationExists($listing, $loggedInUserObject, $type);
        } else {
            return false;
        }
    }

    // Returns the user in a conversation the current user sends a message to.
    public function getToUser(Conversation $conversation, int $loggedInUserId)
    {
        $host = $conversation->getHost();
        $guest = $conversation->getGuest();

        if ($host->getUid() == $loggedInUserId) {
            return $guest;
        }
        if ($guest->getUid() == $loggedInUserId) {
            return $host;
        }
    }


    public function getConversationData(CarListing $listing) {
        $data = [
            'conversation' => '',
            'messageGroups' => ''
        ];

        if ($this->conversationExists($listing)) {
            $conversation = $this->conversationExists($listing, 'getConversation');
            $messages = $this->conversationRepository->getGroupedMessages($conversation);
            if ($conversation->getLastMessage()) {
                if ($this->loggedInUserId == $conversation->getLastMessage()->getReciever()->getUid()) {
                    $this->messageRepository->markUnreadMessagesAsRead($conversation->getUid());
                }
            }
            $data['conversation'] = $conversation;
            $data['messageGroups'] = $messages;
        }

        return $data;
    }

}
