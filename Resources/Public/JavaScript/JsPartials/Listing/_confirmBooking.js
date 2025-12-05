
export default function (){
  $('.confirmBookingBtn').click(function() {
    let url = $('#confirmBookingUrl').val();
    $.post(url, function(response) {
      let circleLoader = $('.circle-loader'),
        checkMark = $('.checkmark'),
        modalFooter = $('#modal-footer-succesfull'),
        processStatusMessage = $('.process-status-message'),
        bookingSuccessfulText = $('#bookingSuccessfulText').text(),
        resultMessage = $('.result-message');

      response = JSON.parse(response);
      circleLoader.addClass('load-complete');
      processStatusMessage.text(response.statusMessage);
      resultMessage.html(response.message)
      if (response.status == 'success') {
        checkMark.addClass('d-block');
        modalFooter.removeClass('d-none');
      } else {
        $('.failed-icon').removeClass('d-none');
        $('#closeConfirmation').removeClass('d-none');
      }
    });
  });
}
