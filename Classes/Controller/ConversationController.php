<?php

declare(strict_types=1);

namespace Jaapp\JaappRentals\Controller;

use Jaapp\JaappRentals\Domain\Model\CarListing;
use Jaapp\JaappRentals\Domain\Model\Conversation;
use Jaapp\JaappRentals\Domain\Model\Message;
use Jaapp\JaappRentals\Domain\Model\Owner;
use Jaapp\JaappRentals\Domain\Repository\CarListingRepository;
use Jaapp\JaappRentals\Domain\Repository\OwnerRepository;
use Jaapp\JaappRentals\Domain\Repository\MessageRepository;
use Jaapp\JaappRentals\Helpers\ConversationControllerHelper;
use TYPO3\CMS\Core\Context\Context;
use TYPO3\CMS\Core\Utility\GeneralUtility;
use TYPO3\CMS\Extbase\Persistence\Generic\PersistenceManager;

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
 * ConversationController
 */
class ConversationController extends \TYPO3\CMS\Extbase\Mvc\Controller\ActionController
{
    protected $carlistingRepository = null;
    protected $ownerRepository = null;
    protected $messageRepository = null;
    protected $context = null;
    protected $currentLoggedInuserObject = null;
    protected $persistenceManager = null;
    protected $conversationControllerHelper = null;

    /**
     * conversationRepository
     *
     * @var \Jaapp\JaappRentals\Domain\Repository\ConversationRepository
     */
    protected $conversationRepository = null;

    /**
     * @param CarListingRepository $carListingRepository
     * @param OwnerRepository $ownerRepository
     * @param MessageRepository $messageRepository
     * @param PersistenceManager $persistenceManager
     * @param ConversationControllerHelper $conversationControllerHelper
     */
    public function __construct(
    CarListingRepository $carListingRepository, 
    OwnerRepository $ownerRepository, 
    MessageRepository $messageRepository, 
    PersistenceManager $persistenceManager, 
    ConversationControllerHelper $conversationControllerHelper
    )
    {
        $this->carlistingRepository = $carListingRepository;
        $this->ownerRepository = $ownerRepository;
        $this->messageRepository = $messageRepository;
        $this->persistenceManager = $persistenceManager;
        $this->conversationControllerHelper = $conversationControllerHelper;
    }

    /**
     * @param \Jaapp\JaappRentals\Domain\Repository\ConversationRepository $conversationRepository
     */
    public function injectConversationRepository(\Jaapp\JaappRentals\Domain\Repository\ConversationRepository $conversationRepository)
    {
        $this->conversationRepository = $conversationRepository;
    }
    public function initializeAction()
    {
        $this->context = GeneralUtility::makeInstance(Context::class);
        $userId = $this->context->getPropertyFromAspect('frontend.user', 'id');
        $this->currentLoggedInuserObject = $this->ownerRepository->findByUid($userId);
    }

    /**
     * action list
     *
     * @return void
     */
    public function listAction()
    {
        $conversations = $this->conversationRepository->findByUser($this->currentLoggedInuserObject);
        $this->view->assign('conversations', $conversations);
    }

    /**
     * action openConversation
     *
     * @param CarListing $listing
     * @return void
     */
    public function openConversationAction(CarListing $listing)
    {
        if ($this->conversationControllerHelper->conversationExists($listing)) {
            $conversation = $this->conversationControllerHelper->conversationExists($listing, 'getConversation');
            $arguments = ['conversation' => $conversation];
            $conversationUri = $this->uriBuilder->reset()->setTargetPageUid((int) $this->settings['messagesPageId'])->uriFor('show', $arguments, 'Conversation');
            $conversationUri .= '#lastMessageId' . $conversation->getLastMessage()->getUid();
            $this->redirectToUri($conversationUri);
        } else {
            $this->view->assign('listing', $listing);
            $this->view->assign('listingFullName', $this->listingFullName($listing));
        }
    }

    /**
     * @param CarListing $listing
     */
    private function listingFullName(CarListing $listing)
    {
        return $listing->getMake() . ' ' . $listing->getModel() . ' ' . $listing->getYear();
    }

    /**
     * action create
     *
     * @param \Jaapp\JaappRentals\Domain\Model\Conversation $newConversation
     * @return void
     */
    public function createAction()
    {
        $messageContent = $_POST['message'];
        $listing = $this->carlistingRepository->findByUid($_POST['listingId']);
        $receiver = $listing->getOwner();

        // Creates the message object
        $message = $this->setMessageObject($this->currentLoggedInuserObject, $receiver, $messageContent);
        $this->messageRepository->add($message);

        // Creates the conversation object
        $newConversation = GeneralUtility::makeInstance(Conversation::class);
        $newConversation->setListing($listing);
        $newConversation->setHost($listing->getOwner());
        $newConversation->setGuest($this->currentLoggedInuserObject);
        $newConversation->setLastMessage($message);
        $newConversation->setHostIsTyping('no');
        $newConversation->setGuestIsTyping('no');
        $newConversation->addMessage($message);
        $this->conversationRepository->add($newConversation);
        $this->persistenceManager->persistAll();
        exit;
    }

    // Builds the message object to be persisted in the database
    /**
     * @param Owner $author
     * @param Owner $receiver
     * @param string $content
     */
    private function setMessageObject(Owner $author, Owner $receiver, string $content)
    {
        $message = GeneralUtility::makeInstance(Message::class);
        $message->setAuthor($author);
        $message->setContent($content);
        $message->setReciever($receiver);
        $message->setUnread(1);
        $message->setCreatedTimestamp(time());
        return $message;
    }

    /**
     * action show
     *
     * @param \Jaapp\JaappRentals\Domain\Model\Conversation $conversation
     * @return void
     */
    public function showAction(\Jaapp\JaappRentals\Domain\Model\Conversation $conversation)
    {
        $messages = $this->conversationRepository->getGroupedMessages($conversation);
        if ($conversation->getLastMessage()) {
            if ($this->currentLoggedInuserObject->getUid() == $conversation->getLastMessage()->getReciever()->getUid()) {
                $this->messageRepository->markUnreadMessagesAsRead($conversation->getUid());
            }
        }
        $this->view->assign('conversation', $conversation);
        $this->view->assign('groupedMessages', $messages);
    }

    /**
     * action createMessage
     *
     * @return void
     */
    public function createMessageAction()
    {
        $conversationId = (int) $_POST['conversationId'];
        if ($conversationId) {
            $conversation = $this->conversationRepository->findByUid($conversationId);
        } else {
            $conversation = $this->createConversation((int) $_POST['listingId']);
        }
        $messageContent = $_POST['message'];
        $receiver = $this->ownerRepository->findByUid($_POST['receiverId']);

        // Creates the message object
        $message = $this->setMessageObject($this->currentLoggedInuserObject, $receiver, $messageContent);
        $this->messageRepository->add($message);
        $conversation->setLastMessage($message);
        $conversation->addMessage($message);
        $this->conversationRepository->update($conversation);
        $messages = $this->conversationRepository->getGroupedMessages($conversation);
        $toUser = $this->conversationControllerHelper->getToUser($conversation, $this->currentLoggedInuserObject->getUid());
        $this->view->assign('messages', $messages);
        $this->view->assign('conversation', $conversation);
        $this->view->assign('toUser', $toUser);
    }

    // Creates conversation
    /**
     * @param $listingId
     */
    private function createConversation($listingId)
    {
        $listing = $this->carlistingRepository->findByUid($listingId);

        // Creates the conversation object
        $newConversation = GeneralUtility::makeInstance(Conversation::class);
        $newConversation->setListing($listing);
        $newConversation->setHost($listing->getOwner());
        $newConversation->setGuest($this->currentLoggedInuserObject);
        $newConversation->setHostIsTyping('no');
        $newConversation->setGuestIsTyping('no');
        $this->conversationRepository->add($newConversation);
        $this->persistenceManager->persistAll();
        return $newConversation;
    }

    /**
     * @param Owner $user
     * @param Message $message
     */
    private function isAuthorOfMessage(Owner $user, Message $message)
    {
        return $message->getAuthor()->getUid() == $user->getUid() ? true : false;
    }

    /**
     * @param int $timestamp1
     * @param int $timestamp2
     */
    private function areOnSameDate(int $timestamp1, int $timestamp2)
    {
        return date('d.m.Y', $timestamp1) == date('d.m.Y', $timestamp2) ? true : false;
    }

    /**
     * action updateConversation
     *
     * @return void
     */
    public function updateConversationAction()
    {
        $conversation = $this->conversationRepository->findByUid((int) $_POST['conversationId']);
        $messages = $this->conversationRepository->getGroupedMessages($conversation);
        $this->view->assign('messages', $messages);
    }

    /**
     * action updateUserOnlineStatus
     *
     * @return void
     */
    public function updateUserOnlineStatusAction()
    {
        $conversation = $this->conversationRepository->findByUid((int) $_POST['conversationId']);
        if ($this->currentUserIsHostInTheConversation($conversation)) {
            $toUser = $conversation->getGuest();
        } else {
            $toUser = $conversation->getHost();
        }
        $numberOfMinutesFromLastActivity = round(time() - $toUser->getIsOnline()) / 60;
        echo $numberOfMinutesFromLastActivity < 5 ? 'online' : 'offline';
        exit;
    }

    /**
     * Checks if the current logged in user is the host in the conversation
     *
     * @param Conversation $conversation
     * @return bool
     */
    private function currentUserIsHostInTheConversation(Conversation $conversation)
    {
        if ($this->currentLoggedInuserObject->getUid() == $conversation->getHost()->getUid()) {
            return true;
        } else {
            return false;
        }
    }

    /**
     * action updateUserTypingStatus
     *
     * @return void
     */
    public function updateUserTypingStatusAction()
    {
        $isTyping = $_POST['isTyping'];
        $conversation = $this->conversationRepository->findByUid((int) $_POST['conversationId']);
        if ($this->currentUserIsHostInTheConversation($conversation)) {
            $this->conversationRepository->updateTypingStatus($conversation->getUid(), $isTyping, 'host');
        } else {
            $this->conversationRepository->updateTypingStatus($conversation->getUid(), $isTyping, 'forGuest');
        }
        exit;
    }

    /**
     * action getUserTypingStatus
     *
     * @return void
     */
    public function getUserTypingStatusAction()
    {
        $toUserId = (int) $_POST['toUserId'];
        $conversation = $this->conversationRepository->findByUid((int) $_POST['conversationId']);
        if ($conversation->getHost()->getUid() == $toUserId) {
            echo $conversation->getHostIsTyping();
        } else {
            echo $conversation->getGuestIsTyping();
        }
        exit;
    }
}
