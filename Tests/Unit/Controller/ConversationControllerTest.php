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
class ConversationControllerTest extends UnitTestCase
{
    /**
     * @var \Jaapp\JaappRentals\Controller\ConversationController|MockObject|AccessibleObjectInterface
     */
    protected $subject;

    protected function setUp(): void
    {
        parent::setUp();
        $this->subject = $this->getMockBuilder($this->buildAccessibleProxy(\Jaapp\JaappRentals\Controller\ConversationController::class))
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
    public function createActionAddsTheGivenConversationToConversationRepository(): void
    {
        $conversation = new \Jaapp\JaappRentals\Domain\Model\Conversation();

        $conversationRepository = $this->getMockBuilder(\Jaapp\JaappRentals\Domain\Repository\ConversationRepository::class)
            ->onlyMethods(['add'])
            ->disableOriginalConstructor()
            ->getMock();

        $conversationRepository->expects(self::once())->method('add')->with($conversation);
        $this->subject->_set('conversationRepository', $conversationRepository);

        $this->subject->createAction($conversation);
    }

    /**
     * @test
     */
    public function createActionAddsTheGivenConversationToConversationRepository(): void
    {
        $conversation = new \Jaapp\JaappRentals\Domain\Model\Conversation();

        $conversationRepository = $this->getMockBuilder(\Jaapp\JaappRentals\Domain\Repository\ConversationRepository::class)
            ->onlyMethods(['add'])
            ->disableOriginalConstructor()
            ->getMock();

        $conversationRepository->expects(self::once())->method('add')->with($conversation);
        $this->subject->_set('conversationRepository', $conversationRepository);

        $this->subject->createAction($conversation);
    }

    /**
     * @test
     */
    public function updateActionUpdatesTheGivenConversationInConversationRepository(): void
    {
        $conversation = new \Jaapp\JaappRentals\Domain\Model\Conversation();

        $conversationRepository = $this->getMockBuilder(\Jaapp\JaappRentals\Domain\Repository\ConversationRepository::class)
            ->onlyMethods(['update'])
            ->disableOriginalConstructor()
            ->getMock();

        $conversationRepository->expects(self::once())->method('update')->with($conversation);
        $this->subject->_set('conversationRepository', $conversationRepository);

        $this->subject->updateAction($conversation);
    }

    /**
     * @test
     */
    public function updateActionUpdatesTheGivenConversationInConversationRepository(): void
    {
        $conversation = new \Jaapp\JaappRentals\Domain\Model\Conversation();

        $conversationRepository = $this->getMockBuilder(\Jaapp\JaappRentals\Domain\Repository\ConversationRepository::class)
            ->onlyMethods(['update'])
            ->disableOriginalConstructor()
            ->getMock();

        $conversationRepository->expects(self::once())->method('update')->with($conversation);
        $this->subject->_set('conversationRepository', $conversationRepository);

        $this->subject->updateAction($conversation);
    }

    /**
     * @test
     */
    public function updateActionUpdatesTheGivenConversationInConversationRepository(): void
    {
        $conversation = new \Jaapp\JaappRentals\Domain\Model\Conversation();

        $conversationRepository = $this->getMockBuilder(\Jaapp\JaappRentals\Domain\Repository\ConversationRepository::class)
            ->onlyMethods(['update'])
            ->disableOriginalConstructor()
            ->getMock();

        $conversationRepository->expects(self::once())->method('update')->with($conversation);
        $this->subject->_set('conversationRepository', $conversationRepository);

        $this->subject->updateAction($conversation);
    }
}
