
export default function () {
  const modal = document.getElementById('bookingDetailModal');
  modal.addEventListener('show.bs.modal', event => {
    const button = event.relatedTarget,
      dayText = button.querySelector('.day-text').innerHTML;

    // Update the modal's content.
    modal.querySelector('.vehicle-name').textContent = button.getAttribute('data-vehicle');
    modal.querySelector('.pickup-date').textContent = button.getAttribute('data-pickup-date');
    modal.querySelector('.pickup-time').textContent = button.getAttribute('data-pickup-time');
    modal.querySelector('.return-date').textContent = button.getAttribute('data-return-date');
    modal.querySelector('.return-time').textContent = button.getAttribute('data-return-time');
    modal.querySelector('.rental-duration').textContent = button.getAttribute('data-duration') + ' ' + dayText;
    modal.querySelector('.location-det').textContent = button.getAttribute('data-location');
    modal.querySelector('.host').textContent = button.getAttribute('data-host');
    modal.querySelector('.guest').textContent = button.getAttribute('data-guest');
    modal.querySelector('.total-amount').textContent = button.getAttribute('data-amount') + ' XAF';
  })
}
