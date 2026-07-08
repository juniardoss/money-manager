/**
 * Auto-format input nominal Rupiah: menambahkan titik sebagai pemisah ribuan
 * secara otomatis saat pengguna mengetik. Nilai yang dikirim ke server tetap
 * format Indonesia (titik=ribuan), sesuai yang diharapkan backend.
 */
(function () {
  function formatDigits(digits) {
    digits = digits.replace(/^0+(?=\d)/, '');
    return digits.replace(/\B(?=(\d{3})+(?!\d))/g, '.');
  }

  function handleInput(e) {
    const input = e.target;
    const prevLength = input.value.length;
    const caretFromEnd = prevLength - input.selectionStart;

    const digits = input.value.replace(/\D/g, '');
    input.value = digits === '' ? '' : formatDigits(digits);

    const newPos = Math.max(0, input.value.length - caretFromEnd);
    input.setSelectionRange(newPos, newPos);
  }

  document.addEventListener('DOMContentLoaded', function () {
    document.querySelectorAll('.rupiah-input').forEach(function (input) {
      if (input.value) {
        input.value = formatDigits(input.value.replace(/\D/g, ''));
      }
      input.addEventListener('input', handleInput);
    });
  });
})();
