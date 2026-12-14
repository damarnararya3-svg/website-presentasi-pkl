<div
    class="lightbox"
    data-lightbox
    role="dialog"
    aria-modal="true"
    aria-label="Penampil gambar"
    hidden
>
    <div class="lightbox__stage">
        <button
            type="button"
            class="lightbox__button lightbox__close"
            data-lightbox-close
            aria-label="Tutup penampil gambar"
        >
            <x-presentation.icon name="x" :size="22" />
        </button>

        <p class="lightbox__counter" data-lightbox-counter aria-live="polite"></p>

        <button
            type="button"
            class="lightbox__button lightbox__nav lightbox__nav--prev"
            data-lightbox-prev
            aria-label="Gambar sebelumnya"
            hidden
        >
            <x-presentation.icon name="chevron-left" :size="24" />
        </button>

        <figure class="lightbox__figure">
            <img class="lightbox__image" data-lightbox-image alt="" hidden>
            <figcaption class="lightbox__caption" data-lightbox-caption></figcaption>
        </figure>

        <button
            type="button"
            class="lightbox__button lightbox__nav lightbox__nav--next"
            data-lightbox-next
            aria-label="Gambar berikutnya"
            hidden
        >
            <x-presentation.icon name="chevron-right" :size="24" />
        </button>
    </div>
</div>
