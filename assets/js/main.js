/* Labnesia WordPress Theme — main.js */
(function () {
    'use strict';

    // ─── Header scroll behavior ───────────────────────────────────────────
    const header = document.getElementById('site-header');
    if (header) {
        const onScroll = () => {
            if (window.scrollY > 10) {
                header.classList.add('scrolled');
                header.classList.remove('not-scrolled');
            } else {
                header.classList.remove('scrolled');
                header.classList.add('not-scrolled');
            }
        };
        window.addEventListener('scroll', onScroll, { passive: true });
        onScroll(); // run on load
    }

    // ─── Mobile menu toggle ───────────────────────────────────────────────
    const menuToggle = document.getElementById('mobile-menu-toggle');
    const mobileMenu = document.getElementById('mobile-menu');
    const iconMenu   = document.getElementById('icon-menu');
    const iconClose  = document.getElementById('icon-close');

    if (menuToggle && mobileMenu) {
        menuToggle.addEventListener('click', () => {
            const isOpen = !mobileMenu.classList.contains('hidden');
            mobileMenu.classList.toggle('hidden', isOpen);
            iconMenu.classList.toggle('hidden', !isOpen);
            iconClose.classList.toggle('hidden', isOpen);
            menuToggle.setAttribute('aria-expanded', String(!isOpen));
            menuToggle.setAttribute('aria-label', isOpen ? 'Buka menu' : 'Tutup menu');
        });

        // Tutup menu saat klik link di dalamnya
        mobileMenu.querySelectorAll('a').forEach(link => {
            link.addEventListener('click', () => {
                mobileMenu.classList.add('hidden');
                iconMenu.classList.remove('hidden');
                iconClose.classList.add('hidden');
                menuToggle.setAttribute('aria-expanded', 'false');
            });
        });
    }

    // ─── Animate on scroll (IntersectionObserver) ────────────────────────
    const observerOptions = { threshold: 0.15, rootMargin: '0px 0px -50px 0px' };
    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.classList.add('is-visible');
                observer.unobserve(entry.target);
            }
        });
    }, observerOptions);

    document.querySelectorAll('[data-animate]').forEach(el => observer.observe(el));

    // ─── AJAX Contact form ────────────────────────────────────────────────
    const contactForm = document.getElementById('labnesia-contact-form');
    if (contactForm && typeof labnesiaData !== 'undefined') {
        contactForm.addEventListener('submit', async (e) => {
            e.preventDefault();
            const btn    = contactForm.querySelector('[type="submit"]');
            const status = document.getElementById('form-status');
            const fd     = new FormData(contactForm);
            fd.append('action', 'labnesia_contact');
            fd.append('nonce', labnesiaData.nonce);

            btn.disabled = true;
            btn.textContent = 'Mengirim...';

            try {
                const res  = await fetch(labnesiaData.ajaxUrl, { method: 'POST', body: fd });
                const data = await res.json();
                if (status) {
                    status.textContent = data.data?.message || (data.success ? 'Pesan terkirim!' : 'Terjadi kesalahan.');
                    status.className   = data.success ? 'text-lime-600 mt-4 font-medium' : 'text-red-600 mt-4 font-medium';
                }
                if (data.success) contactForm.reset();
            } catch {
                if (status) {
                    status.textContent = 'Koneksi gagal. Silakan coba lagi.';
                    status.className   = 'text-red-600 mt-4 font-medium';
                }
            } finally {
                btn.disabled = false;
                btn.textContent = 'Kirim Pesan';
            }
        });
    }

    // ─── Smooth anchor scroll (untuk WordPress anchor links) ────────────
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', (e) => {
            const target = document.querySelector(anchor.getAttribute('href'));
            if (!target) return;
            e.preventDefault();
            const offset = (header ? header.offsetHeight : 0) + 20;
            window.scrollTo({ top: target.getBoundingClientRect().top + window.scrollY - offset, behavior: 'smooth' });
        });
    });

})();
