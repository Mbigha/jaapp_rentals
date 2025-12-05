<?php

declare(strict_types=1);

namespace Jaapp\JaappRentals\Tests\Unit\Domain\Model;

use PHPUnit\Framework\MockObject\MockObject;
use TYPO3\TestingFramework\Core\AccessibleObjectInterface;
use TYPO3\TestingFramework\Core\Unit\UnitTestCase;

/**
 * Test case
 */
class NotAvailableDateTest extends UnitTestCase
{
    /**
     * @var \Jaapp\JaappRentals\Domain\Model\NotAvailableDate|MockObject|AccessibleObjectInterface
     */
    protected $subject;

    protected function setUp(): void
    {
        parent::setUp();

        $this->subject = $this->getAccessibleMock(
            \Jaapp\JaappRentals\Domain\Model\NotAvailableDate::class,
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
    public function getDateReturnsInitialValueForString(): void
    {
        self::assertSame(
            '',
            $this->subject->getDate()
        );
    }

    /**
     * @test
     */
    public function setDateForStringSetsDate(): void
    {
        $this->subject->setDate('Conceived at T3CON10');

        self::assertEquals('Conceived at T3CON10', $this->subject->_get('date'));
    }
}
