<?php

declare(strict_types=1);

namespace Jaapp\JaappRentals\Tests\Unit\Domain\Model;

use PHPUnit\Framework\MockObject\MockObject;
use TYPO3\TestingFramework\Core\AccessibleObjectInterface;
use TYPO3\TestingFramework\Core\Unit\UnitTestCase;

/**
 * Test case
 */
class BookingTest extends UnitTestCase
{
    /**
     * @var \Jaapp\JaappRentals\Domain\Model\Booking|MockObject|AccessibleObjectInterface
     */
    protected $subject;

    protected function setUp(): void
    {
        parent::setUp();

        $this->subject = $this->getAccessibleMock(
            \Jaapp\JaappRentals\Domain\Model\Booking::class,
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
    public function getStatusReturnsInitialValueForString(): void
    {
        self::assertSame(
            '',
            $this->subject->getStatus()
        );
    }

    /**
     * @test
     */
    public function setStatusForStringSetsStatus(): void
    {
        $this->subject->setStatus('Conceived at T3CON10');

        self::assertEquals('Conceived at T3CON10', $this->subject->_get('status'));
    }

    /**
     * @test
     */
    public function getStartDateReturnsInitialValueForString(): void
    {
        self::assertSame(
            '',
            $this->subject->getStartDate()
        );
    }

    /**
     * @test
     */
    public function setStartDateForStringSetsStartDate(): void
    {
        $this->subject->setStartDate('Conceived at T3CON10');

        self::assertEquals('Conceived at T3CON10', $this->subject->_get('startDate'));
    }

    /**
     * @test
     */
    public function getStartTimeReturnsInitialValueForString(): void
    {
        self::assertSame(
            '',
            $this->subject->getStartTime()
        );
    }

    /**
     * @test
     */
    public function setStartTimeForStringSetsStartTime(): void
    {
        $this->subject->setStartTime('Conceived at T3CON10');

        self::assertEquals('Conceived at T3CON10', $this->subject->_get('startTime'));
    }

    /**
     * @test
     */
    public function getEndTimeReturnsInitialValueForString(): void
    {
        self::assertSame(
            '',
            $this->subject->getEndTime()
        );
    }

    /**
     * @test
     */
    public function setEndTimeForStringSetsEndTime(): void
    {
        $this->subject->setEndTime('Conceived at T3CON10');

        self::assertEquals('Conceived at T3CON10', $this->subject->_get('endTime'));
    }

    /**
     * @test
     */
    public function getEndDateReturnsInitialValueForString(): void
    {
        self::assertSame(
            '',
            $this->subject->getEndDate()
        );
    }

    /**
     * @test
     */
    public function setEndDateForStringSetsEndDate(): void
    {
        $this->subject->setEndDate('Conceived at T3CON10');

        self::assertEquals('Conceived at T3CON10', $this->subject->_get('endDate'));
    }

    /**
     * @test
     */
    public function getLocationReturnsInitialValueForString(): void
    {
        self::assertSame(
            '',
            $this->subject->getLocation()
        );
    }

    /**
     * @test
     */
    public function setLocationForStringSetsLocation(): void
    {
        $this->subject->setLocation('Conceived at T3CON10');

        self::assertEquals('Conceived at T3CON10', $this->subject->_get('location'));
    }

    /**
     * @test
     */
    public function getTimestampBookingAcceptedReturnsInitialValueForInt(): void
    {
        self::assertSame(
            0,
            $this->subject->getTimestampBookingAccepted()
        );
    }

    /**
     * @test
     */
    public function setTimestampBookingAcceptedForIntSetsTimestampBookingAccepted(): void
    {
        $this->subject->setTimestampBookingAccepted(12);

        self::assertEquals(12, $this->subject->_get('timestampBookingAccepted'));
    }

    /**
     * @test
     */
    public function getEndTimestampReturnsInitialValueForInt(): void
    {
        self::assertSame(
            0,
            $this->subject->getEndTimestamp()
        );
    }

    /**
     * @test
     */
    public function setEndTimestampForIntSetsEndTimestamp(): void
    {
        $this->subject->setEndTimestamp(12);

        self::assertEquals(12, $this->subject->_get('endTimestamp'));
    }

    /**
     * @test
     */
    public function getStartTimestampReturnsInitialValueForInt(): void
    {
        self::assertSame(
            0,
            $this->subject->getStartTimestamp()
        );
    }

    /**
     * @test
     */
    public function setStartTimestampForIntSetsStartTimestamp(): void
    {
        $this->subject->setStartTimestamp(12);

        self::assertEquals(12, $this->subject->_get('startTimestamp'));
    }

    /**
     * @test
     */
    public function getReviewOpenReturnsInitialValueForInt(): void
    {
        self::assertSame(
            0,
            $this->subject->getReviewOpen()
        );
    }

    /**
     * @test
     */
    public function setReviewOpenForIntSetsReviewOpen(): void
    {
        $this->subject->setReviewOpen(12);

        self::assertEquals(12, $this->subject->_get('reviewOpen'));
    }

    /**
     * @test
     */
    public function getReviewReadyForPostingReturnsInitialValueForInt(): void
    {
        self::assertSame(
            0,
            $this->subject->getReviewReadyForPosting()
        );
    }

    /**
     * @test
     */
    public function setReviewReadyForPostingForIntSetsReviewReadyForPosting(): void
    {
        $this->subject->setReviewReadyForPosting(12);

        self::assertEquals(12, $this->subject->_get('reviewReadyForPosting'));
    }

    /**
     * @test
     */
    public function getGuestHasWrittenReviewReturnsInitialValueForInt(): void
    {
        self::assertSame(
            0,
            $this->subject->getGuestHasWrittenReview()
        );
    }

    /**
     * @test
     */
    public function setGuestHasWrittenReviewForIntSetsGuestHasWrittenReview(): void
    {
        $this->subject->setGuestHasWrittenReview(12);

        self::assertEquals(12, $this->subject->_get('guestHasWrittenReview'));
    }

    /**
     * @test
     */
    public function getOwnerHasWrittenReviewReturnsInitialValueForInt(): void
    {
        self::assertSame(
            0,
            $this->subject->getOwnerHasWrittenReview()
        );
    }

    /**
     * @test
     */
    public function setOwnerHasWrittenReviewForIntSetsOwnerHasWrittenReview(): void
    {
        $this->subject->setOwnerHasWrittenReview(12);

        self::assertEquals(12, $this->subject->_get('ownerHasWrittenReview'));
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
    public function getAfterTwoDaysReviewReminderSentReturnsInitialValueForInt(): void
    {
        self::assertSame(
            0,
            $this->subject->getAfterTwoDaysReviewReminderSent()
        );
    }

    /**
     * @test
     */
    public function setAfterTwoDaysReviewReminderSentForIntSetsAfterTwoDaysReviewReminderSent(): void
    {
        $this->subject->setAfterTwoDaysReviewReminderSent(12);

        self::assertEquals(12, $this->subject->_get('afterTwoDaysReviewReminderSent'));
    }

    /**
     * @test
     */
    public function getReconfirmationStatusReturnsInitialValueForString(): void
    {
        self::assertSame(
            '',
            $this->subject->getReconfirmationStatus()
        );
    }

    /**
     * @test
     */
    public function setReconfirmationStatusForStringSetsReconfirmationStatus(): void
    {
        $this->subject->setReconfirmationStatus('Conceived at T3CON10');

        self::assertEquals('Conceived at T3CON10', $this->subject->_get('reconfirmationStatus'));
    }

    /**
     * @test
     */
    public function getReconfirmationStatusSetTimestampReturnsInitialValueForInt(): void
    {
        self::assertSame(
            0,
            $this->subject->getReconfirmationStatusSetTimestamp()
        );
    }

    /**
     * @test
     */
    public function setReconfirmationStatusSetTimestampForIntSetsReconfirmationStatusSetTimestamp(): void
    {
        $this->subject->setReconfirmationStatusSetTimestamp(12);

        self::assertEquals(12, $this->subject->_get('reconfirmationStatusSetTimestamp'));
    }

    /**
     * @test
     */
    public function getDurationReturnsInitialValueForString(): void
    {
        self::assertSame(
            '',
            $this->subject->getDuration()
        );
    }

    /**
     * @test
     */
    public function setDurationForStringSetsDuration(): void
    {
        $this->subject->setDuration('Conceived at T3CON10');

        self::assertEquals('Conceived at T3CON10', $this->subject->_get('duration'));
    }

    /**
     * @test
     */
    public function getTotalAmountReturnsInitialValueForString(): void
    {
        self::assertSame(
            '',
            $this->subject->getTotalAmount()
        );
    }

    /**
     * @test
     */
    public function setTotalAmountForStringSetsTotalAmount(): void
    {
        $this->subject->setTotalAmount('Conceived at T3CON10');

        self::assertEquals('Conceived at T3CON10', $this->subject->_get('totalAmount'));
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

    /**
     * @test
     */
    public function getOwnerReturnsInitialValueForOwner(): void
    {
        self::assertEquals(
            null,
            $this->subject->getOwner()
        );
    }

    /**
     * @test
     */
    public function setOwnerForOwnerSetsOwner(): void
    {
        $ownerFixture = new \Jaapp\JaappRentals\Domain\Model\Owner();
        $this->subject->setOwner($ownerFixture);

        self::assertEquals($ownerFixture, $this->subject->_get('owner'));
    }

    /**
     * @test
     */
    public function getListingReturnsInitialValueForCarListing(): void
    {
        self::assertEquals(
            null,
            $this->subject->getListing()
        );
    }

    /**
     * @test
     */
    public function setListingForCarListingSetsListing(): void
    {
        $listingFixture = new \Jaapp\JaappRentals\Domain\Model\CarListing();
        $this->subject->setListing($listingFixture);

        self::assertEquals($listingFixture, $this->subject->_get('listing'));
    }

    /**
     * @test
     */
    public function getReviewsReturnsInitialValueForReview(): void
    {
        $newObjectStorage = new \TYPO3\CMS\Extbase\Persistence\ObjectStorage();
        self::assertEquals(
            $newObjectStorage,
            $this->subject->getReviews()
        );
    }

    /**
     * @test
     */
    public function setReviewsForObjectStorageContainingReviewSetsReviews(): void
    {
        $review = new \Jaapp\JaappRentals\Domain\Model\Review();
        $objectStorageHoldingExactlyOneReviews = new \TYPO3\CMS\Extbase\Persistence\ObjectStorage();
        $objectStorageHoldingExactlyOneReviews->attach($review);
        $this->subject->setReviews($objectStorageHoldingExactlyOneReviews);

        self::assertEquals($objectStorageHoldingExactlyOneReviews, $this->subject->_get('reviews'));
    }

    /**
     * @test
     */
    public function addReviewToObjectStorageHoldingReviews(): void
    {
        $review = new \Jaapp\JaappRentals\Domain\Model\Review();
        $reviewsObjectStorageMock = $this->getMockBuilder(\TYPO3\CMS\Extbase\Persistence\ObjectStorage::class)
            ->onlyMethods(['attach'])
            ->disableOriginalConstructor()
            ->getMock();

        $reviewsObjectStorageMock->expects(self::once())->method('attach')->with(self::equalTo($review));
        $this->subject->_set('reviews', $reviewsObjectStorageMock);

        $this->subject->addReview($review);
    }

    /**
     * @test
     */
    public function removeReviewFromObjectStorageHoldingReviews(): void
    {
        $review = new \Jaapp\JaappRentals\Domain\Model\Review();
        $reviewsObjectStorageMock = $this->getMockBuilder(\TYPO3\CMS\Extbase\Persistence\ObjectStorage::class)
            ->onlyMethods(['detach'])
            ->disableOriginalConstructor()
            ->getMock();

        $reviewsObjectStorageMock->expects(self::once())->method('detach')->with(self::equalTo($review));
        $this->subject->_set('reviews', $reviewsObjectStorageMock);

        $this->subject->removeReview($review);
    }

    /**
     * @test
     */
    public function getShortlinkReturnsInitialValueForShortLink(): void
    {
        self::assertEquals(
            null,
            $this->subject->getShortlink()
        );
    }

    /**
     * @test
     */
    public function setShortlinkForShortLinkSetsShortlink(): void
    {
        $shortlinkFixture = new \Jaapp\JaappRentals\Domain\Model\ShortLink();
        $this->subject->setShortlink($shortlinkFixture);

        self::assertEquals($shortlinkFixture, $this->subject->_get('shortlink'));
    }

    /**
     * @test
     */
    public function getConversationReturnsInitialValueForConversation(): void
    {
        self::assertEquals(
            null,
            $this->subject->getConversation()
        );
    }

    /**
     * @test
     */
    public function setConversationForConversationSetsConversation(): void
    {
        $conversationFixture = new \Jaapp\JaappRentals\Domain\Model\Conversation();
        $this->subject->setConversation($conversationFixture);

        self::assertEquals($conversationFixture, $this->subject->_get('conversation'));
    }

    /**
     * @test
     */
    public function getNotAvailableDatesReturnsInitialValueForNotAvailableDate(): void
    {
        $newObjectStorage = new \TYPO3\CMS\Extbase\Persistence\ObjectStorage();
        self::assertEquals(
            $newObjectStorage,
            $this->subject->getNotAvailableDates()
        );
    }

    /**
     * @test
     */
    public function setNotAvailableDatesForObjectStorageContainingNotAvailableDateSetsNotAvailableDates(): void
    {
        $notAvailableDate = new \Jaapp\JaappRentals\Domain\Model\NotAvailableDate();
        $objectStorageHoldingExactlyOneNotAvailableDates = new \TYPO3\CMS\Extbase\Persistence\ObjectStorage();
        $objectStorageHoldingExactlyOneNotAvailableDates->attach($notAvailableDate);
        $this->subject->setNotAvailableDates($objectStorageHoldingExactlyOneNotAvailableDates);

        self::assertEquals($objectStorageHoldingExactlyOneNotAvailableDates, $this->subject->_get('notAvailableDates'));
    }

    /**
     * @test
     */
    public function addNotAvailableDateToObjectStorageHoldingNotAvailableDates(): void
    {
        $notAvailableDate = new \Jaapp\JaappRentals\Domain\Model\NotAvailableDate();
        $notAvailableDatesObjectStorageMock = $this->getMockBuilder(\TYPO3\CMS\Extbase\Persistence\ObjectStorage::class)
            ->onlyMethods(['attach'])
            ->disableOriginalConstructor()
            ->getMock();

        $notAvailableDatesObjectStorageMock->expects(self::once())->method('attach')->with(self::equalTo($notAvailableDate));
        $this->subject->_set('notAvailableDates', $notAvailableDatesObjectStorageMock);

        $this->subject->addNotAvailableDate($notAvailableDate);
    }

    /**
     * @test
     */
    public function removeNotAvailableDateFromObjectStorageHoldingNotAvailableDates(): void
    {
        $notAvailableDate = new \Jaapp\JaappRentals\Domain\Model\NotAvailableDate();
        $notAvailableDatesObjectStorageMock = $this->getMockBuilder(\TYPO3\CMS\Extbase\Persistence\ObjectStorage::class)
            ->onlyMethods(['detach'])
            ->disableOriginalConstructor()
            ->getMock();

        $notAvailableDatesObjectStorageMock->expects(self::once())->method('detach')->with(self::equalTo($notAvailableDate));
        $this->subject->_set('notAvailableDates', $notAvailableDatesObjectStorageMock);

        $this->subject->removeNotAvailableDate($notAvailableDate);
    }
}
