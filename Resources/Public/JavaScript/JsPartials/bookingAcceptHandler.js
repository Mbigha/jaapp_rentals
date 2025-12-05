// Handles the Ajax request when a vehicle owner accepts a booking.

$(document).ready(function() {
  $('.bookingsTabContent__pending').on('click', '.accept', function (){
    let el = this,
      bookingId = $(this).data('id'),
      url = $('#approveBookingUrl').val();

    bootbox.confirm({
      message: 'Do you really want to approve this booking?',
      centerVertical: true,
      callback: function (result){
        if(result){
          $.ajax({
            url: url,
            type: 'POST',
            data: { id:bookingId },
            success: function(response){
              // Removing row from the list
              if(response == 1){
                let parent = $(el).closest('.booking'),
                  parentClone = parent.clone();

                parentClone.find('.accept').remove();
                parentClone.find('.badge').remove();
                parentClone.find('.reject').text('Cancel').addClass('cancel').removeClass('reject');
                parentClone.prependTo('.bookingsTabContent__accepted');

                parent.css('background','tomato');
                parent.fadeOut(800,function(){
                  $(this).remove();
                });

                $('.pendingBookings__badge').hide();
                $('.bookingAcceptedMessage').show(0).delay(3500).hide(0);
              }
            }
          });
        }
      }
    });
  });
});
