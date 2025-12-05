
// Load more reviews for a car listing
$(document).ready(function(){
  let row = Number($('#row').val()),
    allcount = Number($('#total').val()),
    rowperpage = Number($('#itemsPerPage').val()),
    url = $('#loadMoreListingReviewsUrl').val(),
    loadMoreBtn = $(".load-more");

  if ((row + rowperpage) < allcount) {
    $('.load-more').show();
  }

  // Load more data
  loadMoreBtn.click(function(event) {
    event.preventDefault();
    row = row + rowperpage;
    let btnText = loadMoreBtn.text(),
      listingId = $('#listingId').val();

    if(row <= allcount){
      $("#row").val(row);

      $.ajax({
        url: url,
        type: 'post',
        data: {
          row: row,
          listingId: listingId,
          itemsPerPage: rowperpage
        },
        beforeSend:function(){
          loadMoreBtn.text("Loading...");
        },
        success: function(response) {
          $(".review:last").after(response).show().fadeIn("slow");
          loadMoreBtn.text(btnText);

          let rowno = row + rowperpage;

          // Hide the load more button if no more records available to be loaded.
          if(rowno >= allcount){
            loadMoreBtn.hide();
          }
        }
      });
    }
  });
});
