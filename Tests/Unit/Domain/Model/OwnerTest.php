<?php

declare(strict_types=1);

namespace Jaapp\JaappRentals\Tests\Unit\Domain\Model;

use PHPUnit\Framework\MockObject\MockObject;
use TYPO3\TestingFramework\Core\AccessibleObjectInterface;
use TYPO3\TestingFramework\Core\Unit\UnitTestCase;

/**
 * Test case
 */
class OwnerTest extends UnitTestCase
{
    /**
     * @var \Jaapp\JaappRentals\Domain\Model\Owner|MockObject|AccessibleObjectInterface
     */
    protected $subject;

    protected function setUp(): void
    {
        parent::setUp();

        $this->subject = $this->getAccessibleMock(
            \Jaapp\JaappRentals\Domain\Model\Owner::class,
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
    public function getBookingsLastReadReturnsInitialValueForInt(): void
    {
        self::assertSame(
            0,
            $this->subject->getBookingsLastRead()
        );
    }

    /**
     * @test
     */
    public function setBookingsLastReadForIntSetsBookingsLastRead(): void
    {
        $this->subject->setBookingsLastRead(12);

        self::assertEquals(12, $this->subject->_get('bookingsLastRead'));
    }

    /**
     * @test
     */
    public function getNicFrontPageReturnsInitialValueForFileReference(): void
    {
        self::assertEquals(
            null,
            $this->subject->getNicFrontPage()
        );
    }

    /**
     * @test
     */
    public function setNicFrontPageForFileReferenceSetsNicFrontPage(): void
    {
        $fileReferenceFixture = new \TYPO3\CMS\Extbase\Domain\Model\FileReference();
        $this->subject->setNicFrontPage($fileReferenceFixture);

        self::assertEquals($fileReferenceFixture, $this->subject->_get('nicFrontPage'));
    }

    /**
     * @test
     */
    public function getNicBackPageReturnsInitialValueForFileReference(): void
    {
        self::assertEquals(
            null,
            $this->subject->getNicBackPage()
        );
    }

    /**
     * @test
     */
    public function setNicBackPageForFileReferenceSetsNicBackPage(): void
    {
        $fileReferenceFixture = new \TYPO3\CMS\Extbase\Domain\Model\FileReference();
        $this->subject->setNicBackPage($fileReferenceFixture);

        self::assertEquals($fileReferenceFixture, $this->subject->_get('nicBackPage'));
    }

    /**
     * @test
     */
    public function getPassportPageReturnsInitialValueForFileReference(): void
    {
        self::assertEquals(
            null,
            $this->subject->getPassportPage()
        );
    }

    /**
     * @test
     */
    public function setPassportPageForFileReferenceSetsPassportPage(): void
    {
        $fileReferenceFixture = new \TYPO3\CMS\Extbase\Domain\Model\FileReference();
        $this->subject->setPassportPage($fileReferenceFixture);

        self::assertEquals($fileReferenceFixture, $this->subject->_get('passportPage'));
    }

    /**
     * @test
     */
    public function getIdDocumentReturnsInitialValueForString(): void
    {
        self::assertSame(
            '',
            $this->subject->getIdDocument()
        );
    }

    /**
     * @test
     */
    public function setIdDocumentForStringSetsIdDocument(): void
    {
        $this->subject->setIdDocument('Conceived at T3CON10');

        self::assertEquals('Conceived at T3CON10', $this->subject->_get('idDocument'));
    }

    /**
     * @test
     */
    public function getNicNumberReturnsInitialValueForString(): void
    {
        self::assertSame(
            '',
            $this->subject->getNicNumber()
        );
    }

    /**
     * @test
     */
    public function setNicNumberForStringSetsNicNumber(): void
    {
        $this->subject->setNicNumber('Conceived at T3CON10');

        self::assertEquals('Conceived at T3CON10', $this->subject->_get('nicNumber'));
    }

    /**
     * @test
     */
    public function getPassportNumberReturnsInitialValueForString(): void
    {
        self::assertSame(
            '',
            $this->subject->getPassportNumber()
        );
    }

    /**
     * @test
     */
    public function setPassportNumberForStringSetsPassportNumber(): void
    {
        $this->subject->setPassportNumber('Conceived at T3CON10');

        self::assertEquals('Conceived at T3CON10', $this->subject->_get('passportNumber'));
    }

    /**
     * @test
     */
    public function getDateOfBirthReturnsInitialValueForDateTime(): void
    {
        self::assertEquals(
            null,
            $this->subject->getDateOfBirth()
        );
    }

    /**
     * @test
     */
    public function setDateOfBirthForDateTimeSetsDateOfBirth(): void
    {
        $dateTimeFixture = new \DateTime();
        $this->subject->setDateOfBirth($dateTimeFixture);

        self::assertEquals($dateTimeFixture, $this->subject->_get('dateOfBirth'));
    }

    /**
     * @test
     */
    public function getVerifiedFirstNameReturnsInitialValueForString(): void
    {
        self::assertSame(
            '',
            $this->subject->getVerifiedFirstName()
        );
    }

    /**
     * @test
     */
    public function setVerifiedFirstNameForStringSetsVerifiedFirstName(): void
    {
        $this->subject->setVerifiedFirstName('Conceived at T3CON10');

        self::assertEquals('Conceived at T3CON10', $this->subject->_get('verifiedFirstName'));
    }

    /**
     * @test
     */
    public function getVerifiedLastNameReturnsInitialValueForString(): void
    {
        self::assertSame(
            '',
            $this->subject->getVerifiedLastName()
        );
    }

    /**
     * @test
     */
    public function setVerifiedLastNameForStringSetsVerifiedLastName(): void
    {
        $this->subject->setVerifiedLastName('Conceived at T3CON10');

        self::assertEquals('Conceived at T3CON10', $this->subject->_get('verifiedLastName'));
    }

    /**
     * @test
     */
    public function getAccountVerificationStatusReturnsInitialValueForString(): void
    {
        self::assertSame(
            '',
            $this->subject->getAccountVerificationStatus()
        );
    }

    /**
     * @test
     */
    public function setAccountVerificationStatusForStringSetsAccountVerificationStatus(): void
    {
        $this->subject->setAccountVerificationStatus('Conceived at T3CON10');

        self::assertEquals('Conceived at T3CON10', $this->subject->_get('accountVerificationStatus'));
    }

    /**
     * @test
     */
    public function getRedirectUrlAfterVerifyReturnsInitialValueForString(): void
    {
        self::assertSame(
            '',
            $this->subject->getRedirectUrlAfterVerify()
        );
    }

    /**
     * @test
     */
    public function setRedirectUrlAfterVerifyForStringSetsRedirectUrlAfterVerify(): void
    {
        $this->subject->setRedirectUrlAfterVerify('Conceived at T3CON10');

        self::assertEquals('Conceived at T3CON10', $this->subject->_get('redirectUrlAfterVerify'));
    }

    /**
     * @test
     */
    public function getNumberOfRentalsReturnsInitialValueForInt(): void
    {
        self::assertSame(
            0,
            $this->subject->getNumberOfRentals()
        );
    }

    /**
     * @test
     */
    public function setNumberOfRentalsForIntSetsNumberOfRentals(): void
    {
        $this->subject->setNumberOfRentals(12);

        self::assertEquals(12, $this->subject->_get('numberOfRentals'));
    }

    /**
     * @test
     */
    public function getAdminCreatedUserReturnsInitialValueForBool(): void
    {
        self::assertFalse($this->subject->getAdminCreatedUser());
    }

    /**
     * @test
     */
    public function setAdminCreatedUserForBoolSetsAdminCreatedUser(): void
    {
        $this->subject->setAdminCreatedUser(true);

        self::assertEquals(true, $this->subject->_get('adminCreatedUser'));
    }

    /**
     * @test
     */
    public function getMobilephoneReturnsInitialValueForString(): void
    {
        self::assertSame(
            '',
            $this->subject->getMobilephone()
        );
    }

    /**
     * @test
     */
    public function setMobilephoneForStringSetsMobilephone(): void
    {
        $this->subject->setMobilephone('Conceived at T3CON10');

        self::assertEquals('Conceived at T3CON10', $this->subject->_get('mobilephone'));
    }

    /**
     * @test
     */
    public function getPhonenumberWithoutCountryCodeReturnsInitialValueForString(): void
    {
        self::assertSame(
            '',
            $this->subject->getPhonenumberWithoutCountryCode()
        );
    }

    /**
     * @test
     */
    public function setPhonenumberWithoutCountryCodeForStringSetsPhonenumberWithoutCountryCode(): void
    {
        $this->subject->setPhonenumberWithoutCountryCode('Conceived at T3CON10');

        self::assertEquals('Conceived at T3CON10', $this->subject->_get('phonenumberWithoutCountryCode'));
    }

    /**
     * @test
     */
    public function getUnencryptedPasswordReturnsInitialValueForString(): void
    {
        self::assertSame(
            '',
            $this->subject->getUnencryptedPassword()
        );
    }

    /**
     * @test
     */
    public function setUnencryptedPasswordForStringSetsUnencryptedPassword(): void
    {
        $this->subject->setUnencryptedPassword('Conceived at T3CON10');

        self::assertEquals('Conceived at T3CON10', $this->subject->_get('unencryptedPassword'));
    }

    /**
     * @test
     */
    public function getCarListingsReturnsInitialValueForCarListing(): void
    {
        $newObjectStorage = new \TYPO3\CMS\Extbase\Persistence\ObjectStorage();
        self::assertEquals(
            $newObjectStorage,
            $this->subject->getCarListings()
        );
    }

    /**
     * @test
     */
    public function setCarListingsForObjectStorageContainingCarListingSetsCarListings(): void
    {
        $carListing = new \Jaapp\JaappRentals\Domain\Model\CarListing();
        $objectStorageHoldingExactlyOneCarListings = new \TYPO3\CMS\Extbase\Persistence\ObjectStorage();
        $objectStorageHoldingExactlyOneCarListings->attach($carListing);
        $this->subject->setCarListings($objectStorageHoldingExactlyOneCarListings);

        self::assertEquals($objectStorageHoldingExactlyOneCarListings, $this->subject->_get('carListings'));
    }

    /**
     * @test
     */
    public function addCarListingToObjectStorageHoldingCarListings(): void
    {
        $carListing = new \Jaapp\JaappRentals\Domain\Model\CarListing();
        $carListingsObjectStorageMock = $this->getMockBuilder(\TYPO3\CMS\Extbase\Persistence\ObjectStorage::class)
            ->onlyMethods(['attach'])
            ->disableOriginalConstructor()
            ->getMock();

        $carListingsObjectStorageMock->expects(self::once())->method('attach')->with(self::equalTo($carListing));
        $this->subject->_set('carListings', $carListingsObjectStorageMock);

        $this->subject->addCarListing($carListing);
    }

    /**
     * @test
     */
    public function removeCarListingFromObjectStorageHoldingCarListings(): void
    {
        $carListing = new \Jaapp\JaappRentals\Domain\Model\CarListing();
        $carListingsObjectStorageMock = $this->getMockBuilder(\TYPO3\CMS\Extbase\Persistence\ObjectStorage::class)
            ->onlyMethods(['detach'])
            ->disableOriginalConstructor()
            ->getMock();

        $carListingsObjectStorageMock->expects(self::once())->method('detach')->with(self::equalTo($carListing));
        $this->subject->_set('carListings', $carListingsObjectStorageMock);

        $this->subject->removeCarListing($carListing);
    }
}
