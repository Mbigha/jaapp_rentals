<?php

declare(strict_types=1);

namespace Jaapp\JaappRentals\Domain\Repository;

use Jaapp\JaappRentals\Domain\Model\CarListing;
use Jaapp\JaappRentals\Domain\Model\Conversation;
use Jaapp\JaappRentals\Domain\Model\Owner;
use TYPO3\CMS\Core\Database\ConnectionPool;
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
 * The repository for Conversations
 */
class ConversationRepository extends \TYPO3\CMS\Extbase\Persistence\Repository
{
    private $tableName = 'tx_jaapprentals_domain_model_conversation';

    /**
     * Checks if a conversation already exists for a logged in user and the owner of a listing.
     *
     * @param CarListing $listing
     * @param Owner $loggedInUser
     * @param string $type
     */
    public function conversationExists(CarListing $listing, Owner $loggedInUser, string $type = 'isExist')
    {
        $query = $this->createQuery();
        $constraints = [
        $query->equals('listing', $listing), 
        $query->equals('host', $listing->getOwner()), 
        $query->equals('guest', $loggedInUser)
        ];
        $query->matching($query->logicalAnd($constraints));
        if ($type == 'isExist') {
            $count = $query->count();
            return (bool) $count;
        }
        if ($type == 'getConversation') {
            return $query->execute()->getFirst();
        }
    }

    /**
     * Gets all conversations where the current loggedin user is either the guest or owner
     *
     * @param Owner $loggedInUser
     */
    public function findByUser(Owner $loggedInUser)
    {
        $query = $this->createQuery();
        $constraints = [
        $query->logicalOr(
        [
        $query->equals('host', $loggedInUser), 
        $query->equals('guest', $loggedInUser)
        ]
        ), 
        $query->logicalNot($query->equals('lastMessage', ''))
        ];
        $query->setOrderings(['lastMessage.createdTimestamp' => \TYPO3\CMS\Extbase\Persistence\QueryInterface::ORDER_DESCENDING]);
        return $query->matching($query->logicalAnd($constraints))->execute();
    }

    /**
     * Groups all messages of a conversation by date.
     *
     * @param Conversation $conversation
     */
    public function getGroupedMessages(Conversation $conversation)
    {
        $messages = $conversation->getMessages();
        $groupedMessages = [];
        foreach ($messages as $message) {
            $key = date('d-m-Y', $message->getCreatedTimestamp());
            if (!isset($groupedMessages[$key]['date'])) {
                $groupedMessages[$key]['date'] = $this->getDate($message->getCreatedTimestamp());
            }
            $groupedMessages[$key]['messages'][] = $message;
        }
        return $groupedMessages;
    }

    /**
     * @param int $timestamp
     */
    private function getDate(int $timestamp)
    {
        $date = date('j F Y', $timestamp);
        $todayDate = date('j F Y');
        $yesterdayDate = date('j F Y', strtotime("-1 days"));
        $dateToBeReturned = '';
        if ($todayDate == $date) {
            $dateToBeReturned = 'Today';
        } elseif ($date == $yesterdayDate) {
            $dateToBeReturned = 'Yesterday';
        } else {
            $dateToBeReturned = $date;
        }
        return $dateToBeReturned;
    }

    /**
     * Updates a user's isTyping value for a conversation
     *
     * @param int $conversationId
     * @param string $isTyping
     * @param string $forWho
     */
    public function updateTypingStatus(int $conversationId, string $isTyping, string $forWho)
    {
        $fieldToBeUpdated = $forWho == 'host' ? 'host_is_typing' : 'guest_is_typing';
        GeneralUtility::makeInstance(ConnectionPool::class)->getConnectionForTable($this->tableName)->update(
        $this->tableName, 
        [$fieldToBeUpdated => $isTyping], 
        ['uid' => $conversationId]
        );
    }
}
