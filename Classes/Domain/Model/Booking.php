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
 * Booking
 */
class Booking extends \TYPO3\CMS\Extbase\DomainObject\AbstractEntity
{

    /**
     * crdate
     *
     * @var int
     */
    protected $crdate = '';

    /**
     * status
     *
     * @var string
     */
    protected $status = '';

    /**
     * startDate
     *
     * @var string
     */
    protected $startDate = '';

    /**
     * startTime
     *
     * @var string
     */
    protected $startTime = '';

    /**
     * endTime
     *
     * @var string
     */
    protected $endTime = '';

    /**
     * endDate
     *
     * @var string
     */
    protected $endDate = '';

    /**
     * location
     *
     * @var string
     */
    protected $location = '';

    /**
     * timestampBookingAccepted
     *
     * @var int
     */
    protected $timestampBookingAccepted = 0;

    /**
     * endTimestamp
     *
     * @var int
     */
    protected $endTimestamp = null;

    /**
     * startTimestamp
     *
     * @var int
     */
    protected $startTimestamp = null;

    /**
     * reviewOpen
     *
     * @var int
     */
    protected $reviewOpen = 0;

    /**
     * reviewReadyForPosting
     *
     * @var int
     */
    protected $reviewReadyForPosting = 0;

    /**
     * guestHasWrittenReview
     *
     * @var int
     */
    protected $guestHasWrittenReview = 0;

    /**
     * ownerHasWrittenReview
     *
     * @var int
     */
    protected $ownerHasWrittenReview = 0;

    /**
     * reviewWindowCloseTimestamp
     *
     * @var int
     */
    protected $reviewWindowCloseTimestamp = 0;

    /**
     * afterTwoDaysReviewReminderSent
     *
     * @var int
     */
    protected $afterTwoDaysReviewReminderSent = 0;

    /**
     * reconfirmationStatus
     *
     * @var string
     */
    protected $reconfirmationStatus = '';

    /**
     * reconfirmationStatusSetTimestamp
     *
     * @var int
     */
    protected $reconfirmationStatusSetTimestamp = 0;

    /**
     * duration
     *
     * @var string
     */
    protected $duration = '';

    /**
     * totalAmount
     *
     * @var string
     */
    protected $totalAmount = '';

    /**
     * guest
     *
     * @var \Jaapp\JaappRentals\Domain\Model\Owner
     */
    protected $guest = null;

    /**
     * owner
     *
     * @var \Jaapp\JaappRentals\Domain\Model\Owner
     */
    protected $owner = null;

    /**
     * listing
     *
     * @var \Jaapp\JaappRentals\Domain\Model\CarListing
     */
    protected $listing = null;

    /**
     * reviews
     *
     * @var \TYPO3\CMS\Extbase\Persistence\ObjectStorage<\Jaapp\JaappRentals\Domain\Model\Review>
     * @TYPO3\CMS\Extbase\Annotation\ORM\Cascade("remove")
     */
    protected $reviews = null;

    /**
     * shortlink
     *
     * @var \Jaapp\JaappRentals\Domain\Model\ShortLink
     */
    protected $shortlink = null;

    /**
     * conversation
     *
     * @var \Jaapp\JaappRentals\Domain\Model\Conversation
     */
    protected $conversation = null;

    /**
     * notAvailableDates
     *
     * @var \TYPO3\CMS\Extbase\Persistence\ObjectStorage<\Jaapp\JaappRentals\Domain\Model\NotAvailableDate>
     * @TYPO3\CMS\Extbase\Annotation\ORM\Cascade("remove")
     */
    protected $notAvailableDates = null;

    /**
     * Returns the status
     *
     * @return string $status
     */
    public function getStatus()
    {
        return $this->status;
    }

    /**
     * Sets the status
     *
     * @param string $status
     * @return void
     */
    public function setStatus($status)
    {
        $this->status = $status;
    }

    /**
     * Returns the startDate
     *
     * @return string $startDate
     */
    public function getStartDate()
    {
        return $this->startDate;
    }

    /**
     * Sets the startDate
     *
     * @param string $startDate
     * @return void
     */
    public function setStartDate($startDate)
    {
        $this->startDate = $startDate;
    }

    /**
     * Returns the startTime
     *
     * @return string $startTime
     */
    public function getStartTime()
    {
        return $this->startTime;
    }

    /**
     * Sets the startTime
     *
     * @param string $startTime
     * @return void
     */
    public function setStartTime($startTime)
    {
        $this->startTime = $startTime;
    }

    /**
     * Returns the endTime
     *
     * @return string $endTime
     */
    public function getEndTime()
    {
        return $this->endTime;
    }

    /**
     * Sets the endTime
     *
     * @param string $endTime
     * @return void
     */
    public function setEndTime($endTime)
    {
        $this->endTime = $endTime;
    }

    /**
     * Returns the endDate
     *
     * @return string $endDate
     */
    public function getEndDate()
    {
        return $this->endDate;
    }

    /**
     * Sets the endDate
     *
     * @param string $endDate
     * @return void
     */
    public function setEndDate($endDate)
    {
        $this->endDate = $endDate;
    }

    /**
     * Returns the location
     *
     * @return string $location
     */
    public function getLocation()
    {
        return $this->location;
    }

    /**
     * Sets the location
     *
     * @param string $location
     * @return void
     */
    public function setLocation($location)
    {
        $this->location = $location;
    }

    /**
     * Returns the crdate
     *
     * @return int crdate
     */
    public function getCrdate()
    {
        return $this->crdate;
    }

    /**
     * set the crdate
     *
     * @param int $crdate
     * @return void
     */
    public function setCrdate($crdate)
    {
        $this->crdate = $crdate;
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
     * Returns the owner
     *
     * @return \Jaapp\JaappRentals\Domain\Model\Owner $owner
     */
    public function getOwner()
    {
        return $this->owner;
    }

    /**
     * Sets the owner
     *
     * @param \Jaapp\JaappRentals\Domain\Model\Owner $owner
     * @return void
     */
    public function setOwner(\Jaapp\JaappRentals\Domain\Model\Owner $owner)
    {
        $this->owner = $owner;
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
     * Returns the timestampBookingAccepted
     *
     * @return int $timestampBookingAccepted
     */
    public function getTimestampBookingAccepted()
    {
        return $this->timestampBookingAccepted;
    }

    /**
     * Sets the timestampBookingAccepted
     *
     * @param int $timestampBookingAccepted
     * @return void
     */
    public function setTimestampBookingAccepted($timestampBookingAccepted)
    {
        $this->timestampBookingAccepted = $timestampBookingAccepted;
    }

    /**
     * Returns the endTimestamp
     *
     * @return int endTimestamp
     */
    public function getEndTimestamp()
    {
        return $this->endTimestamp;
    }

    /**
     * Sets the endTimestamp
     *
     * @param \DateTime $endTimestamp
     * @return void
     */
    public function setEndTimestamp(\DateTime $endTimestamp)
    {
        $this->endTimestamp = $endTimestamp;
    }

    /**
     * Returns the startTimestamp
     *
     * @return int startTimestamp
     */
    public function getStartTimestamp()
    {
        return $this->startTimestamp;
    }

    /**
     * Sets the startTimestamp
     *
     * @param \DateTime $startTimestamp
     * @return void
     */
    public function setStartTimestamp(\DateTime $startTimestamp)
    {
        $this->startTimestamp = $startTimestamp;
    }

    /**
     * Returns the reviewOpen
     *
     * @return int $reviewOpen
     */
    public function getReviewOpen()
    {
        return $this->reviewOpen;
    }

    /**
     * Sets the reviewOpen
     *
     * @param int $reviewOpen
     * @return void
     */
    public function setReviewOpen($reviewOpen)
    {
        $this->reviewOpen = $reviewOpen;
    }

    /**
     * Returns the reviewReadyForPosting
     *
     * @return int $reviewReadyForPosting
     */
    public function getReviewReadyForPosting()
    {
        return $this->reviewReadyForPosting;
    }

    /**
     * Sets the reviewReadyForPosting
     *
     * @param int $reviewReadyForPosting
     * @return void
     */
    public function setReviewReadyForPosting($reviewReadyForPosting)
    {
        $this->reviewReadyForPosting = $reviewReadyForPosting;
    }

    /**
     * Returns the guestHasWrittenReview
     *
     * @return int guestHasWrittenReview
     */
    public function getGuestHasWrittenReview()
    {
        return $this->guestHasWrittenReview;
    }

    /**
     * Sets the guestHasWrittenReview
     *
     * @param int $guestHasWrittenReview
     * @return void
     */
    public function setGuestHasWrittenReview($guestHasWrittenReview)
    {
        $this->guestHasWrittenReview = $guestHasWrittenReview;
    }

    /**
     * Returns the ownerHasWrittenReview
     *
     * @return int ownerHasWrittenReview
     */
    public function getOwnerHasWrittenReview()
    {
        return $this->ownerHasWrittenReview;
    }

    /**
     * Sets the ownerHasWrittenReview
     *
     * @param int $ownerHasWrittenReview
     * @return void
     */
    public function setOwnerHasWrittenReview($ownerHasWrittenReview)
    {
        $this->ownerHasWrittenReview = $ownerHasWrittenReview;
    }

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
        $this->reviews = $this->reviews ?: new \TYPO3\CMS\Extbase\Persistence\ObjectStorage();
        $this->notAvailableDates = $this->notAvailableDates ?: new \TYPO3\CMS\Extbase\Persistence\ObjectStorage();
    }

    /**
     * Adds a Review
     *
     * @param \Jaapp\JaappRentals\Domain\Model\Review $review
     * @return void
     */
    public function addReview(\Jaapp\JaappRentals\Domain\Model\Review $review)
    {
        $this->reviews->attach($review);
    }

    /**
     * Removes a Review
     *
     * @param \Jaapp\JaappRentals\Domain\Model\Review $reviewToRemove The Review to be removed
     * @return void
     */
    public function removeReview(\Jaapp\JaappRentals\Domain\Model\Review $reviewToRemove)
    {
        $this->reviews->detach($reviewToRemove);
    }

    /**
     * Returns the reviews
     *
     * @return \TYPO3\CMS\Extbase\Persistence\ObjectStorage<\Jaapp\JaappRentals\Domain\Model\Review> $reviews
     */
    public function getReviews()
    {
        return $this->reviews;
    }

    /**
     * Sets the reviews
     *
     * @param \TYPO3\CMS\Extbase\Persistence\ObjectStorage<\Jaapp\JaappRentals\Domain\Model\Review> $reviews
     * @return void
     */
    public function setReviews(\TYPO3\CMS\Extbase\Persistence\ObjectStorage $reviews)
    {
        $this->reviews = $reviews;
    }

    /**
     * Returns the reviewWindowCloseTimestamp
     *
     * @return int $reviewWindowCloseTimestamp
     */
    public function getReviewWindowCloseTimestamp()
    {
        return $this->reviewWindowCloseTimestamp;
    }

    /**
     * Sets the reviewWindowCloseTimestamp
     *
     * @param int $reviewWindowCloseTimestamp
     * @return void
     */
    public function setReviewWindowCloseTimestamp($reviewWindowCloseTimestamp)
    {
        $this->reviewWindowCloseTimestamp = $reviewWindowCloseTimestamp;
    }

    /**
     * Returns the shortlink
     *
     * @return \Jaapp\JaappRentals\Domain\Model\ShortLink $shortlink
     */
    public function getShortlink()
    {
        return $this->shortlink;
    }

    /**
     * Sets the shortlink
     *
     * @param \Jaapp\JaappRentals\Domain\Model\ShortLink $shortlink
     * @return void
     */
    public function setShortlink(\Jaapp\JaappRentals\Domain\Model\ShortLink $shortlink)
    {
        $this->shortlink = $shortlink;
    }

    /**
     * Returns the afterTwoDaysReviewReminderSent
     *
     * @return int $afterTwoDaysReviewReminderSent
     */
    public function getAfterTwoDaysReviewReminderSent()
    {
        return $this->afterTwoDaysReviewReminderSent;
    }

    /**
     * Sets the afterTwoDaysReviewReminderSent
     *
     * @param int $afterTwoDaysReviewReminderSent
     * @return void
     */
    public function setAfterTwoDaysReviewReminderSent($afterTwoDaysReviewReminderSent)
    {
        $this->afterTwoDaysReviewReminderSent = $afterTwoDaysReviewReminderSent;
    }

    /**
     * Returns the conversation
     *
     * @return \Jaapp\JaappRentals\Domain\Model\Conversation $conversation
     */
    public function getConversation()
    {
        return $this->conversation;
    }

    /**
     * Sets the conversation
     *
     * @param \Jaapp\JaappRentals\Domain\Model\Conversation $conversation
     * @return void
     */
    public function setConversation(\Jaapp\JaappRentals\Domain\Model\Conversation $conversation)
    {
        $this->conversation = $conversation;
    }

    /**
     * Returns the reconfirmationStatus
     *
     * @return string $reconfirmationStatus
     */
    public function getReconfirmationStatus()
    {
        return $this->reconfirmationStatus;
    }

    /**
     * Sets the reconfirmationStatus
     *
     * @param string $reconfirmationStatus
     * @return void
     */
    public function setReconfirmationStatus($reconfirmationStatus)
    {
        $this->reconfirmationStatus = $reconfirmationStatus;
    }

    /**
     * Returns the reconfirmationStatusSetTimestamp
     *
     * @return int reconfirmationStatusSetTimestamp
     */
    public function getReconfirmationStatusSetTimestamp()
    {
        return $this->reconfirmationStatusSetTimestamp;
    }

    /**
     * Sets the reconfirmationStatusSetTimestamp
     *
     * @param int $reconfirmationStatusSetTimestamp
     * @return void
     */
    public function setReconfirmationStatusSetTimestamp($reconfirmationStatusSetTimestamp)
    {
        $this->reconfirmationStatusSetTimestamp = $reconfirmationStatusSetTimestamp;
    }

    /**
     * Adds a NotAvailableDate
     *
     * @param \Jaapp\JaappRentals\Domain\Model\NotAvailableDate $notAvailableDate
     * @return void
     */
    public function addNotAvailableDate(\Jaapp\JaappRentals\Domain\Model\NotAvailableDate $notAvailableDate)
    {
        $this->notAvailableDates->attach($notAvailableDate);
    }

    /**
     * Removes a NotAvailableDate
     *
     * @param \Jaapp\JaappRentals\Domain\Model\NotAvailableDate $notAvailableDateToRemove The NotAvailableDate to be removed
     * @return void
     */
    public function removeNotAvailableDate(\Jaapp\JaappRentals\Domain\Model\NotAvailableDate $notAvailableDateToRemove)
    {
        $this->notAvailableDates->detach($notAvailableDateToRemove);
    }

    /**
     * Returns the notAvailableDates
     *
     * @return \TYPO3\CMS\Extbase\Persistence\ObjectStorage<\Jaapp\JaappRentals\Domain\Model\NotAvailableDate> $notAvailableDates
     */
    public function getNotAvailableDates()
    {
        return $this->notAvailableDates;
    }

    /**
     * Sets the notAvailableDates
     *
     * @param \TYPO3\CMS\Extbase\Persistence\ObjectStorage<\Jaapp\JaappRentals\Domain\Model\NotAvailableDate> $notAvailableDates
     * @return void
     */
    public function setNotAvailableDates(\TYPO3\CMS\Extbase\Persistence\ObjectStorage $notAvailableDates)
    {
        $this->notAvailableDates = $notAvailableDates;
    }

    /**
     * Returns the duration
     *
     * @return string $duration
     */
    public function getDuration()
    {
        return $this->duration;
    }

    /**
     * Sets the duration
     *
     * @param string $duration
     * @return void
     */
    public function setDuration(string $duration)
    {
        $this->duration = $duration;
    }

    /**
     * Returns the totalAmount
     *
     * @return string $totalAmount
     */
    public function getTotalAmount()
    {
        return $this->totalAmount;
    }

    /**
     * Sets the totalAmount
     *
     * @param string $totalAmount
     * @return void
     */
    public function setTotalAmount(string $totalAmount)
    {
        $this->totalAmount = $totalAmount;
    }
}
