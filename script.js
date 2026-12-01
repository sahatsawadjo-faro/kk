(function () {
  "use strict";

  const form = document.getElementById("login-form");
  const identifier = document.getElementById("identifier");
  const password = document.getElementById("password");
  const toggle = document.getElementById("toggle-password");
  const submitBtn = document.getElementById("submit-btn");
  const statusEl = document.getElementById("form-status");

  const EMAIL_RE = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
  const USERNAME_RE = /^[a-zA-Z0-9._-]{3,32}$/;
  const MIN_PASSWORD = 8;

  function validateIdentifier() {
    const v = identifier.value.trim();
    if (!v) return "กรุณากรอกอีเมลหรือชื่อผู้ใช้";
    if (v.includes("@")) {
      if (!EMAIL_RE.test(v)) return "รูปแบบอีเมลไม่ถูกต้อง";
    } else if (!USERNAME_RE.test(v)) {
      return "ชื่อผู้ใช้ต้องมี 3–32 ตัว (a-z, 0-9, . _ -)";
    }
    return "";
  }

  function validatePassword() {
    const v = password.value;
    if (!v) return "กรุณากรอกรหัสผ่าน";
    if (v.length < MIN_PASSWORD) return `รหัสผ่านต้องมีอย่างน้อย ${MIN_PASSWORD} ตัวอักษร`;
    return "";
  }

  function show(input, message) {
    const err = document.getElementById(input.id + "-error");
    err.textContent = message;
    input.setAttribute("aria-invalid", message ? "true" : "false");
    return !message;
  }

  const rules = new Map([
    [identifier, validateIdentifier],
    [password, validatePassword],
  ]);

  // Validate on blur; once a field has an error, re-validate as the user types.
  rules.forEach((validate, input) => {
    input.addEventListener("blur", () => { if (input.value) show(input, validate()); });
    input.addEventListener("input", () => {
      if (input.getAttribute("aria-invalid") === "true") show(input, validate());
      statusEl.textContent = "";
      statusEl.className = "status";
    });
  });

  toggle.addEventListener("click", () => {
    const visible = password.type === "text";
    password.type = visible ? "password" : "text";
    toggle.textContent = visible ? "แสดง" : "ซ่อน";
    toggle.setAttribute("aria-pressed", String(!visible));
    toggle.setAttribute("aria-label", visible ? "แสดงรหัสผ่าน" : "ซ่อนรหัสผ่าน");
  });

  // Placeholder for a real backend call. Replace with fetch("/api/login", ...).
  function fakeLogin(data) {
    return new Promise((resolve) => setTimeout(() => resolve({ ok: true, user: data.identifier }), 900));
  }

  form.addEventListener("submit", async (e) => {
    e.preventDefault();
    let firstInvalid = null;
    rules.forEach((validate, input) => {
      if (!show(input, validate()) && !firstInvalid) firstInvalid = input;
    });
    if (firstInvalid) { firstInvalid.focus(); return; }

    submitBtn.disabled = true;
    submitBtn.classList.add("loading");
    statusEl.className = "status";
    statusEl.textContent = "";

    try {
      const res = await fakeLogin({
        identifier: identifier.value.trim(),
        password: password.value,
        remember: document.getElementById("remember").checked,
      });
      if (!res.ok) throw new Error();
      statusEl.className = "status ok";
      statusEl.textContent = `เข้าสู่ระบบสำเร็จ ยินดีต้อนรับ ${res.user}`;
    } catch {
      statusEl.className = "status fail";
      statusEl.textContent = "เข้าสู่ระบบไม่สำเร็จ กรุณาลองใหม่อีกครั้ง";
    } finally {
      submitBtn.disabled = false;
      submitBtn.classList.remove("loading");
    }
  });
})();
