
// === VALIDASI FORM REGISTER ===
function validasiRegister() {
    const nama = document.getElementById('name').value.trim();
    const email = document.getElementById('email').value.trim();
    const alamat = document.getElementById('address').value.trim();

    if (nama === '') {
        tampilkanError('nameError', 'Nama tidak boleh kosong!');
        return false;
    }

    if (nama.length < 3) {
        tampilkanError('nameError', 'Nama minimal 3 karakter!');
        return false;
    }

    if (nama.length > 100) {
        tampilkanError('nameError', 'Nama maksimal 100 karakter!');
        return false;
    }

    if (!validEmail(email)) {
        tampilkanError('emailError', 'Format email tidak valid!');
        return false;
    }

    if (alamat.length < 10) {
        tampilkanError('addressError', 'Alamat minimal 10 karakter!');
        return false;
    }

    return true;
}

// === VALIDASI FORM EDIT ===
function validasiEdit() {
    const nama = document.getElementById('name').value.trim();
    const email = document.getElementById('email').value.trim();
    const alamat = document.getElementById('address').value.trim();

    if (nama === '') {
        alert('Nama tidak boleh kosong!');
        document.getElementById('name').focus();
        return false;
    }

    if (nama.length < 3) {
        alert('Nama minimal 3 karakter!');
        document.getElementById('name').focus();
        return false;
    }

    if (nama.length > 100) {
        alert('Nama maksimal 100 karakter!');
        document.getElementById('name').focus();
        return false;
    }

    if (!validEmail(email)) {
        alert('Format email tidak valid!');
        document.getElementById('email').focus();
        return false;
    }

    if (alamat.length < 10) {
        alert('Alamat minimal 10 karakter!');
        document.getElementById('address').focus();
        return false;
    }

    return true;
}

// === VALIDASI EMAIL ===
function validEmail(email) {
    const re = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    return re.test(email);
}

// === TAMPILKAN PESAN ERROR ===
function tampilkanError(idElemen, pesan) {
    const el = document.getElementById(idElemen);

    if (el) {
        el.textContent = pesan;
        el.style.display = 'block';
    }
}

// === KONFIRMASI HAPUS ===
function konfirmasiHapus(id) {
    if (confirm(
        'Yakin ingin menghapus data pengguna ini?\n' +
        'Tindakan ini tidak dapat dibatalkan!'
    )) {
        window.location.href = 'hapus.php?id=' + id;
    }
}

// === TOGGLE PASSWORD VISIBILITY ===
function togglePassword(idInput, idIcon) {
    const input = document.getElementById(idInput);
    const icon = document.getElementById(idIcon);

    if (!input || !icon) return;

    if (input.type === 'password') {
        input.type = 'text';
        icon.textContent = '🙈';
    } else {
        input.type = 'password';
        icon.textContent = '👁️';
    }
}

// === AUTO HILANGKAN ALERT SETELAH 4 DETIK ===
document.addEventListener('DOMContentLoaded', function() {
    const alerts = document.querySelectorAll('.alert');

    alerts.forEach(function(alert) {
        setTimeout(function() {
            alert.style.opacity = '0';
            alert.style.transition = 'opacity 0.5s';

            setTimeout(function() {
                alert.remove();
            }, 500);
        }, 4000);
    });
});

// === HIGHLIGHT BARIS TABEL SAAT HOVER ===
document.addEventListener('DOMContentLoaded', function() {
    const rows = document.querySelectorAll('table tbody tr');

    rows.forEach(function(row) {
        row.addEventListener('mouseenter', function() {
            this.style.backgroundColor = '#e8f4fd';
        });

        row.addEventListener('mouseleave', function() {
            this.style.backgroundColor = '';
        });
    });
});
