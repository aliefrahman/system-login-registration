document.addEventListener('DOMContentLoaded', function () {
  const loginForm = document.getElementById('loginForm');
  const registerForm = document.getElementById('registerForm');
  const toggleText = document.querySelector('.toggle-text');
  const toggleSubtitle = document.querySelector('.toggle-subtitle');
  const toLoginButtons = document.querySelectorAll('.toggle-to-login');
  const toRegisterButtons = document.querySelectorAll('.toggle-to-register');

  function showMode(mode) {
    if (!loginForm || !registerForm) return;
    const isRegister = mode === 'register';

    loginForm.classList.toggle('d-none', isRegister);
    registerForm.classList.toggle('d-none', !isRegister);

    if (toggleText) {
      toggleText.textContent = isRegister ? 'Buat Akun Baru' : 'Selamat Datang Kembali';
    }
    if (toggleSubtitle) {
      toggleSubtitle.textContent = isRegister
        ? 'Lengkapi formulir di bawah untuk mendaftar.'
        : 'Masuk ke akun Anda untuk melanjutkan ke dashboard.';
    }

    document.querySelectorAll('.auth-switch-btn.toggle-to-login').forEach(btn => {
      btn.classList.toggle('active', !isRegister);
      btn.setAttribute('aria-selected', String(!isRegister));
    });
    document.querySelectorAll('.auth-switch-btn.toggle-to-register').forEach(btn => {
      btn.classList.toggle('active', isRegister);
      btn.setAttribute('aria-selected', String(isRegister));
    });
  }

  toLoginButtons.forEach(btn => {
    btn.addEventListener('click', (e) => {
      e.preventDefault();
      showMode('login');
    });
  });

  toRegisterButtons.forEach(btn => {
    btn.addEventListener('click', (e) => {
      e.preventDefault();
      showMode('register');
    });
  });

  // Toggle password visibility (Bootstrap Icons)
  document.querySelectorAll('.toggle-password').forEach(toggle => {
    toggle.addEventListener('click', function () {
      const input = this.parentElement.querySelector('input');
      const icon = this.querySelector('i');
      if (!input || !icon) return;

      const isPassword = input.getAttribute('type') === 'password';
      input.setAttribute('type', isPassword ? 'text' : 'password');
      icon.classList.toggle('bi-eye', !isPassword);
      icon.classList.toggle('bi-eye-slash', isPassword);
    });
  });

  // Validate matching repeat password on register
  const registerPassword = document.getElementById('registerPassword');
  const registerPasswordConfirm = document.getElementById('registerPasswordConfirm');

  function validatePasswordMatch() {
    if (!registerPassword || !registerPasswordConfirm) return;
    if (
      registerPasswordConfirm.value !== '' &&
      registerPassword.value !== registerPasswordConfirm.value
    ) {
      registerPasswordConfirm.setCustomValidity('Password tidak cocok');
    } else {
      registerPasswordConfirm.setCustomValidity('');
    }
  }

  if (registerPassword && registerPasswordConfirm) {
    registerPassword.addEventListener('input', validatePasswordMatch);
    registerPasswordConfirm.addEventListener('input', validatePasswordMatch);
  }

  // Bootstrap client-side form validation
  document.querySelectorAll('.needs-validation').forEach(form => {
    form.addEventListener('submit', event => {
      if (form === registerForm) {
        validatePasswordMatch();
      }
      if (!form.checkValidity()) {
        event.preventDefault();
        event.stopPropagation();
      }
      form.classList.add('was-validated');
    });
  });
});
