
import dateTimePickerHandler from './_dateAndTimePickerHandler.js'
import confirmBooking from './_confirmBooking.js'
import pageSectionNav from './_pageSectionNav.js'
import { checkAvailability } from './_checkVehicleAvailability.js'
import sendMessage from '../Conversation/_sendMessage.js'

dateTimePickerHandler();
checkAvailability();
pageSectionNav();
sendMessage();

// Listing location pin
function initMap() {
  let latitude = document.getElementById("latitude").value,
    longitude = document.getElementById('longitude').value;
  const myLatLng = { lat: parseFloat(latitude), lng: parseFloat(longitude) };
  const map = new google.maps.Map(document.getElementById("carMapLocation"), {
    zoom: 15,
    center: myLatLng,
  });

  new google.maps.Marker({
    position: myLatLng,
    map,
    title: "",
  });
}
window.initMap = initMap;

// Handle slider
let slider = $('.pictureSlider'),
  slideCount = null;

$(document).ready(function(){
  slider.slick({
    prevArrow: '<div class="btn-previous btn-slider-prev">' +
      '<span class="material-symbols-sharp"> navigate_before </span>' +
      '</div>',
    nextArrow: '<div class="btn-next btn-slider-next">' +
      '<span class="material-symbols-sharp"> navigate_next </span>' +
      '</div>',
    infinite: false,
    mobileFirst: true,
  });

});

slider.on('init', function(event, slick){
  slideCount = slick.slideCount;
  setSlideCount();
  setCurrentSlideNumber(slick.currentSlide);
  $('.btn-slider-prev').hide();
});

slider.on('beforeChange', function(event, slick, currentSlide, nextSlide){
  setCurrentSlideNumber(nextSlide);
});

// Hide pagination arrows on start and end of slides
slider.on('afterChange', function(event, slick, currentSlide){
  let prevButton = $('.btn-slider-prev'),
    nextButton = $('.btn-slider-next'),
    current = currentSlide + 1;

  if (current == slick.slideCount) {
    nextButton.hide();
  } else {
    nextButton.show();
  }

  if (currentSlide == 0) {
    prevButton.hide();
  } else {
    prevButton.show();
  }
});

function setSlideCount() {
  let $el = $('.image-counter .total-image-count');
  $el.text(slideCount);
}

function setCurrentSlideNumber(currentSlide) {
  let $el = $('.image-counter .current-slide');
  $el.text(currentSlide + 1);
}

// Remove shadow on navigation
document.getElementById('main-nav').classList.add('shadow-none');

// Popover
const popoverTriggerList = document.querySelectorAll('[data-bs-toggle="popover"]')
const popoverList = [...popoverTriggerList].map(popoverTriggerEl => new bootstrap.Popover(popoverTriggerEl, {
  trigger: 'focus'
}));



// Read more/Read less
$(".readmore-link").click( function(e) {
  // record if our text is expanded
  let parent = $(e.target).parent(),
    viewMoreText = $('#viewMoreText').text(),
    viewLessText = $('#viewLessText').text()
  var isExpanded =  parent.hasClass("expand");

  parent.children('.readmore-link__text').text(viewMoreText);
  parent.children('.add-icon').removeClass('fa-minus').addClass('fa-plus');

  //close all open paragraphs
  $(".readmore-link__text").removeClass("viewMoreText");
  $('.readmore .add-icon').removeClass('fa-minus').addClass('fa-plus');
  $(".readmore.expand").removeClass("expand");
  $(".readmore-link.expand").removeClass("expand");

  // if target wasn't expand, then expand it
  if (!isExpanded){
    $(e.target).parents(".readmore").addClass("expand" );
    $(e.target).parent().addClass("expand");
    parent.children('.readmore-link__text').text(viewLessText);
    parent.children('.add-icon').removeClass('fa-plus').addClass('fa-minus');
  }
});

confirmBooking();


