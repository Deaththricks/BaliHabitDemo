// Lupa Sandi Orang Tua (D-61). The server shows one step at a time:
// step 2 = type the 6-digit code, step 3 = new password. This file only helps typing;
// the server checks everything again.

// --- STEP 2: KOTAK OTP ---
const otpInputs = Array.from(document.querySelectorAll('.otp-input'));

// Puts digits into the boxes from `index` on (typing, pasting or the phone's autofill).
function fillOtpFrom(index, digits) {
  digits.split('').slice(0, otpInputs.length - index).forEach((digit, i) => {
    otpInputs[index + i].value = digit;
  });
  otpInputs[Math.min(index + digits.length, otpInputs.length - 1)].focus();
}

otpInputs.forEach((input, index) => {
  input.addEventListener('input', () => {
    const digits = input.value.replace(/\D/g, '');
    input.value = '';
    if (digits) fillOtpFrom(index, digits);
  });
  input.addEventListener('keydown', (e) => {
    if (e.key === 'Backspace' && !input.value && index > 0) {
      otpInputs[index - 1].focus();
    }
  });
  input.addEventListener('paste', (e) => {
    e.preventDefault();
    const digits = (e.clipboardData || window.clipboardData).getData('text').replace(/\D/g, '');
    if (digits) fillOtpFrom(index, digits);
  });
});

if (otpInputs.length) otpInputs[0].focus();

const otpForm = document.getElementById('otpForm');
if (otpForm) {
  otpForm.addEventListener('submit', (e) => {
    const code = otpInputs.map((input) => input.value).join('');
    const errOtp = document.getElementById('err-otp');

    if (!/^\d{6}$/.test(code)) {
      e.preventDefault();
      errOtp.innerText = 'Masukkan 6 digit kode OTP secara lengkap.';
      errOtp.classList.remove('hidden');
      return;
    }
    document.getElementById('otpValue').value = code;
    otpForm.querySelector('button[type="submit"]').disabled = true; // no double send
  });
}

// --- KIRIM ULANG OTP: counts down the seconds the server says are left ---
const resendBtn = document.getElementById('resendOtpBtn');
if (resendBtn) {
  let wait = parseInt(resendBtn.dataset.wait, 10) || 0;

  const showResendState = () => {
    const waiting = wait > 0;
    resendBtn.disabled = waiting;
    resendBtn.innerText = waiting ? `Kirim Ulang OTP (${wait}s)` : 'Kirim Ulang OTP';
    resendBtn.classList.toggle('text-slate-400', waiting);
    resendBtn.classList.toggle('cursor-not-allowed', waiting);
    resendBtn.classList.toggle('text-[#10B981]', !waiting);
    resendBtn.classList.toggle('hover:underline', !waiting);
    resendBtn.classList.toggle('cursor-pointer', !waiting);
  };

  showResendState();
  if (wait > 0) {
    const countdown = setInterval(() => {
      wait--;
      showResendState();
      if (wait <= 0) clearInterval(countdown);
    }, 1000);
  }

  document.getElementById('resendForm').addEventListener('submit', () => {
    resendBtn.disabled = true; // no double send
  });
}

// --- STEP 3: TAMPIL/SEMBUNYI KATA SANDI ---
const EYE_OPEN = `
  <path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178z" />
  <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
`;
const EYE_CLOSED = `
  <path stroke-linecap="round" stroke-linejoin="round" d="M3.98 8.223A10.477 10.477 0 001.934 12C3.226 16.338 7.244 19.5 12 19.5c.993 0 1.953-.138 2.863-.395M6.228 6.228A10.45 10.45 0 0112 4.5c4.756 0 8.773 3.162 10.065 7.498a10.523 10.523 0 01-4.293 5.774M6.228 6.228L3 3m3.228 3.228l3.65 3.65m7.894 7.894L21 21m-3.228-3.228l-3.65-3.65m0 0a3 3 0 10-4.243-4.243m4.242 4.242L9.88 9.88" />
`;

function setupPasswordToggle(buttonId, inputId, iconId) {
  const button = document.getElementById(buttonId);
  const input = document.getElementById(inputId);
  const icon = document.getElementById(iconId);
  if (!button || !input || !icon) return;

  button.addEventListener('click', () => {
    const isHidden = input.getAttribute('type') === 'password';
    input.setAttribute('type', isHidden ? 'text' : 'password');
    icon.innerHTML = isHidden ? EYE_CLOSED : EYE_OPEN;
  });
}

setupPasswordToggle('toggleNewPass', 'newPass', 'eyeIconNew');
setupPasswordToggle('toggleConfirmPass', 'confirmPass', 'eyeIconConfirm');

// --- STEP 3: SIMPAN KATA SANDI BARU ---
const newPasswordForm = document.getElementById('newPasswordForm');
if (newPasswordForm) {
  newPasswordForm.addEventListener('submit', (e) => {
    const newPass = document.getElementById('newPass').value;
    const confirmPass = document.getElementById('confirmPass').value;
    const errPass = document.getElementById('err-pass');

    // The page says the rule: parents 8+ characters with a number and a capital letter
    // (data-require-number-capital, D-74); admins 12+ characters (data-min-length, D-72).
    const minLength = parseInt(newPasswordForm.dataset.minLength, 10) || 8;
    const needsNumberCapital = newPasswordForm.dataset.requireNumberCapital === '1';

    let message = '';
    if (newPass === '' || confirmPass === '') {
      message = 'Kata sandi tidak boleh kosong.';
    } else if (newPass.length < minLength) {
      message = minLength > 8
        ? `Kata sandi admin minimal harus ${minLength} karakter.`
        : `Kata sandi minimal harus ${minLength} karakter.`;
    } else if (needsNumberCapital && !(/[0-9]/.test(newPass) && /[A-Z]/.test(newPass))) {
      message = 'Kata sandi harus berisi minimal 1 angka dan 1 huruf kapital.';
    } else if (newPass !== confirmPass) {
      message = 'Konfirmasi kata sandi tidak cocok.';
    }

    if (message) {
      e.preventDefault();
      errPass.innerText = message;
      errPass.classList.remove('hidden');
      return;
    }
    newPasswordForm.querySelector('button[type="submit"]').disabled = true; // no double send
  });
}
