
formatPriceWithPunctuation();
function formatPriceWithPunctuation() {
  let formatNumber = function (){
    $(this).val(function(n, currentValue){
      let value = parseInt(currentValue.replaceAll(',', ''));
      if (value) {
        return value.toLocaleString('en-US');
      } else {
        return '';
      }
    });
  }

  $('#listingPrice').keyup(formatNumber);
}

// Handle update of listing data
const listingUpdateUrl = document.getElementById('listingUpdateUrl').value,
  dataUpdatedTextSuccessfully = document.getElementById('dataUpdatedText').innerText,
  wrongLocationSelectedElement = document.getElementById('wrongLocationSelectedText');
let alert = document.querySelector('.main-alert'),
  tab = document.querySelector('.tab-pane.active');

// Save fields in Vehicle Info tab
document.getElementById('vehicleInfo-apply').addEventListener('click', event => {
    event.preventDefault();
    if (!wrongLocationSelectedElement.classList.contains('d-none')) {
      document.querySelector('#editVehicleDetails').scrollTo({top: 0, behavior: 'smooth'});
    } else {
      submitFormData('vehicleInfo');
    }
});

// Save fields in 'Edit rules' tab
document.getElementById('rulesApply').addEventListener('click', event => {
  event.preventDefault()
  submitFormData('rules');
});

// Save fields in 'images' tab
document.getElementById('imagesApply').addEventListener('click', event => {
  event.preventDefault()
  submitFormData('images');
});

async function updateData(url = '', formData = new FormData()) {
  $("#overlay").fadeIn(300);
  const response = await fetch(url, {
    method: 'POST',
    cache: "no-cache",
    body: formData
  })
  return response.json();
}


document.querySelectorAll('.revert-btn').forEach(element => {
  element.addEventListener('click', event => {
    event.preventDefault();
    document.querySelectorAll('form').forEach(element => {
      element.reset();
    });
    if (event.currentTarget.id == 'vehicleInfo-apply') {
      CKEDITOR.instances.editVehicleDescription
        .setData(document.getElementById('editVehicleDescription').value)
      wrongLocationSelectedElement.classList.add('d-none');
    }

    if (event.currentTarget.id == 'rulesRevert') {
      CKEDITOR.instances.additionalRules
        .setData(document.getElementById('additionalRules').value)
    }
  });
});

function submitFormData(tabName) {
  let formData = new FormData(),
    tab = document.querySelector('.tab-pane[data-name="' + tabName + '"]'),
    textareaData = '',
    files;

  tab.querySelectorAll('.form-field').forEach(element => {
    formData.append(element.getAttribute('name'), element.value);
  });
  tab.querySelectorAll('.form-radio:checked').forEach(element => {
    formData.append(element.getAttribute('name'), element.value);
  });
  tab.querySelectorAll('.form-feature:checked').forEach(element => {
    formData.append(element.getAttribute('name'), element.value);
  });

  // Adding selected images to form data
  if (tab.querySelector('[type=file]')) {
    let fileField = tab.querySelector('[type=file]'),
      newlyuploadedPicturesDataElement = tab.querySelector('#newlyUploadedPictures');
    files = tab.querySelector('[type=file]').files;
    for (let i = 0; i < files.length; i++) {
      let file = files[i];
      formData.append('pictures[]', file);
    }
    formData.append('preloadedPictures', tab.querySelector('#preloadedPictures').value);
    formData.append('newlyuploadedPicturesSortData', newlyuploadedPicturesDataElement.value);

    // Reset fields
    tab.querySelector('[type=file]').value = "";
    newlyuploadedPicturesDataElement.value = "";
  }

  if (tabName == 'vehicleInfo') {
    textareaData = CKEDITOR.instances.editVehicleDescription.getData();
  }
  if (tabName == 'rules') {
    textareaData = CKEDITOR.instances.additionalRules.getData();
  }
  formData.append('textarea', textareaData);
  formData.append('listingId', document.getElementById('listingId').value);
  formData.append('tab', tabName);

  updateData(listingUpdateUrl, formData)
    .then((data) => {
      $("#overlay").fadeOut(300);
      alert.querySelector('#alertContent').innerHTML = dataUpdatedTextSuccessfully;
      alert.classList.remove('d-none');
      setTimeout(function () {
        alert.classList.add('d-none');
      }, 5000)
    });
}


