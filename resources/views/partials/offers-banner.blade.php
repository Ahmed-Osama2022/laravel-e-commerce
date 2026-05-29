<section id="offers-banner" class="container-md my-5 py-3" data-aos="fade-up">
  @php
    // The safest format for cross-browser Javascript compatibility is an ISO 8601 string.
    $offerEndDate = '2026-05-31T23:59:59+00:00';

    // LATER:
//     Admin HTML:  <input type="datetime-local"> → "2026-06-15T23:59"
//      ↓
// Controller:  $request->input('sale_end_date') → save to DB as-is
//      ↓
// DB:          "2026-06-15 23:59:00"
//      ↓
// HomeController: Carbon::parse($value, config('app.timezone'))->toIso8601String()
//      ↓
// Blade:       $offerEndDate = "2026-06-15T23:59:00+03:00"
//      ↓
// JS:          new Date("2026-06-15T23:59:00+03:00") → correct local countdown ✅

  @endphp
    <div class="row bg-dark text-white rounded-4 overflow-hidden shadow-lg position-relative align-items-center" id="offers-banner-row">
        <!-- Mobile Background Image (Visible only on smaller screens) -->
        <div class="position-absolute top-0 start-0 w-100 h-100 d-lg-none z-0 p-0 ob-no-pointer">
            <img src="https://images.unsplash.com/photo-1607082348824-0a96f2a4b9da?w=800&h=800&fit=crop" class="w-100 h-100 ob-mobile-bg-img" alt="Sale Background">
            <div class="position-absolute top-0 start-0 w-100 h-100 bg-dark opacity-50"></div>
        </div>

        <!-- Abstract Shapes / Background Decor -->
        <div class="position-absolute top-0 start-0 w-100 h-100 opacity-25 z-0 ob-decor-left ob-no-pointer"></div>
        <div class="position-absolute bottom-0 end-0 w-100 h-100 opacity-25 z-0 ob-decor-right ob-no-pointer"></div>

        <div class="col-lg-6 p-5 p-lg-5 position-relative z-1 d-flex flex-column justify-content-center h-100">
            <span data-aos='fade-right' class="badge bg-orange text-white rounded-pill px-3 py-2 mb-3 align-self-start text-uppercase shadow-sm fw-bold ob-badge">Our Best Deals</span>
            <h2 data-aos='fade-right' data-aos-delay='100' class="display-4 fw-bolder mb-3 lh-sm text-white">Summer Sale Is <span class="text-orange position-relative">Here!
                <svg class="position-absolute w-100 ob-underline-svg" viewBox="0 0 100 20" preserveAspectRatio="none"><path d="M0 15 Q50 0 100 15" fill="none" stroke="var(--bs-orange, #ff5722)" stroke-width="8"/></svg>
            </span></h2>
            <p data-aos='fade-right' data-aos-delay='150' class="fs-5 mb-4 text-white-50">Get up to <strong class="text-white">50% off</strong> on selected items across top-rated vendors. Discover unique products and exceptional quality from multiple shops.</p>

            <div class="d-flex align-items-center gap-3 flex-wrap">
                <a data-aos='fade-right' data-aos-delay='200' href="#" class="btn btn-orange btn-lg text-white rounded-pill px-5 py-3 fw-bold shadow-lg transition-transform hover-scale">
                    Shop The Sale
                </a>
                <a data-aos='fade-right' data-aos-delay='250' href="#" class="btn btn-outline-light btn-lg rounded-pill px-4 py-3 fw-bold transition-transform hover-scale">
                    View Details
                </a>
            </div>

            <!-- Countdown Timer (Dynamic) -->
            <div id="offer-countdown" data-aos="fade-up" data-aos-delay="150" class="d-flex justify-content-center justify-content-md-start gap-3 mt-5 text-center" data-end-date="{{ $offerEndDate ?? \Carbon\Carbon::now()->addDays(3)->addHours(12)->addMinutes(45)->toIso8601String() }}">
                <div class="text-center">
                    <div data-aos="zoom-in" data-aos-delay="200" class="ob-countdown-box">
                        <span id="countdown-days" class="fs-3 fw-bold d-block text-white m-0 lh-1">00</span>
                    </div>
                    <small class="text-white-50 text-uppercase fw-bold mt-2 d-block ob-countdown-label">Days</small>
                </div>
                <div data-aos="fade-up" data-aos-delay="200" class="text-center text-white-50 fs-3 fw-bold py-3 lh-1">:</div>

                <div class="text-center">
                    <div data-aos="zoom-in" data-aos-delay="350" class="ob-countdown-box">
                        <span id="countdown-hours" class="fs-3 fw-bold d-block text-white m-0 lh-1">00</span>
                    </div>
                    <small class="text-white-50 text-uppercase fw-bold mt-2 d-block ob-countdown-label">Hours</small>
                </div>
                <div data-aos="fade-up" data-aos-delay="350" class="text-center text-white-50 fs-3 fw-bold py-3 lh-1">:</div>

                <div class="text-center">
                    <div data-aos="zoom-in" data-aos-delay="500" class="ob-countdown-box">
                        <span id="countdown-mins" class="fs-3 fw-bold d-block text-white m-0 lh-1">00</span>
                    </div>
                    <small class="text-white-50 text-uppercase fw-bold mt-2 d-block ob-countdown-label">Mins</small>
                </div>
                <div data-aos="fade-up" data-aos-delay="500" class="text-center text-white-50 fs-3 fw-bold py-3 lh-1 d-none d-sm-block">:</div>
                <div class="text-center d-none d-sm-block">
                    <div data-aos="zoom-in" data-aos-delay="650" class="ob-countdown-box">
                        <span id="countdown-secs" class="fs-3 fw-bold d-block text-white m-0 lh-1">00</span>
                    </div>
                    <small class="text-white-50 text-uppercase fw-bold mt-2 d-block ob-countdown-label">Secs</small>
                </div>
            </div>
        </div>

        <div class="col-lg-6 d-none d-lg-block position-relative min-vh-50 p-0 text-center">
            <!-- Image with some overlapping elements -->
            <div class="position-relative h-100 d-flex align-items-center justify-content-center p-4">
               <img src="https://images.unsplash.com/photo-1607082348824-0a96f2a4b9da?w=800&h=800&fit=crop" class="img-fluid rounded-4 shadow-lg sale-img-float" alt="Summer Sale">

               <!-- Floating elements -->
               <div class="position-absolute bg-white rounded-circle d-flex align-items-center justify-content-center shadow-lg transform-shake cursor-pointer z-3 ob-badge-float">
                   <span class="fw-bolder fs-4 text-orange">-50%</span>
               </div>
               <div class="position-absolute bg-blue-custom text-white rounded-circle d-flex align-items-center justify-content-center shadow-lg z-3 ob-gift-float">
                   <i class="fa-solid fa-gift fs-4"></i>
               </div>
            </div>
        </div>
    </div>
</section>

<style>
    /* ── Offers Banner ────────────────────────────────────────────── */
    #offers-banner-row {
        background: linear-gradient(135deg, #0f2027, #203a43, #2c5364) !important;
    }

    /* Mobile background image */
    .ob-no-pointer    { pointer-events: none; }
    .ob-mobile-bg-img { object-fit: cover; opacity: 0.3; }

    /* Abstract decor blobs */
    .ob-decor-left  { background-image: radial-gradient(circle at 20% 50%, var(--bs-orange, #ff5722) 0%, transparent 50%); }
    .ob-decor-right { background-image: radial-gradient(circle at 80% 80%, rgba(255,255,255,0.2) 0%, transparent 40%); }

    /* Badge letter-spacing */
    .ob-badge { letter-spacing: 2px; }

    /* SVG underline on heading */
    .ob-underline-svg {
        position: absolute;
        bottom: 0;
        left: 0;
        height: 12px;
        z-index: -1;
    }

    /* Countdown boxes */
    .ob-countdown-box {
        min-width: 65px;
        min-height: 65px;
        backdrop-filter: blur(10px);
        background: rgba(255, 255, 255, 0.1);
        border-radius: 1rem;       /* rounded-4 */
        padding: 0.5rem;           /* p-2 */
        box-shadow: 0 .125rem .25rem rgba(0,0,0,.075); /* shadow-sm */
        display: flex;
        align-items: center;
        justify-content: center;
    }

    /* Countdown labels */
    .ob-countdown-label {
        font-size: 0.75rem;
        letter-spacing: 1px;
    }

    /* Desktop sale image */
    .sale-img-float {
        object-fit: cover;
        max-height: 400px;
        transform: rotate(2deg);
        transition: transform 0.5s ease;
    }
    .sale-img-float:hover {
        transform: rotate(0deg) scale(1.05) !important;
    }

    /* Floating discount badge */
    .ob-badge-float {
        width: 80px;
        height: 80px;
        top: 10%;
        right: 10%;
    }

    /* Floating gift icon */
    .ob-gift-float {
        width: 60px;
        height: 60px;
        bottom: 15%;
        left: 5%;
        animation: float-icon 3s ease-in-out infinite;
    }

    /* ── Animations ───────────────────────────────────────────────── */
    @keyframes float-icon {
        0%   { transform: translateY(0px); }
        50%  { transform: translateY(-15px); }
        100% { transform: translateY(0px); }
    }

    .hover-scale {
        transition: transform 0.3s ease, box-shadow 0.3s ease;
    }
    .hover-scale:hover {
        transform: translateY(-3px);
        box-shadow: 0 10px 25px rgba(0,0,0,0.3) !important;
    }

    .transform-shake { transition: all 0.3s ease; }
    .transform-shake:hover {
        animation: shake 0.5s cubic-bezier(.36,.07,.19,.97) both;
        transform: scale(1.1);
    }
    @keyframes shake {
        10%, 90% { transform: translate3d(-1px, 0, 0) scale(1.1); }
        20%, 80% { transform: translate3d(2px,  0, 0) scale(1.1); }
        30%, 50%, 70% { transform: translate3d(-4px, 0, 0) scale(1.1); }
        40%, 60% { transform: translate3d(4px,  0, 0) scale(1.1); }
    }

    @media (max-width: 768px) {
      #offers-banner-row {
        border-radius: 0 !important;
      }
    }
</style>

<script>
    document.addEventListener("DOMContentLoaded", function() {
        const countdownElement = document.getElementById('offer-countdown');
        if (!countdownElement) return;

        const targetDateString = countdownElement.getAttribute('data-end-date');
        if (!targetDateString) return;

        const countDownDate = new Date(targetDateString).getTime();

        const updateTimer = setInterval(function() {
            const now = new Date().getTime();
            const distance = countDownDate - now;

            if (distance < 0) {
                clearInterval(updateTimer);
                document.getElementById("countdown-days").innerText = "00";
                document.getElementById("countdown-hours").innerText = "00";
                document.getElementById("countdown-mins").innerText = "00";
                if(document.getElementById("countdown-secs")) {
                    document.getElementById("countdown-secs").innerText = "00";
                }
                return;
            }

            const days = Math.floor(distance / (1000 * 60 * 60 * 24));
            const hours = Math.floor((distance % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
            const minutes = Math.floor((distance % (1000 * 60 * 60)) / (1000 * 60));
            const seconds = Math.floor((distance % (1000 * 60)) / 1000);

            document.getElementById("countdown-days").innerText = days < 10 ? '0' + days : days;
            document.getElementById("countdown-hours").innerText = hours < 10 ? '0' + hours : hours;
            document.getElementById("countdown-mins").innerText = minutes < 10 ? '0' + minutes : minutes;
            if(document.getElementById("countdown-secs")) {
                document.getElementById("countdown-secs").innerText = seconds < 10 ? '0' + seconds : seconds;
            }
        }, 1000);
    });
</script>
