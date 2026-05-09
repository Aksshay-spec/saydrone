/* ===================================================
   Template: Luxmi Holidays
   Theme: Header + Light/Dark Switch
   Author: UMID Infotech
   Project: Luxmi Holiday
   =================================================== */

document.addEventListener("DOMContentLoaded", () => {
  const themeSwitch = document.getElementById("themeSwitch");
  const root = document.documentElement;

  // Init from storage
  if (localStorage.getItem("luxmi_theme") === "dark") {
    root.classList.add("dark-theme");
    if (themeSwitch) themeSwitch.checked = true;
  }

  // Toggle
  if (themeSwitch) {
    themeSwitch.addEventListener("change", () => {
      if (themeSwitch.checked) {
        root.classList.add("dark-theme");
        localStorage.setItem("luxmi_theme", "dark");
      } else {
        root.classList.remove("dark-theme");
        localStorage.setItem("luxmi_theme", "light");
      }
    });
  }
});
