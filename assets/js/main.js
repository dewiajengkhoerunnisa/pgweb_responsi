const nav = document.getElementById('nav');
const bar = document.getElementById('navProgress');

// bayangan navbar dan garis progres saat halaman di-scroll
function saatScroll() {
const y = window.scrollY;
nav.classList.toggle('scrolled', y > 8);
const tinggi = document.documentElement.scrollHeight - window.innerHeight;
  if (bar) bar.style.width = tinggi > 0 ? (y / tinggi * 100) + '%' : '0';
}
window.addEventListener('scroll', saatScroll, { passive: true });
saatScroll();

// tandai menu yang sedang dibuka
const file = location.pathname.split('/').pop() || 'index.html';
document.querySelectorAll('.nav-be .nav-link').forEach(a => {
if (a.getAttribute('href') === file) a.classList.add('active');
});

// elemen .reveal muncul saat terlihat di layar
const pengamat = new IntersectionObserver(daftar => {
daftar.forEach(d => {
    if (d.isIntersecting) {
    d.target.classList.add('in');
    pengamat.unobserve(d.target);
    }
});
}, { threshold: 0.12 });
document.querySelectorAll('.reveal').forEach(el => pengamat.observe(el));