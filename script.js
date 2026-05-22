// Highlight active nav link based on current page
(function () {
  const path = window.location.pathname.split('/').pop() || 'index.php';
  document.querySelectorAll('nav a').forEach(a => {
    const href = a.getAttribute('href');
    if (href === path) a.classList.add('active');
  });
})();

// Staggered card entrance animation on scroll
const observer = new IntersectionObserver((entries) => {
  entries.forEach((entry, i) => {
    if (entry.isIntersecting) {
      entry.target.style.animationPlayState = 'running';
      observer.unobserve(entry.target);
    }
  });
}, { threshold: 0.1 });

document.querySelectorAll('.card, .content-panel, .info-box').forEach(el => {
  el.style.animationPlayState = 'paused';
  observer.observe(el);
});

// Subtle parallax tilt on cards
document.querySelectorAll('.card').forEach(card => {
  card.addEventListener('mousemove', e => {
    const rect = card.getBoundingClientRect();
    const x = ((e.clientX - rect.left) / rect.width - 0.5) * 8;
    const y = ((e.clientY - rect.top) / rect.height - 0.5) * -8;
    card.style.transform = `translateY(-6px) rotateY(${x}deg) rotateX(${y}deg)`;
  });
  card.addEventListener('mouseleave', () => {
    card.style.transform = '';
  });
});

// Typing cursor blink on hero h2 (if present)
const heroH2 = document.querySelector('.hero h2');
if (heroH2) {
  heroH2.style.borderRight = 'none';
}
