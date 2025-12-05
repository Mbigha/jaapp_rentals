
import rejectBookingHandler from './_rejectBookingHandler.js'
import approveBookingHandler from './_acceptBookingHandler.js'
import cancelBookingHandler from './_cancelBookingHandler.js'
import bookingDetailHandler from './_bookingDetailModalHandler.js'

// document.querySelectorAll('.pendingBooking').forEach(element => {
//   const second = 1000,
//     minute = second * 60,
//     hour = minute * 60,
//     day = hour * 24;
//
//   let startTimestamp = element.dataset.starttimestamp * 1000, x,
//     daysLeft = '', hoursLeft = '', minsLeft = '', secondsLeft = '',
//     expirationCountDown = element.querySelector('.request-expiration-countdown');
//     x = setInterval(function (){
//       const now = new Date().getTime(),
//         distance = startTimestamp - now;
//       daysLeft = Math.floor(distance / (day));
//       if (daysLeft <= 1) {
//         element.querySelector('.request-expiration-time').classList.remove('d-none');
//         hoursLeft = Math.floor((distance % (day)) / (hour));
//         minsLeft = String(Math.floor((distance % (hour)) / (minute))).padStart(2, '0');
//         secondsLeft = String(Math.floor((distance % (minute)) / second)).padStart(2, '0');
//         expirationCountDown.innerText = hoursLeft + ':' + minsLeft + ':' + secondsLeft;
//       }
//
//       if (distance < 0) {
//         element.classList.add('d-none');
//         clearInterval(x);
//       }
//     }, 0);
// });

rejectBookingHandler();
approveBookingHandler();
cancelBookingHandler();
bookingDetailHandler();
