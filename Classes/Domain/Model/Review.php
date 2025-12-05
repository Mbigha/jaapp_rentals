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
 * Review
 */
class Review extends \TYPO3\CMS\Extbase\DomainObject\AbstractEntity
{

    /**
     * carListing
     *
     * @var \Jaapp\JaappRentals\Domain\Model\CarListing
     */
    protected $carlisting = null;

    /**
     * rating
     *
     * @var int
     */
    protected $rating = 0;

    /**
     * content
     *
     * @var string
     */
    protected $content = '';

    /**
     * showReview
     *
     * @var int
     */
    protected $showReview = 0;

    /**
     * dateSubmitted
     *
     * @var \DateTime
     */
    protected $dateSubmitted = null;

    /**
     * reviewWindowCloseTimestamp
     *
     * @var int
     */
    protected $reviewWindowCloseTimestamp = 0;

    /**
     * reviewer
     *
     * @var \Jaapp\JaappRentals\Domain\Model\Owner
     */
    protected $reviewer = null;

    /**
     * guest
     *
     * @var \Jaapp\JaappRentals\Domain\Model\Owner
     */
    protected $guest = null;

    /**
     * Returns the rating
     *
     * @return int $rating
     */
    public function getRating()
    {
        return $this->rating;
    }

    /**
     * Sets the rating
     *
     * @param int $rating
     * @return void
     */
    public function setRating($rating)
    {
        $this->rating = $rating;
    }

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
     * Returns the showReview
     *
     * @return int $showReview
     */
    public function getShowReview()
    {
        return $this->showReview;
    }

    /**
     * Sets the showReview
     *
     * @param int $showReview
     * @return void
     */
    public function setShowReview($showReview)
    {
        $this->showReview = $showReview;
    }

    /**
     * Returns the reviewer
     *
     * @return \Jaapp\JaappRentals\Domain\Model\Owner $reviewer
     */
    public function getReviewer()
    {
        return $this->reviewer;
    }

    /**
     * Sets the reviewer
     *
     * @param \Jaapp\JaappRentals\Domain\Model\Owner $reviewer
     * @return void
     */
    public function setReviewer(\Jaapp\JaappRentals\Domain\Model\Owner $reviewer)
    {
        $this->reviewer = $reviewer;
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
     * Returns the carListing
     *
     * @return \Jaapp\JaappRentals\Domain\Model\CarListing $carlisting
     */
    public function getCarlisting()
    {
        return $this->carlisting;
    }

    /**
     * Returns the dateSubmitted
     *
     * @return \DateTime $dateSubmitted
     */
    public function getDateSubmitted()
    {
        return $this->dateSubmitted;
    }

    /**
     * Sets the dateSubmitted
     *
     * @param \DateTime $dateSubmitted
     * @return void
     */
    public function setDateSubmitted(\DateTime $dateSubmitted)
    {
        $this->dateSubmitted = $dateSubmitted;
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
}
