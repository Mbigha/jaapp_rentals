
export default function (){
  $(document).ready(function (){
    let sendMessageElement = $('#sendMessage'),
      messages = $('#messages'),
      messageModalBody = document.getElementById('modal-body-messageHost'),
      messageModalBodyJquery = $('#modal-body-messageHost'),
      messageModal = document.getElementById('messageHostModal');

    scrollToLastMessage();

    sendMessageElement.click(function (){
      let messageElement = $('#message'),
        conversationId = $('#conversationId').val(),
        url = $('#createMessageUrl').val();

      if (messageElement.val().trim() !== '') {
        $('.messageError').hide();
        $.ajax({
          url: url,
          type: 'POST',
          data: {
            conversationId: conversationId,
            message: messageElement.val(),
            receiverId: $('#toUserId').val(),
            listingId: $('#listingId').val(),
          },
          success: function (response) {
            messages.html(response);
            scrollToLastMessage();
            messageElement.val('').focus();
            if ($('.prevConvoId').length) {
              $('.prevConvoId').remove();
            }
          }
        });
      } else {
        $('.messageError').show();
      }
    })

    // Submit message on press Enter button when user typing in the message field
    $('#message').keydown(function (event) {
      if (event.which === 13) {
        event.preventDefault();
        sendMessageElement.trigger("click");
      }
    });

    // let messagesContainerWidth = messages.width();
    // $('.sendMessageWrapper').width(messagesContainerWidth);

    // Scrolls to the last message on opening of the Messages tab or the Message Host modal.
    // $('.bookingMessagesTab').on('shown.bs.tab', function (){
    //   scrollToLastMessage();
    // });
    messageModal.addEventListener('shown.bs.modal', event => {
      scrollToLastMessage();
    })


    // Scrolls to the bottom of the page.
    function scrollToLastMessage() {
      if ($('#bookingMessages').length || messageModalBodyJquery.length) {
        if (messageModalBody) {
          messageModalBodyJquery.animate({ scrollTop: messageModalBody.scrollHeight }, "fast");
        }
        messages.animate({ scrollTop: messages.height() }, "fast");
      } else {
        $(document).scrollTop($(document).height());
      }
    }
  });
}
