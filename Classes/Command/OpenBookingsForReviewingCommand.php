<?php
namespace Jaapp\JaappRentals\Command;

use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;
use TYPO3\CMS\Core\Utility\GeneralUtility;
use TYPO3\CMS\Core\Database\ConnectionPool;
use Jaapp\JaappRentals\Domain\Repository\BookingRepository;
use Jaapp\JaappRentals\Domain\Repository\OwnerRepository;
use Jaapp\JaappRentals\Helpers\BookingControllerHelper;
use Jaapp\JaappRentals\Helpers\SmsSender;
use TYPO3\CMS\Core\Context\Context;

class OpenBookingsForReviewingCommand extends Command
{
    private $bookingRepository;
    private $ownerRepository;
    private $bookingControllerHelper;

    public function __construct(
        string $name = null,
        BookingRepository $bookingRepository,
        BookingControllerHelper $bookingControllerHelper,
        OwnerRepository $ownerRepository
    )
    {
        parent::__construct($name);
        $this->bookingRepository = $bookingRepository;
        $this->ownerRepository = $ownerRepository;
        $this->bookingControllerHelper = $bookingControllerHelper;
    }

    /**
     * Configure the command by defining the name, options and arguments
     */
    protected function configure()
    {
        $this->setHelp('Opens confirmed ended bookings for reviewing by owner and guests');
    }

    /**
     * Executes the command for showing sys_log entries
     *
     * @param InputInterface $input
     * @param OutputInterface $output
     * @return int error code
     */
    protected function execute(InputInterface $input, OutputInterface $output)
    {
        $table = 'tx_jaapprentals_domain_model_booking';

        $reviewWindowEndTimestamp = strtotime('+7 days'); // Review window closes 7 days from date review window was opened
        $queryBuilder = GeneralUtility::makeInstance(ConnectionPool::class)->getQueryBuilderForTable($table);
        $queryBuilder
            ->update($table)
            ->where(
                $queryBuilder->expr()->eq('status', $queryBuilder->createNamedParameter('accepted')),
                $queryBuilder->expr()->lt('end_timestamp', $queryBuilder->createNamedParameter(time(), \PDO::PARAM_INT)),
                $queryBuilder->expr()->eq('review_open', $queryBuilder->createNamedParameter(0, \PDO::PARAM_INT))
            )
            ->set('review_open', 1)
            ->set('review_window_close_timestamp', $reviewWindowEndTimestamp)
            ->execute();

        // Sends SMS to owners and guests reminding them to write reviews.
        $this->sendSMSReminderToWriteReview($table);

        return 0;
    }

    private function sendSMSReminderToWriteReview(string $table)
    {
        $arrayOfUids = [];

        $context = GeneralUtility::makeInstance(Context::class);
        $userId = $context->getPropertyFromAspect('frontend.user', 'id');
        $loggedInUser = $this->ownerRepository->findByUid($userId);
        $bookings = $this->bookingRepository->getBookingsOpenForReviewing('getAllToSendSMSAfterOpeningReviewWindow', 0, null);
        foreach ($bookings as $booking) {
            $ownerUid = $booking->getOwner()->getUid();
            $guestUid = $booking->getGuest()->getUid();
            $message = "The review window for one or more of your ended bookings is open. \n";
            $message .= "Click https://rentjaap.com/dashboard/bookings#recentBookings  to leave a review";

            $this->bookingControllerHelper->createSMSShortlink($booking);
            if (! in_array($ownerUid, $arrayOfUids)) {
                array_push($arrayOfUids, $ownerUid);
                SmsSender::sendSMS($booking->getOwner()->getUsername(), $message);
            }

            if (! in_array($guestUid, $arrayOfUids)) {
                array_push($arrayOfUids, $guestUid);
                SmsSender::sendSMS($booking->getGuest()->getUsername(), $message);
            }
        }
    }
}
