<?php

declare(strict_types=1);

namespace Jaapp\JaappRentals\Tests\Unit\Controller;

use PHPUnit\Framework\MockObject\MockObject;
use TYPO3\CMS\Extbase\Mvc\View\ViewInterface;
use TYPO3\TestingFramework\Core\AccessibleObjectInterface;
use TYPO3\TestingFramework\Core\Unit\UnitTestCase;

/**
 * Test case
 */
class MessageControllerTest extends UnitTestCase
{
    /**
     * @var \Jaapp\JaappRentals\Controller\MessageController|MockObject|AccessibleObjectInterface
     */
    protected $subject;

    protected function setUp(): void
    {
        parent::setUp();
        $this->subject = $this->getMockBuilder($this->buildAccessibleProxy(\Jaapp\JaappRentals\Controller\MessageController::class))
            ->onlyMethods(['redirect', 'forward', 'addFlashMessage'])
            ->disableOriginalConstructor()
            ->getMock();
    }

    protected function tearDown(): void
    {
        parent::tearDown();
    }

    /**
     * @test
     */
    public function updateActionUpdatesTheGivenMessageInMessageRepository(): void
    {
        $message = new \Jaapp\JaappRentals\Domain\Model\Message();

        $messageRepository = $this->getMockBuilder(\Jaapp\JaappRentals\Domain\Repository\MessageRepository::class)
            ->onlyMethods(['update'])
            ->disableOriginalConstructor()
            ->getMock();

        $messageRepository->expects(self::once())->method('update')->with($message);
        $this->subject->_set('messageRepository', $messageRepository);

        $this->subject->updateAction($message);
    }
}
