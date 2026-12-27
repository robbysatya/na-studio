const root = document.documentElement;

// Theme toggle: light is the default (DESIGN.md), stored choice wins.
const themeButtons = [...document.querySelectorAll('[data-theme-toggle]')];

function applyTheme(theme) {
    root.classList.toggle('dark', theme === 'dark');
    localStorage.setItem('theme', theme);

    const label = theme === 'dark' ? 'Aktifkan mode terang' : 'Aktifkan mode gelap';

    themeButtons.forEach((button) => {
        button.setAttribute('aria-pressed', String(theme === 'dark'));
        button.setAttribute('aria-label', label);
    });
}

applyTheme(localStorage.getItem('theme') === 'dark' ? 'dark' : 'light');

themeButtons.forEach((button) => {
    button.addEventListener('click', () => {
        applyTheme(root.classList.contains('dark') ? 'light' : 'dark');
    });
});

// Mobile navigation sheet: aria-expanded, Escape to close, focus returns to the trigger.
const navToggle = document.querySelector('[data-nav-toggle]');
const navPanel = document.querySelector('[data-nav-panel]');

function setNav(open) {
    if (!navToggle || !navPanel) return;

    navToggle.setAttribute('aria-expanded', String(open));
    navPanel.classList.toggle('hidden', !open);

    if (open) {
        navPanel.querySelector('a')?.focus();
    } else {
        navToggle.focus();
    }
}

navToggle?.addEventListener('click', () => {
    setNav(navToggle.getAttribute('aria-expanded') !== 'true');
});

navPanel?.addEventListener('click', (event) => {
    if (event.target.closest('a')) setNav(false);
});

document.addEventListener('keydown', (event) => {
    if (event.key === 'Escape' && navToggle?.getAttribute('aria-expanded') === 'true') {
        setNav(false);
    }
});

// Delete confirmation: native dialog traps focus, Escape closes, focus returns to the trigger.
const confirmDialog = document.querySelector('[data-confirm-dialog]');
const confirmTitle = document.querySelector('[data-confirm-title]');
const confirmMessage = document.querySelector('[data-confirm-message]');
const confirmCancel = document.querySelector('[data-confirm-cancel]');
const confirmAccept = document.querySelector('[data-confirm-accept]');

if (confirmDialog) {
    let pendingForm = null;
    let trigger = null;

    confirmDialog.addEventListener('close', () => {
        pendingForm = null;
        trigger?.focus();
        trigger = null;
    });

    confirmDialog.addEventListener('keydown', (event) => {
        if (event.key === 'Escape') confirmDialog.close();
    });

    confirmCancel?.addEventListener('click', () => confirmDialog.close());

    confirmAccept?.addEventListener('click', () => {
        const form = pendingForm;
        if (!form) return;
        pendingForm = null;
        trigger = null;
        confirmDialog.close();
        form.submit();
    });

    document.addEventListener('submit', (event) => {
        const form = event.target;
        if (!(form instanceof HTMLFormElement) || !form.hasAttribute('data-confirm-delete')) return;

        event.preventDefault();
        pendingForm = form;
        trigger = document.activeElement;

        const label = form.dataset.confirmDelete;
        confirmTitle.textContent = `Hapus ${label}?`;
        confirmMessage.textContent = `Tindakan ini menghapus ${label} secara permanen dan tidak dapat dibatalkan.`;

        confirmDialog.showModal();
        confirmCancel?.focus();
    });
}

const galleryInput = document.querySelector('[data-gallery-input]');
const galleryPreviews = document.querySelector('[data-gallery-previews]');
let previewUrls = [];

function renderGalleryPreviews() {
    if (!galleryInput || !galleryPreviews) return;

    previewUrls.forEach((url) => URL.revokeObjectURL(url));
    previewUrls = [];
    galleryPreviews.replaceChildren();

    [...galleryInput.files].forEach((file, index) => {
        const url = URL.createObjectURL(file);
        previewUrls.push(url);

        const item = document.createElement('figure');
        item.className = 'relative';

        const image = document.createElement('img');
        image.src = url;
        image.alt = `Pratinjau foto ${index + 1}`;
        image.width = 160;
        image.height = 120;
        image.className = 'aspect-[4/3] w-full rounded-box border border-line object-cover';

        const remove = document.createElement('button');
        remove.type = 'button';
        remove.textContent = 'Hapus';
        remove.dataset.removePreview = String(index);
        remove.className = 'mt-1 min-h-11 w-full rounded-box border border-line text-xs font-medium text-ink hover:bg-page';

        item.append(image, remove);
        galleryPreviews.append(item);
    });
}

if (galleryInput && galleryPreviews) {
    galleryInput.addEventListener('change', renderGalleryPreviews);

    galleryPreviews.addEventListener('click', (event) => {
        const button = event.target instanceof Element ? event.target.closest('[data-remove-preview]') : null;
        if (!button) return;

        const index = Number(button.dataset.removePreview);
        const transfer = new DataTransfer();
        [...galleryInput.files].forEach((file, fileIndex) => {
            if (fileIndex !== index) transfer.items.add(file);
        });
        galleryInput.files = transfer.files;
        renderGalleryPreviews();
        galleryInput.focus();
    });

    window.addEventListener('pagehide', () => {
        previewUrls.forEach((url) => URL.revokeObjectURL(url));
    });
}

const projectGallery = document.querySelector('[data-project-gallery]');

if (projectGallery) {
    const mainImage = projectGallery.querySelector('[data-gallery-main]');
    const thumbnails = [...projectGallery.querySelectorAll('[data-gallery-thumb]')];

    thumbnails.forEach((thumbnail) => {
        thumbnail.addEventListener('click', () => {
            if (!mainImage) return;

            mainImage.src = thumbnail.dataset.fullSrc;
            mainImage.alt = thumbnail.dataset.fullAlt;
            mainImage.width = Number(thumbnail.dataset.fullWidth) || mainImage.width;
            mainImage.height = Number(thumbnail.dataset.fullHeight) || mainImage.height;

            thumbnails.forEach((item) => {
                item.setAttribute('aria-current', String(item === thumbnail));
            });
        });
    });
}

const projectSliders = [...document.querySelectorAll('[data-project-slider]')];

projectSliders.forEach((slider) => {
    const track = slider.querySelector('[data-slide-track]');
    const slides = [...slider.querySelectorAll('[data-slide]')];
    const counter = slider.querySelector('[data-slide-counter]');
    const previous = slider.querySelector('[data-slide-prev]');
    const next = slider.querySelector('[data-slide-next]');

    if (!track || slides.length === 0) return;

    let current = 0;

    function showSlide(index) {
        current = (index + slides.length) % slides.length;
        track.style.transform = `translateX(-${current * 100}%)`;
        slides.forEach((slide, slideIndex) => {
            slide.setAttribute('aria-hidden', String(slideIndex !== current));
        });
        if (counter) counter.textContent = `${current + 1} / ${slides.length}`;
    }

    previous?.addEventListener('click', () => showSlide(current - 1));
    next?.addEventListener('click', () => showSlide(current + 1));

    slider.addEventListener('keydown', (event) => {
        if (event.key === 'ArrowLeft' || event.key === 'ArrowRight') {
            event.preventDefault();
            showSlide(current + (event.key === 'ArrowRight' ? 1 : -1));
        }
    });

    showSlide(0);
});

// Current section marker in the nav (wave underline), set by scroll position.
const spyLinks = [...document.querySelectorAll('[data-spy]')];
const spyTargets = spyLinks
    .map((link) => {
        const href = link.getAttribute('href');

        return href?.startsWith('#') ? document.querySelector(href) : null;
    })
    .filter(Boolean);

if (spyTargets.length > 0) {
    const observer = new IntersectionObserver(
        (entries) => {
            entries.forEach((entry) => {
                if (!entry.isIntersecting) return;

                spyLinks.forEach((link) => {
                    const active = link.getAttribute('href') === `#${entry.target.id}`;
                    if (active) {
                        link.setAttribute('aria-current', 'location');
                    } else {
                        link.removeAttribute('aria-current');
                    }
                });
            });
        },
        { rootMargin: '-40% 0px -55% 0px' },
    );

    spyTargets.forEach((section) => observer.observe(section));
}

// Sticky header gains the one elevation shadow after leaving the top (DESIGN.md dose cap).
const header = document.querySelector('[data-header]');

if (header) {
    const syncHeader = () => header.classList.toggle('shadow-overlay', window.scrollY > 8);
    syncHeader();
    window.addEventListener('scroll', syncHeader, { passive: true });
}
