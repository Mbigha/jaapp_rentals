$(document).ready(function (){
  setInterval(function(){
    // updateUserOnlineStatus();
  }, 60000);

  function updateUserOnlineStatus() {
    let conversationId = $('#conversationId').val(),
      url = $('#updateUserOnlineStatus').val();

    $.ajax({
      url: url,
      type: 'POST',
      data: {
        conversationId: conversationId,
      },
      success: function (response) {
        let onlineStatusElement = $('.onlineStatus');
        if (response == 'online') {
          if (!onlineStatusElement.hasClass('online')) {
            onlineStatusElement.addClass('online')
          }
        } else if (response == 'offline') {
          if (onlineStatusElement.hasClass('online')) {
            onlineStatusElement.removeClass('online')
          }
        }
      }
    });
  }
});
