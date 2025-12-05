$(document).ready(function (){
  setInterval(function(){
    // updateConversationChat();
  }, 5000);

  function updateConversationChat() {
    let conversationId = $('#conversationId').val(),
      url = $('#updateConversationUrl').val();

    $.ajax({
      url: url,
      type: 'POST',
      data: {
        conversationId: conversationId,
      },
      success: function (response) {
        $('#messages').html(response);
      }
    });
  }
});
