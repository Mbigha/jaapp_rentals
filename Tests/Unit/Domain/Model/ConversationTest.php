<?php

declare(strict_types=1);

namespace Jaapp\JaappRentals\Tests\Unit\Domain\Model;

use PHPUnit\Framework\MockObject\MockObject;
use TYPO3\TestingFramework\Core\AccessibleObjectInterface;
use TYPO3\TestingFramework\Core\Unit\UnitTestCase;

/**
 * Test case
 */
class ConversationTest extends UnitTestCase
{
    /**
     * @var \Jaapp\JaappRentals\Domain\Model\Conversation|MockObject|AccessibleObjectInterface
     */
    protected $subject;

    protected function setUp(): void
    {
        parent::setUp();

        $this->subject = $this->getAccessibleMock(
            \Jaapp\JaappRentals\Domain\Model\Conversation::class,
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
    public function getHostIsTypingReturnsInitialValueForString(): void
    {
        self::assertSame(
            '',
            $this->subject->getHostIsTyping()
        );
    }

    /**
     * @test
     */
    public function setHostIsTypingForStringSetsHostIsTyping(): void
    {
        $this->subject->setHostIsTyping('Conceived at T3CON10');

        self::assertEquals('Conceived at T3CON10', $this->subject->_get('hostIsTyping'));
    }

    /**
     * @test
     */
    public function getGuestIsTypingReturnsInitialValueForString(): void
    {
        self::assertSame(
            '',
            $this->subject->getGuestIsTyping()
        );
    }

    /**
     * @test
     */
    public function setGuestIsTypingForStringSetsGuestIsTyping(): void
    {
        $this->subject->setGuestIsTyping('Conceived at T3CON10');

        self::assertEquals('Conceived at T3CON10', $this->subject->_get('guestIsTyping'));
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
    public function getHostReturnsInitialValueForOwner(): void
    {
        self::assertEquals(
            null,
            $this->subject->getHost()
        );
    }

    /**
     * @test
     */
    public function setHostForOwnerSetsHost(): void
    {
        $hostFixture = new \Jaapp\JaappRentals\Domain\Model\Owner();
        $this->subject->setHost($hostFixture);

        self::assertEquals($hostFixture, $this->subject->_get('host'));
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
    public function getMessagesReturnsInitialValueForMessage(): void
    {
        $newObjectStorage = new \TYPO3\CMS\Extbase\Persistence\ObjectStorage();
        self::assertEquals(
            $newObjectStorage,
            $this->subject->getMessages()
        );
    }

    /**
     * @test
     */
    public function setMessagesForObjectStorageContainingMessageSetsMessages(): void
    {
        $message = new \Jaapp\JaappRentals\Domain\Model\Message();
        $objectStorageHoldingExactlyOneMessages = new \TYPO3\CMS\Extbase\Persistence\ObjectStorage();
        $objectStorageHoldingExactlyOneMessages->attach($message);
        $this->subject->setMessages($objectStorageHoldingExactlyOneMessages);

        self::assertEquals($objectStorageHoldingExactlyOneMessages, $this->subject->_get('messages'));
    }

    /**
     * @test
     */
    public function addMessageToObjectStorageHoldingMessages(): void
    {
        $message = new \Jaapp\JaappRentals\Domain\Model\Message();
        $messagesObjectStorageMock = $this->getMockBuilder(\TYPO3\CMS\Extbase\Persistence\ObjectStorage::class)
            ->onlyMethods(['attach'])
            ->disableOriginalConstructor()
            ->getMock();

        $messagesObjectStorageMock->expects(self::once())->method('attach')->with(self::equalTo($message));
        $this->subject->_set('messages', $messagesObjectStorageMock);

        $this->subject->addMessage($message);
    }

    /**
     * @test
     */
    public function removeMessageFromObjectStorageHoldingMessages(): void
    {
        $message = new \Jaapp\JaappRentals\Domain\Model\Message();
        $messagesObjectStorageMock = $this->getMockBuilder(\TYPO3\CMS\Extbase\Persistence\ObjectStorage::class)
            ->onlyMethods(['detach'])
            ->disableOriginalConstructor()
            ->getMock();

        $messagesObjectStorageMock->expects(self::once())->method('detach')->with(self::equalTo($message));
        $this->subject->_set('messages', $messagesObjectStorageMock);

        $this->subject->removeMessage($message);
    }

    /**
     * @test
     */
    public function getLastMessageReturnsInitialValueForMessage(): void
    {
        self::assertEquals(
            null,
            $this->subject->getLastMessage()
        );
    }

    /**
     * @test
     */
    public function setLastMessageForMessageSetsLastMessage(): void
    {
        $lastMessageFixture = new \Jaapp\JaappRentals\Domain\Model\Message();
        $this->subject->setLastMessage($lastMessageFixture);

        self::assertEquals($lastMessageFixture, $this->subject->_get('lastMessage'));
    }
}
