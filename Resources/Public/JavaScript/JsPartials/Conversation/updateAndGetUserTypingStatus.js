$(document).ready(function (){
  // setInterval(function(){
  //   getUserTypingStatus()
  // }, 6000);

  let conversationId = $('#conversationId').val(),
    toUserId = $('#toUserId').val(),
    url = $('#updateUserTypingStatus').val();

  $('#message').on('focus blur', function (event) {
    let isTypingStatus, data;
    if (event.type == 'focus') {
      isTypingStatus = 'yes';
    }
    if (event.type == 'blur') {
      isTypingStatus = 'no';
    }
    data = {
      conversationId: conversationId,
      isTyping: isTypingStatus,
    }
    $.post(url, data);

    getUserTypingStatus();
  });


  function getUserTypingStatus() {
    let url = $('#fetchUserTypingStatus').val(),
      text = $('#userIsTypingText').text(),
      typingStatusElement = $('#typingStatus-conv-' + conversationId +'-user-' + toUserId),
      data = {
        conversationId: conversationId,
        toUserId: toUserId
      };

    $.post(url, data, function (response){
      if (response == 'yes') {
        typingStatusElement.text(text);
      } else {
        typingStatusElement.text('');
      }
    });
  }


});
