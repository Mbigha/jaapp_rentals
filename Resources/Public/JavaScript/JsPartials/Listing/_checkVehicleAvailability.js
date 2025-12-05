
export function checkAvailability() {
  checkListingAvailability();
  $('.pickupDate, .pickup-time, .dropoffDate, .dropoff-time').change(function (){
    setTimeout(checkListingAvailability, 100)
  });
}

// Function to check the availability of a listing within a pickup and dropoff period.
export function checkListingAvailability() {
  let pickupDate, dropoffDate, pickupTime, dropoffTime;
   if (detailsContainerLargeScreenIsDisplayed()) {
       pickupDate = $('.pickupDateMd');
       dropoffDate = $('.dropoffDateMd');
       pickupTime = $('.pickup-time-md');
       dropoffTime = $('.dropoff-time-md');
   } else {
       pickupDate = $('.pickupDate');
       dropoffDate = $('.dropoffDate');
       pickupTime = $('.pickup-time');
       dropoffTime = $('.dropoff-time');
   }

  let data = {
      pickupDate: pickupDate.val(),
      pickupTime: pickupTime.val(),
      dropoffDate: dropoffDate.val(),
      dropoffTime: dropoffTime.val(),
      listingId: $('#listingId').val(),
      price: $('#pricePerDay').val(),
    },
    url = $('#checkListingAvailabilityUrl').val(),
    bookBtn = $('.bookBtn'),
    bookUrl = bookBtn.attr('href');

  $.post(url, data, function (response){
    response = JSON.parse(response);
    if (response.availability == 'not-available') {
      $('#listingNotAvailableMessage, .listingNotAvailableMessage').removeClass('d-none');
      bookBtn.addClass('d-none');
    } else {
      $('#listingNotAvailableMessage, .listingNotAvailableMessage').addClass('d-none');
      bookBtn.removeClass('d-none');
    }

    // Set updated number of days and total price for the trip
    $('.trip-days-count').text(response.numberOfDays);
    $('.trip-amount').text(response.total.toLocaleString('en-US'));
    if (response.numberOfDays == 1) {
      $('.dayString').text($('#dayText').text());
    } else {
      $('.dayString').text($('#dayTextPlural').text())
    }

    // Set pickup and dropoff date and times
    $('.pickup-time-text').text(pickupTime.val());
    $('.dropoff-time-text').text(dropoffTime.val());
    $('.dropoff-date-text').text(modifyDateStructure(dropoffDate.val()));
    $('.pickup-date-text').text(modifyDateStructure(pickupDate.val()));
  });
}

function modifyDateStructure(date) {
  let parts = date.split('/');
  return parts[1] + '/' + parts[0] + '/' + parts[2];
}

function detailsContainerLargeScreenIsDisplayed() {
  return ($('.detailsContainer__large-screen').css('display') != 'none')
}
