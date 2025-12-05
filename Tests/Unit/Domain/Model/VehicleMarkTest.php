<?php

declare(strict_types=1);

namespace Jaapp\JaappRentals\Tests\Unit\Domain\Model;

use PHPUnit\Framework\MockObject\MockObject;
use TYPO3\TestingFramework\Core\AccessibleObjectInterface;
use TYPO3\TestingFramework\Core\Unit\UnitTestCase;

/**
 * Test case
 */
class VehicleMarkTest extends UnitTestCase
{
    /**
     * @var \Jaapp\JaappRentals\Domain\Model\VehicleMark|MockObject|AccessibleObjectInterface
     */
    protected $subject;

    protected function setUp(): void
    {
        parent::setUp();

        $this->subject = $this->getAccessibleMock(
            \Jaapp\JaappRentals\Domain\Model\VehicleMark::class,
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
    public function getNameReturnsInitialValueForString(): void
    {
        self::assertSame(
            '',
            $this->subject->getName()
        );
    }

    /**
     * @test
     */
    public function setNameForStringSetsName(): void
    {
        $this->subject->setName('Conceived at T3CON10');

        self::assertEquals('Conceived at T3CON10', $this->subject->_get('name'));
    }

    /**
     * @test
     */
    public function getModelsReturnsInitialValueForVehicleModel(): void
    {
        $newObjectStorage = new \TYPO3\CMS\Extbase\Persistence\ObjectStorage();
        self::assertEquals(
            $newObjectStorage,
            $this->subject->getModels()
        );
    }

    /**
     * @test
     */
    public function setModelsForObjectStorageContainingVehicleModelSetsModels(): void
    {
        $model = new \Jaapp\JaappRentals\Domain\Model\VehicleModel();
        $objectStorageHoldingExactlyOneModels = new \TYPO3\CMS\Extbase\Persistence\ObjectStorage();
        $objectStorageHoldingExactlyOneModels->attach($model);
        $this->subject->setModels($objectStorageHoldingExactlyOneModels);

        self::assertEquals($objectStorageHoldingExactlyOneModels, $this->subject->_get('models'));
    }

    /**
     * @test
     */
    public function addModelToObjectStorageHoldingModels(): void
    {
        $model = new \Jaapp\JaappRentals\Domain\Model\VehicleModel();
        $modelsObjectStorageMock = $this->getMockBuilder(\TYPO3\CMS\Extbase\Persistence\ObjectStorage::class)
            ->onlyMethods(['attach'])
            ->disableOriginalConstructor()
            ->getMock();

        $modelsObjectStorageMock->expects(self::once())->method('attach')->with(self::equalTo($model));
        $this->subject->_set('models', $modelsObjectStorageMock);

        $this->subject->addModel($model);
    }

    /**
     * @test
     */
    public function removeModelFromObjectStorageHoldingModels(): void
    {
        $model = new \Jaapp\JaappRentals\Domain\Model\VehicleModel();
        $modelsObjectStorageMock = $this->getMockBuilder(\TYPO3\CMS\Extbase\Persistence\ObjectStorage::class)
            ->onlyMethods(['detach'])
            ->disableOriginalConstructor()
            ->getMock();

        $modelsObjectStorageMock->expects(self::once())->method('detach')->with(self::equalTo($model));
        $this->subject->_set('models', $modelsObjectStorageMock);

        $this->subject->removeModel($model);
    }
}
