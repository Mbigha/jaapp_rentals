import displayAlert from './_displayAlert.js'

// Handles the Ajax request when a vehicle owner rejects a booking.
export default function () {
  const modalText = $('#rejectModalText').text(),
    bookingRejectedMessage = $('#bookingRejectedMessage').html(),
    confirmText = $('#confirmText').text(),
    cancelText = $('#cancelText').text(),
    confirmationText = $('#confirmationText').text();

  $('.reject').on('click', function (){
    let el = this,
      bookingId = $(this).data('id'),
      url = $('#rejectBookingUrl').val();

    bootbox.confirm({
      title: confirmationText,
      message: modalText,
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
                let parent = $(el).closest('.booking');
                parent.css('background','tomato');
                parent.fadeOut(800,function(){
                  $(this).remove();
                });
                displayAlert(bookingRejectedMessage)
              }
            }
          });
        }
      }
    });
  });
}
