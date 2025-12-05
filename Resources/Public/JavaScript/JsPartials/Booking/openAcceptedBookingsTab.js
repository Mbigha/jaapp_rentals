$(document).ready(function (){
  let url = window.location.href;

  if (url.includes('#accepted-bookings')) {
    $('#acceptedBooking').tab('show');
  }
});
