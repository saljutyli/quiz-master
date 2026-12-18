// main.js is loaded on every page, so each part first checks
// that the elements it needs are on the current page.

// ===== Login: show / hide the password =====
const pass = document.getElementById("password");
const eyeOpen = document.querySelector(".pass .eye.open");
const eyeClose = document.querySelector(".pass .eye.close");

if (pass && eyeOpen && eyeClose) {
  eyeOpen.addEventListener("click", () => {
    pass.type = "text";
    eyeOpen.style.display = "none";
    eyeClose.style.display = "block";
  });

  eyeClose.addEventListener("click", () => {
    pass.type = "password";
    eyeOpen.style.display = "block";
    eyeClose.style.display = "none";
  });
}

// ===== Admin dashboard: switch between the sidebar pages =====
function show(page) {
  const target = document.getElementById(page);
  if (!target || !target.classList.contains("dash-page")) return;

  document.querySelectorAll(".dash-page").forEach((p) => p.classList.remove("active"));
  target.classList.add("active");

  document.querySelectorAll(".dash-sidebar-link").forEach((link) => {
    link.classList.toggle("active", link.dataset.page === page);
  });
}

document.querySelectorAll(".dash-sidebar-link[data-page]").forEach((link) => {
  link.addEventListener("click", (event) => {
    event.preventDefault();
    show(link.dataset.page);
    history.replaceState(null, "", "#" + link.dataset.page);
  });
});

// Open the right dashboard page when coming back with a link like admin.php#questions
if (location.hash) {
  show(location.hash.slice(1));
}

// ===== Scenarios: filter the cards while typing =====
const search = document.getElementById("scenario-search");

if (search) {
  const items = document.querySelectorAll(".scenario-item");
  const noMatch = document.getElementById("no-match");

  search.addEventListener("input", () => {
    const term = search.value.trim().toLowerCase();
    let visible = 0;

    items.forEach((item) => {
      const match = item.textContent.toLowerCase().includes(term);
      item.hidden = !match;
      if (match) visible++;
    });

    if (noMatch) noMatch.hidden = visible > 0 || items.length === 0;
  });
}

// ===== Ask before deleting anything =====
document.querySelectorAll("[data-confirm]").forEach((button) => {
  button.addEventListener("click", (event) => {
    if (!confirm(button.dataset.confirm)) {
      event.preventDefault();
    }
  });
});
