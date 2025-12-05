<?php

declare(strict_types=1);

namespace Jaapp\JaappRentals\Tests\Unit\Domain\Model;

use PHPUnit\Framework\MockObject\MockObject;
use TYPO3\TestingFramework\Core\AccessibleObjectInterface;
use TYPO3\TestingFramework\Core\Unit\UnitTestCase;

/**
 * Test case
 */
class MessageTest extends UnitTestCase
{
    /**
     * @var \Jaapp\JaappRentals\Domain\Model\Message|MockObject|AccessibleObjectInterface
     */
    protected $subject;

    protected function setUp(): void
    {
        parent::setUp();

        $this->subject = $this->getAccessibleMock(
            \Jaapp\JaappRentals\Domain\Model\Message::class,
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
    public function getCreatedTimestampReturnsInitialValueForInt(): void
    {
        self::assertSame(
            0,
            $this->subject->getCreatedTimestamp()
        );
    }

    /**
     * @test
     */
    public function setCreatedTimestampForIntSetsCreatedTimestamp(): void
    {
        $this->subject->setCreatedTimestamp(12);

        self::assertEquals(12, $this->subject->_get('createdTimestamp'));
    }

    /**
     * @test
     */
    public function getUnreadReturnsInitialValueForInt(): void
    {
        self::assertSame(
            0,
            $this->subject->getUnread()
        );
    }

    /**
     * @test
     */
    public function setUnreadForIntSetsUnread(): void
    {
        $this->subject->setUnread(12);

        self::assertEquals(12, $this->subject->_get('unread'));
    }

    /**
     * @test
     */
    public function getAuthorReturnsInitialValueForOwner(): void
    {
        self::assertEquals(
            null,
            $this->subject->getAuthor()
        );
    }

    /**
     * @test
     */
    public function setAuthorForOwnerSetsAuthor(): void
    {
        $authorFixture = new \Jaapp\JaappRentals\Domain\Model\Owner();
        $this->subject->setAuthor($authorFixture);

        self::assertEquals($authorFixture, $this->subject->_get('author'));
    }

    /**
     * @test
     */
    public function getRecieverReturnsInitialValueForOwner(): void
    {
        self::assertEquals(
            null,
            $this->subject->getReciever()
        );
    }

    /**
     * @test
     */
    public function setRecieverForOwnerSetsReciever(): void
    {
        $recieverFixture = new \Jaapp\JaappRentals\Domain\Model\Owner();
        $this->subject->setReciever($recieverFixture);

        self::assertEquals($recieverFixture, $this->subject->_get('reciever'));
    }
}
