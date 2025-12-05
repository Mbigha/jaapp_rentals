
$(document).ready(function (){
  $('#sendMessage').click(function (){
    let message = $('#message').val(),
      listingId = $('#listingId').val(),
      url = $('#createConversationUrl').val(),
      messageFormContainer = $('#messageForm');

    if (message !== '') {
      $.ajax({
        url: url,
        type: 'POST',
        data: {
          listingId: listingId,
          message: message,
        },
        success: function (response) {
          messageFormContainer.empty();
          messageFormContainer.html( $('#domElementsAfterConversationOpen').html() );
        }
      });

    } else {
      $('.messageError').show();
    }
  })
});
