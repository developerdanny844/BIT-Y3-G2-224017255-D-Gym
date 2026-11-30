/* ============================================================
   D Gym — Version 2 Form Validation
   Register, Login, Contact
   ============================================================ */

function showAlert(containerId, message, type) {
  const box = document.getElementById(containerId);
  if (!box) return;
  box.innerHTML = `
    <div class="alert alert-${type} alert-dismissible fade show" role="alert">
      ${message}
      <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>`;
}
function clearAlert(containerId) {
  const box = document.getElementById(containerId);
  if (box) box.innerHTML = "";
}
function isValidEmail(email) {
  return /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email);
}

/* ---------- Register ---------- */
const registerForm = document.getElementById("registerForm");
if (registerForm) {
  registerForm.addEventListener("submit", function (event) {
    event.preventDefault();
    clearAlert("registerAlert");
    const name     = document.getElementById("regName").value.trim();
    const email    = document.getElementById("regEmail").value.trim();
    const password = document.getElementById("regPassword").value;
    const confirm  = document.getElementById("regConfirm").value;

    if (name.length < 3) {
      showAlert("registerAlert", "Please enter your full name (at least 3 characters).", "danger");
      return;
    }
    if (!isValidEmail(email)) {
      showAlert("registerAlert", "Please enter a valid email address.", "danger");
      return;
    }
    if (password.length < 6) {
      showAlert("registerAlert", "Password must be at least 6 characters.", "danger");
      return;
    }
    if (password !== confirm) {
      showAlert("registerAlert", "Passwords do not match.", "danger");
      return;
    }
    showAlert("registerAlert", "Registration successful (demo only — no database yet).", "success");
    registerForm.reset();
  });
}

/* ---------- Login ---------- */
const loginForm = document.getElementById("loginForm");
if (loginForm) {
  loginForm.addEventListener("submit", function (event) {
    event.preventDefault();
    clearAlert("loginAlert");
    const email    = document.getElementById("loginEmail").value.trim();
    const password = document.getElementById("loginPassword").value;

    if (!isValidEmail(email)) {
      showAlert("loginAlert", "Please enter a valid email address.", "danger");
      return;
    }
    if (password.length < 6) {
      showAlert("loginAlert", "Password must be at least 6 characters.", "danger");
      return;
    }
    showAlert("loginAlert", "Login successful (demo only — real auth in V5).", "success");
    loginForm.reset();
  });
}

/* ---------- Contact ---------- */
const contactForm = document.getElementById("contactForm");
if (contactForm) {
  contactForm.addEventListener("submit", function (event) {
    event.preventDefault();
    clearAlert("contactAlert");
    const name    = document.getElementById("contactName").value.trim();
    const email   = document.getElementById("contactEmail").value.trim();
    const message = document.getElementById("contactMessage").value.trim();

    if (name.length < 3) {
      showAlert("contactAlert", "Please enter your name.", "danger");
      return;
    }
    if (!isValidEmail(email)) {
      showAlert("contactAlert", "Please enter a valid email address.", "danger");
      return;
    }
    if (message.length < 10) {
      showAlert("contactAlert", "Message must be at least 10 characters.", "danger");
      return;
    }
    showAlert("contactAlert", "Message sent successfully (demo only — no backend yet).", "success");
    contactForm.reset();
  });
}