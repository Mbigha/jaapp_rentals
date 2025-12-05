<?php

declare(strict_types=1);

namespace Jaapp\JaappRentals\Tests\Unit\Domain\Model;

use PHPUnit\Framework\MockObject\MockObject;
use TYPO3\TestingFramework\Core\AccessibleObjectInterface;
use TYPO3\TestingFramework\Core\Unit\UnitTestCase;

/**
 * Test case
 */
class ShortLinkTest extends UnitTestCase
{
    /**
     * @var \Jaapp\JaappRentals\Domain\Model\ShortLink|MockObject|AccessibleObjectInterface
     */
    protected $subject;

    protected function setUp(): void
    {
        parent::setUp();

        $this->subject = $this->getAccessibleMock(
            \Jaapp\JaappRentals\Domain\Model\ShortLink::class,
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
    public function getShorlinkIdReturnsInitialValueForInt(): void
    {
        self::assertSame(
            0,
            $this->subject->getShorlinkId()
        );
    }

    /**
     * @test
     */
    public function setShorlinkIdForIntSetsShorlinkId(): void
    {
        $this->subject->setShorlinkId(12);

        self::assertEquals(12, $this->subject->_get('shorlinkId'));
    }

    /**
     * @test
     */
    public function getFullLinkReturnsInitialValueForString(): void
    {
        self::assertSame(
            '',
            $this->subject->getFullLink()
        );
    }

    /**
     * @test
     */
    public function setFullLinkForStringSetsFullLink(): void
    {
        $this->subject->setFullLink('Conceived at T3CON10');

        self::assertEquals('Conceived at T3CON10', $this->subject->_get('fullLink'));
    }
}
