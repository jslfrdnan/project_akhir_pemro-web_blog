// Interaksi sisi klien — vanilla JS, tanpa library.

// Toggle menu navigasi di mobile.
function toggleMenu() {
  var nav = document.getElementById('mainNav');
  if (nav) nav.classList.toggle('open');
}

document.addEventListener('DOMContentLoaded', function () {
  // Dropdown (kategori & user) — toggle saat diklik & tutup saat klik di luar.
  var dropdowns = document.querySelectorAll('.nav-dropdown');
  dropdowns.forEach(function (dd) {
    var toggle = dd.querySelector('.nav-dropdown-toggle');
    if (!toggle) return;
    toggle.addEventListener('click', function (e) {
      e.preventDefault();
      e.stopPropagation();
      var willOpen = !dd.classList.contains('open');
      dropdowns.forEach(function (other) {
        if (other !== dd) other.classList.remove('open');
      });
      dd.classList.toggle('open', willOpen);
      toggle.setAttribute('aria-expanded', willOpen ? 'true' : 'false');
    });
  });

  document.addEventListener('click', function (e) {
    dropdowns.forEach(function (dd) {
      if (!dd.contains(e.target)) {
        dd.classList.remove('open');
        var t = dd.querySelector('.nav-dropdown-toggle');
        if (t) t.setAttribute('aria-expanded', 'false');
      }
    });
  });

  // Toggle panel "Jelajahi Kategori" di hero beranda (ala app-dosen-unsrat).
  var toggleCatBtn = document.getElementById('toggleCategory');
  var catWrapper = document.getElementById('categoryWrapper');
  if (toggleCatBtn && catWrapper) {
    toggleCatBtn.addEventListener('click', function () {
      var isHidden = catWrapper.style.display === 'none' || catWrapper.style.display === '';
      if (isHidden) {
        catWrapper.style.display = 'block';
        void catWrapper.offsetWidth;
        catWrapper.classList.add('show');
        toggleCatBtn.setAttribute('aria-expanded', 'true');
        setTimeout(function () {
          catWrapper.scrollIntoView({ behavior: 'smooth', block: 'start' });
        }, 100);
      } else {
        catWrapper.classList.remove('show');
        toggleCatBtn.setAttribute('aria-expanded', 'false');
        setTimeout(function () {
          catWrapper.style.display = 'none';
        }, 400);
      }
    });
  }

  // Tampilkan nama file terpilih pada area unggah (.file-drop-area).
  document.querySelectorAll('.file-drop-area input[type="file"]').forEach(function (input) {
    input.addEventListener('change', function () {
      var msg = input.closest('.file-drop-area').querySelector('.file-message');
      if (msg && input.files && input.files.length) {
        msg.textContent = 'File dipilih: ' + input.files[0].name;
      }
    });
  });

  // Konfirmasi sebelum aksi hapus.
  document.querySelectorAll('[data-confirm]').forEach(function (el) {
    el.addEventListener('submit', function (e) {
      if (!confirm(el.getAttribute('data-confirm'))) e.preventDefault();
    });
  });
  document.querySelectorAll('a[data-confirm]').forEach(function (el) {
    el.addEventListener('click', function (e) {
      if (!confirm(el.getAttribute('data-confirm'))) e.preventDefault();
    });
  });

  // Validasi sederhana form bertanda [data-validate].
  document.querySelectorAll('form[data-validate]').forEach(function (form) {
    form.addEventListener('submit', function (e) {
      var invalid = false;
      form.querySelectorAll('[required]').forEach(function (input) {
        if (!input.value.trim()) {
          invalid = true;
          input.style.borderColor = '#dc2626';
        } else {
          input.style.borderColor = '';
        }
      });
      if (invalid) {
        e.preventDefault();
        alert('Mohon lengkapi semua kolom yang wajib diisi.');
      }
    });
  });
});
