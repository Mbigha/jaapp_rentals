// Setting up of Google Maps Places API for location suggestion

$( function() {
    let locationField = $('.location'),
        currentLocationOption = $('.currentLocation'),
        suggestedLocation = $('.locationSuggestions__suggestion'),
        locationSuggestions = $('.locationSuggestions'),
        latitudeField = $('#selectedLatitude'),
        longitudeField = $('#selectedLongitude'),
        locationPredictions = [],
        currentLocationSelected = $('#currentLocationSelected');
    let map = new google.maps.Map(document.getElementById('map'));
    const minCharsLengthToSuggestNonGoogleMapsLocations = 4;


    // Handle fetching of user current location
    const options = {
        enableHighAccuracy: true
    };
    let errorHandler = (error) => {
        let errorMessage = document.getElementById('locationAccessDeniedError').value;
        if (error.code == error.PERMISSION_DENIED){
            bootbox.alert({
                title: capitalize(document.getElementById('errorModalHeader').value),
                message: errorMessage,
            });
            locationField.val('');
        }
    }
    let getLocationCoordinates = (position) => {
        $("#selectedLongitude").val(position.coords.longitude);
        $("#selectedLatitude").val(position.coords.latitude);
        $('.location').attr("value", currentLocationOption.data('value'));
        $('.locationSuggestions').addClass("d-none");
    }
    if ('geolocation' in navigator) {
        currentLocationOption.click(() => {
            navigator.geolocation.getCurrentPosition(getLocationCoordinates, errorHandler, options);
        });
        currentLocationOption.click(function (){
          currentLocationSelected.val(1);
          console.log(currentLocationSelected.val());
        })
    } else {
        currentLocationOption.addClass("d-none");
    }
    // End fetching user current location


    locationField.on("focus", function(){
        $(this).siblings('.locationSuggestions').removeClass("d-none");
        $(this).select();
    });

    // Closes location select dropdown when user clicks out of location select field
    $(document).on('click', function (event){
      if (event.target.id !== 'car-location' || event.target.classList.contains('locationSuggestions__suggestion') ) {
        $('.locationSuggestions').addClass("d-none");
        if (!event.target.classList.contains('currentLocation')) {
          if (currentLocationSelected.val() == 1) {
            currentLocationSelected.val(0);
          }
        }
      }
    })
    locationSuggestions.on('click', ".locationSuggestions__suggestion", function(){
        locationField.val($(this).data('value')).trigger('change');
        $(this).parents('.locationSuggestions').addClass("d-none");
    });
    $('.location').on('change', function (e){
      let field = $(this);

      setTimeout(function (){
        let locationError = $('.location-error').text();
        if (!(locationPredictions.includes(field.val())) && (currentLocationSelected.val() == 0)) {
          console.log(currentLocationSelected.val());
          bootbox.alert({
            title: capitalize(document.getElementById('errorModalHeader').value),
            message: locationError,
          });

          latitudeField.val(0);
          longitudeField.val(0)
          $('.listingSearchForm').attr('onsubmit', 'return false');
        } else {
          $('.listingSearchForm').attr('onsubmit', 'return true');
        }
      }, 300);
    });

  function capitalize(word) {
    return word[0].toUpperCase() + word.slice(1).toLowerCase();
  }

    // Autosuggestion for non Google Map locations
    // let nonGoogleMapsLocations = [
    //     "ActionScript",
    //     "AppleScript",
    //     "Asp",
    //     "BASIC",
    //     "C",
    //     "C++",
    //     "Clojure"
    // ];
    // for (let i = 0; i < 50000; i++) {
    //     nonGoogleMapsLocations.push('abc' + i);
    // }

    // Get non Google Maps location suggestions
    // $(".listingSearchForm").on("keyup", ".location", function(){
    //     let fieldValue = $(this).val();
    //     if (fieldValue.length >= minCharsLengthToSuggestNonGoogleMapsLocations) {
    //         let results = $.ui.autocomplete.filter(nonGoogleMapsLocations, fieldValue),
    //             elements = '', slicedSuggestions;
    //
    //         slicedSuggestions = results.slice(0, 4);
    //         slicedSuggestions.forEach((item) => {
    //             elements += "<li class='locationSuggestions__suggestion' data-value='" + item + "'>" + item + "</li>"
    //         });
    //         $(".locationSuggestions__nonGoogleMapsSuggestions").empty().append(elements);
    //     }
    //
    //     if (fieldValue.length == 0){
    //         $(this).next().find('.locationSuggestions__nonGoogleMapsSuggestions').empty();
    //     }
    // });

    // Get Google maps locations suggestions
    $(".listingSearchForm").on("keyup click", ".location", function(){
        let fieldValue = $(this).val();
        let service = new google.maps.places.AutocompleteService(),
            elements = '', slicedPredictions;
        if (fieldValue.length > 0) {
            service.getPlacePredictions({ input: fieldValue, componentRestrictions: {country: 'cm'} }, function(predictions, status) {
                if (status == google.maps.places.PlacesServiceStatus.OK) {
                    predictions.forEach((item) => {
                      locationPredictions.push(item.description);
                        elements += "<li class='locationSuggestions__suggestion mapsLocation' " +
                            "data-value='" + item.description + "' data-placeid='" + item.place_id + "' >" +
                            item.description +
                            "</li>";
                    });
                    $(".locationSuggestions__googleMapsSuggestions").empty().append(elements);
                }
            });
        }
        if (fieldValue.length == 0){
            $(this).next().find('.locationSuggestions__googleMapsSuggestions').empty();
        }
    });

    $('.locationSuggestions__googleMapsSuggestions').on("click", ".mapsLocation", function (){
        let placeId = $(this).data('placeid'), request, service;
        request = {
            placeId: placeId,
            fields: ["geometry"],
        };
        service = new google.maps.places.PlacesService(map);
        service.getDetails(request, (place, status) => {
            if (status === google.maps.places.PlacesServiceStatus.OK) {
                latitudeField.val(place.geometry.location.lat());
                longitudeField.val(place.geometry.location.lng());
            }
        });
    });
});









