var tombolLihat = document.querySelectorAll('.btn-toggle-password');

tombolLihat.forEach(function (tombol) {
    tombol.addEventListener('click', function () {
        var input = document.getElementById(tombol.dataset.target);

        if (input.type === 'password') {
            input.type = 'text';
            tombol.textContent = 'Tutup';
        } else {
            input.type = 'password';
            tombol.textContent = 'Lihat';
        }
    });
});

var inputPassword = document.getElementById('password');
var inputKonfirmasi = document.getElementById('konfirmasi');
var infoKonfirmasi = document.getElementById('info-konfirmasi');

if (inputPassword && inputKonfirmasi && infoKonfirmasi) {

    var cekKonfirmasi = function () {
        if (inputKonfirmasi.value === '') {
            infoKonfirmasi.textContent = '';
            return;
        }

        if (inputPassword.value === inputKonfirmasi.value) {
            infoKonfirmasi.textContent = 'Password sama';
            infoKonfirmasi.className = 'small mt-1 text-success';
        } else {
            infoKonfirmasi.textContent = 'Password belum sama';
            infoKonfirmasi.className = 'small mt-1 text-danger';
        }
    };

    inputPassword.addEventListener('input', cekKonfirmasi);
    inputKonfirmasi.addEventListener('input', cekKonfirmasi);
}