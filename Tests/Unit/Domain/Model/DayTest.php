<?php
declare(strict_types=1);
namespace Jaapp\JaappRentals\Tests\Unit\Domain\Model;

/**
 * Test case.
 */
class DayTest extends \TYPO3\TestingFramework\Core\Unit\UnitTestCase
{
    /**
     * @var \Jaapp\JaappRentals\Domain\Model\Day
     */
    protected $subject = null;

    protected function setUp()
    {
        parent::setUp();
        $this->subject = new \Jaapp\JaappRentals\Domain\Model\Day();
    }

    protected function tearDown()
    {
        parent::tearDown();
    }

    /**
     * @test
     */
    public function getDateReturnsInitialValueForString()
    {
        self::assertSame(
            '',
            $this->subject->getDate()
        );
    }

    /**
     * @test
     */
    public function setDateForStringSetsDate()
    {
        $this->subject->setDate('Conceived at T3CON10');

        self::assertAttributeEquals(
            'Conceived at T3CON10',
            'date',
            $this->subject
        );
    }
}
