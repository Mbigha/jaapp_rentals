
$(document).ready(function (){
  let rating = 0, bookingId, button;

  $('#reviewModal').on('show.bs.modal', function (event) {
    button = $(event.relatedTarget) // Button that triggered the modal
    var modal = $(this)

    let listingName = button.data('listing'),
      subject = button.data('subject')
    bookingId = button.data('id');
    setReviewModalContent(listingName, subject, modal);
  });

  function setReviewModalContent(listingName, subject, modal) {
    let message = '';
    if (listingName){
      message = "Write a review about renting " + subject + "'s " + listingName;
    } else {
      message = "Write a review about renting to " + subject;
    }
    modal.find('.modal-title').text(message)
  }

  // Changes color of review stars when clicked and sets rating value.
  $(document).on('click', '.starRating', function (){
    rating = $(this).data('rating');

    $('.reviewStarRating .starRating').removeClass('fa-star text-warning').addClass('fa-star-o');
    for (var count = 1; count <= rating; count++) {
      $('#starRating'+count).removeClass('fa-star-o').addClass('text-warning fa-star');
    }
  });

  // Submits review and updates the review status of the booking in the frontend
  $('.submitReview').click(function (){
    $('.ratingFormError').hide();
    let url = $('#createReviewUrl').val(), badge,
      content = $('#reviewContent').val();

    if (rating > 0 && content != '') {
      $.ajax({
        url: url,
        type: 'POST',
        data: {
          rating: rating,
          bookingId: bookingId,
          content: content,
        },
        success: function(response){
          let ajaxReviewStatusBadge = button.siblings('.ajaxReviewStatusBadge'),
            reviewStatus,
            reviewStatusBadge = $('.reviewStatusBadge');
          button.remove();

          switch (response) {
            case 'waitingOwner':
              reviewStatus = $('#waitingOwner').text();
              $('.waitingOwnerReviewSuccessMessage').show(0).delay(8000).fadeOut();
              break;
            case 'waitingGuest':
              reviewStatus = $('#waitingGuest').text();
              $('.waitingGuestReviewSuccessMessage').show(0).delay(8000).fadeOut();
              break;
            case 'reviewVisible':
              reviewStatus = $('#reviewVisible').text();
              $('.reviewVisibleSuccessMessage').show(0).delay(8000).fadeOut();
              break;
            default:
          }
          if (reviewStatusBadge.length) {
            reviewStatusBadge.remove();
          }
          ajaxReviewStatusBadge.text(reviewStatus);
        }
      });
      $('#reviewModal').modal('hide');
    } else {
      if (rating == 0) {
        $('.star-error').show();
      }
      if (content == '') {
        $('.content-error').show();
      }
    }

  });
});
