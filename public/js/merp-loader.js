/**
 * ═══════════════════════════════════════════════════════════════════
 * MERP Premium Loader - Elegant Modern Design
 * ═══════════════════════════════════════════════════════════════════
 */

(function () {
    'use strict';

    // ⛔ Prevent duplicate loader
    if (window.__MERP_LOADER_INITIALIZED__) return;
    window.__MERP_LOADER_INITIALIZED__ = true;

    /* =======================
     * CONFIGURATION
     * ======================= */
    const CONFIG = {
        logoPath: '/images/logo.svg',
        fadeDuration: 800,
        showDuration: 2000,
        fontFamily: 'Cairo'
    };

    // MERP Brand Colors
    const BRAND = {
        teal: '#00A89C',
        blue: '#2B5BA4',
        navy: '#17294B',
        tealLight: 'rgba(0, 168, 156, 0.1)',
        blueLight: 'rgba(43, 91, 164, 0.1)'
    };

    // Detect RTL
    const isRTL = document.documentElement.getAttribute('dir') === 'rtl';

    /* =======================
     * STYLES
     * ======================= */
    const styles = document.createElement('style');
    styles.id = 'merp-loader-styles';
    styles.textContent = `
        @import url('https://fonts.googleapis.com/css2?family=${CONFIG.fontFamily}:wght@400;600;700;800;900&display=swap');

        /* ==========================================
           LOADER CONTAINER
           ========================================== */
        #merp-loader {
            position: fixed;
            inset: 0;
            background: linear-gradient(135deg, #0f1f2e 0%, ${BRAND.navy} 100%);
            display: flex;
            justify-content: center;
            align-items: center;
            z-index: 999999;
            transition: opacity ${CONFIG.fadeDuration}ms cubic-bezier(0.4, 0, 0.2, 1),
                        visibility ${CONFIG.fadeDuration}ms;
            overflow: hidden;
        }

        #merp-loader.fade-out {
            opacity: 0;
            visibility: hidden;
        }

        /* Background Pattern */
        #merp-loader::before {
            content: '';
            position: absolute;
            inset: 0;
            background-image: 
                radial-gradient(circle at 25% 25%, ${BRAND.tealLight} 0%, transparent 50%),
                radial-gradient(circle at 75% 75%, ${BRAND.blueLight} 0%, transparent 50%);
            animation: bgPulse 8s ease-in-out infinite;
        }

        @keyframes bgPulse {
            0%, 100% { opacity: 0.6; transform: scale(1); }
            50% { opacity: 1; transform: scale(1.1); }
        }

        /* ==========================================
           MAIN CONTENT WRAPPER
           ========================================== */
        .merp-loader-wrapper {
            position: relative;
            z-index: 10;
            text-align: center;
            animation: fadeInUp 0.8s cubic-bezier(0.16, 1, 0.3, 1);
        }

        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* ==========================================
           LOGO SECTION
           ========================================== */
        .merp-logo-section {
            position: relative;
            width: 200px;
            height: 200px;
            margin: 0 auto 60px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        /* Circular Progress Ring */
        .merp-progress-ring {
            position: absolute;
            width: 100%;
            height: 100%;
            border-radius: 50%;
            border: 3px solid transparent;
            border-top-color: ${BRAND.teal};
            border-right-color: ${BRAND.blue};
            animation: rotate 3s linear infinite;
        }

        .merp-progress-ring:nth-child(2) {
            width: 85%;
            height: 85%;
            border-top-color: ${BRAND.blue};
            border-right-color: ${BRAND.teal};
            animation-duration: 2s;
            animation-direction: reverse;
            opacity: 0.7;
        }

        @keyframes rotate {
            from { transform: rotate(0deg); }
            to { transform: rotate(360deg); }
        }

        /* Logo Container */
        .merp-logo-box {
            position: relative;
            width: 140px;
            height: 140px;
            background: #ffffff;
            border-radius: 32px;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 
                0 20px 60px rgba(0, 0, 0, 0.3),
                0 0 0 1px rgba(255, 255, 255, 0.1),
                inset 0 1px 0 rgba(255, 255, 255, 0.8);
            animation: logoFloat 4s ease-in-out infinite;
            z-index: 5;
        }

        @keyframes logoFloat {
            0%, 100% {
                transform: translateY(0);
                box-shadow: 
                    0 20px 60px rgba(0, 0, 0, 0.3),
                    0 0 0 1px rgba(255, 255, 255, 0.1),
                    inset 0 1px 0 rgba(255, 255, 255, 0.8);
            }
            50% {
                transform: translateY(-10px);
                box-shadow: 
                    0 30px 80px rgba(0, 0, 0, 0.4),
                    0 0 0 1px rgba(255, 255, 255, 0.2),
                    inset 0 1px 0 rgba(255, 255, 255, 0.9);
            }
        }

        /* Logo Image */
        .merp-logo-image {
            width: 100px;
            height: 100px;
            object-fit: contain;
            display: block;
            filter: none !important;
        }

        /* Logo Grid Fallback */
        .merp-logo-fallback {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 10px;
            padding: 25px;
        }

        .merp-logo-fallback-square {
            width: 24px;
            height: 24px;
            background: linear-gradient(135deg, ${BRAND.teal}, ${BRAND.blue});
            border-radius: 6px;
        }

        /* ==========================================
           BRAND TEXT
           ========================================== */
        .merp-brand-text {
            margin-bottom: 16px;
        }

        .merp-brand-name {
            font-family: ${CONFIG.fontFamily}, sans-serif;
            font-size: 3.5rem;
            font-weight: 900;
            background: linear-gradient(135deg, ${BRAND.teal} 0%, ${BRAND.blue} 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            letter-spacing: 0.15em;
            margin: 0;
            line-height: 1.2;
        }

        .merp-brand-tagline {
            font-family: ${CONFIG.fontFamily}, sans-serif;
            font-size: 0.95rem;
            font-weight: 600;
            color: rgba(255, 255, 255, 0.7);
            letter-spacing: 0.2em;
            text-transform: uppercase;
            margin-top: 12px;
            animation: taglineFade 2s ease-in-out infinite;
        }

        @keyframes taglineFade {
            0%, 100% { opacity: 0.6; }
            50% { opacity: 1; }
        }

        /* ==========================================
           LOADING INDICATOR
           ========================================== */
        .merp-loading-indicator {
            margin-top: 50px;
        }

        .merp-loading-text {
            font-family: ${CONFIG.fontFamily}, sans-serif;
            font-size: 0.875rem;
            font-weight: 600;
            color: ${BRAND.teal};
            letter-spacing: 0.1em;
            margin-bottom: 20px;
            text-transform: uppercase;
        }

        /* Progress Bar */
        .merp-progress-container {
            width: 320px;
            margin: 0 auto;
        }

        .merp-progress-track {
            width: 100%;
            height: 4px;
            background: rgba(255, 255, 255, 0.1);
            border-radius: 10px;
            overflow: hidden;
            position: relative;
        }

        .merp-progress-fill {
            height: 100%;
            width: 0%;
            background: linear-gradient(90deg, ${BRAND.teal}, ${BRAND.blue}, ${BRAND.teal});
            background-size: 200% 100%;
            border-radius: 10px;
            animation: progressAnimation 2s ease-in-out infinite, gradientShift 3s linear infinite;
            box-shadow: 0 0 20px ${BRAND.teal}80;
        }

        @keyframes progressAnimation {
            0% { width: 0%; }
            50% { width: 70%; }
            100% { width: 100%; }
        }

        @keyframes gradientShift {
            0%, 100% { background-position: 0% 50%; }
            50% { background-position: 100% 50%; }
        }

        /* Loading Dots */
        .merp-loading-dots {
            display: flex;
            justify-content: center;
            gap: 8px;
            margin-top: 24px;
        }

        .merp-dot {
            width: 8px;
            height: 8px;
            border-radius: 50%;
            background: ${BRAND.teal};
            animation: dotPulse 1.4s ease-in-out infinite;
        }

        .merp-dot:nth-child(1) { animation-delay: 0s; }
        .merp-dot:nth-child(2) { animation-delay: 0.2s; }
        .merp-dot:nth-child(3) { animation-delay: 0.4s; }

        @keyframes dotPulse {
            0%, 80%, 100% {
                opacity: 0.4;
                transform: scale(0.8);
            }
            40% {
                opacity: 1;
                transform: scale(1.2);
            }
        }

        /* ==========================================
           RESPONSIVE DESIGN
           ========================================== */
        @media (max-width: 768px) {
            .merp-logo-section {
                width: 160px;
                height: 160px;
                margin-bottom: 50px;
            }

            .merp-logo-box {
                width: 120px;
                height: 120px;
                border-radius: 28px;
            }

            .merp-logo-image {
                width: 85px;
                height: 85px;
            }

            .merp-brand-name {
                font-size: 2.5rem;
                letter-spacing: 0.1em;
            }

            .merp-brand-tagline {
                font-size: 0.85rem;
            }

            .merp-progress-container {
                width: 280px;
            }
        }

        @media (max-width: 480px) {
            .merp-logo-section {
                width: 140px;
                height: 140px;
                margin-bottom: 40px;
            }

            .merp-logo-box {
                width: 100px;
                height: 100px;
                border-radius: 24px;
            }

            .merp-logo-image {
                width: 70px;
                height: 70px;
            }

            .merp-brand-name {
                font-size: 2rem;
                letter-spacing: 0.08em;
            }

            .merp-brand-tagline {
                font-size: 0.75rem;
                margin-top: 8px;
            }

            .merp-loading-indicator {
                margin-top: 40px;
            }

            .merp-progress-container {
                width: 240px;
            }

            .merp-loading-text {
                font-size: 0.8rem;
                margin-bottom: 16px;
            }
        }
    `;

    /* =======================
     * HTML STRUCTURE
     * ======================= */
    const html = `
        <div id="merp-loader">
            <div class="merp-loader-wrapper">
                <!-- Logo Section -->
                <div class="merp-logo-section">
                    <div class="merp-progress-ring"></div>
                    <div class="merp-progress-ring"></div>
                    <div class="merp-logo-box">
                        <img src="${CONFIG.logoPath}" 
                             alt="MERP Logo" 
                             class="merp-logo-image"
                             onerror="this.style.display='none'; this.nextElementSibling.style.display='grid';">
                        <div class="merp-logo-fallback" style="display:none;">
                            <div class="merp-logo-fallback-square"></div>
                            <div class="merp-logo-fallback-square"></div>
                            <div class="merp-logo-fallback-square"></div>
                            <div class="merp-logo-fallback-square"></div>
                        </div>
                    </div>
                </div>

                <!-- Brand Text -->
                <div class="merp-brand-text">
                    <h1 class="merp-brand-name">MERP</h1>
                    <p class="merp-brand-tagline">
                        ${isRTL ? 'نظام تخطيط موارد المؤسسات' : 'Enterprise Resource Planning'}
                    </p>
                </div>

                <!-- Loading Indicator -->
                <div class="merp-loading-indicator">
                    <div class="merp-loading-text">${isRTL ? 'جاري التحميل' : 'Loading'}</div>
                    <div class="merp-progress-container">
                        <div class="merp-progress-track">
                            <div class="merp-progress-fill"></div>
                        </div>
                    </div>
                    <div class="merp-loading-dots">
                        <div class="merp-dot"></div>
                        <div class="merp-dot"></div>
                        <div class="merp-dot"></div>
                    </div>
                </div>
            </div>
        </div>
    `;

    /* =======================
     * INITIALIZATION
     * ======================= */
    const startTime = Date.now();

    function init() {
        if (document.head && document.body) {
            document.head.appendChild(styles);
            document.body.insertAdjacentHTML('afterbegin', html);
        }
    }

    function removeLoader() {
        const loader = document.getElementById('merp-loader');
        if (!loader) return;

        const elapsedTime = Date.now() - startTime;
        const remainingTime = Math.max(0, CONFIG.showDuration - elapsedTime);

        setTimeout(() => {
            loader.classList.add('fade-out');
            setTimeout(() => {
                loader.remove();
                if (styles.parentNode) {
                    styles.remove();
                }
            }, CONFIG.fadeDuration);
        }, remainingTime);
    }

    // Initialize
    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', init);
    } else {
        init();
    }

    // Remove on load
    window.addEventListener('load', removeLoader);

    // Fallback timeout
    setTimeout(() => {
        const loader = document.getElementById('merp-loader');
        if (loader) {
            loader.classList.add('fade-out');
            setTimeout(() => {
                loader.remove();
                if (styles.parentNode) {
                    styles.remove();
                }
            }, CONFIG.fadeDuration);
        }
    }, 10000);

})();
