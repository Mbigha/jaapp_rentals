$(document).ready(function (){
  setInterval(function(){
    updateUnreadMessagesCount()
  }, 300000);

  // Runs function on initial loading of the page.
  updateUnreadMessagesCount();

  function updateUnreadMessagesCount() {
    let url = $('#updateUnreadMessagesCountUrl').val(),
      countBadge = $('.badge.unreadMessagesCount')

    $.post(url, function (response){
      response = parseInt(response);
      countBadge.text(response);
      if (response > 0) {
        countBadge.removeClass('d-none');
      } else {
        countBadge.addClass('d-none');
      }
    });
  }


});
