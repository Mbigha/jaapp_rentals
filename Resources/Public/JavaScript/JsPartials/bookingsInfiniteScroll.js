
// Handles infinite scrolling for bookings
$(document).ready(function (){
  let offsetPending, offsetAccepted,
    url = $('#infiniteScrollForOwnerUrl').val(),
    itemsPerPageElement = $('#itemsPerPage'),
    previousLastViewedBookingsTimestamp = $('#previousLastViewedBookingsTimestamp').val();

  $('.pendingLoadMore').on("click", function() {
    if (jQuery.browser.mobile) {
      // Code for mobile version
    } else {
      // if ($(document).scrollTop() >= 177) {
        offsetPending = Number($('#offsetPending').val()) + Number(itemsPerPageElement.val());
        offsetAccepted = Number($('#offsetAccepted').val()) + Number(itemsPerPageElement.val());
        if (offsetPending <= Number($('#totalCountPending').val())) {
          $('#offsetPending').val(offsetPending);

          // Ajax request handling for 'pending' bookings
          $.ajax({
            url: url,
            data: {
              offset: offsetPending,
              type: 'pending',
              previousLastViewedBookingsTimestamp: previousLastViewedBookingsTimestamp
            },
            type: "POST",
            cache: false,
            beforeSend: function (xhr) {
              $('#loading').removeClass("d-none");
            },
            success: function (result) {
              $('#loading').addClass("d-none");
              $('.bookingsTabContent__pending .booking:last').after(result).show().fadeIn('slow');
            }
          });
        }

        if (offsetAccepted <= Number($('#totalCountAccepted').val())) {
          $('#offsetAccepted').val(offsetAccepted);

          // Ajax request handling for 'accepted' bookings
          $.ajax({
            url: url,
            data: {
              offset: offsetAccepted,
              type: 'accepted'
            },
            type: "POST",
            cache: false,
            beforeSend: function (xhr) {
              $('#loading').removeClass("d-none");
            },
            success: function (result) {
              $('#loading').addClass("d-none");
              $('.bookingsTabContent__accepted .booking:last').after(result).show().fadeIn('slow');
            }
          });
        }

      // }
    }
  });
});
