$(document).ready(function (){

  let conversationHeaderOffset = $('.conversationHeader').offset().top;
  $(document).scroll(function (){
    if ($(this).scrollTop() >= conversationHeaderOffset) {
      $('.conversationHeader').addClass('sticky');
    } else {
      $('.conversationHeader').removeClass('sticky');
    }
  });

  let hash = location.hash;
  if (hash !== "") {
    $('html, body').animate({
      scrollTop: $(hash).offset().top - 200
    }, 800);
  }
});
