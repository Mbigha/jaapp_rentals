$(function () {
  let form = $('#verify-form'),
    textAfterFormSubmitCopy = $('#form-completed-message').clone().removeClass('d-none');

  $('#idCheck1Content').on('click', '#submitBtn', function (event){
    event.preventDefault();
    let formData = new FormData();

    formData.append('step', 'confirmation');

    $.ajax({
      url: $('#verifyAjaxUrl').val(),
      type: 'post',
      data: formData,
      contentType: false,
      processData: false,
      success: function(response){
        let circleLoader = $('.circle-loader'),
          checkMark = $('.checkmark'),
          modalFooter = $('#modal-footer-succesfull'),
          processStatusMessage = $('.process-status-message'),
          dataSubmittedStatusMessage = $('#dataSubmittedStatusMessage').text(),
          resultMessage = $('.result-message');

        circleLoader.addClass('load-complete');
        resultMessage.removeClass('d-none');
        processStatusMessage.text(dataSubmittedStatusMessage);
        checkMark.addClass('d-block');
        modalFooter.removeClass('d-none');
        $('#accountApprovalSteps').remove();
        $('#dataSubmittedForVerification').removeClass('d-none');
      },
    });
  });

  $('.edit-profile-photo-btn').click(function (){
    nextPrev(-1);
    nextPrev(-1);
    let photoEditPosition = $('.profile-upload-container').offset().top;
    $('#idCheck1Body').animate({
      scrollTop: photoEditPosition - 50
    }, 500)
  })

  $('.edit-personal-details-btn').click(function (){
    nextPrev(-1);
  })
});
