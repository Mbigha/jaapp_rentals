
document.querySelectorAll('.unpause-btn').forEach(element => {
  element.addEventListener('click', (event) => {
    event.preventDefault();
    let targetElement = event.currentTarget,
      submitData = {
        listingId: targetElement.dataset.id,
        action: targetElement.dataset.action
      },
      updateListingStatusRequestUrl = document.getElementById('updateListingStatusRequestUrl').value,
      pauseText = document.getElementById('pauseText').innerText,
      unpauseText  = document.getElementById('unpauseText').innerText,
      confirmationText  = document.getElementById('confirmationText').innerText,
      unpauseConfirmationText  = document.getElementById('unpauseConfirmationText').innerHTML,
      pauseConfirmationText  = document.getElementById('pauseConfirmationText').innerHTML,
      notActiveText  = document.getElementById('notActiveText').innerHTML,
      activeText  = document.getElementById('activeText').innerHTML,
      confirmText  = document.getElementById('confirmText').innerHTML,
      cancelText  = document.getElementById('cancelText').innerHTML,
      bootboxMessage  = '',
      alert = document.querySelector('.main-alert');

    if (targetElement.dataset.action === 'pause') {
      bootboxMessage = pauseConfirmationText;
    } else {
      bootboxMessage = unpauseConfirmationText;
    }

    bootbox.confirm({
      title: confirmationText,
      message: bootboxMessage,
      backdrop: true,
      centerVertical: true,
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
      callback: function (result) {
        if (result == true) {
          postData(updateListingStatusRequestUrl, submitData)
            .then((data) => {
              let action = targetElement.dataset.action;

              if (!alert.classList.contains('d-none')) {
                alert.classList.add('d-none');
              }
              if (action == 'pause') {
                targetElement.dataset.action = 'unpause';
                targetElement.classList.toggle('danger-btn');
                targetElement.classList.toggle('secondary-btn');
                targetElement.querySelector('.material-symbols-sharp').innerHTML = 'toggle_on';
                targetElement.querySelector('.expand-btn').innerHTML = unpauseText;
                targetElement.parentElement.parentElement.parentElement.querySelector('.listing-status').innerHTML = notActiveText;
              } else {
                targetElement.dataset.action = 'pause';
                targetElement.classList.toggle('danger-btn');
                targetElement.classList.toggle('secondary-btn');
                targetElement.querySelector('.material-symbols-sharp').innerHTML = 'toggle_off';
                targetElement.querySelector('.expand-btn').innerHTML = pauseText;
                targetElement.parentElement.parentElement.parentElement.querySelector('.listing-status').innerHTML = activeText;
              }
              alert.querySelector('#alertContent').innerHTML = data.message;
              alert.classList.remove('d-none');
              setTimeout(function () {
                alert.classList.add('d-none');
              }, 5000)

            })
            .catch((error) => {
              console.error('Error:', error);
            });
        }
      }
    })
  })
});

async function postData(url = '', data = {}) {
  let formData = new FormData();
  formData.append('listingId', data.listingId)
  formData.append('action', data.action)
  const response = await fetch(url, {
    method: 'POST',
    cache: "no-cache",
    body: formData
  })
  return response.json();
}

// Alert close 'x' button handler
document.querySelector('.btn-close').addEventListener('click', event => {
  event.currentTarget.parentElement.classList.add('d-none');
});

// Hide alert after few seconds
if (document.querySelector('.alertMessage')) {
  setTimeout(function () {
    document.querySelector('.alertMessage').classList.add('d-none')
  }, 6000)
}

if (document.querySelector('.bootbox-cancel')) {
  document.querySelector('.bootbox-cancel').classList.remove('btn', 'btn-secondary', 'btn-default').add('secondary-btn');
  document.querySelector('.bootbox-cancel').classList.remove('btn', 'btn-primary').add('danger-btn');
}

