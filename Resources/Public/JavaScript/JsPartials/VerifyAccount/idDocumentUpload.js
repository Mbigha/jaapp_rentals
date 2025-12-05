$(function () {

  $('#id-document').on('change', function (){
    setIDdocumentUploadFields();
  });
  setIDdocumentUploadFields();

  let existingNicFrontPagePhotoUrl = $('#existingNicFrontPagePhotoUrl').val(),
    existingNicBackPagePhotoUrl = $('#existingNicBackPagePhotoUrl').val(),
    existingPassportPhotoUrl = $('#existingPassportPhotoUrl').val();
  if (existingNicFrontPagePhotoUrl) {
    $('.tab-1 .id-card-front')
      .css("background-image", "url(" + existingNicFrontPagePhotoUrl + ")")
      .empty();
    $('.id-front-reupload').removeClass('d-none');
  }
  if (existingNicBackPagePhotoUrl) {
    $('.tab-1 .id-card-back')
      .css("background-image", "url(" + existingNicBackPagePhotoUrl + ")")
      .empty();
    $('.id-back-reupload').removeClass('d-none');
  }
  if (existingPassportPhotoUrl) {
    $('.tab-1 .pass-preview')
      .css("background-image", "url(" + existingPassportPhotoUrl + ")")
      .empty();
    $('.passport-reupload').removeClass('d-none');
  }

  $('#tab-1-save').click(function (event){
    if (!$('.btnTab-1').prop('disabled')) {
      event.preventDefault();
      let formData = new FormData(),
        savingText = $('#savingText').text(),
        dataSavedSuccessfullyText = $('#dataSavedSuccessfullyText').text(),
        successMessageElement = $('#tab-1-success-message');

      if ($('#id-document').val() == 'nic') {
        let idFrontpageFiles = $('.id-front-page')[0].files,
          idBackpageFiles = $('.id-back-page')[0].files;

        formData.append('idFrontPage', idFrontpageFiles[0]);
        formData.append('idBackPage', idBackpageFiles[0]);
        formData.append('nicNumber', $('#nic-number').val());
      }

      if ($('#id-document').val() == 'passport') {
        let passportInfoPage = $('.passportPage')[0].files
        formData.append('passport', passportInfoPage[0]);
        formData.append('passportNumber', $('#pass-number').val());
      }
      formData.append('step', 'personalInfo');
      formData.append('givenNames', $('#given-names').val());
      formData.append('surname', $('#surname').val());
      formData.append('dob', $('#dob').val());
      formData.append('idDocument', $('#id-document').val());

      $.ajax({
        url: $('#verifyAjaxUrl').val(),
        type: 'post',
        data: formData,
        contentType: false,
        processData: false,
        beforeSend: function (){
          successMessageElement.text(savingText);
          successMessageElement.fadeIn();
        },
        success: function(response){
          successMessageElement.text(dataSavedSuccessfullyText);
          setTimeout(function() {
            successMessageElement.fadeOut("slow");
          }, 1000 );
        },
      });
    }
  });
});

function setIDdocumentUploadFields() {
  let idDocument = $('#id-document').val(),
    nicFieldsContainer = $('#nic-upload'),
    passportFieldsContainer = $('#pass-upload');

  if (idDocument == 'nic') {
    nicFieldsContainer.show();
    passportFieldsContainer.hide();
  } else {
    nicFieldsContainer.hide();
    passportFieldsContainer.show();
  }
}


