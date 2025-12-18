  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/assets/owl.carousel.min.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/assets/owl.theme.default.min.css">

  <section class="py-4">

  <!-- Full width background -->
  <div class="container-fluid px-0">

    <!-- Bootstrap container controls large-screen spacing -->
    <div class="container">
      <div class="row g-0 align-items-stretch">

        <!-- LEFT: Image -->
        <div class="col-md-6 d-flex align-items-center justify-content-center bg-dark ">
          <img src="images/karnatak.jpg"
               alt="Circular Economy"
               class="img-fluid">
        </div>

        <!-- RIGHT: Owl Carousel Content -->
        <div class="col-md-6 d-flex align-items-center "
             style=" min-height:420px;">

          <div class="container text-black ">

            <!-- Small Badge Heading -->
            <p class="text-uppercase mb-2"
               style="letter-spacing:2px;font-size:0.90rem;background:#89C63C;
               display:inline-block;padding:2px 10px;color:#fff;border-radius:10px;">
              Why Karnataka
            </p>

            <div class="owl-carousel why-karnataka-carousel">

              <!-- Slide 1 -->
              <div class="item">
                <h2 class="fw-bold mb-3">Sustainable Growth Hub</h2>
                <p class="fs-5 text-muted mb-3 ">
                  Karnataka leads India in sustainable innovation and clean energy adoption.
                </p>
                <p class="text-muted mb-3 fs-5">
                  Progressive policies and strong infrastructure support circular economy
                  solutions like battery regeneration.
                </p>
                <button class="btn btn-lg px-4" style="background-color: #89C63C;">
                  Read More
                </button>
              </div>

              <!-- Slide 2 -->
              <div class="item">
                <h2 class="fw-bold mb-3">EV & Energy Ecosystem</h2>
                <p class="fs-5">
                  Karnataka hosts one of India’s largest EV and renewable energy ecosystems.
                </p>
                <p>
                  This allows SunC to refurbish and distribute batteries locally while
                  reducing logistics cost and emissions.
                </p>
                <button class="btn btn-lg px-4" style="background-color: #89C63C;">
                  Read More
                </button>
              </div>

              <!-- Slide 3 -->
              <div class="item">
                <h2 class="fw-bold mb-3">Skilled Workforce</h2>
                <p class="fs-5">
                  Karnataka provides access to skilled technicians and strong MSME support.
                </p>
                <p>
                  SunC creates local jobs while strengthening the state’s sustainability mission.
                </p>
                <button class="btn btn-lg px-4" style="background-color: #89C63C;">
                  Read More
                </button>
              </div>

            </div>
          </div>

        </div>

      </div>
    </div>

  </div>
</section>

<!-- jQuery -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>

<!-- Owl Carousel JS -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/owl.carousel.min.js"></script>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

<script>
  $(document).ready(function () {
    $(".why-karnataka-carousel").owlCarousel({
      items: 1,
      loop: true,
      autoplay: true,
      autoplayTimeout: 4000,
      autoplayHoverPause: true,
      nav: true,
      dots: false,
      navText: [
        "<span class='fs-3 text-white'>&larr;</span>",
        "<span class='fs-3 text-white'>&rarr;</span>"
      ]
    });
  });
</script>