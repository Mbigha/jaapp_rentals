import displayAlert from './_displayAlert.js'

export default function () {
  const modalText = $('#approveModalText').text(),
    bookingApprovedMessage = $('#bookingApprovedMessage').html(),
    confirmText = $('#confirmText').text(),
    cancelText = $('#cancelText').text(),
    confirmationText = $('#confirmationText').text();

  $('.accept').on('click', function (){
    let el = this,
      bookingId = $(this).data('id'),
      url = $('#approveBookingUrl').val();

    bootbox.confirm({
      title: confirmationText,
      message: modalText,
      centerVertical: true,
      backdrop: true,
      buttons: {
        confirm: {
          label: confirmText,
          className: 'danger-btn'
        },
        cancel: {
          label: cancelText,
          className: 'secondary-btn'
        }
      },
      callback: function (result){
        if(result){
          $.ajax({
            url: url,
            type: 'POST',
            data: { id:bookingId },
            success: function(response){
              // Removing row from the list
              if(response == 1){
                let parent = $(el).closest('.booking'),
                  parentClone = parent.clone();

                // parentClone.find('.accept').remove();
                // parentClone.find('.badge').remove();
                // parentClone.find('.reject').text('Cancel').addClass('cancel').removeClass('reject');
                // parentClone.prependTo('.bookingsTabContent__accepted');

                parent.css('background','tomato');
                parent.fadeOut(800,function(){
                  $(this).remove();
                });
                displayAlert(bookingApprovedMessage)
              }
            }
          });
        }
      }
    });
  });
}
