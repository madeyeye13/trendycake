window.flyToCart = function (sourceImgEl) {
    const cartIcon = document.getElementById('cart-icon-anchor');
    if (!sourceImgEl || !cartIcon) return;

    const sourceRect = sourceImgEl.getBoundingClientRect();
    const targetRect = cartIcon.getBoundingClientRect();

    const startSize = 40; // capped starting size, regardless of source image dimensions
    const centerOffsetX = (sourceRect.width - startSize) / 2;
    const centerOffsetY = (sourceRect.height - startSize) / 2;

    const clone = sourceImgEl.cloneNode(true);
    clone.style.position = 'fixed';
    clone.style.top = (sourceRect.top + centerOffsetY) + 'px';
    clone.style.left = (sourceRect.left + centerOffsetX) + 'px';
    clone.style.width = startSize + 'px';
    clone.style.height = startSize + 'px';
    clone.style.borderRadius = '9999px';
    clone.style.objectFit = 'cover';
    clone.style.zIndex = '9999';
    clone.style.pointerEvents = 'none';
    clone.style.transition = 'all 600ms cubic-bezier(0.55, 0, 0.85, 0.35)';
    clone.style.opacity = '1';

    document.body.appendChild(clone);

    // Force a reflow so the transition actually animates from the start position
    void clone.offsetWidth;

    clone.style.top = targetRect.top + targetRect.height / 2 + 'px';
    clone.style.left = targetRect.left + targetRect.width / 2 + 'px';
    clone.style.width = '8px';
    clone.style.height = '8px';
    clone.style.opacity = '0.4';

    setTimeout(() => {
        clone.remove();
        bumpCartIcon();
    }, 600);
};

function bumpCartIcon() {
    const cartIcon = document.getElementById('cart-icon-anchor');
    if (!cartIcon) return;

    cartIcon.classList.add('cart-bump');
    setTimeout(() => cartIcon.classList.remove('cart-bump'), 300);
}