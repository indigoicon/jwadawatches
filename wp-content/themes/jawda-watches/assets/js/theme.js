/**
 * Jawda Watches theme interactions.
 */
(function () {
  var navToggle = document.querySelector(".jw-nav-toggle");
  var nav = document.getElementById("jw-main-nav");

  if (!navToggle || !nav) {
    return;
  }

  navToggle.addEventListener("click", function () {
    var expanded = navToggle.getAttribute("aria-expanded") === "true";
    navToggle.setAttribute("aria-expanded", expanded ? "false" : "true");
    nav.classList.toggle("is-open");
  });
})();
