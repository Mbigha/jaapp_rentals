// Navigation to sections of the Carlisting detail view

export default function (){
  $('.scroll__item-link').click(function (e) {
    e.preventDefault();

    let id = $(this).attr('href');
    let scrollTo = $(id).offset().top;

    $('html,body').animate({
      'scrollTop': scrollTo - 105
    }, 500);
  });

  $(document).scroll(function () {
    highlightSection();
  });
  highlightSection();

  function highlightSection() {
    // Where's the scroll at?
    let currentPosition = $(document).scrollTop() + 107;

    // Remove highlights from all
    $('.scroll__item-link').removeClass('active');

    // Loop over each section
    $('#jump_to_pictures, #jump_to_overview, #jump_to_amenities, #jump_to_reviews').each(function () {
      // Calculate the start and end position of the section
      let sectionStart = $(this).offset().top;
      let sectionEnd = sectionStart + $(this).height();

      let selector = '#link_' + $(this).attr('id');
      // If the current scroll lies between the start and the end of this section
      if (currentPosition >= sectionStart  && currentPosition < sectionEnd) {
        // Highlight the corresponding anchors
        $(selector).addClass('active');
      }
    });
  };
}
