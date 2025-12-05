// Handles the opening of the reveiw form when review link of a single review is opened

$(document).ready(function(){
  let queryString = window.location.search;
  let urlParams = new URLSearchParams(queryString);

  if (urlParams.has('booking')) {
    let bookingId = urlParams.get('booking');
    let requestUrl = $('#checkIfReviewWindowOpenForABooking').val();

    $.post(requestUrl, {booking: bookingId}, function(data, status){
      data = JSON.parse(data)
      let button = $('#btn' + bookingId);
      let bootboxConfig = {
        message: '',
        centerVertical: true,
        callback: function() {
          let url = location.href;
          url = url.slice(0, url.indexOf('?'));
          location.href = url;
        }
      };

      if (data.bookingFound == 1) {
        if (data.userHasAlreadyWrittenReview == 0) {
          if (data.windowIsOpen == 1) {
            if (button.length) {
              button.trigger("click");
            } else {
              let button = '<button data-toggle="modal" id="btn' + bookingId + '" data-id="' + bookingId + '" data-subject="' + data.subject + '"' +
              'data-target="#reviewModal" data-listing="' + (data.isOwner ? '' : data.listingName) + '" class="invisible"></button>';
              $('.bookings').prepend(button);
              $('#btn' + bookingId).trigger("click");
            }
          } else {
            bootboxConfig.message = 'Sorry, you can no longer review this booking. The review window has closed.';
            bootbox.alert(bootboxConfig);
          }
        } else {
          bootboxConfig.message = 'You have already written a review for this booking.';
          bootbox.alert(bootboxConfig);
        }
      } else {
        bootboxConfig.message = 'Sorry, booking not found.';
        bootbox.alert(bootboxConfig);
      }
    });
  }
});
