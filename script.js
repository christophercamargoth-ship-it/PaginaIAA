// Modal Lightbox
const modal = document.getElementById("imageModal");
const modalImg = document.getElementById("imgGrande");
const captionText = document.getElementById("caption");
const span = modal.querySelector(".close");

// abrir modal desde imagen o boton "Saber más"
document.querySelectorAll(".aplicacion-item img, .btn-info").forEach(el => {
  el.addEventListener("click", function(e) {
    // si se hizo click en el boton, buscar la imagen del item
    const item = this.closest ? this.closest(".aplicacion-item") : null;
    const img = item ? item.querySelector("img") : this;
    if (!img) return;
    modal.style.display = "block";
    modalImg.src = img.src;
    modalImg.alt = img.alt || "";
    captionText.innerHTML = img.alt || "Aplicación de IA";
  });
});

span.onclick = () => modal.style.display = "none";
modal.onclick = (e) => { if (e.target === modal) modal.style.display = "none"; };

// Back to top
const backToTop = document.getElementById("backToTop");
window.addEventListener("scroll", () => {
  if (window.scrollY > 300) backToTop.style.display = "block";
  else backToTop.style.display = "none";
});
backToTop.addEventListener("click", () => window.scrollTo({ top: 0, behavior: 'smooth' }));

// Scroll reveal for .fade-in
const faders = document.querySelectorAll('.fade-in');
const observer = new IntersectionObserver((entries) => {
  entries.forEach(entry => {
    if (entry.isIntersecting) entry.target.classList.add('show');
  });
}, { threshold: 0.15 });

faders.forEach(f => observer.observe(f));
