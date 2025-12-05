<?php

declare(strict_types=1);

namespace Jaapp\JaappRentals\Domain\Model;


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
 * Conversation
 */
class Conversation extends \TYPO3\CMS\Extbase\DomainObject\AbstractEntity
{

    /**
     * hostIsTyping
     *
     * @var string
     */
    protected $hostIsTyping = '';

    /**
     * guestIsTyping
     *
     * @var string
     */
    protected $guestIsTyping = '';

    /**
     * listing
     *
     * @var \Jaapp\JaappRentals\Domain\Model\CarListing
     */
    protected $listing = null;

    /**
     * host
     *
     * @var \Jaapp\JaappRentals\Domain\Model\Owner
     */
    protected $host = null;

    /**
     * guest
     *
     * @var \Jaapp\JaappRentals\Domain\Model\Owner
     */
    protected $guest = null;

    /**
     * messages
     *
     * @var \TYPO3\CMS\Extbase\Persistence\ObjectStorage<\Jaapp\JaappRentals\Domain\Model\Message>
     * @TYPO3\CMS\Extbase\Annotation\ORM\Cascade("remove")
     */
    protected $messages = null;

    /**
     * lastMessage
     *
     * @var \Jaapp\JaappRentals\Domain\Model\Message
     */
    protected $lastMessage = null;

    /**
     * __construct
     */
    public function __construct()
    {

        //Do not remove the next line: It would break the functionality
        $this->initializeObject();
    }

    /**
     * Initializes all ObjectStorage properties when model is reconstructed from DB (where __construct is not called)
     * Do not modify this method!
     * It will be rewritten on each save in the extension builder
     * You may modify the constructor of this class instead
     *
     * @return void
     */
    public function initializeObject()
    {
        $this->messages = $this->messages ?: new \TYPO3\CMS\Extbase\Persistence\ObjectStorage();
    }

    /**
     * Returns the listing
     *
     * @return \Jaapp\JaappRentals\Domain\Model\CarListing $listing
     */
    public function getListing()
    {
        return $this->listing;
    }

    /**
     * Sets the listing
     *
     * @param \Jaapp\JaappRentals\Domain\Model\CarListing $listing
     * @return void
     */
    public function setListing(\Jaapp\JaappRentals\Domain\Model\CarListing $listing)
    {
        $this->listing = $listing;
    }

    /**
     * Returns the host
     *
     * @return \Jaapp\JaappRentals\Domain\Model\Owner $host
     */
    public function getHost()
    {
        return $this->host;
    }

    /**
     * Sets the host
     *
     * @param \Jaapp\JaappRentals\Domain\Model\Owner $host
     * @return void
     */
    public function setHost(\Jaapp\JaappRentals\Domain\Model\Owner $host)
    {
        $this->host = $host;
    }

    /**
     * Returns the guest
     *
     * @return \Jaapp\JaappRentals\Domain\Model\Owner $guest
     */
    public function getGuest()
    {
        return $this->guest;
    }

    /**
     * Sets the guest
     *
     * @param \Jaapp\JaappRentals\Domain\Model\Owner $guest
     * @return void
     */
    public function setGuest(\Jaapp\JaappRentals\Domain\Model\Owner $guest)
    {
        $this->guest = $guest;
    }

    /**
     * Adds a Message
     *
     * @param \Jaapp\JaappRentals\Domain\Model\Message $message
     * @return void
     */
    public function addMessage(\Jaapp\JaappRentals\Domain\Model\Message $message)
    {
        $this->messages->attach($message);
    }

    /**
     * Removes a Message
     *
     * @param \Jaapp\JaappRentals\Domain\Model\Message $messageToRemove The Message to be removed
     * @return void
     */
    public function removeMessage(\Jaapp\JaappRentals\Domain\Model\Message $messageToRemove)
    {
        $this->messages->detach($messageToRemove);
    }

    /**
     * Returns the messages
     *
     * @return \TYPO3\CMS\Extbase\Persistence\ObjectStorage<\Jaapp\JaappRentals\Domain\Model\Message> $messages
     */
    public function getMessages()
    {
        return $this->messages;
    }

    /**
     * Sets the messages
     *
     * @param \TYPO3\CMS\Extbase\Persistence\ObjectStorage<\Jaapp\JaappRentals\Domain\Model\Message> $messages
     * @return void
     */
    public function setMessages(\TYPO3\CMS\Extbase\Persistence\ObjectStorage $messages)
    {
        $this->messages = $messages;
    }

    /**
     * Returns the lastMessage
     *
     * @return \Jaapp\JaappRentals\Domain\Model\Message $lastMessage
     */
    public function getLastMessage()
    {
        return $this->lastMessage;
    }

    /**
     * Sets the lastMessage
     *
     * @param \Jaapp\JaappRentals\Domain\Model\Message $lastMessage
     * @return void
     */
    public function setLastMessage(\Jaapp\JaappRentals\Domain\Model\Message $lastMessage)
    {
        $this->lastMessage = $lastMessage;
    }

    /**
     * Returns the guestIsTyping
     *
     * @return string $guestIsTyping
     */
    public function getGuestIsTyping()
    {
        return $this->guestIsTyping;
    }

    /**
     * Sets the guestIsTyping
     *
     * @param string $guestIsTyping
     * @return void
     */
    public function setGuestIsTyping($guestIsTyping)
    {
        $this->guestIsTyping = $guestIsTyping;
    }

    /**
     * Returns the hostIsTyping
     *
     * @return string hostIsTyping
     */
    public function getHostIsTyping()
    {
        return $this->hostIsTyping;
    }

    /**
     * Sets the hostIsTyping
     *
     * @param string $hostIsTyping
     * @return void
     */
    public function setHostIsTyping($hostIsTyping)
    {
        $this->hostIsTyping = $hostIsTyping;
    }
}
