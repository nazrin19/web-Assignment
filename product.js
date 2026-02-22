// =============================================
//   LUMINI STORE — product.js
//   Works with original asus_rog.html
//   Features:
//   1. Quantity selector injected before buttons
//   2. Add to Cart toast notification
//   3. Checkout redirect with toast
//   4. Image zoom + click overlay
//   5. Staggered page load animation
// =============================================

document.addEventListener('DOMContentLoaded', function () {

    // ================================================
    // 1. INJECT QUANTITY SELECTOR before Check Out btn
    // ================================================
    const firstBtn = document.querySelectorAll('button')[0];

    const qtyHTML = `
        <div id="qty-wrap">
            <span class="qty-label">Quantity:</span>
            <div class="qty-control">
                <button type="button" id="qty-minus">−</button>
                <span id="qty-num">1</span>
                <button type="button" id="qty-plus">+</button>
            </div>
        </div>
    `;

    firstBtn.insertAdjacentHTML('beforebegin', qtyHTML);

    // Inject qty styles into head
    const qtyStyle = document.createElement('style');
    qtyStyle.textContent = `
        #qty-wrap {
            display: flex;
            align-items: center;
            gap: 1rem;
            margin: 1.75rem 0 1rem;
        }
        .qty-label {
            font-size: 0.78rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.08em;
            color: #888888;
            font-family: 'Syne', sans-serif;
        }
        .qty-control {
            display: flex;
            align-items: center;
            background: #141414;
            border: 1px solid rgba(255,255,255,0.07);
            border-radius: 8px;
            overflow: hidden;
        }
        .qty-control button {
            width: 38px !important;
            height: 38px !important;
            max-width: 38px !important;
            background: transparent !important;
            border: none !important;
            color: #f0f0f0 !important;
            font-size: 1.2rem !important;
            cursor: pointer;
            padding: 0 !important;
            margin: 0 !important;
            box-shadow: none !important;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: background 0.2s, color 0.2s;
        }
        .qty-control button:hover {
            background: rgba(74,222,128,0.12) !important;
            color: #4ade80 !important;
            transform: none !important;
        }
        #qty-num {
            min-width: 44px;
            text-align: center;
            font-family: 'Space Mono', monospace;
            font-weight: 700;
            font-size: 0.9rem;
            color: #f0f0f0;
            border-left: 1px solid rgba(255,255,255,0.07);
            border-right: 1px solid rgba(255,255,255,0.07);
            line-height: 38px;
            display: block;
        }
    `;
    document.head.appendChild(qtyStyle);

    // Quantity counter logic
    let qty = 1;

    document.getElementById('qty-minus').addEventListener('click', function (e) {
        e.stopPropagation();
        if (qty > 1) {
            qty--;
            document.getElementById('qty-num').textContent = qty;
        }
    });

    document.getElementById('qty-plus').addEventListener('click', function (e) {
        e.stopPropagation();
        qty++;
        document.getElementById('qty-num').textContent = qty;
    });


    // ================================================
    // 2. TOAST NOTIFICATION
    // ================================================
    const toastStyle = document.createElement('style');
    toastStyle.textContent = `
        #ls-toast {
            position: fixed;
            bottom: 2rem;
            right: 2rem;
            background: #141414;
            border: 1px solid rgba(74,222,128,0.4);
            border-radius: 12px;
            padding: 1rem 1.5rem;
            display: flex;
            align-items: center;
            gap: 0.75rem;
            font-family: 'Syne', sans-serif;
            font-size: 0.875rem;
            font-weight: 600;
            color: #f0f0f0;
            box-shadow: 0 0 30px rgba(74,222,128,0.15), 0 20px 60px rgba(0,0,0,0.5);
            z-index: 9999;
            transform: translateY(120px);
            opacity: 0;
            transition: all 0.35s cubic-bezier(0.4, 0, 0.2, 1);
            min-width: 260px;
            pointer-events: none;
        }
        #ls-toast.show {
            transform: translateY(0);
            opacity: 1;
        }
        #ls-toast .toast-icon { font-size: 1.3rem; }

        /* Image overlay */
        #img-overlay {
            position: fixed;
            inset: 0;
            background: rgba(0,0,0,0.92);
            display: flex;
            align-items: center;
            justify-content: center;
            z-index: 99999;
            cursor: zoom-out;
            opacity: 0;
            transition: opacity 0.25s ease;
        }
        #img-overlay.show { opacity: 1; }
        #img-overlay img {
            max-width: 90vw !important;
            max-height: 90vh !important;
            width: auto !important;
            height: auto !important;
            object-fit: contain !important;
            border-radius: 12px !important;
            border: 1px solid rgba(74,222,128,0.3) !important;
            box-shadow: 0 0 60px rgba(74,222,128,0.2) !important;
            padding: 0 !important;
            background: #0a0a0a !important;
            transform: none !important;
            cursor: zoom-out !important;
            animation: none !important;
        }
    `;
    document.head.appendChild(toastStyle);

    const toast = document.createElement('div');
    toast.id = 'ls-toast';
    toast.innerHTML = '<span class="toast-icon"></span><span class="toast-msg"></span>';
    document.body.appendChild(toast);

    function showToast(icon, message) {
        toast.querySelector('.toast-icon').textContent = icon;
        toast.querySelector('.toast-msg').textContent  = message;
        toast.classList.add('show');
        clearTimeout(toast._timer);
        toast._timer = setTimeout(function () {
            toast.classList.remove('show');
        }, 3000);
    }


    // ================================================
    // 3. BUTTON ACTIONS
    // ================================================
    const allBtns = document.querySelectorAll('button');

    // Check Out button (first real button after qty ones)
    // Find Check Out and Add to Cart by text content
    allBtns.forEach(function (btn) {
        if (btn.textContent.trim() === 'Check Out') {
            btn.addEventListener('click', function () {
                const currentQty = document.getElementById('qty-num').textContent;
                showToast('⚡', 'Proceeding to checkout (Qty: ' + currentQty + ')...');
                setTimeout(function () {
                    window.location.href = 'checkout.html';
                }, 1200);
            });
        }

        if (btn.textContent.trim() === 'Add to Cart') {
            btn.addEventListener('click', function () {
                const currentQty = document.getElementById('qty-num').textContent;
                showToast('🛒', 'Added ' + currentQty + ' item(s) to cart!');

                // Temporary success state
                const original = btn.textContent;
                btn.style.background   = '#4ade80';
                btn.style.color        = '#000';
                btn.style.borderColor  = '#4ade80';
                btn.textContent        = '✓ Added to Cart!';

                setTimeout(function () {
                    btn.style.background  = 'transparent';
                    btn.style.color       = '#4ade80';
                    btn.style.borderColor = 'rgba(74,222,128,0.45)';
                    btn.textContent       = original;
                }, 2000);
            });
        }
    });


    // ================================================
    // 4. IMAGE ZOOM + CLICK OVERLAY
    // ================================================
    const img = document.querySelector('img');

    if (img) {
        img.style.cursor = 'zoom-in';

        // Create overlay
        const overlay = document.createElement('div');
        overlay.id = 'img-overlay';
        const overlayImg = document.createElement('img');
        overlayImg.src = img.src;
        overlayImg.alt = img.alt;
        overlay.appendChild(overlayImg);
        document.body.appendChild(overlay);

        img.addEventListener('click', function () {
            overlayImg.src = img.src;
            overlay.classList.add('show');
        });

        overlay.addEventListener('click', function () {
            overlay.classList.remove('show');
        });
    }


    // ================================================
    // 5. STAGGERED PAGE LOAD ANIMATION
    // ================================================
    const animEls = document.querySelectorAll('h1, img, p, h3, ul, li, #qty-wrap');
    animEls.forEach(function (el, i) {
        el.style.opacity   = '0';
        el.style.transform = 'translateY(22px)';
        el.style.transition = 'opacity 0.5s ease, transform 0.5s ease';
        setTimeout(function () {
            el.style.opacity   = '1';
            el.style.transform = 'translateY(0)';
        }, 80 + i * 60);
    });

});
