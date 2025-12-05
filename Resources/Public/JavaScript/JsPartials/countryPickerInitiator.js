
$( document ).ready(function() {
  let jsonFile = document.getElementById('countryCodesJsonFile').value,
    phoneNumberElement = document.querySelector('.country-code-selector__phone'),
    username = document.getElementById('username');

  $("#countryPhoneCode").CcPicker({
    "countryCode": "cm",
    dataUrl: jsonFile
  });

  if (username) {
    document.querySelector('.country-code-selector__phone').addEventListener('change', event => {
      let countryCode = document.getElementById('countryPhoneCode_phoneCode').value;
      username.value = countryCode + '' + event.currentTarget.value;
    });

    $(document).on('click','.cc-picker-code-list li', function(){
      let countryCode = $(this).children('.cc-picker-code').text();
      username.value = countryCode + '' + phoneNumberElement.value;
    })
  }

});
