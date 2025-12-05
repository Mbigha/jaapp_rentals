
export default function (message = '', timeout = 5000) {
  let alert = document.querySelector('.main-alert');

  if (!alert.classList.contains('d-none')) {
    alert.classList.add('d-none');
  }
  alert.querySelector('#alertContent').innerHTML = message;
  alert.classList.remove('d-none');
  setTimeout(function () {
    alert.classList.add('d-none');
  }, timeout)
}
