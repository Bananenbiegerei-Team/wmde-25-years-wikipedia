document.addEventListener('DOMContentLoaded', function () {
  document.querySelectorAll('.donation-widget-form').forEach(function (form) {
    var amountRadios = form.querySelectorAll('input[type="radio"][name="amount"]');
    var customAmount = form.querySelector('.donation-widget-custom-amount');

    // Custom amount has no name in markup so an empty field cannot submit a
    // second amount= that would override the selected radio. JS assigns
    // name="amount" only when a custom euro value should be sent (in cents).
    if (customAmount) {
      amountRadios.forEach(function (radio) {
        radio.addEventListener('change', function () {
          customAmount.value = '';
        });
      });

      customAmount.addEventListener('input', function () {
        if (customAmount.value) {
          amountRadios.forEach(function (radio) {
            radio.checked = false;
          });
        }
      });

      customAmount.addEventListener('focus', function () {
        amountRadios.forEach(function (radio) {
          radio.checked = false;
        });
      });
    }

    form.addEventListener('submit', function () {
      var checkedAmount = form.querySelector('input[type="radio"][name="amount"]:checked');

      if (customAmount) {
        // Custom amount has no name attribute in markup so a blank field
        // cannot submit a second empty amount= (which overrides the radio).
        customAmount.removeAttribute('name');

        // spenden.wikimedia.de expects amount= in cents, but the field is
        // euro-denominated, so convert just for this submit and restore the
        // visible euro value right after (form opens in a new tab, so this
        // page stays open and should keep showing what the user typed).
        if (!checkedAmount && customAmount.value) {
          var euroValue = customAmount.value;
          customAmount.setAttribute('name', 'amount');
          customAmount.value = Math.round(parseFloat(euroValue) * 100);
          setTimeout(function () {
            customAmount.value = euroValue;
            customAmount.removeAttribute('name');
          }, 0);
        }
      }
      // No preventDefault() — the form's own action/method/target handles
      // building the URL and opening spenden.wikimedia.de natively.
    });
  });
});
