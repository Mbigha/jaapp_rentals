
// Bookings for Review Load more
$(document).ready(function(){
  let row = Number($('#row').val()),
    allcount = Number($('#total').val()),
    rowperpage = Number($('#itemsPerPage').val()),
    url = $('#loadMoreBookingsForReviewUrl').val();

  if ((row + rowperpage) < allcount) {
    $('.load-more').show();
  }

  // Load more data
  $('.load-more').click(function() {
    row = row + rowperpage;

    if(row <= allcount){
      $("#row").val(row);

      $.ajax({
        url: url,
        type: 'post',
        data: {row:row},
        beforeSend:function(){
          $(".load-more").text("Loading...");
        },
        success: function(response) {
          // appending posts after last post with class="post"
          $(".booking:last").after(response).show().fadeIn("slow");
          $(".load-more").text("Load More");

          let rowno = row + rowperpage;

          // Hide the load more button if no more records available to be loaded.
          if(rowno >= allcount){
            $('.load-more').hide();
          }
        }
      });
    }
  });
});
