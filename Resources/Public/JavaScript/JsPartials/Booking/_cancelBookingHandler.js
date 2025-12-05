// Handles the Ajax request when a guest cancels a booking.
// Handles cancellation of both 'pending' and 'accepted' bookings

import displayAlert from './_displayAlert.js'

export default function () {
  const modalText = $('#cancelModalText').text(),
    bookingCanceledMessage = $('#bookingCanceledMessage').html(),
    confirmText = $('#confirmText').text(),
    cancelText = $('#cancelText').text(),
    confirmationText = $('#confirmationText').text(),
    cancelledText = $('#cancelledText').text();

  $(document).ready(function() {
    $('.cancel').on('click', function (){
      let el = this,
        bookingId = $(this).data('id'),
        url = $('#cancelBookingUrl').val(),
        message = modalText;

      if ($(this).data('hours-to-pickup') < 24) {
        message += $('#cancelConfirmedBookingNote').html();
      }

      bootbox.confirm({
        title: confirmationText,
        message: message,
        centerVertical: true,
        backdrop: true,
        buttons: {
          confirm: {
            label: confirmText,
            className: 'danger-btn'
          },
          cancel: {
            label: cancelText,
            className: 'secondary-btn'
          }
        },
        callback: function (result){
          if(result){
            $.ajax({
              url: url,
              type: 'POST',
              data: { id:bookingId },
              success: function(response){
                // Removing row from the list
                if(response == 1){
                  if ($(el).hasClass('action')) {
                    let parent = $(el).closest('.recent-booking');
                    $(el).remove();
                    parent.find('.status').text(cancelledText);
                  } else {
                    let parent = $(el).closest('.booking');
                    parent.css('background','tomato');
                    parent.fadeOut(800,function(){
                      $(this).remove();
                    });
                  }

                  displayAlert(bookingCanceledMessage)
                }
              }
            });
          }
        }
      });
    });

    // Hide any notification message after some time
    setTimeout(function (){
      $('.typo3-messages').hide();
    }, 5000)
  });
}
