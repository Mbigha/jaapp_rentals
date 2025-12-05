import { checkListingAvailability } from './_checkVehicleAvailability.js'

export default function () {
  $('.datepickerToday, .datepickerTomorrow').click(function (){
    let offset = $(this).offset();
    if ($('.home-nav').length) {
      $('#ui-datepicker-div').offset({top: offset.top + 62, left: offset.left})
    } else {
      $('#ui-datepicker-div').offset({top: offset.top + 37, left: offset.left})
    }
  });

  // Sets initial pickup/dropoff dates
  let datepickerOption = {
    minDate: 0
  };

  if ( $('#presetPickupDate').val() ){
    $('.datepickerToday').datepicker(datepickerOption)
      .datepicker("setDate", new Date( $('#presetPickupDate').val() ));
  } else {
    $('.datepickerToday').datepicker(datepickerOption).datepicker("setDate", +1);
  }

  let date = new Date();
  if ( $('#presetDroppoffDate').val() ){
    $('.datepickerTomorrow').datepicker(datepickerOption)
      .datepicker("setDate", new Date($('#presetDroppoffDate').val()));
  } else {
    $('.datepickerTomorrow').datepicker(datepickerOption).datepicker("setDate", +3);
  }

// Setup timepicker
  $('.timepicker').timepicker({
    timeFormat: 'HH:mm',
    disableTextInput: true,
    scrollbar: true,
    change: function (time) {
      let element = $(this),
        timepicker = element.timepicker(),
        formatedTime = timepicker.format(time);

      if ($('#listingDetailPage').length) {
        setTimeout(checkListingAvailability, 100);
      }
    }
  });
  date.setHours(9, 0);
  let presetPickupTime = $('#presetPickupTime').val(),
    presetDropOffTime = $('#presetDroppoffTime').val(),
    timeComponents = '',
    droppOffTimeDate = new Date(),
    pickupTimeDate = new Date();

  if (presetDropOffTime && presetPickupTime) {
    timeComponents = presetPickupTime.split(':');
    pickupTimeDate.setHours(timeComponents[0], timeComponents[1]);

    timeComponents = presetDropOffTime.split(':');
    droppOffTimeDate.setHours(timeComponents[0], timeComponents[1]);
  } else {
    pickupTimeDate = date;
    droppOffTimeDate = date;
  }
  $('.pickup-time, .pick-up-time').timepicker('setTime', pickupTimeDate);
  $('#dropoffTime, .dropoff-time').timepicker('setTime', droppOffTimeDate);


// Keeps pickup and dropoff time fields values in sync.
  $('.listingSearchForm, .dates-edit-form').on(
    'change',
    '.pickupDateEdit, .dropoffDateEdit, #pickupTime, #dropoffTime, .pickupDate, .dropoffDate, .dropoffDateMd, .pickupDateMd',
    function (){
      let pickupDate = new Date($('.pickupDate').val());
      let pickupDateEdit = new Date($('.pickupDateEdit').val());
      let dropOffDate = new Date($('.dropoffDate').val());
      let dropOffDateEdit = new Date($('.dropoffDateEdit').val());
      let pickupDateLisitingDetailMd = new Date($('.pickupDateMd').val());
      let dropOffDateListingDetailMd = new Date($('.dropoffDateMd').val());

      if ( pickupDate.getTime() == dropOffDate.getTime()){
        let pickupTime = $('#pickupTime, .pickup-time').val();
        let dropoffTime = $('#dropoffTime, .dropoff-time').val();
        let pickuptimeHour = Number(pickupTime.split(":")[0]);
        let pickuptimeMinute = Number(pickupTime.split(":")[1]);
        let dropoffTimeHour = Number(dropoffTime.split(":")[0]);

        // $('#dropoffTime').timepicker('option', 'minTime', ++pickuptimeHour + ':' + pickuptimeMinute);
        // $('#dropoffTime').timepicker('option', 'maxTime', '23:30');
        // if ( (pickuptimeHour == dropoffTimeHour) ||
        //   (pickuptimeHour > dropoffTimeHour)
        // ){
        //   let d = new Date();
        //   d.setHours(pickuptimeHour + 1, pickuptimeMinute);
        //   $('#dropoffTime').timepicker('setTime', d);
        // }

        incrementDropOffDate(pickupDate, 1, '.dropoffDate');
      }
      if (pickupDate.getTime() > dropOffDate.getTime()){
        incrementDropOffDate(pickupDate, 1, '.dropoffDate');
      }

      if (pickupDateEdit.getTime() == dropOffDateEdit.getTime()) {
        incrementDropOffDate(pickupDateEdit, 1, '.dropoffDateEdit');
      }
      if (pickupDateEdit.getTime() > dropOffDateEdit.getTime()){
        incrementDropOffDate(pickupDateEdit, 1, '.dropoffDateEdit');
      }


      if (pickupDateLisitingDetailMd.getTime() == dropOffDateListingDetailMd.getTime()) {
        incrementDropOffDate(pickupDateLisitingDetailMd, 1, '.dropoffDateMd');
      }
      if (pickupDateLisitingDetailMd.getTime() > dropOffDateListingDetailMd.getTime()){
        incrementDropOffDate(pickupDateLisitingDetailMd, 1, '.dropoffDateMd');
      }

      function incrementDropOffDate(date, increment, selector) {
        let dropoffDateElement = $(selector);
        date.setDate(date.getDate() + increment);
        dropoffDateElement.datepicker().datepicker('setDate', date);
        dropoffDateElement.blur();
      }
    });
}
