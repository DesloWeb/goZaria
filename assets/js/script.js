// alert('working');
// Navbar show/hide on scroll
let prevScrollPos = window.pageYOffset;
const navbar = document.getElementById("navbar");

window.addEventListener("scroll", () => {
  const currentScrollPos = window.pageYOffset;
  navbar.classList.toggle("hidden", prevScrollPos < currentScrollPos);
  prevScrollPos = currentScrollPos;
});

// Sidebar toggle
const sidebar = document.getElementById("sidebar");
document.getElementById("menuToggle").onclick = () => sidebar.classList.add("active");
document.getElementById("closeSidebar").onclick = () => sidebar.classList.remove("active");

// Fade-in sections
const fadeSections = document.querySelectorAll(".fade-section");
const observer = new IntersectionObserver(entries => {
  entries.forEach(entry => {
    if (entry.isIntersecting) entry.target.classList.add("visible");
  });
});
fadeSections.forEach(section => observer.observe(section));

// Light/Dark mode toggle
const body = document.body;
const themeToggle = document.getElementById("themeToggle");
const savedTheme = localStorage.getItem("theme");

if (savedTheme === "dark") body.classList.add("dark");

themeToggle.addEventListener("click", () => {
  body.classList.toggle("dark");
  localStorage.setItem("theme", body.classList.contains("dark") ? "dark" : "light");
});
