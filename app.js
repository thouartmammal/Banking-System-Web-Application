// app.js

document.addEventListener("DOMContentLoaded", () => {
  // Simple tab logic for employee dashboard
  const tabButtons = document.querySelectorAll("[data-tab-target]");
  const tabPanels = document.querySelectorAll(".tab-panel");

  tabButtons.forEach((btn) => {
    btn.addEventListener("click", () => {
      const target = btn.getAttribute("data-tab-target");

      tabButtons.forEach((b) => b.classList.remove("active"));
      btn.classList.add("active");

      tabPanels.forEach((panel) => {
        if (panel.id === target) {
          panel.classList.add("active");
        } else {
          panel.classList.remove("active");
        }
      });
    });
  });

  // Light validation for forms that opt in with data-validate="true"
  const forms = document.querySelectorAll("form[data-validate='true']");

  forms.forEach((form) => {
    form.addEventListener("submit", (e) => {
      const requiredFields = form.querySelectorAll("[required]");
      let hasError = false;

      requiredFields.forEach((field) => {
        const errorSpan = field.parentElement.querySelector(".error-msg");
        if (field.value.trim() === "") {
          hasError = true;
          if (errorSpan) {
            errorSpan.style.display = "block";
            errorSpan.textContent = "This field is required.";
          }
        } else {
          if (errorSpan) {
            errorSpan.style.display = "none";
          }
        }
      });

      if (hasError) {
        e.preventDefault();
      }
    });
  });
});
