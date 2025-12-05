
import dateTimePickerHandler from '../Listing/_dateAndTimePickerHandler.js'

dateTimePickerHandler();
$( function() {

  $(window).keydown(function(event){
    if(event.keyCode == 13) {
      event.preventDefault();
      return false;
    }
  });

  function updateElementContent(value, elementToBeChanged) {
    elementToBeChanged.innerHTML = value;
  }

  $('.location').change(function (){
    $('.initial-search-location').text($(this).val());
  });

  $('.editPickupDate').change(function() {
    let date = new Date($(this).val());

    $('.initial-pickup-detials .dayOfWeek').text(date.toLocaleString('default', {weekday: 'short'}));
    $('.initial-pickup-time .dayOfMonth').text(("0" + date.getDate()).slice(-2));
    $('.initial-pickup-time .month').text(date.toLocaleString('default', { month: 'short' }));
  });

  $('.editDropoffDate').change(function() {
    let date = new Date($(this).val());

    $('.initial-dropoff-details .dayOfWeek').text(date.toLocaleString('default', {weekday: 'short'}));
    $('.initial-dropoff-details .dayOfMonth').text(("0" + date.getDate()).slice(-2));
    $('.initial-dropoff-details .month').text(date.toLocaleString('default', { month: 'short' }));
  });

  // Modal select2 field handler

  // Year list generator
  for (let i = new Date().getFullYear(); i > 1996; i--)
  {
    $('.yearList').append($('<option />').val(i).html(i));
  }

  let carqueryApi = "https://www.carqueryapi.com/api/0.3/",
    allText = $('#allText').text(),
    vehicleYear = 2019;
  $.getJSON(carqueryApi+"?callback=?", {cmd:"getMakes", year:vehicleYear}, function(data) {
    //The 'data' variable contains all response data.
    let makes = data.Makes;
    for (var i = 0; i < makes.length; i++)
    {
      $('.vehiclesMake').append($('<option />').val(makes[i].make_display).html(makes[i].make_display));
    }
  });

  $('.vehiclesMake').change(function (){
    let selectedMake = $(this).val();
    $.getJSON(carqueryApi+"?callback=?", {cmd:"getModels", year:vehicleYear, make:selectedMake.toLowerCase()}, function(data) {
      //The 'data' variable contains all response data.
      let models = data.Models,
        modelsData = [],
        modelName, option;

      modelsData[0] = {id: '', text: allText}
      for (var i = 0; i < models.length; i++) {
        modelName = models[i].model_name;
        option = {id: modelName, text: modelName};
        modelsData.push(option);
      }
      $('.vehicleModels').select2({
        data: modelsData,
        dropdownParent: $('#filterModal')
      })
    });
  });

  $('.select2-field').select2({
    dropdownParent: $('#filterModal')
  });

  // Color field handler
  $('.colorField').select2({
    templateResult: formatColor,
    templateSelection: formatSelectedColorDisplayedInContainerBox,
    dropdownParent: $('#filterModal')
  });

  function formatColor(color) {
    if (!color.id) {
      return color.text;
    }
    let stringArray = color.text.split("|");
    let $color = $(
      '<div class="d-flex justify-content-between align-items-center"><span>' + stringArray[0] + '</span> ' +
      '<span class="colorSelectOption --bg" style="background-color:' + stringArray[1] +'"></span></div>'
    );
    return $color;
  }

  function formatSelectedColorDisplayedInContainerBox(color) {
    if (!color.id) {
      return color.text;
    }
    let $color = $(
      '<span><span></span></span>'
    );
    // Use .text() instead of HTML string concatenation to avoid script injection issues
    let stringArray = color.text.split("|");
    $color.find("span").text(stringArray[0]);

    return $color;
  }
});

let priceRangeElement = document.querySelector('#priceRange');
if (priceRangeElement) {
  priceRangeElement.addEventListener('change', event => {
    let value = parseInt(event.currentTarget.value),
      comparisonTextElement = document.querySelector('#comparisonText'),
      priceRangeAmtElement = document.querySelector('.price-range-amt'),
      priceRangeChanged = document.querySelector('#priceRangeChanged'),
      moreThanText = document.querySelector('#moreThanText').innerHTML,
      lessThanText = document.querySelector('#lessThanText').innerHTML;

    priceRangeChanged.value = 1;
    comparisonTextElement.classList.remove('d-none');
    if (value == 10000) {
      comparisonTextElement.innerHTML = lessThanText;
    } else {
      comparisonTextElement.innerHTML = moreThanText;
    }

    priceRangeAmtElement.innerHTML = value.toLocaleString('en-US');
  });
}

document.querySelectorAll('.vehicle-filter-list .vehicle-filter-item').forEach(element => {
  element.addEventListener('click', event => {
    let elmt = event.currentTarget;
    elmt.classList.toggle('active');
    let id = elmt.dataset.checkboxId,
      checkbox = document.getElementById(id);
    if (elmt.classList.contains('active')) {
      checkbox.checked = true;
    } else {
      checkbox.checked = false;
    }

    $('#' + id).trigger('change');
  })
});

