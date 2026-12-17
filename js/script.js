$(function () {
  $('#applicationForm').on('submit', function (event) {
    if (!this.checkValidity()) {
      event.preventDefault();
      this.reportValidity();
      return;
    }
    const mobile = $('input[name="phone"]').val();
    if (!/^[0-9]{10}$/.test(mobile)) {
      event.preventDefault();
      alert('Enter a valid 10-digit mobile number.');
    }
  });
});