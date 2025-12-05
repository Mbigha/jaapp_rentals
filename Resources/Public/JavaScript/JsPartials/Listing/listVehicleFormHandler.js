
// Setup Google Maps place Autocomplete
function mapsPlaceAutocomplete () {
  if (typeof google !== 'undefined') {
    let formElement = document.querySelector('#listCarForm-7');
    google.maps.event.addDomListener(window, 'load', function (){
      let locationNameField = $('#listCarForm-7-location-name');
      let latitudeField = $('#listCarForm-7-latitude');
      let longitudeField = $('#listCarForm-7-longitude');
      const input = document.getElementById("listCarForm-7-car-location");
      const options = {
        componentRestrictions: {country: 'cm'}
      };
      const autocomplete = new google.maps.places.Autocomplete(input, options);
      autocomplete.setFields(["geometry", "name"]);

      autocomplete.addListener("place_changed", () => {
        const place = autocomplete.getPlace();

        if (!place.geometry) {
          locationNameField.val(place.name);
        } else {
          const location = place.geometry.location;
          latitudeField.val(location.lat());
          longitudeField.val(location.lng());
          locationNameField.val(place.name);
          wrongLocationSelectedElement.classList.add('d-none');
          if (formElement) {
            formElement.setAttribute('onsubmit', 'return true');
          }
        }
      });

      // $("#pickupDropoffLocations").on("focus", ".location", function(){
      //   let locationAutocomplete = new google.maps.places.Autocomplete(this, options);
      //   locationAutocomplete.addListener('place_changed');
      // });

    });

    let longitudeElement = document.querySelector('.longitude'),
      locationElement = document.querySelector('.vehicle-location'),
      wrongLocationSelectedElement = document.querySelector('#wrongLocationSelectedText');
    locationElement.addEventListener('change', event => {
      wrongLocationSelectedElement.classList.remove('d-none');
      if (formElement) {
        formElement.setAttribute('onsubmit', 'return false')
      }
    });

    locationElement.addEventListener('focus', event => {
      event.currentTarget.select();
    });
  }
}
window.mapsPlaceAutocomplete = mapsPlaceAutocomplete;

$(document).ready(function(){

  // Format price with punctuation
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

        // let valueWithoutComma = currentValue.replace(',', '');
        // return valueWithoutComma.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ',');
      });
    }
    $('#listCarForm-7-price-per-day').keyup(formatNumber);
  }

  // Get Vehicle model for selected
  // getVehicleModelForSelectedVehicleMake();
  // function getVehicleModelForSelectedVehicleMake() {
  //   let vehicleModelField = $("#listCarForm-7-vehicle-model");
  //   $("#listCarForm-7-vehicle-mark").change(function(){
  //     $.ajax({
  //       url: '/?type=5000',
  //       data: 'markId=' + $("#listCarForm-7-vehicle-mark option:checked").val(),
  //       success: function (result){
  //         vehicleModelField.empty();
  //         vehicleModelField.append(result);
  //       },
  //       error: function (jqXHR, textStatus, errorThrow){
  //         // console.log('Ajax request - ' + textStatus + ': ' + errorThrow);
  //       }
  //     });
  //   });
  // }

  // CKEditor Setup
  setupCKEditor();
  function setupCKEditor() {
    // let element = document.getElementById("listCarForm-7-car-description");
    document.querySelectorAll('.rich-text').forEach(element => {
      CKEDITOR.replace(element.id, {
        height: 150,
        removeButtons: 'PasteFromWord',
        contentsCss: "body {font-size: 1rem;}"
      });
    });
  }

  // Auto scroll to top of page after browser has automatically scrolled
  // to a section (element with the listCarForm-7 id)
  setTimeout(function () {
    window.scrollTo(0, 0);
  }, 500);
});
