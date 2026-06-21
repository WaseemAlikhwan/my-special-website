document.addEventListener('DOMContentLoaded', () => {
    const dialog = document.getElementById('project-gallery-dialog');

    if (!dialog || typeof dialog.showModal !== 'function') {
        return;
    }

    const titleEl = document.getElementById('project-gallery-title');
    const counterEl = document.getElementById('project-gallery-counter');
    const imageEl = document.getElementById('project-gallery-image');
    const thumbsEl = document.getElementById('project-gallery-thumbs');
    const prevBtn = document.getElementById('project-gallery-prev');
    const nextBtn = document.getElementById('project-gallery-next');
    const closeBtn = document.getElementById('project-gallery-close');

    let images = [];
    let currentIndex = 0;
    let galleryTitle = '';

    const render = () => {
        if (images.length === 0) {
            return;
        }

        const src = images[currentIndex];
        imageEl.src = src;
        imageEl.alt = galleryTitle;
        counterEl.textContent = `${currentIndex + 1} / ${images.length}`;
        prevBtn.disabled = currentIndex === 0;
        nextBtn.disabled = currentIndex === images.length - 1;

        thumbsEl.innerHTML = images
            .map((url, index) => {
                const active = index === currentIndex
                    ? 'border-violet-500 ring-2 ring-violet-500/40'
                    : 'border-slate-700 opacity-70 hover:opacity-100';

                return `
                    <button
                        type="button"
                        class="project-gallery-thumb shrink-0 overflow-hidden rounded-lg border-2 ${active} transition"
                        data-index="${index}"
                        aria-label="Image ${index + 1}"
                    >
                        <img src="${url}" alt="" class="h-14 w-20 object-cover" loading="lazy">
                    </button>
                `;
            })
            .join('');

        thumbsEl.querySelectorAll('.project-gallery-thumb').forEach((button) => {
            button.addEventListener('click', () => {
                currentIndex = Number(button.dataset.index);
                render();
            });
        });
    };

    const openGallery = (title, urls) => {
        galleryTitle = title;
        images = urls;
        currentIndex = 0;
        titleEl.textContent = title;
        render();
        dialog.showModal();
    };

    document.querySelectorAll('.project-gallery-open').forEach((trigger) => {
        trigger.addEventListener('click', () => {
            let urls = [];

            try {
                urls = JSON.parse(trigger.dataset.galleryImages ?? '[]');
            } catch {
                urls = [];
            }

            if (urls.length === 0) {
                return;
            }

            openGallery(trigger.dataset.galleryTitle ?? '', urls);
        });
    });

    prevBtn?.addEventListener('click', () => {
        if (currentIndex > 0) {
            currentIndex -= 1;
            render();
        }
    });

    nextBtn?.addEventListener('click', () => {
        if (currentIndex < images.length - 1) {
            currentIndex += 1;
            render();
        }
    });

    closeBtn?.addEventListener('click', () => dialog.close());

    dialog.addEventListener('click', (event) => {
        const rect = dialog.getBoundingClientRect();
        const isBackdrop =
            event.clientX < rect.left ||
            event.clientX > rect.right ||
            event.clientY < rect.top ||
            event.clientY > rect.bottom;

        if (isBackdrop) {
            dialog.close();
        }
    });

    dialog.addEventListener('keydown', (event) => {
        if (event.key === 'ArrowLeft') {
            event.preventDefault();
            if (currentIndex > 0) {
                currentIndex -= 1;
                render();
            }
        }

        if (event.key === 'ArrowRight') {
            event.preventDefault();
            if (currentIndex < images.length - 1) {
                currentIndex += 1;
                render();
            }
        }
    });
});
