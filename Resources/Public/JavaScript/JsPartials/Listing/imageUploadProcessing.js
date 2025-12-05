// JS code to make use of the imageUpload plugin

let options = {
  imagesInputName: 'tx_form_formframework[listCarForm-7][vehicle-pictures]',
}

let preloadedPictures = $('#preloadedPictures'),
  newlyUploadedPicturesData = [],
  newlyUploadedPicturesElement = $('#newlyUploadedPictures');
let preloadedPicturesJson = preloadedPictures.val();
if (preloadedPicturesJson){
    options.preloaded = JSON.parse(preloadedPicturesJson);
    options.preloadedInputName = 'old';
    options.imagesInputName = 'pictures';
}
$('#carPictures').imageUploader(options);
$("#carPictures .uploaded").sortable(
  {
    tolerance: 'pointer',
    out: function (event, ui) {
      let preuploadedImageIndex, itemIndex;
      $(".uploaded .uploaded-image").each(function(index){
        preuploadedImageIndex = $(this).data('preloadedimageindex');
        if (preuploadedImageIndex > -1) {
          itemIndex = options.preloaded.findIndex(item => (item.id == preuploadedImageIndex));
          options.preloaded[itemIndex].sortIndex = index;
          preloadedPictures.val(JSON.stringify(options.preloaded));
        } else {
          let imageName = $(this).data('filename'),
            imageIndex = newlyUploadedPicturesData.findIndex(item => (item.name == imageName));
          newlyUploadedPicturesData[imageIndex].sortIndex = index;
          newlyUploadedPicturesElement.val(JSON.stringify(newlyUploadedPicturesData));
        }
      });
    }
  }
);

// Updates the sort index of vehicle pictures

$("[type=file]").attr({
  required: 'required',
  accept: "image/jpeg,image/png,image/jpg",
  oninvalid: "$('.uploadRequired').removeClass('d-none')",
  onchange: "$('.uploadRequired').addClass('d-none')"
});
$('#carPictures').on('invalid', '.image-uploader [type=file]', function (){
  // console.log('Code hier');
});

// Mark preloaded image as deleted when deleted from the preview
$('.delete-preloadedImage').on("click", function (e){
    e.preventDefault();
    e.stopPropagation();

    let imageIndex = $(this).parent().data('preloadedimageindex');
    let itemIndex = options.preloaded.findIndex(item => (item.id == imageIndex));
    options.preloaded[itemIndex].deleted = 1;
    preloadedPictures.val(JSON.stringify(options.preloaded));
});


// Handles setting of index of newly uploaded pictures
document.querySelector('#carPictures').addEventListener('click', (event) => {
  const target = event.target.closest("[type=file]");
  if (target) {
    target.addEventListener('change', event => {
      for (const file of target.files) {
        let sortIndex = getChildElementIndex(document.querySelector('[data-filename="'+ file.name +'"]'))
        let imageData = {
          name: file.name,
          sortIndex: sortIndex
        }
        newlyUploadedPicturesData.push(imageData);
      }
      document.getElementById('newlyUploadedPictures').value = JSON.stringify(newlyUploadedPicturesData);
    });
  }
});
function getChildElementIndex(node) {
  return Array.prototype.indexOf.call(node.parentNode.children, node);
}


$(document).on("click", ".uploaded-image", function (e){
  console.log('code hier')
  // e.preventDefault();
  // e.stopPropagation();
  //
  // console.log('code hier')
  // let imageName = $(this).parent().data('filename');
  // let index = newlyUploadedPicturesData.findIndex(item => (item.name == imageName));
  // if (index > -1) {
  //   newlyUploadedPicturesData.splice(index, 1);
  // }
  // newlyUploadedPicturesElement.val(JSON.stringify(newlyUploadedPicturesData));
});


