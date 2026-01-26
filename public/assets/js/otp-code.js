// === OTP Inputs Switcher ===
const inputs_otp = document.querySelectorAll('#otpInput input');

inputs_otp.forEach((input, index) => {
  input.addEventListener('input', () => {
    const next = inputs_otp[index + 1];
    if (input.value.length === 1 && next) {
      next.focus();
    }
  });

  input.addEventListener('keydown', (e) => {
    if (e.key === 'Backspace' && input.value === '' && index > 0) {
      inputs_otp[index - 1].focus();
    }
  });
});

// === Resend Timer Logic ===
const resendBtn = document.getElementById("resendBtn");
const timerKey = "resend_expiry";
const countdownSeconds = 60;
let countdownInterval = null;

// دالة لبدء العداد
function startCountdown() {
  const expiryTime = parseInt(localStorage.getItem(timerKey), 10);
  if (!expiryTime || isNaN(expiryTime)) return;

  // نوقف أي عداد سابق قبل بدء واحد جديد
  clearInterval(countdownInterval);

  countdownInterval = setInterval(() => {
    const now = Date.now();
    const remaining = Math.floor((expiryTime - now) / 1000);

    if (remaining > 0) {
      let lang = window.location.pathname.split('/')[1];
      let resendInText = lang == 'en' ? 'Resend in' : 'إعادة الإرسال في';
      resendBtn.innerHTML = `${resendInText} <span id="timer">${remaining}</span>s`;
      resendBtn.disabled = true;
      resendBtn.style.pointerEvents = "none";
    } else {
      clearInterval(countdownInterval);
      let lang = window.location.pathname.split('/')[1];
      let resendText = lang == 'en' ? 'Resend' : 'إعادة الإرسال';
      resendBtn.innerHTML = `<u>${resendText}</u>`;
      resendBtn.disabled = false;
      resendBtn.style.pointerEvents = "auto";
      localStorage.removeItem(timerKey);
    }
  }, 1000);
}

// عند الضغط على زر إعادة الإرسال
resendBtn.addEventListener("click", () => {
  const expiresAt = Date.now() + countdownSeconds * 1000;
  localStorage.setItem(timerKey, expiresAt);
  startCountdown();
  $.ajax({
      url: window.appConfig.resendVerificationUrl,
      type: "POST",
      data: { _token: window.appConfig.csrfToken }
  });
  
});


// عند تحميل الصفحة: فحص إن كان العداد لا يزال يعمل
window.addEventListener("DOMContentLoaded", () => {
  const expiry = parseInt(localStorage.getItem(timerKey), 10);

  if (expiry && expiry > Date.now()) {
    startCountdown();
  } else {
    let lang = window.location.pathname.split('/')[1];
    let resendText = lang == 'en' ? 'Resend' : 'إعادة الإرسال';
    resendBtn.innerHTML = `<u>${resendText}</u>`;
    resendBtn.disabled = false;
    resendBtn.style.pointerEvents = "auto";
    localStorage.removeItem(timerKey); // تنظيف
  }
});