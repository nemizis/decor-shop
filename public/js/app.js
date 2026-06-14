/* ============================================================
   ДЕКОР ДЛЯ ДОМА — Main JS
   ============================================================ */

document.addEventListener('DOMContentLoaded', () => {

  // ── Hero Slider ──────────────────────────────────────────
  const slider = document.querySelector('.hero-slider');
  if (slider) {
    const slides = slider.querySelectorAll('.hero-slide');
    const dots   = slider.querySelectorAll('.hero-dot');
    let current  = 0;
    let timer;

    const goTo = (n) => {
      slides[current].classList.remove('active');
      dots[current]?.classList.remove('active');
      current = (n + slides.length) % slides.length;
      slides[current].classList.add('active');
      dots[current]?.classList.add('active');
    };

    const autoplay = () => { timer = setInterval(() => goTo(current + 1), 5000); };
    const resetAuto = () => { clearInterval(timer); autoplay(); };

    autoplay();

    slider.querySelector('.hero-arrow.prev')?.addEventListener('click', () => { goTo(current - 1); resetAuto(); });
    slider.querySelector('.hero-arrow.next')?.addEventListener('click', () => { goTo(current + 1); resetAuto(); });
    dots.forEach((d, i) => d.addEventListener('click', () => { goTo(i); resetAuto(); }));
  }

  // ── Cart quantity controls ────────────────────────────────
  document.querySelectorAll('.qty-control').forEach(ctrl => {
    const input = ctrl.querySelector('.qty-input');
    ctrl.querySelector('.qty-minus')?.addEventListener('click', () => {
      const v = parseInt(input.value) - 1;
      if (v >= 1) { input.value = v; input.dispatchEvent(new Event('change')); }
    });
    ctrl.querySelector('.qty-plus')?.addEventListener('click', () => {
      const v = parseInt(input.value) + 1;
      if (v <= 99) { input.value = v; input.dispatchEvent(new Event('change')); }
    });
    input?.addEventListener('change', () => {
      const form = ctrl.closest('form');
      if (form) form.requestSubmit();
    });
  });

  // ── Auto-dismiss alerts ───────────────────────────────────
  document.querySelectorAll('.alert-auto').forEach(el => {
    setTimeout(() => {
      el.style.transition = 'opacity .5s';
      el.style.opacity = '0';
      setTimeout(() => el.remove(), 500);
    }, 4000);
  });

  // ── Confirm delete ───────────────────────────────────────
  document.querySelectorAll('[data-confirm]').forEach(btn => {
    btn.addEventListener('click', (e) => {
      if (!confirm(btn.dataset.confirm || 'Вы уверены?')) {
        e.preventDefault();
      }
    });
  });

  // ── Star rating input ────────────────────────────────────
  document.querySelectorAll('.star-rating').forEach(widget => {
    const labels = widget.querySelectorAll('label');
    labels.forEach(label => {
      label.addEventListener('mouseenter', () => {
        const val = parseInt(label.getAttribute('for').replace('star', ''));
        labels.forEach(l => {
          l.style.color = parseInt(l.getAttribute('for').replace('star', '')) <= val ? '#F4A824' : '#ddd';
        });
      });
    });
    widget.addEventListener('mouseleave', () => {
      labels.forEach(l => { l.style.color = ''; });
    });
  });

  // ── Navbar cart badge live update ────────────────────────
  const cartBadge = document.getElementById('cart-badge');
  if (cartBadge) {
    document.querySelectorAll('form[action*="cart/add"]').forEach(f => {
      f.addEventListener('submit', () => {
        const n = parseInt(cartBadge.textContent || '0') + 1;
        cartBadge.textContent = n;
        cartBadge.style.display = '';
      });
    });
  }

});
