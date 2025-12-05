
$(document).ready(function() {
  let yearPresetValue = $('#vehicle-year-hidden').val(),
    makePresetValue = $('#vehicle-mark-hidden').val(),
    modelPresetValue = $('#vehicle-model-hidden').val(),
    colorPresetValue = $('#vehicle-color-hidden').val(),
    yearList = $('.yearList'),
    vehicleMake = $('.vehicle-make'),
    vehicleModel = $('.vehicle-model'),
    vehicleColor = $('.colorField');

  $('.select2-field').select2();

  //Create a variable for the CarQuery object.  You can call it whatever you like.
  let carqueryApi = "https://www.carqueryapi.com/api/0.3/"
  let presetYear = new Date(),
    vehicleYearElement = $('.vehicle-year');

  initializeVehicleYear();
  vehicleYearElement.change(function (){
    let selectedYear = $(this).val();
    $.getJSON(carqueryApi+"?callback=?", {cmd:"getMakes", year:selectedYear}, function(data) {
      //The 'data' variable contains all response data.
      let makes = data.Makes,
        makesData = [],
        option;

      for (var i = 0; i < makes.length; i++)
      {
        option = {id: makes[i].make_display, text: makes[i].make_display};
        if (selectedYear == yearPresetValue) {
          if (makePresetValue == makes[i].make_display) {
            option.selected = true;
          }
        }
        makesData.push(option);
      }
      if (makesData.length && (selectedYear != yearPresetValue)) {
        makesData[0].selected = true;
      }
      $('.vehicle-make').select2({
        data: makesData
      })
      $('.vehicle-make').trigger('change');
      $('#vehicle-year-hidden').val(selectedYear);
    });
  });

  $('.vehicle-make').change(function (){
    let selectedMake = $(this).val(),
      selectedYear = $('.vehicle-year').val();

    $('#vehicle-mark-hidden').val(selectedMake);
    $.getJSON(carqueryApi+"?callback=?", {cmd:"getModels", year:selectedYear, make:selectedMake.toLowerCase()}, function(data) {
      //The 'data' variable contains all response data.
      let models = data.Models,
        modelsData = [],
        modelName, option;

      for (var i = 0; i < models.length; i++) {
        modelName = models[i].model_name;
        option = {id: modelName, text: modelName};
        if (selectedMake == makePresetValue) {
          if (modelPresetValue == modelName) {
            option.selected = true;
          }
        }
        modelsData.push(option);
      }
      if (modelsData.length && (selectedMake != makePresetValue)) {
        modelsData[0].selected = true;
      }
      $('.vehicle-model').select2({
        data: modelsData
      })
      $('.vehicle-model').trigger('change');
    });
  });

  $('.vehicle-model').change(function (){
    let selectedModel = $(this).val();
    $('#vehicle-model-hidden').val(selectedModel);
  });

  $('.colorField').change(function (){
    let selected = $(this).val();
    $('#vehicle-color-hidden').val(selected);
  });
  presetSelectFieldValues()


  function initializeVehicleYear() {
    let years = [],
      option;
    for (let i = new Date().getFullYear(); i > 1990; i--)
    {
      option = {id: i, text: i};
      if (yearPresetValue == i) {
        option.selected = true;
      }
      years.push(option)
    }
    $('.yearList').select2({
      data: years
    })
  }

  function presetSelectFieldValues() {
    if (yearPresetValue) {
      yearList.val(yearPresetValue);
      yearList.trigger('change');
    }

    if (colorPresetValue) {
      vehicleColor.val(colorPresetValue);
      vehicleColor.trigger('change');
    }
  }
});
