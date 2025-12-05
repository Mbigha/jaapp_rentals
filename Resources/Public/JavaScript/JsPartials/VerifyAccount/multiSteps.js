var currentTab = 0; // Current tab is set to be the first tab (0)

// if (getCookie('currentTab') !== '') {
//   currentTab = parseInt(getCookie('currentTab'));
// }
var nextButton = document.getElementById("nextBtn"),
  imagePreview = document.getElementsByClassName('imagePreview')[0],
  nextBtnJquery = $('#nextBtn'),
  profileUploadField = document.getElementsByClassName('uploadFile')[0],
  form = document.getElementById('verify-form'),
  submitText = document.getElementById('submitText').innerHTML,
  previousText = document.getElementById('previousText').innerHTML,
  continueText = document.getElementById('continueText').innerHTML;

$(function () {
  var imagePreview = document.getElementsByClassName('imagePreview')[0];

  document.querySelectorAll('.tab, .step-header').forEach(element => {
    element.style.display = 'none';
  });
  showTab(currentTab); // Display the current tab
  if (currentTab == 0) {
    let existingProfilePhotoUrl = document.getElementById('existingProfilePhoto').value,
      saveButton = document.querySelector('.tab-0 .save-btn');
    if (!existingProfilePhotoUrl) {
      nextButton.disabled = !uploadValid(profileUploadField);
      saveButton.classList.add('disabled');
    }
    profileUploadField.addEventListener('change', function (e) {
      nextButton.disabled = !uploadValid(profileUploadField);
      if (uploadValid(profileUploadField) == false) {
        saveButton.classList.add('disabled');
      } else {
        saveButton.classList.remove('disabled');
      }
    });
  }

  $('#verify-form').on('change', '.tab-1 input, .tab-1 select', function (){
    activateOrDeactivateSaveAndNextButtons();
  });
});

function showTab(n) {
  // This function will display the specified tab of the form ...
  var x = document.getElementsByClassName("tab"),
    stepHeaders = document.getElementsByClassName("step-header");

  x[n].style.display = "block";
  stepHeaders[n].style.display = "block";

  nextBtnJquery.addClass('btnTab-' + currentTab)
  if (n > 0) {
    activateOrDeactivateSaveAndNextButtons()
  }

  // ... and fix the Previous/Next buttons:
  let cancelProcessButton = document.querySelector(".cancel-process");
  if (n == 0) {
    document.getElementById("prevBtn").style.display = "none";
    cancelProcessButton.style.display = 'block';
  } else {
    document.getElementById("prevBtn").style.display = "block";
    cancelProcessButton.style.display = 'none';
  }
  if (n == (x.length - 1)) {
    nextButton.innerHTML = submitText;
    nextButton.classList.add('d-none');
    document.getElementById('submitBtn').classList.remove('d-none');
  } else {
    nextButton.innerHTML = continueText;
    nextButton.classList.remove('d-none');
    document.getElementById('submitBtn').classList.add('d-none');
  }
  // ... and run a function that displays the correct step indicator:
  // fixStepIndicator(n)
}

function nextPrev(n) {
  // This function will figure out which tab to display
  var x = document.getElementsByClassName("tab"),
    stepHeaders = document.getElementsByClassName("step-header");
  // Exit the function if any field in the current tab is invalid:
  if ( (n == 1) && !validateForm()) return false;

  // Prevents saving of form data when going previous in the user verification form.
  if (n > 0) {
    if (currentTab == 0) {
      $('#tab-0-save').trigger('click');
    }
    if (currentTab == 1) {
      $('#tab-1-save').trigger('click');

      // Show all entered user data for reviewing at the last step of the user verification process
      $('.review-profile-image').css('background-image', $('.upload-profile-photo').css("background-image"));
      let givenNames = $('#given-names').val();
      $('.review-first-name').text(givenNames.split(" ")[0]);
      $('.review-last-name').text($('#surname').val());

      let formatedDate = $('#dob').val().split("-");
      $('.review-birthday').text(`${formatedDate[2]}/${formatedDate[1]}/${formatedDate[0]}`);

      let idDocument = $('#id-document').val(),
        reviewIdDoc = $('.review-id-document'),
        nicData = $('#nic-data'),
        passData = $('#pass-data');

      if (idDocument == 'nic') {
        reviewIdDoc.text($('option#nic').text());
        nicData.show();
        passData.hide();
        $('.review-nic-number').text($('#nic-number').val());

        $('.review-nic-front').css('background-image', $('.id-card-front').css("background-image"));
        $('.review-nic-back').css('background-image', $('.id-card-back').css("background-image"));
      } else {
        reviewIdDoc.text($('option#pass').text())
        nicData.hide();
        passData.show();
        $('.review-pass-number').text($('#pass-number').val());

        $('.review-pass').css('background-image', $('.passport-image').css("background-image"));
      }

      let elementToAnimateScroll = $('#idCheck1');
      if (window.innerWidth <= 576) {
        elementToAnimateScroll = $('#idCheck1Body');
      }
      $('#idCheck1Body').animate({
        scrollTop: 0
      }, 200);
    }
  }


  // Hide the current tab:
  x[currentTab].style.display = "none";
  stepHeaders[currentTab].style.display = "none";

  // Increase or decrease the current tab by 1:
  nextBtnJquery.removeClass('btnTab-' + currentTab);
  currentTab = currentTab + n;

  nextBtnJquery.addClass('btnTab-' + currentTab);
  if (currentTab < x.length) {
    activateOrDeactivateSaveAndNextButtons();
  }

  // if you have reached the end of the form... :
  if (currentTab >= x.length) {
    //...the form gets submitted:
    let dataSubmittedModal = new bootstrap.Modal('#dataSubmittedModal');
    dataSubmittedModal.show();
    return false;
  }
  // Otherwise, display the correct tab:
  showTab(currentTab);
}



function validateForm() {
  // This function deals with validation of the form fields
  var x, y, i, valid = true;
  let requiredFieldEmpty = document.querySelector('.required-field-empty');
  x = document.getElementsByClassName("tab");
  y = x[currentTab].querySelectorAll("input, select");
  // A loop that checks every input field in the current tab:
  for (i = 0; i < y.length; i++) {
    // If a field is empty...
    if (!isHidden(y[i])) {
      if ((y[i].value.trim() == "") && y[i].type != 'file') {
        // add an "invalid" class to the field:
        // y[i].className += " invalid";
        // and set the current valid status to false:

        if (requiredFieldEmpty) {
          requiredFieldEmpty.classList.remove('d-none');
        }
        valid = false;
        return valid;
      } else {
        if (requiredFieldEmpty) {
          requiredFieldEmpty.classList.add('d-none');
        }
      }

      if (y[i].type == 'file') {
        valid = uploadValid(y[i]);
        if (valid == false) {
          return valid;
        }
      }
    }
  }

  // If the valid status is true, mark the step as finished and valid:
  if (valid) {
    document.getElementsByClassName("step")[currentTab].className += " finish";
  }
  return valid; // return the valid status
}

function fixStepIndicator(n) {
  // This function removes the "active" class of all steps...
  var i, x = document.getElementsByClassName("step");
  for (i = 0; i < x.length; i++) {
    x[i].className = x[i].className.replace(" active", "");
  }
  //... and adds the "active" class to the current step:
  x[n].className += " active";
}

function uploadValid(fileUploadElement) {
  let imagePreviewUrl = '';
    imagePreview = fileUploadElement.closest('.imgUp').querySelector('.image-preview');

  imagePreviewUrl = imagePreview.style.backgroundImage.slice(4, -1).replace(/"/g, "");
  // imagePreviewUrl = document.getElementById('existingProfilePhoto').value;
  if (fileUploadElement.files.length == 0 && imagePreviewUrl != '') {
    return true;
  } else if (fileUploadElement.files.length > 0 && /^image/.test( fileUploadElement.files[0].type)) {
    return true;
  } else {
    return false;
  }
}

// Determines if an element is hidden or not.
function isHidden(el) {
  return (el.offsetParent === null);
}

// Activates or deactivates the the 'Save' and 'Next' buttons for the step.
function activateOrDeactivateSaveAndNextButtons() {
  document.getElementsByClassName('btnTab-' + currentTab)[0].disabled = !validateForm();
  if (currentTab == 1) {
    if (!validateForm()) {
      document.getElementById('tab-' + currentTab + '-save').classList.add('disabled');
    } else {
      document.getElementById('tab-' + currentTab + '-save').classList.remove('disabled');
    }
  }

  document.getElementById("tab-1-save").disabled = !validateForm();
}

// Sets the value of a cookie
function setCookie(cname, cvalue, exdays = 1) {
  const d = new Date();
  d.setTime(d.getTime() + (exdays * 24 * 60 * 60 * 1000));
  let expires = "expires="+d.toUTCString();
  document.cookie = cname + "=" + cvalue + ";" + expires + ";path=/";
}

// Gets the value of a cookie
function getCookie(cname) {
  let name = cname + "=";
  let ca = document.cookie.split(';');
  for(let i = 0; i < ca.length; i++) {
    let c = ca[i];
    while (c.charAt(0) == ' ') {
      c = c.substring(1);
    }
    if (c.indexOf(name) == 0) {
      return c.substring(name.length, c.length);
    }
  }
  return "";
}
