<?php

declare(strict_types=1);

namespace Jaapp\JaappRentals\Tests\Unit\Domain\Model;

use PHPUnit\Framework\MockObject\MockObject;
use TYPO3\TestingFramework\Core\AccessibleObjectInterface;
use TYPO3\TestingFramework\Core\Unit\UnitTestCase;

/**
 * Test case
 */
class ReviewTest extends UnitTestCase
{
    /**
     * @var \Jaapp\JaappRentals\Domain\Model\Review|MockObject|AccessibleObjectInterface
     */
    protected $subject;

    protected function setUp(): void
    {
        parent::setUp();

        $this->subject = $this->getAccessibleMock(
            \Jaapp\JaappRentals\Domain\Model\Review::class,
            ['dummy']
        );
    }

    protected function tearDown(): void
    {
        parent::tearDown();
    }

    /**
     * @test
     */
    public function getRatingReturnsInitialValueForInt(): void
    {
        self::assertSame(
            0,
            $this->subject->getRating()
        );
    }

    /**
     * @test
     */
    public function setRatingForIntSetsRating(): void
    {
        $this->subject->setRating(12);

        self::assertEquals(12, $this->subject->_get('rating'));
    }

    /**
     * @test
     */
    public function getContentReturnsInitialValueForString(): void
    {
        self::assertSame(
            '',
            $this->subject->getContent()
        );
    }

    /**
     * @test
     */
    public function setContentForStringSetsContent(): void
    {
        $this->subject->setContent('Conceived at T3CON10');

        self::assertEquals('Conceived at T3CON10', $this->subject->_get('content'));
    }

    /**
     * @test
     */
    public function getShowReviewReturnsInitialValueForInt(): void
    {
        self::assertSame(
            0,
            $this->subject->getShowReview()
        );
    }

    /**
     * @test
     */
    public function setShowReviewForIntSetsShowReview(): void
    {
        $this->subject->setShowReview(12);

        self::assertEquals(12, $this->subject->_get('showReview'));
    }

    /**
     * @test
     */
    public function getDateSubmittedReturnsInitialValueForDateTime(): void
    {
        self::assertEquals(
            null,
            $this->subject->getDateSubmitted()
        );
    }

    /**
     * @test
     */
    public function setDateSubmittedForDateTimeSetsDateSubmitted(): void
    {
        $dateTimeFixture = new \DateTime();
        $this->subject->setDateSubmitted($dateTimeFixture);

        self::assertEquals($dateTimeFixture, $this->subject->_get('dateSubmitted'));
    }

    /**
     * @test
     */
    public function getReviewWindowCloseTimestampReturnsInitialValueForInt(): void
    {
        self::assertSame(
            0,
            $this->subject->getReviewWindowCloseTimestamp()
        );
    }

    /**
     * @test
     */
    public function setReviewWindowCloseTimestampForIntSetsReviewWindowCloseTimestamp(): void
    {
        $this->subject->setReviewWindowCloseTimestamp(12);

        self::assertEquals(12, $this->subject->_get('reviewWindowCloseTimestamp'));
    }

    /**
     * @test
     */
    public function getReviewerReturnsInitialValueForOwner(): void
    {
        self::assertEquals(
            null,
            $this->subject->getReviewer()
        );
    }

    /**
     * @test
     */
    public function setReviewerForOwnerSetsReviewer(): void
    {
        $reviewerFixture = new \Jaapp\JaappRentals\Domain\Model\Owner();
        $this->subject->setReviewer($reviewerFixture);

        self::assertEquals($reviewerFixture, $this->subject->_get('reviewer'));
    }

    /**
     * @test
     */
    public function getGuestReturnsInitialValueForOwner(): void
    {
        self::assertEquals(
            null,
            $this->subject->getGuest()
        );
    }

    /**
     * @test
     */
    public function setGuestForOwnerSetsGuest(): void
    {
        $guestFixture = new \Jaapp\JaappRentals\Domain\Model\Owner();
        $this->subject->setGuest($guestFixture);

        self::assertEquals($guestFixture, $this->subject->_get('guest'));
    }
}
