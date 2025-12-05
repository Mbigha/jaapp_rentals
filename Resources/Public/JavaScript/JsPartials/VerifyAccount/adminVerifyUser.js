$(function () {

  $('.verify-action-btn').click(function (event){
    event.preventDefault();
    let type = $(this).data('type'),
      message = '',
      reasonForRejection = $('#reasonForRejection').val();

    if (!reasonForRejection && type != 'accept') {
      document.querySelector('.error').classList.remove('d-none');
      return;
    }

    let data = {
      userId: $('#userId').val(),
      type: type,
      reasonForRejection: reasonForRejection
    }

    if (type == 'accept') {
      message = 'Do you really want to approve this user?'
    } else {
      message = 'Do you really want to reject this user?'
    }

    bootbox.confirm({
      message: message,
      centerVertical: true,
      callback: function (result){
        if(result){
          $.ajax({
            url: $('#adminVerifyUser').val(),
            type: 'post',
            data: data,
            success: function(response){
              $('#actionButtons').hide();
              $('#verifyActionSuccesAlert').removeClass('d-none');
              window.scrollTo({top: 0, behavior: 'smooth'});
            },
          });
        }
      }
    });
  });

  $('.verify-action-reject').click(function (event){
    event.preventDefault()
    $('.fadeToggle').fadeIn();
    event.target.classList.add('d-none');
    document.querySelector('.verify-action-btn').classList.remove('d-none');
  });
});
