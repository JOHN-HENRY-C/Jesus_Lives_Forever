<?php include_once("styles.php"); ?>
<?php include_once("admin/config.php"); ?>
<style>
.magazine-card {
    background: #fff;
    border-radius: 24px;
    box-shadow: 0 15px 50px rgba(0,0,0,0.06);
    overflow: hidden;
    transition: all 0.5s cubic-bezier(0.4, 0, 0.2, 1);
    margin-bottom: 35px;
    border: 1px solid rgba(0,0,0,0.04);
}
.magazine-card:hover {
    transform: translateY(-12px) scale(1.02);
    box-shadow: 0 25px 80px rgba(102, 126, 234, 0.18);
}
.magazine-cover {
    height: 340px;
    background-size: cover;
    background-position: center;
    position: relative;
    background-color: #f0f0f0;
    overflow: hidden;
}
.magazine-cover::after {
    content: '';
    position: absolute;
    bottom: 0;
    left: 0;
    right: 0;
    height: 150px;
    background: linear-gradient(180deg, transparent 0%, rgba(0,0,0,0.85) 100%);
}
.magazine-overlay {
    position: absolute;
    bottom: 0;
    left: 0;
    right: 0;
    padding: 30px 25px 25px;
    color: white;
    z-index: 1;
}
.magazine-title {
    font-size: 22px;
    font-weight: 700;
    margin-bottom: 10px;
    text-shadow: 0 2px 8px rgba(0,0,0,0.4);
    letter-spacing: -0.5px;
}
.magazine-meta {
    font-size: 14px;
    opacity: 0.92;
    font-weight: 500;
    display: flex;
    align-items: center;
    gap: 10px;
}
.magazine-meta i {
    font-size: 12px;
    opacity: 0.8;
}
.btn-read {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    border: none;
    padding: 16px 32px;
    border-radius: 50px;
    color: white;
    font-weight: 600;
    font-size: 14px;
    transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
    box-shadow: 0 8px 25px rgba(102, 126, 234, 0.35);
    text-transform: uppercase;
    letter-spacing: 1.5px;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 10px;
    position: relative;
    overflow: hidden;
}

.btn-read::before {
    content: '';
    position: absolute;
    top: 0;
    left: -100%;
    width: 100%;
    height: 100%;
    background: linear-gradient(90deg, transparent, rgba(255,255,255,0.2), transparent);
    transition: left 0.5s ease;
}

.btn-read:hover::before {
    left: 100%;
}

.btn-read:hover {
    transform: translateY(-4px) scale(1.02);
    box-shadow: 0 15px 40px rgba(102, 126, 234, 0.45);
    color: white;
}

.btn-read:active {
    transform: translateY(-2px) scale(1);
    box-shadow: 0 8px 25px rgba(102, 126, 234, 0.35);
}

.btn-read i {
    font-size: 16px;
}
.pdf-viewer-container {
    width: 100%;
    height: 500px;
    margin: 20px auto;
    box-shadow: 0 4px 20px rgba(0,0,0,0.2);
    border-radius: 10px;
    overflow: hidden;
    background: #f5f5f5;
}
.pdf-viewer-container iframe {
    width: 100%;
    height: 100%;
    border: none;
}

/* Magazine Reader Styles - Book Style with Sliders */
.magazine-reader-wrapper {
    position: relative;
    width: 100%;
    height: 600px;
    background: linear-gradient(135deg, #1a1a2e 0%, #16213e 100%);
    border-radius: 15px;
    overflow: hidden;
    box-shadow: 0 10px 40px rgba(0,0,0,0.3);
}

.magazine-reader-canvas {
    width: 100%;
    height: 100%;
    display: flex;
    align-items: center;
    justify-content: center;
    background: #fff;
}

.magazine-reader-canvas canvas {
    max-width: 100%;
    max-height: 100%;
    box-shadow: 0 5px 25px rgba(0,0,0,0.3);
}

/* Navigation Controls */
.magazine-nav {
    position: absolute;
    top: 50%;
    transform: translateY(-50%);
    width: 60px;
    height: 60px;
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    border: none;
    border-radius: 50%;
    color: white;
    font-size: 24px;
    cursor: pointer;
    display: flex;
    align-items: center;
    justify-content: center;
    transition: all 0.3s ease;
    box-shadow: 0 4px 15px rgba(102, 126, 234, 0.4);
    z-index: 100;
}

.magazine-nav:hover {
    transform: translateY(-50%) scale(1.1);
    box-shadow: 0 6px 20px rgba(102, 126, 234, 0.6);
}

.magazine-nav:active {
    transform: translateY(-50%) scale(0.95);
}

.magazine-nav.prev {
    left: 20px;
}

.magazine-nav.next {
    right: 20px;
}

.magazine-nav:disabled {
    background: #ccc;
    cursor: not-allowed;
    box-shadow: none;
}

.magazine-nav:disabled:hover {
    transform: translateY(-50%);
}

/* Page Indicator */
.magazine-page-indicator {
    position: absolute;
    bottom: 20px;
    left: 50%;
    transform: translateX(-50%);
    background: rgba(0, 0, 0, 0.7);
    color: white;
    padding: 10px 25px;
    border-radius: 25px;
    font-size: 14px;
    font-weight: 500;
    display: flex;
    align-items: center;
    gap: 10px;
    backdrop-filter: blur(10px);
}

.magazine-page-indicator .page-num {
    font-weight: 700;
    color: #667eea;
}

.magazine-page-indicator input[type="range"] {
    width: 150px;
    height: 6px;
    -webkit-appearance: none;
    background: rgba(255, 255, 255, 0.3);
    border-radius: 3px;
    outline: none;
}

.magazine-page-indicator input[type="range"]::-webkit-slider-thumb {
    -webkit-appearance: none;
    width: 18px;
    height: 18px;
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    border-radius: 50%;
    cursor: pointer;
    box-shadow: 0 2px 6px rgba(0,0,0,0.3);
}

.magazine-page-indicator input[type="range"]::-moz-range-thumb {
    width: 18px;
    height: 18px;
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    border-radius: 50%;
    cursor: pointer;
    border: none;
    box-shadow: 0 2px 6px rgba(0,0,0,0.3);
}

/* Loading State */
.magazine-loading {
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    height: 100%;
    color: white;
}

.magazine-loading .spinner {
    width: 50px;
    height: 50px;
    border: 4px solid rgba(255, 255, 255, 0.2);
    border-top-color: #667eea;
    border-radius: 50%;
    animation: spin 1s linear infinite;
}

@keyframes spin {
    to { transform: rotate(360deg); }
}

.magazine-loading p {
    margin-top: 15px;
    font-size: 16px;
    opacity: 0.8;
}

/* Error State */
.magazine-error {
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    height: 100%;
    color: white;
    text-align: center;
    padding: 20px;
}

.magazine-error i {
    font-size: 48px;
    color: #ff6b6b;
    margin-bottom: 15px;
}

.magazine-error p {
    font-size: 16px;
    opacity: 0.8;
}

/* =========================================
   ULTIMATE BOOK STYLE MAGAZINE READER 
   Premium Realistic Design with 3D Animations
   ========================================= */

/* Turn.js Styles */
.turnjs-wrapper {
    width: 100%;
    height: 100%;
    position: relative;
}

.turnjs-wrapper .turn-page {
    background-color: white;
    box-shadow: inset 0 0 30px rgba(0,0,0,0.1);
}

.turnjs-wrapper .turn-page canvas {
    width: 100%;
    height: 100%;
}

/* =============================================
   ULTIMATE SMOOTH REAL BOOK FLIP ANIMATION
   ============================================= */

/* Flip Container */
.flip-container {
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    perspective: 1500px;
    -webkit-perspective: 1500px;
    transform-style: preserve-3d;
    -webkit-transform-style: preserve-3d;
    overflow: hidden;
}

/* Flipping Page */
.flipping-page {
    position: absolute;
    width: 50%;
    height: 100%;
    top: 0;
    transform-style: preserve-3d;
    -webkit-transform-style: preserve-3d;
    backface-visibility: hidden;
    -webkit-backface-visibility: hidden;
}

/* Page Front */
.page-front {
    position: absolute;
    width: 100%;
    height: 100%;
    backface-visibility: hidden;
    -webkit-backface-visibility: hidden;
    background: #fff;
    box-shadow: 3px 0 15px rgba(0,0,0,0.15);
}

/* Page Back */
.page-back {
    position: absolute;
    width: 100%;
    height: 100%;
    backface-visibility: hidden;
    -webkit-backface-visibility: hidden;
    background: linear-gradient(90deg, #f8f8f8 0%, #fff 100%);
    box-shadow: -3px 0 15px rgba(0,0,0,0.15);
}

/* Flip Shadow */
.flip-shadow {
    position: absolute;
    width: 50%;
    height: 100%;
    top: 0;
    pointer-events: none;
}

/* Best Smooth Flip Animation */
.book-flip-wrapper {
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    perspective: 2000px;
    -webkit-perspective: 2000px;
    transform-style: preserve-3d;
    -webkit-transform-style: preserve-3d;
    overflow: hidden;
}

/* Book Flip Page */
.book-flip-page {
    position: absolute;
    width: 50%;
    height: 100%;
    top: 0;
    transform-style: preserve-3d;
    -webkit-transform-style: preserve-3d;
    backface-visibility: hidden;
    -webkit-backface-visibility: hidden;
    background: #fff;
    box-shadow: 5px 0 20px rgba(0,0,0,0.2);
}

/* Book Flip Shadow */
.book-flip-shadow {
    position: absolute;
    width: 50%;
    height: 100%;
    top: 0;
    pointer-events: none;
    z-index: 5;
}

/* =============================================
   PROFESSIONAL 3D BOOK FLIP ANIMATION
   ============================================= */

/* Book Flipper Container */
.book-flipper {
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    perspective: 3000px;
    -webkit-perspective: 3000px;
    transform-style: preserve-3d;
    -webkit-transform-style: preserve-3d;
    overflow: hidden;
}

/* Individual Page in Flipper */
.flipper-page {
    position: absolute;
    width: 480px;
    height: 680px;
    top: 50%;
    left: 50%;
    margin-left: -240px;
    margin-top: -340px;
    transform-style: preserve-3d;
    -webkit-transform-style: preserve-3d;
    backface-visibility: hidden;
    -webkit-backface-visibility: hidden;
    background: #fff;
    box-shadow: 0 10px 40px rgba(0,0,0,0.3);
    border-radius: 3px;
}

.flipper-page.left-page {
    transform-origin: left center;
    -webkit-transform-origin: left center;
}

.flipper-page.right-page {
    transform-origin: right center;
    -webkit-transform-origin: right center;
}

.flipper-page canvas {
    width: 100%;
    height: 100%;
    object-fit: contain;
}

/* Page Back (shown during flip) */
.flipper-page .page-backface {
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: linear-gradient(135deg, #f8f8f8 0%, #fff 100%);
    transform: rotateY(180deg);
    -webkit-transform: rotateY(180deg);
    backface-visibility: hidden;
    -webkit-backface-visibility: hidden;
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 3px;
}

/* Flip Animation States */
.flipper-page.flipping-next {
    animation: flipNext 0.8s ease-in-out forwards;
    -webkit-animation: flipNext 0.8s ease-in-out forwards;
}

.flipper-page.flipping-prev {
    animation: flipPrev 0.8s ease-in-out forwards;
    -webkit-animation: flipPrev 0.8s ease-in-out forwards;
}

@keyframes flipNext {
    0% {
        transform: translateX(-50%) translateY(-50%) rotateY(0deg);
    }
    100% {
        transform: translateX(-50%) translateY(-50%) rotateY(-180deg);
    }
}

@-webkit-keyframes flipNext {
    0% {
        -webkit-transform: translateX(-50%) translateY(-50%) rotateY(0deg);
    }
    100% {
        -webkit-transform: translateX(-50%) translateY(-50%) rotateY(-180deg);
    }
}

@keyframes flipPrev {
    0% {
        transform: translateX(-50%) translateY(-50%) rotateY(0deg);
    }
    100% {
        transform: translateX(-50%) translateY(-50%) rotateY(180deg);
    }
}

@-webkit-keyframes flipPrev {
    0% {
        -webkit-transform: translateX(-50%) translateY(-50%) rotateY(0deg);
    }
    100% {
        -webkit-transform: translateX(-50%) translateY(-50%) rotateY(180deg);
    }
}

/* Shadow during flip */
.flip-shadow-overlay {
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    pointer-events: none;
    z-index: 100;
    opacity: 0;
    transition: opacity 0.3s;
}

.flip-shadow-overlay.active {
    opacity: 1;
}

.flip-shadow-overlay.left {
    background: linear-gradient(90deg, rgba(0,0,0,0.3) 0%, rgba(0,0,0,0.1) 30%, transparent 100%);
}

.flip-shadow-overlay.right {
    background: linear-gradient(-90deg, rgba(0,0,0,0.3) 0%, rgba(0,0,0,0.1) 30%, transparent 100%);
}

/* Loading overlay */
.flip-loading {
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    display: flex;
    align-items: center;
    justify-content: center;
    background: rgba(15,12,41,0.9);
    z-index: 200;
    opacity: 0;
    pointer-events: none;
    transition: opacity 0.3s;
}

.flip-loading.active {
    opacity: 1;
    pointer-events: auto;
}

.flip-loading .spinner {
    width: 60px;
    height: 60px;
    border: 4px solid rgba(255,255,255,0.2);
    border-top-color: #667eea;
    border-radius: 50%;
    animation: spin 1s linear infinite;
}

@keyframes spin {
    to { transform: rotate(360deg); }
}

/* Flip Animation Classes */
.flip-book-container {
    position: relative;
    width: 100%;
    height: 100%;
    perspective: 3000px;
    transform-style: preserve-3d;
}

.flip-book {
    position: relative;
    width: 100%;
    height: 100%;
    transform-style: preserve-3d;
    transition: transform 0.8s cubic-bezier(0.25, 0.46, 0.45, 0.94);
}

/* Note: Real book flip animations are defined in the book-page section above */

/* Page Shadow Effects */
.page-shadow {
    position: absolute;
    top: 0;
    width: 50%;
    height: 100%;
    pointer-events: none;
    z-index: 10;
    transition: box-shadow 0.3s ease;
}

.page-shadow-left {
    left: 0;
    background: linear-gradient(90deg, rgba(0,0,0,0.15) 0%, rgba(0,0,0,0.05) 50%, transparent 100%);
}

.page-shadow-right {
    right: 0;
    background: linear-gradient(-90deg, rgba(0,0,0,0.15) 0%, rgba(0,0,0,0.05) 50%, transparent 100%);
}

/* Page Curl Effect */
.page-curl {
    position: absolute;
    bottom: 0;
    right: 0;
    width: 80px;
    height: 100px;
    background: linear-gradient(135deg, transparent 50%, rgba(0,0,0,0.08) 100%);
    pointer-events: none;
    opacity: 0;
    transition: opacity 0.3s ease;
}

.book-page:hover .page-curl {
    opacity: 1;
}

/* Realistic Page Stack Effect */
.page-stack {
    position: absolute;
    width: 100%;
    height: 100%;
    background: #f8f8f8;
    box-shadow: 
        0 1px 3px rgba(0,0,0,0.08),
        0 4px 8px rgba(0,0,0,0.06),
        0 8px 16px rgba(0,0,0,0.04),
        inset 0 0 60px rgba(0,0,0,0.03);
    border-radius: 2px 6px 6px 2px;
}

.page-stack::before {
    content: '';
    position: absolute;
    left: 8px;
    top: 0;
    bottom: 0;
    width: 2px;
    background: linear-gradient(180deg, 
        rgba(200,180,160,0.3) 0%,
        rgba(180,160,140,0.2) 50%,
        rgba(200,180,160,0.3) 100%);
}

/* =========================================
   ENHANCED BOOK STYLE MAGAZINE READER 
   Premium Design with Animations
   ========================================= */

/* Main Viewer Container */
.book-viewer {
    position: relative;
    width: 100%;
    height: 720px;
    background: linear-gradient(135deg, #0f0c29 0%, #302b63 50%, #24243e 100%);
    border-radius: 20px;
    overflow: hidden;
    box-shadow: 
        0 30px 100px rgba(0,0,0,0.6),
        0 0 80px rgba(102, 126, 234, 0.15),
        inset 0 0 200px rgba(102, 126, 234, 0.05);
}

/* Premium Book Frame */
.book-frame {
    position: absolute;
    top: 15px;
    left: 15px;
    right: 15px;
    bottom: 15px;
    border: 3px solid rgba(255,255,255,0.08);
    border-radius: 16px;
    pointer-events: none;
    z-index: 100;
    box-shadow: 
        inset 0 0 30px rgba(102, 126, 234, 0.1),
        0 0 0 1px rgba(0,0,0,0.1);
}

.book-frame::before {
    content: '';
    position: absolute;
    top: 0;
    left: 50%;
    width: 4px;
    height: 100%;
    background: linear-gradient(180deg,
        transparent 0%,
        rgba(102, 126, 234, 0.3) 20%,
        rgba(102, 126, 234, 0.5) 50%,
        rgba(102, 126, 234, 0.3) 80%,
        transparent 100%);
    transform: translateX(-50%);
    filter: blur(2px);
}

/* Floating Navigation with Glow */
.book-nav {
    position: absolute;
    top: 50%;
    transform: translateY(-50%);
    width: 60px;
    height: 90px;
    background: linear-gradient(145deg, #ffffff 0%, #e8e8e8 100%);
    border: none;
    border-radius: 16px;
    cursor: pointer;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 20px;
    color: #333;
    box-shadow: 
        0 6px 20px rgba(0,0,0,0.15),
        0 12px 40px rgba(0,0,0,0.1),
        inset 0 1px 0 rgba(255,255,255,0.6);
    transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    z-index: 101;
    opacity: 0.9;
}

.book-nav:hover:not(:disabled) {
    background: linear-gradient(145deg, #667eea 0%, #764ba2 100%);
    color: white;
    transform: translateY(-50%) scale(1.1);
    box-shadow: 
        0 12px 35px rgba(102, 126, 234, 0.45),
        0 20px 50px rgba(102, 126, 234, 0.35);
    opacity: 1;
}

.book-nav:active:not(:disabled) {
    transform: translateY(-50%) scale(0.95);
}

.book-nav.prev {
    left: 20px;
}

.book-nav.next {
    right: 20px;
}

.book-nav:disabled {
    opacity: 0.2;
    cursor: not-allowed;
    box-shadow: none;
}

.book-nav i {
    font-weight: bold;
}

/* Ambient glow effects */
.book-viewer::before {
    content: '';
    position: absolute;
    top: -50%;
    left: -50%;
    width: 200%;
    height: 200%;
    background: radial-gradient(ellipse at center, rgba(102, 126, 234, 0.08) 0%, transparent 60%);
    pointer-events: none;
    z-index: 0;
}

.book-viewer::after {
    content: '';
    position: absolute;
    bottom: 0;
    left: 0;
    right: 0;
    height: 200px;
    background: linear-gradient(0deg, rgba(15,12,41,0.4) 0%, transparent 100%);
    pointer-events: none;
    z-index: 1;
}

/* Book Container */
.book-container {
    position: relative;
    width: 100%;
    height: 100%;
    display: flex;
    justify-content: center;
    align-items: center;
    perspective: 2500px;
    -webkit-perspective: 2500px;
    padding: 30px;
    z-index: 2;
}

.book-pages {
    display: flex;
    gap: 0;
    transform-style: preserve-3d;
    -webkit-transform-style: preserve-3d;
    position: relative;
}

.book-page {
    position: relative;
    width: 480px;
    height: 680px;
    background: #fff;
    box-shadow: 
        2px 2px 10px rgba(0,0,0,0.15),
        4px 4px 20px rgba(0,0,0,0.1);
    display: flex;
    flex-direction: column;
    overflow: hidden;
    border-radius: 2px 5px 5px 2px;
    transform-style: preserve-3d;
    -webkit-transform-style: preserve-3d;
    transform-origin: left center;
    -webkit-transform-origin: left center;
    transition: transform 0.6s cubic-bezier(0.25, 0.46, 0.45, 0.94);
}

.book-page-left {
    transform-origin: left center;
    -webkit-transform-origin: left center;
    border-radius: 5px 2px 2px 5px;
}

.book-page-right {
    transform-origin: right center;
    -webkit-transform-origin: right center;
    border-radius: 2px 5px 5px 2px;
}

/* Page content wrapper for 3D effect */
.page-content {
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: #fff;
    transform-style: preserve-3d;
    -webkit-transform-style: preserve-3d;
    backface-visibility: hidden;
    -webkit-backface-visibility: hidden;
}

.page-back {
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: linear-gradient(90deg, #f5f5f5 0%, #fff 100%);
    transform: rotateY(180deg);
    -webkit-transform: rotateY(180deg);
    backface-visibility: hidden;
    -webkit-backface-visibility: hidden;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 14px;
    color: #999;
}

/* Realistic Page Flip Animation */
.book-page.flipping {
    z-index: 100;
}

/* Flip to left (next page) */
.book-page.flip-left {
    animation: flipToLeft 0.8s cubic-bezier(0.3, 0, 0.3, 1) forwards;
    transform-origin: left center;
}

@keyframes flipToLeft {
    0% {
        transform: rotateY(0deg);
    }
    100% {
        transform: rotateY(-180deg);
    }
}

/* Flip to right (previous page) */
.book-page.flip-right {
    animation: flipToRight 0.8s cubic-bezier(0.3, 0, 0.3, 1) forwards;
    transform-origin: right center;
}

@keyframes flipToRight {
    0% {
        transform: rotateY(0deg);
    }
    100% {
        transform: rotateY(180deg);
    }
}

/* Shadow during flip */
.flip-shadow {
    position: absolute;
    top: 0;
    bottom: 0;
    width: 50%;
    pointer-events: none;
    z-index: 50;
    opacity: 0;
    transition: opacity 0.3s ease;
}

.flip-shadow.left {
    left: 0;
    background: linear-gradient(90deg, rgba(0,0,0,0.25) 0%, rgba(0,0,0,0.05) 80%, transparent 100%);
}

.flip-shadow.right {
    right: 0;
    background: linear-gradient(-90deg, rgba(0,0,0,0.25) 0%, rgba(0,0,0,0.05) 80%, transparent 100%);
}

.book-page.flip-left ~ .flip-shadow.left,
.book-page.flip-right ~ .flip-shadow.right {
    opacity: 1;
}

/* Page Spine Effect */
.book-spine-real {
    position: absolute;
    left: 50%;
    top: 0;
    bottom: 0;
    width: 4px;
    background: linear-gradient(90deg, 
        rgba(0,0,0,0.1) 0%,
        rgba(0,0,0,0.2) 20%,
        rgba(0,0,0,0.25) 50%,
        rgba(0,0,0,0.2) 80%,
        rgba(0,0,0,0.1) 100%);
    transform: translateX(-50%);
    z-index: 20;
    pointer-events: none;
    box-shadow: 0 0 10px rgba(0,0,0,0.2);
}

/* Canvas styling */
.book-page canvas {
    width: 100%;
    height: 100%;
    object-fit: contain;
    background: #fefefe;
}

/* Page Texture */
.book-page::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: linear-gradient(90deg, 
        rgba(0,0,0,0.02) 0%, 
        rgba(0,0,0,0.005) 3%, 
        transparent 5%, 
        transparent 95%, 
        rgba(0,0,0,0.015) 97%,
        rgba(0,0,0,0.03) 100%);
    pointer-events: none;
    z-index: 10;
}

/* Page Edge (binding) */
.book-page-left::after {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    bottom: 0;
    width: 8px;
    background: linear-gradient(90deg, 
        rgba(180,160,140,0.2) 0%,
        rgba(200,180,160,0.15) 50%,
        rgba(180,160,140,0.2) 100%);
    pointer-events: none;
    z-index: 11;
}

.book-page-right::after {
    content: '';
    position: absolute;
    top: 0;
    right: 0;
    bottom: 0;
    width: 8px;
    background: linear-gradient(-90deg, 
        rgba(180,160,140,0.2) 0%,
        rgba(200,180,160,0.15) 50%,
        rgba(180,160,140,0.2) 100%);
    pointer-events: none;
    z-index: 11;
}

/* Page Hover Effects */
.book-page:hover {
    box-shadow: 
        4px 4px 20px rgba(0,0,0,0.2),
        8px 8px 40px rgba(0,0,0,0.15);
}

/* Last Page Blank */
.book-page.last-page-blank {
    background: #fafafa;
}

.blank-page {
    width: 100%;
    height: 100%;
    display: flex;
    align-items: center;
    justify-content: center;
    background: linear-gradient(135deg, #f8f8f8 0%, #fff 100%);
}

.blank-page::after {
    content: '';
    width: 60%;
    height: 80%;
    border: 2px dashed #ddd;
    border-radius: 8px;
    display: flex;
    align-items: center;
    justify-content: center;
    color: #ccc;
    font-size: 14px;
}

.book-cover {
    background: linear-gradient(145deg, #667eea 0%, #764ba2 50%, #8B5CF6 100%);
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    color: white;
    font-size: 26px;
    font-weight: 700;
    text-shadow: 0 2px 12px rgba(0,0,0,0.3);
    position: relative;
    overflow: hidden;
    letter-spacing: -0.5px;
}

.book-cover::before {
    content: '';
    position: absolute;
    top: -50%;
    left: -50%;
    width: 200%;
    height: 200%;
    background: radial-gradient(circle, rgba(255,255,255,0.15) 0%, transparent 60%);
    animation: shine 4s ease-in-out infinite;
}

@keyframes shine {
    0%, 100% { transform: translate(-30%, -30%) rotate(0deg); }
    50% { transform: translate(30%, 30%) rotate(180deg); }
}

.book-cover::after {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: linear-gradient(135deg, 
        rgba(255,255,255,0.1) 0%, 
        transparent 50%, 
        rgba(0,0,0,0.1) 100%);
    pointer-events: none;
}

.book-cover i {
    font-size: 72px;
    margin-bottom: 20px;
    opacity: 0.95;
    filter: drop-shadow(0 4px 8px rgba(0,0,0,0.2));
    animation: floatIcon 3s ease-in-out infinite;
}

@keyframes floatIcon {
    0%, 100% { transform: translateY(0); }
    50% { transform: translateY(-8px); }
}

.book-cover .cover-label {
    font-size: 13px;
    text-transform: uppercase;
    letter-spacing: 3px;
    opacity: 0.8;
    margin-top: 10px;
    animation: pulse 2s ease-in-out infinite;
}

@keyframes pulse {
    0%, 100% { opacity: 0.8; }
    50% { opacity: 1; }
}

/* Premium Loading Animation */
.book-loading {
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    gap: 25px;
}

.book-loading .spinner {
    width: 60px;
    height: 60px;
    border: 4px solid rgba(255,255,255,0.15);
    border-top-color: #667eea;
    border-radius: 50%;
    animation: spin 1s linear infinite;
    box-shadow: 0 0 20px rgba(102, 126, 234, 0.3);
}

.book-loading p {
    color: rgba(255,255,255,0.9);
    font-size: 16px;
    letter-spacing: 1.5px;
    font-weight: 500;
}

.book-loading::before {
    content: '';
    position: absolute;
    width: 120px;
    height: 120px;
    border-radius: 50%;
    background: radial-gradient(circle, rgba(102, 126, 234, 0.2) 0%, transparent 70%);
    animation: pulseGlow 2s ease-in-out infinite;
}

@keyframes pulseGlow {
    0%, 100% { transform: scale(1); opacity: 0.5; }
    50% { transform: scale(1.2); opacity: 0.8; }
}

/* Book Navigation Arrows - Premium */
/* Keep the premium styles from above */

/* Book Page Indicator - Premium */
.book-footer {
    position: absolute;
    bottom: 0;
    left: 0;
    right: 0;
    background: linear-gradient(180deg, rgba(15,12,41,0.75) 0%, rgba(15,12,41,0.98) 100%);
    backdrop-filter: blur(20px);
    -webkit-backdrop-filter: blur(20px);
    padding: 18px 50px;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 35px;
    border-top: 1px solid rgba(255,255,255,0.1);
    box-shadow: 0 -10px 40px rgba(0,0,0,0.3);
}

.book-footer::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    height: 1px;
    background: linear-gradient(90deg, 
        transparent 0%, 
        rgba(102, 126, 234, 0.5) 50%, 
        transparent 100%);
}

.book-page-info {
    color: rgba(255,255,255,0.95);
    font-size: 15px;
    font-weight: 500;
    letter-spacing: 1px;
    text-shadow: 0 1px 4px rgba(0,0,0,0.3);
    white-space: nowrap;
    padding: 8px 20px;
    background: rgba(255,255,255,0.08);
    border-radius: 25px;
    border: 1px solid rgba(255,255,255,0.1);
}

.book-page-info span {
    font-weight: 700;
    background: linear-gradient(135deg, #667eea 0%, #764ba2 50%, #8B5CF6 100%);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
    font-size: 17px;
}

/* Premium Slider */
.book-slider-container {
    display: flex;
    align-items: center;
    gap: 15px;
}

.book-slider {
    width: 320px;
    height: 8px;
    -webkit-appearance: none;
    background: linear-gradient(90deg, 
        rgba(102, 126, 234, 0.3) 0%, 
        rgba(118, 75, 162, 0.3) 100%);
    border-radius: 4px;
    outline: none;
    cursor: pointer;
    position: relative;
}

.book-slider::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: linear-gradient(90deg, rgba(255,255,255,0.2) 0%, rgba(255,255,255,0.05) 100%);
    border-radius: 4px;
}

.book-slider::-webkit-slider-thumb {
    -webkit-appearance: none;
    width: 28px;
    height: 28px;
    background: linear-gradient(145deg, #667eea 0%, #764ba2 100%);
    border-radius: 50%;
    cursor: pointer;
    box-shadow: 
        0 3px 15px rgba(102, 126, 234, 0.5),
        0 0 0 4px rgba(102, 126, 234, 0.15);
    transition: all 0.25s cubic-bezier(0.4, 0, 0.2, 1);
    position: relative;
    z-index: 2;
}

.book-slider::-webkit-slider-thumb:hover {
    transform: scale(1.15);
    box-shadow: 
        0 5px 25px rgba(102, 126, 234, 0.6),
        0 0 0 6px rgba(102, 126, 234, 0.2);
}

.book-slider::-webkit-slider-thumb:active {
    transform: scale(1.05);
}

.book-slider::-moz-range-thumb {
    width: 28px;
    height: 28px;
    background: linear-gradient(145deg, #667eea 0%, #764ba2 100%);
    border-radius: 50%;
    cursor: pointer;
    border: none;
    box-shadow: 
        0 3px 15px rgba(102, 126, 234, 0.5),
        0 0 0 4px rgba(102, 126, 234, 0.15);
}

/* Page Number Quick Jump */
.page-jump {
    display: flex;
    align-items: center;
    gap: 8px;
    background: rgba(255,255,255,0.08);
    padding: 6px 15px;
    border-radius: 20px;
    border: 1px solid rgba(255,255,255,0.1);
}

.page-jump input {
    width: 50px;
    background: transparent;
    border: none;
    color: white;
    text-align: center;
    font-weight: 600;
    font-size: 14px;
    outline: none;
}

.page-jump span {
    color: rgba(255,255,255,0.6);
    font-size: 13px;
}

.book-zoom-controls {
    display: flex;
    gap: 10px;
}

.book-zoom-btn {
    width: 44px;
    height: 44px;
    background: linear-gradient(145deg, rgba(255,255,255,0.12) 0%, rgba(255,255,255,0.04) 100%);
    border: 1px solid rgba(255,255,255,0.15);
    border-radius: 50%;
    color: rgba(255,255,255,0.9);
    font-size: 14px;
    cursor: pointer;
    transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    display: flex;
    align-items: center;
    justify-content: center;
    position: relative;
    overflow: hidden;
}

.book-zoom-btn::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    opacity: 0;
    transition: opacity 0.3s ease;
}

.book-zoom-btn:hover {
    transform: scale(1.15);
    box-shadow: 0 8px 25px rgba(102, 126, 234, 0.5);
    border-color: transparent;
}

.book-zoom-btn:hover::before {
    opacity: 1;
}

.book-zoom-btn i {
    position: relative;
    z-index: 1;
}

/* Fullscreen Button */
.book-fullscreen {
    width: 44px;
    height: 44px;
    background: linear-gradient(145deg, rgba(255,255,255,0.12) 0%, rgba(255,255,255,0.04) 100%);
    border: 1px solid rgba(255,255,255,0.15);
    border-radius: 50%;
    color: rgba(255,255,255,0.9);
    font-size: 14px;
    cursor: pointer;
    transition: all 0.3s ease;
    display: flex;
    align-items: center;
    justify-content: center;
}

.book-fullscreen:hover {
    background: linear-gradient(145deg, #667eea 0%, #764ba2 100%);
    transform: scale(1.15);
    box-shadow: 0 8px 25px rgba(102, 126, 234, 0.5);
    border-color: transparent;
}

/* Book spine - center fold effect */
.book-spine {
    position: absolute;
    left: 50%;
    top: 25px;
    bottom: 85px;
    width: 3px;
    background: linear-gradient(90deg, 
        rgba(0,0,0,0.08) 0%, 
        rgba(0,0,0,0.2) 30%,
        rgba(0,0,0,0.25) 50%,
        rgba(0,0,0,0.2) 70%,
        rgba(0,0,0,0.08) 100%);
    transform: translateX(-50%);
    z-index: 10;
    pointer-events: none;
    box-shadow: 0 0 15px rgba(0,0,0,0.15);
}

/* Responsive Design */
@media (max-width: 1200px) {
    .book-viewer {
        height: 600px;
    }
    
    .book-page {
        width: 420px;
        height: 590px;
    }
}

@media (max-width: 992px) {
    .book-viewer {
        height: 500px;
    }
    
    .book-page {
        width: 340px;
        height: 480px;
    }
    
    .book-nav {
        width: 50px;
        height: 80px;
    }
    
    .book-footer {
        padding: 15px 25px;
        gap: 20px;
    }
    
    .book-slider {
        width: 200px;
    }
}

@media (max-width: 768px) {
    .book-viewer {
        height: 420px;
        border-radius: 15px;
    }
    
    .book-page {
        width: 280px;
        height: 400px;
    }
    
    .book-nav {
        width: 40px;
        height: 60px;
        border-radius: 12px;
    }
    
    .book-nav.prev {
        left: 10px;
    }
    
    .book-nav.next {
        right: 10px;
    }
    
    .book-footer {
        flex-wrap: wrap;
        padding: 12px 15px;
        gap: 12px;
    }
    
    .book-page-info {
        font-size: 13px;
        padding: 6px 12px;
    }
    
    .book-slider-container {
        order: 3;
        width: 100%;
        justify-content: center;
    }
    
    .book-slider {
        width: 150px;
    }
    
    .page-jump {
        display: none;
    }
    
    .book-zoom-btn {
        width: 36px;
        height: 36px;
    }
    
    .book-frame {
        display: none;
    }
}

@media (max-width: 480px) {
    .book-viewer {
        height: 350px;
    }
    
    .book-page {
        width: 220px;
        height: 320px;
    }
    
    .book-pages {
        gap: 4px;
    }
    
    .book-nav {
        width: 35px;
        height: 50px;
    }
    
    .book-spine {
        display: none;
    }
    
    .book-footer {
        padding: 10px;
    }
    
    .book-page-info {
        font-size: 12px;
    }
}

/* Print Styles */
@media print {
    .book-nav,
    .book-footer,
    .book-frame {
        display: none !important;
    }
}
</style>
<body>
<!-- Navigation -->
<?php include_once("menu.php"); ?>
<!-- Header -->
<div class="page-header">
  <div class="overlay-header"></div>
  <div class="container">
  <div class="row">
    <div class="col-sm-12 text-center">
    <h2 class="page-title">eMagazine</h2>
      <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="#">Home</a></li>
		<li class="breadcrumb-item"><a href="#">eMagazine</a></li>
      </ol>
    </div>
  </div>
</div>
</div>
<!--Content-->
<div class="container">
  <div class="row">
    <div class="col-md-12">
      <div class="content">
        <h1 class="text-center mb-5">Digital Magazines</h1>

        <?php
        // Get all active magazines
        $magazines_query = mysqli_query($conn, "SELECT * FROM magazines WHERE status = 1 ORDER BY year DESC, month DESC");
        $magazine_count = mysqli_num_rows($magazines_query);
        
        if($magazine_count == 0) {
            echo '<div class="alert alert-info text-center">No magazines available at the moment. Please check back later.</div>';
        }
        ?>

        <div class="row">
          <?php while($magazine = mysqli_fetch_assoc($magazines_query)): ?>
          <div class="col-md-4">
            <div class="magazine-card">
              <?php 
              $cover_image = $magazine['cover_image'];
              $default_cover = BASE_URL . 'images/logo.png'; 
              
              if(!empty($cover_image)) {
                  // Remove ../ prefix if present
                  $clean_cover = str_replace('../', '', $cover_image);
                  $clean_cover = str_replace('uploads/magazines/', '', $clean_cover);
                  
                  // Check admin path first (files are in admin/uploads/magazines/)
                  if(file_exists('admin/uploads/magazines/' . $clean_cover)) {
                      $bg_image = BASE_URL . 'admin/uploads/magazines/' . $clean_cover;
                  } else if(file_exists('uploads/magazines/' . $clean_cover)) {
                      $bg_image = BASE_URL . 'uploads/magazines/' . $clean_cover;
                  } else if(file_exists($clean_cover)) {
                      $bg_image = BASE_URL . $clean_cover;
                  } else {
                      $bg_image = $default_cover;
                  }
              } else {
                  $bg_image = $default_cover;
              }
              ?>
              <div class="magazine-cover" style="background-image: url('<?php echo $bg_image; ?>');">
                <div class="magazine-overlay">
                  <div class="magazine-title"><?php echo htmlspecialchars($magazine['title']); ?></div>
                  <div class="magazine-meta"><?php echo $magazine['month'] . ' ' . $magazine['year'] . ' - ' . $magazine['language']; ?></div>
                </div>
              </div>
              <div class="p-3">
                <?php if(!empty($magazine['pdf_file'])): 
                  $pdf_file = $magazine['pdf_file'];
                  $clean_pdf = str_replace('../', '', $pdf_file);
                  $clean_pdf = str_replace('uploads/magazines/', '', $clean_pdf);
                  
                  // Check admin path first (where files are actually stored)
                  if(file_exists('admin/uploads/magazines/' . $clean_pdf)) {
                      $pdf_path = BASE_URL . 'admin/uploads/magazines/' . $clean_pdf;
                  } else if(file_exists('uploads/magazines/' . $clean_pdf)) {
                      $pdf_path = BASE_URL . 'uploads/magazines/' . $clean_pdf;
                  } else if(file_exists($clean_pdf)) {
                      $pdf_path = BASE_URL . $clean_pdf;
                  } else {
                      $pdf_path = BASE_URL . $pdf_file;
                  }
                ?>
                <button class="btn btn-read btn-block" onclick="openMagazine('<?php echo $pdf_path; ?>', '<?php echo htmlspecialchars($magazine['title'] . ' - ' . $magazine['month'] . ' ' . $magazine['year']); ?>')">
                  <i class="fa fa-book"></i> Read Magazine
                </button>
                <?php endif; ?>
                <?php if(empty($magazine['pdf_file'])): ?>
                <button class="btn btn-secondary btn-block" disabled>
                  <i class="fa fa-warning"></i> PDF Not Available
                </button>
                <?php endif; ?>
              </div>
            </div>
          </div>
          <?php endwhile; ?>
        </div>

        <!-- Magazine Reader Modal -->
        <div class="modal fade" id="magazineModal" tabindex="-1" role="dialog" aria-labelledby="magazineModalLabel" aria-hidden="true">
          <div class="modal-dialog modal-xl" role="document" style="max-width: 98%; max-height: 98vh;">
            <div class="modal-content" style="height: 94vh; border-radius: 24px; overflow: hidden; background: transparent; border: none;">
              <div class="modal-header" style="background: linear-gradient(135deg, #0f0c29 0%, #302b63 50%, #24243e 100%); border-bottom: 1px solid rgba(255,255,255,0.1); padding: 20px 30px; border-radius: 24px 24px 0 0;">
                <h5 class="modal-title" id="magazineModalLabel" style="color: white; font-weight: 600; letter-spacing: 0.5px;">Magazine Reader</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close" style="color: white; opacity: 0.8; font-size: 28px; width: 40px; height: 40px; border-radius: 50%; background: rgba(255,255,255,0.1); transition: all 0.3s ease;">
                  <span aria-hidden="true">&times;</span>
                </button>
              </div>
              <div class="modal-body p-0" style="border-radius: 0 0 24px 24px; overflow: hidden;">
                <div id="magazine-reader" class="book-viewer">
                  <div class="book-container">
                    <div class="book-loading">
                      <div class="spinner"></div>
                      <p>Loading magazine...</p>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>

      </div>
    </div>
  </div>
</div>
<!-- Footer -->
<?php include_once("footer.php"); ?>
<?php include_once("scripts.php"); ?>
<script src="js/pdfjs/build/pdf.js"></script>
<script>
pdfjsLib.GlobalWorkerOptions.workerSrc = 'js/pdfjs/build/pdf.worker.js';

// Magazine Reader State
var magazineState = {
    pdfDoc: null,
    currentPage: 1,
    totalPages: 0,
    scale: 1.2,
    pdfUrl: ''
};

function openMagazine(pdfUrl, title) {
    $('#magazineModal').modal('show');
    $('#magazineModalLabel').text(title);
    
    magazineState.pdfUrl = pdfUrl;
    magazineState.currentPage = 1;
    
    loadPDF(pdfUrl);
}

function loadPDF(pdfUrl) {
    var reader = $('#magazine-reader');
    reader.html('<div class="book-container"><div class="book-loading"><div class="spinner"></div><p>Loading magazine...</p></div></div>');
    
    if(pdfUrl) {
        pdfjsLib.getDocument(pdfUrl).promise.then(function(pdf) {
            magazineState.pdfDoc = pdf;
            magazineState.totalPages = pdf.numPages;
            magazineState.currentPage = 1;
            
            renderBook();
        }).catch(function(error) {
            console.error('Error loading PDF:', error);
            reader.html('<div class="book-container"><div class="magazine-error"><i class="fa fa-exclamation-circle"></i><p>Error loading PDF. Please try again.</p></div></div>');
        });
    } else {
        reader.html('<div class="book-container"><div class="magazine-error"><i class="fa fa-file-pdf-o"></i><p>PDF file not found.</p></div></div>');
    }
}

function renderBook() {
    var reader = $('#magazine-reader');
    var totalPages = magazineState.totalPages;
    var currentPage = magazineState.currentPage;
    
    // Calculate which pages to show
    var leftPage = currentPage;
    var rightPage = currentPage + 1;
    
    // Check if this is the last spread (only 1 page remaining)
    var isLastPage = (leftPage === totalPages) || (leftPage > totalPages);
    var isLastSpread = (rightPage > totalPages);
    
    // Adjust page numbers
    if (leftPage > totalPages) leftPage = totalPages;
    if (rightPage > totalPages) rightPage = null;
    
    var html = '<div class="book-container">';
    
    // Premium Frame
    html += '<div class="book-frame"></div>';
    
    // Previous button - disable if on first page
    html += '<button class="book-nav prev" onclick="prevPageWithAnim()" ' + (currentPage <= 1 ? 'disabled' : '') + '>';
    html += '<i class="fa fa-chevron-left"></i></button>';
    
    // Pages container
    html += '<div class="book-pages">';
    
    // LEFT PAGE - always show
    html += '<div class="book-page book-page-left">';
    html += '<canvas id="page-left"></canvas>';
    html += '</div>';
    
    // RIGHT PAGE - only show if it exists and is not the last page
    if (rightPage && rightPage <= totalPages && !isLastSpread) {
        // Show right page normally
        html += '<div class="book-page book-page-right">';
        html += '<canvas id="page-right"></canvas>';
        html += '</div>';
    } else if (isLastSpread && leftPage <= totalPages) {
        // LAST PAGE: Show a blank/empty right side placeholder
        html += '<div class="book-page book-page-right last-page-blank">';
        html += '<div class="blank-page"></div>';
        html += '</div>';
    }
    
    html += '</div>';
    
    // Real Book Spine
    html += '<div class="book-spine-real"></div>';
    
    // Next button - disable if on last page
    var canGoNext = (currentPage < totalPages);
    html += '<button class="book-nav next" onclick="nextPageWithAnim()" ' + (canGoNext ? '' : 'disabled') + '>';
    html += '<i class="fa fa-chevron-right"></i></button>';
    
    // Footer with page indicator
    var displayLeft = leftPage;
    var displayRight = rightPage ? rightPage : '';
    var pageInfo = displayRight ? displayLeft + ' - ' + displayRight : displayLeft + ' (Last Page)';
    
    html += '<div class="book-footer">';
    html += '<div class="book-page-info">Page <span>' + pageInfo + '</span> of ' + totalPages + '</div>';
    
    // Slider with page jump
    html += '<div class="book-slider-container">';
    html += '<input type="range" class="book-slider" min="1" max="' + totalPages + '" value="' + currentPage + '" onchange="goToPage(this.value)" oninput="updateSliderDisplay(this.value)">';
    html += '<div class="page-jump">';
    html += '<input type="number" id="pageJumpInput" min="1" max="' + totalPages + '" value="' + Math.ceil(leftPage/2) + '" onchange="jumpToSpread(this.value)">';
    html += '<span>of ' + Math.ceil(totalPages/2) + '</span>';
    html += '</div>';
    html += '</div>';
    
    // Zoom Controls
    html += '<div class="book-zoom-controls">';
    html += '<button class="book-zoom-btn" onclick="zoomOut()" title="Zoom Out"><i class="fa fa-minus"></i></button>';
    html += '<button class="book-zoom-btn" onclick="zoomIn()" title="Zoom In"><i class="fa fa-plus"></i></button>';
    html += '<button class="book-fullscreen" onclick="toggleFullscreen()" title="Fullscreen"><i class="fa fa-expand"></i></button>';
    html += '</div>';
    html += '</div>';
    
    html += '</div>';
    
    reader.html(html);
    
    // Render the pages
    renderPage(leftPage, 'page-left');
    if (rightPage && rightPage <= totalPages) {
        renderPage(rightPage, 'page-right');
    }
}

function renderPage(pageNum, canvasId) {
    magazineState.pdfDoc.getPage(pageNum).then(function(page) {
        var canvas = document.getElementById(canvasId);
        if (!canvas) return;
        
        var ctx = canvas.getContext('2d');
        var viewport = page.getViewport({ scale: magazineState.scale });
        
        canvas.width = viewport.width;
        canvas.height = viewport.height;
        
        var renderContext = {
            canvasContext: ctx,
            viewport: viewport
        };
        
        page.render(renderContext);
    });
}

// ==============================================
// ULTIMATE SMOOTH REAL BOOK FLIP - BEST VERSION
// ==============================================

var isAnimating = false;

// Previous page
function prevPage() {
    if (magazineState.currentPage > 1 && !isAnimating) {
        flipBookPage('prev');
    }
}

// Previous page with animation
function prevPageWithAnim() {
    prevPage();
}

// Next page
function nextPage() {
    if (magazineState.currentPage < magazineState.totalPages && !isAnimating) {
        flipBookPage('next');
    }
}

// Next page with animation
function nextPageWithAnim() {
    nextPage();
}

// ULTIMATE: Smooth Real Book Flip
function flipBookPage(direction) {
    if (isAnimating) return;
    isAnimating = true;
    
    var reader = $('#magazine-reader');
    var container = reader.find('.book-container');
    var navButtons = reader.find('.book-nav');
    
    if (container.length === 0) {
        isAnimating = false;
        return;
    }
    
    // Disable buttons
    navButtons.prop('disabled', true);
    
    // Get current pages
    var leftCanvas = reader.find('#page-left');
    var rightCanvas = reader.find('#page-right');
    var bookPages = reader.find('.book-page');
    
    // Calculate target page
    var targetPage = magazineState.currentPage;
    if (direction === 'next') {
        targetPage += 2;
        if (targetPage > magazineState.totalPages) {
            targetPage = magazineState.totalPages;
            if (magazineState.totalPages % 2 !== 0) {
                targetPage = Math.max(1, magazineState.totalPages - 1);
            }
        }
    } else {
        targetPage -= 2;
        if (targetPage < 1) targetPage = 1;
    }
    
    // Create flip container
    var flipContainer = $('<div class="flip-container"></div>');
    flipContainer.css({
        'position': 'absolute',
        'top': '0',
        'left': '0',
        'width': '100%',
        'height': '100%',
        'perspective': '1500px',
        'overflow': 'hidden'
    });
    
    // Page that will flip
    var flippingPage = $('<div class="flipping-page"></div>');
    flippingPage.css({
        'position': 'absolute',
        'width': '50%',
        'height': '100%',
        'top': '0',
        'left': direction === 'next' ? '50%' : '0%',
        'transform-origin': direction === 'next' ? 'left' : 'right',
        'transform-style': 'preserve-3d',
        'transition': 'transform 0.7s ease-in-out',
        'z-index': '20'
    });
    
    // Front of flipping page
    var pageFront = $('<div class="page-front"></div>');
    pageFront.css({
        'position': 'absolute',
        'width': '100%',
        'height': '100%',
        'backface-visibility': 'hidden',
        'background': '#fff'
    });
    
    // Back of flipping page (shown when flipped)
    var pageBack = $('<div class="page-back"></div>');
    pageBack.css({
        'position': 'absolute',
        'width': '100%',
        'height': '100%',
        'backface-visibility': 'hidden',
        'transform': direction === 'next' ? 'rotateY(180deg)' : 'rotateY(-180deg)',
        'background': 'linear-gradient(' + (direction === 'next' ? '90deg' : '-90deg') + ', #fff 0%, #f5f5f5 100%)',
        'display': 'flex',
        'align-items': 'center',
        'justify-content': 'center'
    });
    pageBack.html('<span style="color:#ccc;"></span>');
    
    // Get content for front
    if (direction === 'next' && leftCanvas.length > 0) {
        pageFront.append(leftCanvas.clone().css({width: '100%', height: '100%'}));
    } else if (direction === 'prev' && rightCanvas.length > 0) {
        pageFront.append(rightCanvas.clone().css({width: '100%', height: '100%'}));
    }
    
    flippingPage.append(pageFront);
    flippingPage.append(pageBack);
    
    // Shadow overlay
    var shadow = $('<div class="flip-shadow"></div>');
    shadow.css({
        'position': 'absolute',
        'width': '50%',
        'height': '100%',
        'top': '0',
        'left': direction === 'next' ? '50%' : '0%',
        'background': direction === 'next' 
            ? 'linear-gradient(to right, rgba(0,0,0,0.35) 0%, rgba(0,0,0,0.1) 50%, transparent 100%)'
            : 'linear-gradient(to left, rgba(0,0,0,0.35) 0%, rgba(0,0,0,0.1) 50%, transparent 100%)',
        'opacity': '0',
        'transition': 'opacity 0.35s ease',
        'z-index': '15',
        'pointer-events': 'none'
    });
    
    flipContainer.append(shadow);
    flipContainer.append(flippingPage);
    container.append(flipContainer);
    
    // Hide original pages
    bookPages.css({'visibility': 'hidden', 'opacity': '0'});
    
    // Start animation
    requestAnimationFrame(function() {
        setTimeout(function() {
            shadow.css('opacity', '1');
            flippingPage.css('transform', direction === 'next' ? 'rotateY(-180deg)' : 'rotateY(180deg)');
        }, 30);
    });
    
    // Render new pages during flip
    setTimeout(function() {
        magazineState.currentPage = targetPage;
        renderBook();
    }, 350);
    
    // Complete
    setTimeout(function() {
        flipContainer.remove();
        var newPages = reader.find('.book-page');
        newPages.css({'visibility': 'visible', 'opacity': '1'});
        navButtons.prop('disabled', false);
        isAnimating = false;
    }, 750);
}

function goToPage(pageNum) {
    if (isAnimating) return;
    var newPage = parseInt(pageNum);
    // Ensure we start at an odd page (left page) for book view
    if (newPage % 2 === 0 && newPage > 1) {
        newPage -= 1;
    }
    
    // Simple render - no animation for direct jump
    magazineState.currentPage = newPage;
    renderBook();
}

// Update slider display in real-time
function updateSliderDisplay(value) {
    if (isAnimating) return;
    var spread = Math.ceil(value / 2);
    $('#pageJumpInput').val(spread);
}

// Jump to specific spread
function jumpToSpread(spread) {
    if (isAnimating) return;
    var pageNum = (parseInt(spread) - 1) * 2 + 1;
    if (pageNum < 1) pageNum = 1;
    if (pageNum > magazineState.totalPages) pageNum = magazineState.totalPages;
    
    // Simple render
    magazineState.currentPage = pageNum;
    renderBook();
}

function zoomIn() {
    if (isAnimating) return;
    magazineState.scale += 0.2;
    if (magazineState.scale > 3) magazineState.scale = 3;
    renderBook();
}

function zoomOut() {
    if (isAnimating) return;
    magazineState.scale -= 0.2;
    if (magazineState.scale < 0.5) magazineState.scale = 0.5;
    renderBook();
}

// Toggle fullscreen mode
function toggleFullscreen() {
    var modal = document.getElementById('magazineModal');
    if (!document.fullscreenElement) {
        if (modal.requestFullscreen) {
            modal.requestFullscreen();
        } else if (modal.webkitRequestFullscreen) {
            modal.webkitRequestFullscreen();
        } else if (modal.msRequestFullscreen) {
            modal.msRequestFullscreen();
        }
    } else {
        if (document.exitFullscreen) {
            document.exitFullscreen();
        } else if (document.webkitExitFullscreen) {
            document.webkitExitFullscreen();
        } else if (document.msExitFullscreen) {
            document.msExitFullscreen();
        }
    }
}

// Keyboard navigation - User Friendly
$(document).keydown(function(e) {
    if ($('#magazineModal').hasClass('show') && !isAnimating) {
        if (e.keyCode === 37) { // Left arrow
            e.preventDefault();
            prevPage();
        } else if (e.keyCode === 39) { // Right arrow
            e.preventDefault();
            nextPage();
        } else if (e.keyCode === 27) { // Escape
            $('#magazineModal').modal('hide');
        } else if (e.keyCode === 70) { // F for fullscreen
            toggleFullscreen();
        }
    }
});

// Touch/Swipe support for mobile - User Friendly
var touchStartX = 0;
var touchEndX = 0;
var touchStartY = 0;
var touchEndY = 0;

$(document).on('touchstart', '#magazine-reader', function(e) {
    if (isAnimating) return;
    touchStartX = e.changedTouches[0].screenX;
    touchStartY = e.changedTouches[0].screenY;
});

$(document).on('touchend', '#magazine-reader', function(e) {
    if (isAnimating) return;
    touchEndX = e.changedTouches[0].screenX;
    touchEndY = e.changedTouches[0].screenY;
    handleSwipe();
});

function handleSwipe() {
    if (isAnimating) return;
    
    var diffX = touchStartX - touchEndX;
    var diffY = touchStartY - touchEndY;
    
    // Only handle horizontal swipes
    if (Math.abs(diffX) > Math.abs(diffY)) {
        var swipeThreshold = 50;
        if (Math.abs(diffX) > swipeThreshold) {
            if (diffX > 0) {
                // Swipe left - next page
                nextPage();
            } else {
                // Swipe right - previous page
                prevPage();
            }
        }
    }
}

// Mouse drag support for page turning - User Friendly
var isDragging = false;
var dragStartX = 0;
var dragStartY = 0;

$(document).on('mousedown', '#magazine-reader', function(e) {
    if (isAnimating) return;
    isDragging = true;
    dragStartX = e.clientX;
    dragStartY = e.clientY;
});

$(document).on('mouseup', '#magazine-reader', function(e) {
    if (isAnimating || !isDragging) {
        isDragging = false;
        return;
    }
    
    var diffX = e.clientX - dragStartX;
    var diffY = e.clientY - dragStartY;
    
    // Only trigger if horizontal drag is dominant
    if (Math.abs(diffX) > Math.abs(diffY) && Math.abs(diffX) > 80) {
        if (diffX > 0) {
            // Drag right - previous page
            prevPage();
        } else {
            // Drag left - next page
            nextPage();
        }
    }
    isDragging = false;
});

// Double-click to zoom
$('#magazine-reader').on('dblclick', function(e) {
    if (isAnimating) return;
    var currentScale = magazineState.scale;
    if (currentScale < 2) {
        magazineState.scale = Math.min(3, currentScale + 0.4);
    } else {
        magazineState.scale = 1.2;
    }
    renderBook();
});

$('#magazineModal').on('hidden.bs.modal', function () {
    magazineState.pdfDoc = null;
    magazineState.currentPage = 1;
    magazineState.totalPages = 0;
    isAnimating = false; // Reset animation state
    $('#magazine-reader').html('<div class="book-container"><div class="book-loading"><div class="spinner"></div><p>Loading magazine...</p></div></div>');
});

$('#magazineModal').on('shown.bs.modal', function() {
    isAnimating = false; // Ensure animation is enabled when modal opens
});
</script>
</body>
</html>
