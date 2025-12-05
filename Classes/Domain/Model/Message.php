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
 * Message
 */
class Message extends \TYPO3\CMS\Extbase\DomainObject\AbstractEntity
{

    /**
     * content
     *
     * @var string
     */
    protected $content = '';

    /**
     * createdTimestamp
     *
     * @var int
     */
    protected $createdTimestamp = 0;

    /**
     * unread
     *
     * @var int
     */
    protected $unread = 0;

    /**
     * author
     *
     * @var \Jaapp\JaappRentals\Domain\Model\Owner
     */
    protected $author = null;

    /**
     * reciever
     *
     * @var \Jaapp\JaappRentals\Domain\Model\Owner
     */
    protected $reciever = null;

    /**
     * Returns the content
     *
     * @return string $content
     */
    public function getContent()
    {
        return $this->content;
    }

    /**
     * Sets the content
     *
     * @param string $content
     * @return void
     */
    public function setContent($content)
    {
        $this->content = $content;
    }

    /**
     * Returns the author
     *
     * @return \Jaapp\JaappRentals\Domain\Model\Owner $author
     */
    public function getAuthor()
    {
        return $this->author;
    }

    /**
     * Sets the author
     *
     * @param \Jaapp\JaappRentals\Domain\Model\Owner $author
     * @return void
     */
    public function setAuthor(\Jaapp\JaappRentals\Domain\Model\Owner $author)
    {
        $this->author = $author;
    }

    /**
     * Returns the createdTimestamp
     *
     * @return int $createdTimestamp
     */
    public function getCreatedTimestamp()
    {
        return $this->createdTimestamp;
    }

    /**
     * Sets the createdTimestamp
     *
     * @param int $createdTimestamp
     * @return void
     */
    public function setCreatedTimestamp($createdTimestamp)
    {
        $this->createdTimestamp = $createdTimestamp;
    }

    /**
     * Returns the unread
     *
     * @return int $unread
     */
    public function getUnread()
    {
        return $this->unread;
    }

    /**
     * Sets the unread
     *
     * @param int $unread
     * @return void
     */
    public function setUnread($unread)
    {
        $this->unread = $unread;
    }

    /**
     * Returns the reciever
     *
     * @return \Jaapp\JaappRentals\Domain\Model\Owner $reciever
     */
    public function getReciever()
    {
        return $this->reciever;
    }

    /**
     * Sets the reciever
     *
     * @param \Jaapp\JaappRentals\Domain\Model\Owner $reciever
     * @return void
     */
    public function setReciever(\Jaapp\JaappRentals\Domain\Model\Owner $reciever)
    {
        $this->reciever = $reciever;
    }
}
