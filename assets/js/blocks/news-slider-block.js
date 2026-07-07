/**
 * Progressive enhancement for .js-news-slider tracks: wires the prev/next
 * buttons rendered next to the title to scroll by one card width. Without
 * this, the track already works as a native horizontal-scroll list
 * (CSS scroll-snap in news-slider-block.css) — this only adds the controls.
 */
document.addEventListener('DOMContentLoaded', function () {
    document.querySelectorAll('.js-news-slider').forEach(function (track) {
        var header = track.closest('.news-slider-block').querySelector('.news-slider-block__header');
        var prevBtn = header && header.querySelector('[data-slider-prev]');
        var nextBtn = header && header.querySelector('[data-slider-next]');

        if (!prevBtn || !nextBtn) {
            return;
        }

        var scrollByCard = function (direction) {
            var card = track.querySelector('.news-slider-block__card');
            var distance = card ? card.getBoundingClientRect().width + 20 : track.clientWidth;
            track.scrollBy({ left: direction * distance, behavior: 'smooth' });
        };

        prevBtn.addEventListener('click', function () { scrollByCard(-1); });
        nextBtn.addEventListener('click', function () { scrollByCard(1); });
    });
});
