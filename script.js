document.addEventListener("DOMContentLoaded", function () {
  const form = document.getElementById("regForm");
  if (!form) return;

  const fields = ["name", "email", "phone", "course"];

  function clearError(id) {
    const input = document.getElementById(id);
    const error = document.getElementById("e_" + id);
    if (input) input.classList.remove("error-border");
    if (error) error.textContent = "";
  }

  function showError(id, message) {
    const input = document.getElementById(id);
    const error = document.getElementById("e_" + id);
    if (input) input.classList.add("error-border");
    if (error) error.textContent = message;
  }

  document.getElementById("phone").addEventListener("input", function () {
    this.value = this.value.replace(/\D/g, "").slice(0, 10);
    clearError("phone");
  });

  fields.forEach(function (id) {
    const element = document.getElementById(id);
    element.addEventListener(id === "course" ? "change" : "input", function () {
      clearError(id);
    });
  });

  document.querySelectorAll('input[name="gender"]').forEach(function (radio) {
    radio.addEventListener("change", function () {
      document.getElementById("e_gender").textContent = "";
    });
  });

  form.addEventListener("submit", function (event) {
    let valid = true;
    const name = document.getElementById("name").value.trim();
    const email = document.getElementById("email").value.trim();
    const phone = document.getElementById("phone").value.trim();
    const course = document.getElementById("course").value;
    const gender = document.querySelector('input[name="gender"]:checked');

    fields.forEach(clearError);
    document.getElementById("e_gender").textContent = "";

    if (name.length < 2) {
      showError("name", "Please enter your full name.");
      valid = false;
    }
    if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email)) {
      showError("email", "Please enter a valid email address.");
      valid = false;
    }
    if (!/^\d{10}$/.test(phone)) {
      showError("phone", "Phone number must contain exactly 10 digits.");
      valid = false;
    }
    if (!gender) {
      document.getElementById("e_gender").textContent = "Please select your gender.";
      valid = false;
    }
    if (!course) {
      showError("course", "Please select a course.");
      valid = false;
    }

    if (!valid) {
      event.preventDefault();
      const firstError = form.querySelector(".error-border");
      if (firstError) firstError.focus();
    }
  });
});
