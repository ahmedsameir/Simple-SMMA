// Smooth scrolling for navigation links
document.querySelectorAll('a[href^="#"]').forEach(anchor => {
  anchor.addEventListener('click', function (e) {
    e.preventDefault();
    const target = document.querySelector(this.getAttribute('href'));
    if (target) {
      target.scrollIntoView({ behavior: 'smooth', block: 'start' });
    }
  });
});

// Header scroll effect
window.addEventListener('scroll', () => {
  const header = document.querySelector('header');
  if (window.scrollY > 100) {
    header.style.background = 'rgba(102, 126, 234, 0.95)';
  } else {
    header.style.background = 'rgba(255, 255, 255, 0.1)';
  }
});

// Animation on scroll
const observerOptions = { threshold: 0.1, rootMargin: '0px 0px -50px 0px' };

const observer = new IntersectionObserver((entries) => {
  entries.forEach(entry => {
    if (entry.isIntersecting) {
      entry.target.style.opacity = '1';
      entry.target.style.transform = 'translateY(0)';
    }
  });
}, observerOptions);

// Observe fade-in targets
document.querySelectorAll('.service-card, .feature-item, .stat-item').forEach(el => {
  el.style.opacity = '0';
  el.style.transform = 'translateY(30px)';
  el.style.transition = 'all 0.6s ease';
  observer.observe(el);
});

// Counter animation for stats
f// Example animation for numbers
function animateNumber(elementId, endValue) {
  let element = document.getElementById(elementId);
  let current = 0;
  let duration = 1500;
  let stepTime = Math.abs(Math.floor(duration / endValue));

  let timer = setInterval(() => {
      current++;
      element.textContent = current + 'k+';
      if (current >= endValue) {
          clearInterval(timer);
      }
  }, stepTime);
}

// Call the function for the stat
animateNumber('stat-users', 50);


// Initialize stats counters when in view
const statsObserver = new IntersectionObserver((entries) => {
  entries.forEach(entry => {
    if (entry.isIntersecting) {
      const statNumber = entry.target.querySelector('.stat-number');
      const text = statNumber.textContent;
      const number = parseInt(text.replace(/\D/g, ''));
      if (text.includes('%')) statNumber.dataset.base = 'percent';
      if (text.includes('24/7')) { statNumber.dataset.base = 'fixed'; statNumber.dataset.fixedLabel = '24/7'; }
      if (text.includes('+')) statNumber.dataset.plus = 'true';
      if (number) animateCounter(statNumber, number);
      statsObserver.unobserve(entry.target);
    }
  });
});

document.querySelectorAll('.stat-item').forEach(item => statsObserver.observe(item));

// Pricing button -> prefill contact form service
document.querySelectorAll('.select-plan').forEach(btn => {
  btn.addEventListener('click', () => {
    const plan = btn.dataset.plan || '';
    const input = document.querySelector('input[name="service"]');
    if (input) {
      input.value = plan + ' Plan';
      document.querySelector('#contact').scrollIntoView({ behavior: 'smooth' });
    }
  });
});
