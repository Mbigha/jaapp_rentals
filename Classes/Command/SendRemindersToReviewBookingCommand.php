<?php
namespace Jaapp\JaappRentals\Command;

use Jaapp\JaappRentals\Domain\Model\Booking;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;
use TYPO3\CMS\Core\Utility\GeneralUtility;
use TYPO3\CMS\Core\Database\ConnectionPool;
use Jaapp\JaappRentals\Domain\Repository\BookingRepository;
use Jaapp\JaappRentals\Helpers\SmsSender;

class SendRemindersToReviewBookingCommand extends Command
{
    private $bookingRepository;

    public function __construct(
        string $name = null,
        BookingRepository $bookingRepository
    )
    {
        parent::__construct($name);
        $this->bookingRepository = $bookingRepository;
    }

    /**
     * Configure the command by defining the name, options and arguments
     */
    protected function configure()
    {
        $this->setHelp('Automatically sends reminders to review bookings 2 days after the booking has ended');
    }

    /**
     *
     *
     * @param InputInterface $input
     * @param OutputInterface $output
     * @return int error code
     */
    protected function execute(InputInterface $input, OutputInterface $output)
    {
        $table = 'tx_jaapprentals_domain_model_booking';
        $daysAgoTimestamp = strtotime('-2 days');
        $connection = GeneralUtility::makeInstance(ConnectionPool::class)->getConnectionForTable($table);

        $bookings = $this->bookingRepository->getBookingsForSendingRemindersTwoDaysAfterBookingEnd();
        foreach ($bookings as $booking) {
            $message = "The booking for the " . $this->listingFullName($booking) . " ended 2 days ago. \n " .
                "Click " . $booking->getShortlink()->getFullLink() . " to leave a review. \n Note: The review period closes after 5 days from today.";
            if ($booking->getGuestHasWrittenReview() == 0) {
                SmsSender::sendSMS($booking->getGuest()->getUsername(), $message);
            }
            if ($booking->getOwnerHasWrittenReview() == 0) {
                SmsSender::sendSMS($booking->getOwner()->getUsername(), $message);
            }

            // Update booking's review reminder flag
            $connection->update(
                $table,
                ['after_two_days_review_reminder_sent' => 1],
                ['uid' => (int)$booking->getUid()]
            );
        }

        return 0;
    }

    private function listingFullName(Booking $booking)
    {
        $listingName = $booking->getListing()->getMake() . ' ' . $booking->getListing()->getModel() . ' ' . $booking->getListing()->getYear();
        return $listingName;
    }
}
