// Hanldes the fetching of 'pending' and 'accepted' bookings on click
// of a non-active navigation Tab item

$(document).ready(function() {
  $("#pendingBookings:not('.active'), #acceptedBooking:not('.active')").click(function (){
    let el = this, url;
    if (el === $("#pendingBookings:not('.active')")){
      url = $('#getPendingBookingsUrl').val();
    } else {
      url = $('#getAcceptedBookingsUrl').val();
    }

    $.ajax({
      url: url,
      type: 'GET',
      success: function(response){
        $('#bookingsTabContent ')
      }
    });
  });
});
