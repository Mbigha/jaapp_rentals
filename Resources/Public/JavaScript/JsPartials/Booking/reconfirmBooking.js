// Handles the Ajax request when a booking is reconfirmed.

$(document).ready(function() {
  $('#bookingsTabContent').on('click', '.re-confirm', function (){
    let el = this,
      bookingId = $(this).data('id'),
      url = $('#reconfirmBookingUrl').val(),
      message = 'Do you really want to re-confirm this booking?';

    bootbox.confirm({
      message: message,
      centerVertical: true,
      callback: function (result){
        if(result){
          $.ajax({
            url: url,
            type: 'POST',
            data: { id:bookingId },
            success: function(response){
              // Removing the 'Re-confirm' button and 'To be reconfirmed' labels
              if(response == 1){
                let parent = $(el).closest('.booking');
                $(el).fadeOut(800).remove();
                parent.find('.to-be-confirmed').fadeOut(800).remove();

                $('#bookingReconfirmedMessage').show(0).delay(3500).hide(0);
              }
            }
          });
        }
      }
    });
  });

});
