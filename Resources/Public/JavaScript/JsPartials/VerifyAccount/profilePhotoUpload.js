$(function () {
  let existingProfilePhotoUrl = $('#existingProfilePhoto').val(),
    profilePlaceholderImageUrl = document.getElementById('profilePicPlaceholder').value,
    uploadPhotoText = $('.upload-photo-text'),
    changePhotoBtn = $('.change-photo');

  if (existingProfilePhotoUrl) {
    $('.tab-0 .upload-profile-photo')
      .css("background-image", "url(" + existingProfilePhotoUrl + ")");
    uploadPhotoText.remove();
    $('.change-photo').removeClass('d-none');
  }

  $(document).on('change', '.uploadFile', function(e){
    e.preventDefault();
    let uploadFile = $(this),
      imageSelectError = uploadFile.closest('.imgUp').find('.imageSelectError'),
      imagePreview = uploadFile.closest('.imgUp').find('.image-preview');
    let files = !!this.files ? this.files : [];
    if (!files.length || !window.FileReader) return; // no file selected, or no FileReader support

    if (/^image/.test( files[0].type)){ // only image file
      imageSelectError.addClass('d-none');
      let reader = new FileReader(); // instance of the FileReader
      reader.readAsDataURL(files[0]); // read the local file

      reader.onloadend = function(){ // set image data as background of div
        //alert(uploadFile.closest(".upimage").find('.imagePreview').length);
        uploadPhotoText.remove();
        changePhotoBtn.removeClass('d-none');
        uploadFile.closest(".imgUp").find('.image-preview')
          .css("background-image", "url("+this.result+")");
        imagePreview.removeClass('shadow-none');
      }
    } else {
      imageSelectError.removeClass('d-none');
      imagePreview.addClass('shadow-none')
    }
  });

  // Handles upload of the profile picture
  $('#tab-0-save').click(function (event){
    if (!$('.btnTab-0').prop('disabled')) {
      event.preventDefault();
      let files = $('.uploadFile')[0].files,
        formData = new FormData(),
        savingText = $('#savingText').text(),
        dataSavedSuccessfullyText = $('#dataSavedSuccessfullyText').text(),
        successMessageElement = $('#tab-0-success-message');

      formData.append('profilePhoto', files[0]);
      formData.append('step', 'profilePhoto');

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
