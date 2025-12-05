jQuery(document).ready(function ($) {
    let form = $('.ajaxListingSearchForm');
    let formField = $('.searchFormField');
    let timepickerField = $('.timepicker');
    let filterField = $('.filterField');
    let resultContainer = $('#searchedListings');
    let itemsPerPageElement = $('#itemsPerPage');
    let latitudeField = $('#selectedLatitude');
    let longitudeField = $('#selectedLongitude');
    let offset;
    let service = {
        ajaxCall: function (url) {
            $.ajax({
                url: url,
                cache: false,
                beforeSend: function (xhr) {
                    resultContainer.fadeOut('fast');
                },
                success: function (result) {
                    resultContainer.html(result).fadeIn('fast');
                    $('.results-counter').text($('#resultsButtonText').text())
                }
            });
        }
    };
    form.submit(function (ev) {
        ev.preventDefault();
        resultContainer.fadeOut('fast');
        service.ajaxCall($(this));
    });

    $(document).on('click', '.ui-timepicker .ui-menu-item', function () {
      timepickerField.trigger('change');
    });

    if (latitudeField.val() != 0 && longitudeField.val() != 0) {
      formField.on('change', function () {
        if($('.location').val() && $('.pickupDate').val() && $('.returnDate').val()) {
          setTimeout(function (){
            service.ajaxCall(getUrlForAjaxRequest('ajaxListingsSearchResult'));
          }, 300);
        }
      });
    }


    // Handle Results filter
    filterField.on('change', function () {
        let requestUrl = getUrlForAjaxRequest('ajaxListingsSearchResult') + '&' + $('#filterForm').serialize();
        service.ajaxCall(requestUrl);
    });

    // Reset Filter form
    $('.resetSearchResultsFilterForm').click(function (){
      // Reset price range and related texts
      $('#priceRangeChanged').val(0);
      $('.price-range-amt').text('');
      $('#comparisonText').text($('#allPricesText').text());

      // Reset 'Features' and 'Type of vehicle' selected options
      $('.vehicle-filter-item').removeClass('active');

      $("#filterForm").trigger("reset");

      let requestUrl = getUrlForAjaxRequest('ajaxListingsSearchResult') + '&' + $('#filterForm').serialize();
      service.ajaxCall(requestUrl);
      // $('.filterField').trigger("change");
    });

    // Handles infinite scrolling
    $(window).on("scroll", function() {
        // if (jQuery.browser.mobile) {
        //     // Code for mobile version
        // } else {
            if ($(document).scrollTop() >= 170) {
                offset = Number($('#offset').val()) + Number(itemsPerPageElement.val());
                if (offset <= Number($('#totalCount').val())) {
                    $('#offset').val(offset);

                    $.ajax({
                        url: getUrlForAjaxRequest('infiniteScrollItems') + '&' + $('#filterForm').serialize(),
                        data: {offset: offset},
                        type: "POST",
                        cache: false,
                        beforeSend: function (xhr) {
                            $('#loading').removeClass("d-none");
                        },
                        success: function (result) {
                            $('#loading').addClass("d-none");
                            $('.results-card:last').after(result).show().fadeIn('slow');
                        }
                    });
                }
            }
        // }
    });

    function getUrlForAjaxRequest(actionName) {
        let pluginUrlArgument = 'tx_jaapprentals_rentals';
        let url = '/?' + pluginUrlArgument + '[location]=' + encodeURIComponent($('.location').val()) +
            '&' + pluginUrlArgument + '[pickupDate]=' + encodeURIComponent($('.pickupDate').val()) +
            '&' + pluginUrlArgument + '[returnDate]=' + encodeURIComponent($('.returnDate').val()) +
            '&' + pluginUrlArgument + '[longitude]=' + encodeURIComponent($('#selectedLongitude').val()) +
            '&' + pluginUrlArgument + '[latitude]=' + encodeURIComponent($('#selectedLatitude').val()) +
            '&' + pluginUrlArgument + '[pickupTime]=' + encodeURIComponent($('.pickup-time').val()) +
            '&' + pluginUrlArgument + '[dropoffTime]=' + encodeURIComponent($('.dropoff-time').val()) +
            '&' + pluginUrlArgument + '[action]=' + actionName +
            '&' + pluginUrlArgument + '[controller]=CarListing' +
            '&type=5050';

        return url;
    }
});
