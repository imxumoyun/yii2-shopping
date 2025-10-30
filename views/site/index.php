<?php

/** @var yii\web\View $this */

$this->title = 'My Yii Application';
?>
    <!-- Hero Section -->
    <section id="hero" class="hero section">
      <div class="container">
        <div class="row">
          <div class="col-lg-7 content-col" data-aos="fade-up">
            <div class="content">
              <div class="agency-name">
                <h5>AGENTLIGIMIZ</h5>
              </div>

              <div class="main-heading">
                <h1>IJODIY <br> DIZAYN</h1>
              </div>

              <div class="divider"></div>

              <div class="description">
                <p>Ta’sirchan vizual kommunikatsiya uchun innovatsion strategiyalarni kashf eting. Biz g‘oyalarni real, jozibador natijalarga aylantiramiz va brendingizni bozorda ajralib turishini ta’minlaymiz. Jamoamiz zamonaviy uslublar orqali auditoriyangizga ta’sirli natijalar yetkazadi.</p>
              </div>

              <div class="cta-button">
                <a href="#services" class="btn">
                  <span>XIZMATLARNI KO‘RISH</span>
                  <i class="bi bi-arrow-right"></i>
                </a>
              </div>
            </div>
          </div>

          <div class="col-lg-5" data-aos="zoom-out">
            <div class="visual-content">
              <div class="fluid-shape">
                <img src="img/abstract/abstract-1.webp" alt="Abstrakt shakl" class="fluid-img">
              </div>

              <div class="stats-card">
                <div class="stats-number">
                  <h2>5K</h2>
                </div>
                <div class="stats-label">
                  <p>Muvaffaqiyatli kampaniyalar</p>
                </div>
                <div class="stats-arrow">
                  <a href="#portfolio"><i class="bi bi-arrow-up-right"></i></a>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>
    <!-- /Hero Section -->

    <!-- About Section -->
    <section id="about" class="about section">

      <!-- Section Title -->
      <div class="container section-title" data-aos="fade-up">
        <h2>Biz haqimizda</h2>
        <div><span>Ko‘proq bilish</span> <span class="description-title">Biz haqimizda</span></div>
      </div><!-- End Section Title -->

      <div class="container">

        <div class="row gx-5 align-items-center">
          <div class="col-lg-6" data-aos="fade-right" data-aos-delay="200">
            <div class="about-image position-relative">
              <img src="img/about/about-portrait-1.webp" class="img-fluid rounded-4 shadow-sm" alt="Biz haqimizda rasm" loading="lazy">
              <div class="experience-badge">
                <span class="years">20+</span>
                <span class="text">Yillik tajriba</span>
              </div>
            </div>
          </div>

          <div class="col-lg-6 mt-4 mt-lg-0" data-aos="fade-left" data-aos-delay="300">
            <div class="about-content">
              <h2>Innovatsiyalar orqali biznes samaradorligini oshirish</h2>
              <p class="lead">Biz mijozlarimiz uchun murakkab jarayonlarni yengillashtiruvchi va aniq natijalar beruvchi maxsus strategiyalarni ishlab chiqamiz.</p>
              <p>Yuqori darajadagi tahlil va ijodiy yondashuv uyg‘unligi orqali tashkilotlarning tez o‘zgarayotgan bozorda muvaffaqiyatga erishishiga yordam beramiz.</p>

              <div class="row g-4 mt-3">
                <div class="col-md-6" data-aos="zoom-in" data-aos-delay="400">
                  <div class="feature-item">
                    <i class="bi bi-check-circle-fill"></i>
                    <h5>Bag‘ishlangan jamoa yordami</h5>
                    <p>Bizning malakali mutaxassislarimiz har bir loyihada shaxsiy yondashuv va samarali yechimlarni taqdim etishga sodiqdir.</p>
                  </div>
                </div>
                <div class="col-md-6" data-aos="zoom-in" data-aos-delay="450">
                  <div class="feature-item">
                    <i class="bi bi-lightbulb-fill"></i>
                    <h5>Kelajakni o‘ylovchi yondashuv</h5>
                    <p>Biz innovatsion uslublarni qo‘llab, uzoq muddatli muvaffaqiyatga olib boruvchi o‘ziga xos strategiyalar yaratamiz.</p>
                  </div>
                </div>
              </div>

              <a href="#" class="btn btn-primary mt-4">Xizmatlarimizni ko‘rish</a>
            </div>
          </div>
        </div>

        <div class="testimonial-section mt-5 pt-5" data-aos="fade-up" data-aos-delay="100">
          <div class="row">
            <div class="col-lg-4" data-aos="fade-right" data-aos-delay="200">
              <div class="testimonial-intro">
                <h3>Mijozlarimiz fikri</h3>
                <p>Hamkorligimiz orqali maqsadlariga erishgan mijozlarimizning haqiqiy tajribalari bilan tanishing.</p>
                <div class="swiper-nav-buttons mt-4">
                  <button class="slider-prev"><i class="bi bi-arrow-left"></i></button>
                  <button class="slider-next"><i class="bi bi-arrow-right"></i></button>
                </div>
              </div>
            </div>

            <div class="col-lg-8" data-aos="fade-left" data-aos-delay="300">
              <div class="testimonial-slider swiper init-swiper">
                <script type="application/json" class="swiper-config">
                  {
                    "loop": true,
                    "speed": 800,
                    "autoplay": {
                      "delay": 5000
                    },
                    "slidesPerView": 1,
                    "spaceBetween": 30,
                    "navigation": {
                      "nextEl": ".slider-next",
                      "prevEl": ".slider-prev"
                    },
                    "breakpoints": {
                      "768": {
                        "slidesPerView": 2
                      }
                    }
                  }
                </script>
                <div class="swiper-wrapper">

                  <div class="swiper-slide">
                    <div class="testimonial-item">
                      <div class="rating mb-3">
                        <i class="bi bi-star-fill"></i>
                        <i class="bi bi-star-fill"></i>
                        <i class="bi bi-star-fill"></i>
                        <i class="bi bi-star-fill"></i>
                        <i class="bi bi-star-fill"></i>
                      </div>
                      <p>"Ularning strategik qarashlari va natijaga sodiqligi bizga katta foyda berdi. Bizning ish jarayonlarimiz ancha samarali bo‘ldi."</p>
                      <div class="client-info d-flex align-items-center mt-4">
                        <img src="img/person/person-f-1.webp" class="client-img" alt="Mijoz" loading="lazy">
                        <div>
                          <h6 class="mb-0">Eleanor Vance</h6>
                          <span>Operatsiyalar menejeri</span>
                        </div>
                      </div>
                    </div>
                  </div>

                  <div class="swiper-slide">
                    <div class="testimonial-item">
                      <div class="rating mb-3">
                        <i class="bi bi-star-fill"></i>
                        <i class="bi bi-star-fill"></i>
                        <i class="bi bi-star-fill"></i>
                        <i class="bi bi-star-fill"></i>
                        <i class="bi bi-star-half"></i>
                      </div>
                      <p>"Ular bilan hamkorlik qilish haqiqiy kashfiyot bo‘ldi. Innovatsion strategiyalari maqsadlarimizga tez va aniq erishishimizga yordam berdi."</p>
                      <div class="client-info d-flex align-items-center mt-4">
                        <img src="img/person/person-m-1.webp" class="client-img" alt="Mijoz" loading="lazy">
                        <div>
                          <h6 class="mb-0">David Kim</h6>
                          <span>Mahsulot rahbari</span>
                        </div>
                      </div>
                    </div>
                  </div>

                  <div class="swiper-slide">
                    <div class="testimonial-item">
                      <div class="rating mb-3">
                        <i class="bi bi-star-fill"></i>
                        <i class="bi bi-star-fill"></i>
                        <i class="bi bi-star-fill"></i>
                        <i class="bi bi-star-fill"></i>
                        <i class="bi bi-star-fill"></i>
                      </div>
                      <p>"Ularning bilim darajasi va fidoyiligi har bir loyihada o‘z aksini topadi. Bizning rivojlanishimizda ular muhim hamkor bo‘lishdi."</p>
                      <div class="client-info d-flex align-items-center mt-4">
                        <img src="img/person/person-f-2.webp" class="client-img" alt="Mijoz" loading="lazy">
                        <div>
                          <h6 class="mb-0">Isabella Diaz</h6>
                          <span>Tadqiqot tahlilchisi</span>
                        </div>
                      </div>
                    </div>
                  </div>

                  <div class="swiper-slide">
                    <div class="testimonial-item">
                      <div class="rating mb-3">
                        <i class="bi bi-star-fill"></i>
                        <i class="bi bi-star-fill"></i>
                        <i class="bi bi-star-fill"></i>
                        <i class="bi bi-star-fill"></i>
                        <i class="bi bi-star-half"></i>
                      </div>
                      <p>"Ularning sifatli yechimlarga sodiqligi va har bir tafsilotga e’tibor berishi kompaniyamiz o‘sishiga katta ta’sir ko‘rsatdi."</p>
                      <div class="client-info d-flex align-items-center mt-4">
                        <img src="img/person/person-f-3.webp" class="client-img" alt="Mijoz" loading="lazy">
                        <div>
                          <h6 class="mb-0">Olivia Chen</h6>
                          <span>Rivojlanish strategi</span>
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

    </section>
    <!-- /About Section -->

    <!-- Services Section -->
    <section id="services" class="services section">

      <!-- Bo‘lim sarlavhasi -->
      <div class="container section-title" data-aos="fade-up">
        <h2>Xizmatlar</h2>
        <div><span>Bizning</span> <span class="description-title">Xizmatlarimizni ko‘ring</span></div>
      </div><!-- Bo‘lim sarlavhasi tugadi -->

      <div class="container" data-aos="fade-up" data-aos-delay="100">

        <div class="service-header">
          <div class="row align-items-center">
            <div class="col-lg-8 col-md-12">
              <div class="service-intro">
                <h2 class="service-heading">
                  <div>Innovatsion biznes</div>
                  <div><span>rivojlanish yechimlari</span></div>
                </h2>
              </div>
            </div>
            <div class="col-lg-4 col-md-12">
              <div class="service-summary">
                <p>
                  Biz ilg‘or strategiyalar, ijodiy yondashuv va zamonaviy texnologiyalarni uyg‘unlashtirib,
                  mijozlarga o‘sishga turtki beruvchi va maqsadli bozorni jalb etuvchi tajribalarni taqdim etamiz.
                </p>
                <a href="services.html" class="service-btn">
                  Barcha xizmatlarni ko‘rish
                  <i class="bi bi-arrow-right"></i>
                </a>
              </div>
            </div>
          </div>
        </div>

        <div class="row justify-content-center">
          <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="100">
            <div class="service-card position-relative z-1">
              <div class="service-icon">
                <i class="bi bi-palette"></i>
              </div>
              <a href="service-details.html" class="card-action d-flex align-items-center justify-content-center rounded-circle">
                <i class="bi bi-arrow-up-right"></i>
              </a>
              <h3>
                <a href="service-details.html">
                  Ijodiy <span>brending</span>
                </a>
              </h3>
              <p>
                Biz sizning brendingizni o‘ziga xos uslubda yaratamiz, vizual yechimlar orqali uni bozorda ajratib ko‘rsatamiz va auditoriyangiz e’tiborini jalb qilamiz.
              </p>
            </div>
          </div>

          <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="200">
            <div class="service-card position-relative z-1">
              <div class="service-icon">
                <i class="bi bi-gem"></i>
              </div>
              <a href="service-details.html" class="card-action d-flex align-items-center justify-content-center rounded-circle">
                <i class="bi bi-arrow-up-right"></i>
              </a>
              <h3>
                <a href="service-details.html">
                  Dizayn <span>tizimlari</span>
                </a>
              </h3>
              <p>
                Biz dizayn jarayonlarini tizimli, moslashuvchan va brendingizga mos shaklda tuzamiz. Har bir detal mukammallikni ifodalaydi.
              </p>
            </div>
          </div>

          <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="300">
            <div class="service-card position-relative z-1">
              <div class="service-icon">
                <i class="bi bi-megaphone"></i>
              </div>
              <a href="service-details.html" class="card-action d-flex align-items-center justify-content-center rounded-circle">
                <i class="bi bi-arrow-up-right"></i>
              </a>
              <h3>
                <a href="service-details.html">
                  Marketing <span>strategiyalari</span>
                </a>
              </h3>
              <p>
                Bizning marketing yechimlarimiz sizning brendingizni keng auditoriyaga tanitadi va samarali o‘sishga xizmat qiladi.
              </p>
            </div>
          </div>

          <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="100">
            <div class="service-card position-relative z-1">
              <div class="service-icon">
                <i class="bi bi-code-slash"></i>
              </div>
              <a href="service-details.html" class="card-action d-flex align-items-center justify-content-center rounded-circle">
                <i class="bi bi-arrow-up-right"></i>
              </a>
              <h3>
                <a href="service-details.html">
                  Raqamli <span>platformalar</span>
                </a>
              </h3>
              <p>
                Biz ilg‘or texnologiyalar asosida veb va mobil platformalarni ishlab chiqamiz, biznesingizni raqamli dunyoga olib chiqamiz.
              </p>
            </div>
          </div>

          <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="200">
            <div class="service-card position-relative z-1">
              <div class="service-icon">
                <i class="bi bi-graph-up"></i>
              </div>
              <a href="service-details.html" class="card-action d-flex align-items-center justify-content-center rounded-circle">
                <i class="bi bi-arrow-up-right"></i>
              </a>
              <h3>
                <a href="service-details.html">
                  O‘sishni <span>tezlashtirish</span>
                </a>
              </h3>
              <p>
                Biz biznesingiz o‘sishini tezlashtirish uchun strategik rejalashtirish va samarali marketing usullarini qo‘llaymiz.
              </p>
            </div>
          </div>

          <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="300">
            <div class="service-card position-relative z-1">
              <div class="service-icon">
                <i class="bi bi-camera-video"></i>
              </div>
              <a href="service-details.html" class="card-action d-flex align-items-center justify-content-center rounded-circle">
                <i class="bi bi-arrow-up-right"></i>
              </a>
              <h3>
                <a href="service-details.html">
                  Media <span>yechimlari</span>
                </a>
              </h3>
              <p>
                Biz foto va video ishlab chiqishda professional yechimlar taqdim etamiz, brendingizni samarali va jozibador ko‘rsatamiz.
              </p>
            </div>
          </div>
        </div>

      </div>

    </section>
    <!-- /Services Section -->

    <!-- Steps Section -->
    <section id="steps" class="steps section">

      <!-- Bo‘lim Sarlavhasi -->
      <div class="container section-title" data-aos="fade-up">
        <h2>Bosqichlar</h2>
        <div><span>Biz qanday</span> <span class="description-title">Ishlaymiz</span></div>
      </div><!-- Bo‘lim Sarlavhasi tugadi -->

      <div class="container" data-aos="fade-up" data-aos-delay="100">

        <div class="steps-wrapper">

          <div class="step-item" data-aos="fade-right" data-aos-delay="200">
            <div class="step-content">
              <div class="step-icon">
                <i class="bi bi-lightbulb"></i>
              </div>
              <div class="step-info">
                <span class="step-number">1-bosqich</span>
                <h3>Dastlabki maslahat</h3>
                <p>
                  Sizning biznes maqsadlaringizni va talablaringizni chuqur o‘rganamiz. Mutaxassislarimiz ehtiyojlaringiz asosida moslashtirilgan yondashuv rejasini ishlab chiqadi.
                </p>
              </div>
            </div>
          </div><!-- Bosqich tugadi -->

          <div class="step-item" data-aos="fade-left" data-aos-delay="300">
            <div class="step-content">
              <div class="step-icon">
                <i class="bi bi-gear"></i>
              </div>
              <div class="step-info">
                <span class="step-number">2-bosqich</span>
                <h3>Rejalashtirish va strategiya</h3>
                <p>
                  Dastlabki tahlil asosida to‘liq strategiya va loyiha rejasi ishlab chiqiladi. Har bir bosqich aniq natijalar va bajarilish muddatlari bilan belgilanadi.
                </p>
              </div>
            </div>
          </div><!-- Bosqich tugadi -->

          <div class="step-item" data-aos="fade-right" data-aos-delay="400">
            <div class="step-content">
              <div class="step-icon">
                <i class="bi bi-bar-chart"></i>
              </div>
              <div class="step-info">
                <span class="step-number">3-bosqich</span>
                <h3>Ishlab chiqish bosqichi</h3>
                <p>
                  Rejalashtirilgan strategiyalarni aniq va tezkorlik bilan amalga oshiramiz. Jamoamiz jarayon davomida siz bilan muntazam aloqa qilib, har bir yangilanishni yetkazib turadi.
                </p>
              </div>
            </div>
          </div><!-- Bosqich tugadi -->

          <div class="step-item" data-aos="fade-left" data-aos-delay="500">
            <div class="step-content">
              <div class="step-icon">
                <i class="bi bi-check2-circle"></i>
              </div>
              <div class="step-info">
                <span class="step-number">4-bosqich</span>
                <h3>Ishga tushirish va qo‘llab-quvvatlash</h3>
                <p>
                  Yechimlarni silliq tarzda ishga tushiramiz va doimiy texnik yordam ko‘rsatamiz. Natijalarni kuzatib boramiz va maksimal samaraga erishish uchun zarur tuzatishlar kiritamiz.
                </p>
              </div>
            </div>
          </div><!-- Bosqich tugadi -->

        </div>

      </div>

    </section>
    <!-- /Steps Section -->

    <!-- Call To Action Section -->
    <section id="call-to-action" class="call-to-action section">

      <div class="container" data-aos="fade-up" data-aos-delay="100">

        <div class="advertise-1 d-flex flex-column flex-lg-row gap-4 align-items-center position-relative">

          <div class="content-left flex-grow-1" data-aos="fade-right" data-aos-delay="200">
            <span class="badge text-uppercase mb-2">Qo‘ldan boy bermang!</span>
            <h2>Raqamli tajribangizni bugunoq yangilang</h2>
            <p class="my-4">Strategia innovatsion yechimlar va ilg‘or texnologiyalar orqali biznesingiz o‘sishini tezlashtiradi. O‘z faoliyatini muvaffaqiyatli o‘zgartirgan minglab mijozlarga qo‘shiling.</p>

            <div class="features d-flex flex-wrap gap-3 mb-4">
              <div class="feature-item">
                <i class="bi bi-check-circle-fill"></i>
                <span>Premium qo‘llab-quvvatlash</span>
              </div>
              <div class="feature-item">
                <i class="bi bi-check-circle-fill"></i>
                <span>Bulutli integratsiya</span>
              </div>
              <div class="feature-item">
                <i class="bi bi-check-circle-fill"></i>
                <span>Jonli tahlillar</span>
              </div>
            </div>

            <div class="cta-buttons d-flex flex-wrap gap-3">
              <a href="#" class="btn btn-primary">Bepul sinovni boshlang</a>
              <a href="#" class="btn btn-outline">Batafsil ma’lumot</a>
            </div>
          </div>

          <div class="content-right position-relative" data-aos="fade-left" data-aos-delay="300">
            <img src="img/misc/misc-1.webp" alt="Raqamli platforma" class="img-fluid rounded-4">
            <div class="floating-card">
              <div class="card-icon">
                <i class="bi bi-graph-up-arrow"></i>
              </div>
              <div class="card-content">
                <span class="stats-number">245%</span>
                <span class="stats-text">O‘sish sur’ati</span>
              </div>
            </div>
          </div>

          <div class="decoration">
            <div class="circle-1"></div>
            <div class="circle-2"></div>
          </div>

        </div>

      </div>

    </section>
    <!-- /Call To Action Section -->

    <!-- Testimonials Section -->
    <section id="testimonials" class="testimonials section light-background">

      <!-- Section Title -->
      <div class="container section-title" data-aos="fade-up">
        <h2>Fikrlar</h2>
        <div><span>Bizning</span> <span class="description-title">mijozlar fikrlarini</span> <span>ko‘ring</span></div>
      </div><!-- End Section Title -->

      <div class="container" data-aos="fade-up" data-aos-delay="100">

        <div class="testimonials-slider swiper init-swiper">
          <script type="application/json" class="swiper-config">
            {
              "slidesPerView": 1,
              "loop": true,
              "speed": 600,
              "autoplay": {
                "delay": 5000
              },
              "navigation": {
                "nextEl": ".swiper-button-next",
                "prevEl": ".swiper-button-prev"
              }
            }
          </script>

          <div class="swiper-wrapper">

            <div class="swiper-slide">
              <div class="testimonial-item">
                <div class="row">
                  <div class="col-lg-8">
                    <h2>Har bir detal muhim</h2>
                    <p>
                      Biz bilan ishlash jarayoni juda qulay va professional tarzda tashkil etilgan. Natijada biz kutganimizdan ham yaxshi natijalarga erishdik.
                    </p>
                    <p>
                      Ularning jamoasi ijodiy, javobgar va tezkor. Har bir loyiha ustida chin dildan ishlashadi. Men albatta tavsiya qilaman.
                    </p>
                    <div class="profile d-flex align-items-center">
                      <img src="img/person/person-m-7.webp" class="profile-img" alt="">
                      <div class="profile-info">
                        <h3>Saul Goodman</h3>
                        <span>Mijoz</span>
                      </div>
                    </div>
                  </div>
                  <div class="col-lg-4 d-none d-lg-block">
                    <div class="featured-img-wrapper">
                      <img src="img/person/person-m-7.webp" class="featured-img" alt="">
                    </div>
                  </div>
                </div>
              </div>
            </div><!-- End Testimonial Item -->

            <div class="swiper-slide">
              <div class="testimonial-item">
                <div class="row">
                  <div class="col-lg-8">
                    <h2>Natijalar juda ajoyib</h2>
                    <p>
                      Ular bilan ishlashdan oldin ko‘p agentliklarni sinab ko‘rgan edim, lekin bunday sifatli xizmatni hech qayerda ko‘rmaganman.
                    </p>
                    <p>
                      Har bir bosqichda bizga to‘liq e’tibor qaratildi. Dizayn, strategiya va qo‘llab-quvvatlash — hammasi yuqori darajada.
                    </p>
                    <div class="profile d-flex align-items-center">
                      <img src="img/person/person-f-8.webp" class="profile-img" alt="">
                      <div class="profile-info">
                        <h3>Sara Wilsson</h3>
                        <span>Dizayner</span>
                      </div>
                    </div>
                  </div>
                  <div class="col-lg-4 d-none d-lg-block">
                    <div class="featured-img-wrapper">
                      <img src="img/person/person-f-8.webp" class="featured-img" alt="">
                    </div>
                  </div>
                </div>
              </div>
            </div><!-- End Testimonial Item -->

            <div class="swiper-slide">
              <div class="testimonial-item">
                <div class="row">
                  <div class="col-lg-8">
                    <h2>Professional jamoa</h2>
                    <p>
                      Ular har bir mijozning ehtiyojini chuqur tushunib, unga mos yechim taklif qilishadi. Bizning kompaniya uchun eng yaxshi tanlov bo‘ldi.
                    </p>
                    <p>
                      Ish jarayonida shaffoflik, aniqlik va vaqtida topshirish bizni juda mamnun qildi. Natija esa biz kutganimizdan yuqori.
                    </p>
                    <div class="profile d-flex align-items-center">
                      <img src="img/person/person-m-9.webp" class="profile-img" alt="">
                      <div class="profile-info">
                        <h3>Matt Brandon</h3>
                        <span>Frilanser</span>
                      </div>
                    </div>
                  </div>
                  <div class="col-lg-4 d-none d-lg-block">
                    <div class="featured-img-wrapper">
                      <img src="img/person/person-m-9.webp" class="featured-img" alt="">
                    </div>
                  </div>
                </div>
              </div>
            </div><!-- End Testimonial Item -->

            <div class="swiper-slide">
              <div class="testimonial-item">
                <div class="row">
                  <div class="col-lg-8">
                    <h2>Eng ishonchli hamkor</h2>
                    <p>
                      Biz bu jamoa bilan bir necha yillardan beri ishlaymiz. Har safar yangilik, samaradorlik va mukammal dizaynni ta’minlashadi.
                    </p>
                    <p>
                      Ular bilan ishlash — bu nafaqat natija, balki jarayondan zavq olish degani. Hamkorlikdan juda mamnunmiz.
                    </p>
                    <div class="profile d-flex align-items-center">
                      <img src="img/person/person-f-10.webp" class="profile-img" alt="">
                      <div class="profile-info">
                        <h3>Jena Karlis</h3>
                        <span>Do‘kon egasi</span>
                      </div>
                    </div>
                  </div>
                  <div class="col-lg-4 d-none d-lg-block">
                    <div class="featured-img-wrapper">
                      <img src="img/person/person-f-10.webp" class="featured-img" alt="">
                    </div>
                  </div>
                </div>
              </div>
            </div><!-- End Testimonial Item -->

          </div>

          <div class="swiper-navigation w-100 d-flex align-items-center justify-content-center">
            <div class="swiper-button-prev"></div>
            <div class="swiper-button-next"></div>
          </div>

        </div>

      </div>

    </section><!-- /Testimonials Section -->

    <!-- Portfolio Section -->
    <section id="portfolio" class="portfolio section">

      <!-- Section Title -->
      <div class="container section-title" data-aos="fade-up">
        <h2>Portfolio</h2>
        <div><span>Bizning</span> <span class="description-title">ishlarimizni</span> <span>ko‘ring</span></div>
      </div><!-- End Section Title -->

      <div class="container-fluid" data-aos="fade-up" data-aos-delay="100">

        <div class="isotope-layout" data-default-filter="*" data-layout="masonry" data-sort="original-order">

          <ul class="portfolio-filters isotope-filters" data-aos="fade-up" data-aos-delay="200">
            <li data-filter="*" class="filter-active">
              <i class="bi bi-grid-3x3"></i> Barcha loyihalar
            </li>
            <li data-filter=".filter-ui">
              <i class="bi bi-phone"></i> UI/UX
            </li>
            <li data-filter=".filter-development">
              <i class="bi bi-code-slash"></i> Dasturlash
            </li>
            <li data-filter=".filter-photography">
              <i class="bi bi-camera"></i> Fotosuratlar
            </li>
            <li data-filter=".filter-marketing">
              <i class="bi bi-graph-up"></i> Marketing
            </li>
          </ul>

          <div class="row g-4 isotope-container" data-aos="fade-up" data-aos-delay="300">

            <div class="col-xl-3 col-lg-4 col-md-6 portfolio-item isotope-item filter-ui">
              <article class="portfolio-entry">
                <figure class="entry-image">
                  <img src="img/portfolio/portfolio-1.webp" class="img-fluid" alt="" loading="lazy">
                  <div class="entry-overlay">
                    <div class="overlay-content">
                      <div class="entry-meta">UI/UX Dizayn</div>
                      <h3 class="entry-title">Mobil bank ilovasi</h3>
                      <div class="entry-links">
                        <a href="img/portfolio/portfolio-1.webp" class="glightbox" data-gallery="portfolio-gallery-ui" data-glightbox="title: Mobil bank ilovasi; description: Qulay va xavfsiz to‘lov tizimi interfeysi.">
                          <i class="bi bi-arrows-angle-expand"></i>
                        </a>
                        <a href="portfolio-details.html">
                          <i class="bi bi-arrow-right"></i>
                        </a>
                      </div>
                    </div>
                  </div>
                </figure>
              </article>
            </div><!-- End Portfolio Item -->

            <div class="col-xl-3 col-lg-4 col-md-6 portfolio-item isotope-item filter-development">
              <article class="portfolio-entry">
                <figure class="entry-image">
                  <img src="img/portfolio/portfolio-10.webp" class="img-fluid" alt="" loading="lazy">
                  <div class="entry-overlay">
                    <div class="overlay-content">
                      <div class="entry-meta">Dasturlash</div>
                      <h3 class="entry-title">Onlayn o‘qitish platformasi</h3>
                      <div class="entry-links">
                        <a href="img/portfolio/portfolio-10.webp" class="glightbox" data-gallery="portfolio-gallery-development" data-glightbox="title: Onlayn o‘qitish platformasi; description: Talabalar uchun interaktiv dars tizimi.">
                          <i class="bi bi-arrows-angle-expand"></i>
                        </a>
                        <a href="portfolio-details.html">
                          <i class="bi bi-arrow-right"></i>
                        </a>
                      </div>
                    </div>
                  </div>
                </figure>
              </article>
            </div><!-- End Portfolio Item -->

            <div class="col-xl-3 col-lg-4 col-md-6 portfolio-item isotope-item filter-photography">
              <article class="portfolio-entry">
                <figure class="entry-image">
                  <img src="img/portfolio/portfolio-7.webp" class="img-fluid" alt="" loading="lazy">
                  <div class="entry-overlay">
                    <div class="overlay-content">
                      <div class="entry-meta">Fotosuratlar</div>
                      <h3 class="entry-title">Shahar arxitekturasi</h3>
                      <div class="entry-links">
                        <a href="img/portfolio/portfolio-7.webp" class="glightbox" data-gallery="portfolio-gallery-photography" data-glightbox="title: Shahar arxitekturasi; description: Zamonaviy binolarning badiiy fotosuratlari.">
                          <i class="bi bi-arrows-angle-expand"></i>
                        </a>
                        <a href="portfolio-details.html">
                          <i class="bi bi-arrow-right"></i>
                        </a>
                      </div>
                    </div>
                  </div>
                </figure>
              </article>
            </div><!-- End Portfolio Item -->

            <div class="col-xl-3 col-lg-4 col-md-6 portfolio-item isotope-item filter-marketing">
              <article class="portfolio-entry">
                <figure class="entry-image">
                  <img src="img/portfolio/portfolio-4.webp" class="img-fluid" alt="" loading="lazy">
                  <div class="entry-overlay">
                    <div class="overlay-content">
                      <div class="entry-meta">Marketing</div>
                      <h3 class="entry-title">Ijtimoiy tarmoq kampaniyasi</h3>
                      <div class="entry-links">
                        <a href="img/portfolio/portfolio-4.webp" class="glightbox" data-gallery="portfolio-gallery-marketing" data-glightbox="title: Ijtimoiy tarmoq kampaniyasi; description: Brendni tanitish uchun samarali reklama loyihasi.">
                          <i class="bi bi-arrows-angle-expand"></i>
                        </a>
                        <a href="portfolio-details.html">
                          <i class="bi bi-arrow-right"></i>
                        </a>
                      </div>
                    </div>
                  </div>
                </figure>
              </article>
            </div><!-- End Portfolio Item -->

            <div class="col-xl-3 col-lg-4 col-md-6 portfolio-item isotope-item filter-ui">
              <article class="portfolio-entry">
                <figure class="entry-image">
                  <img src="img/portfolio/portfolio-2.webp" class="img-fluid" alt="" loading="lazy">
                  <div class="entry-overlay">
                    <div class="overlay-content">
                      <div class="entry-meta">UI/UX Dizayn</div>
                      <h3 class="entry-title">Aqlli uy interfeysi</h3>
                      <div class="entry-links">
                        <a href="img/portfolio/portfolio-2.webp" class="glightbox" data-gallery="portfolio-gallery-ui" data-glightbox="title: Aqlli uy interfeysi; description: Qurilmalarni boshqarish uchun foydalanuvchi qulay tizim.">
                          <i class="bi bi-arrows-angle-expand"></i>
                        </a>
                        <a href="portfolio-details.html">
                          <i class="bi bi-arrow-right"></i>
                        </a>
                      </div>
                    </div>
                  </div>
                </figure>
              </article>
            </div><!-- End Portfolio Item -->

            <div class="col-xl-3 col-lg-4 col-md-6 portfolio-item isotope-item filter-development">
              <article class="portfolio-entry">
                <figure class="entry-image">
                  <img src="img/portfolio/portfolio-11.webp" class="img-fluid" alt="" loading="lazy">
                  <div class="entry-overlay">
                    <div class="overlay-content">
                      <div class="entry-meta">Dasturlash</div>
                      <h3 class="entry-title">Bulutli boshqaruv tizimi</h3>
                      <div class="entry-links">
                        <a href="img/portfolio/portfolio-11.webp" class="glightbox" data-gallery="portfolio-gallery-development" data-glightbox="title: Bulutli boshqaruv tizimi; description: Korxona ma’lumotlarini yagona platformada boshqarish tizimi.">
                          <i class="bi bi-arrows-angle-expand"></i>
                        </a>
                        <a href="portfolio-details.html">
                          <i class="bi bi-arrow-right"></i>
                        </a>
                      </div>
                    </div>
                  </div>
                </figure>
              </article>
            </div><!-- End Portfolio Item -->

            <div class="col-xl-3 col-lg-4 col-md-6 portfolio-item isotope-item filter-photography">
              <article class="portfolio-entry">
                <figure class="entry-image">
                  <img src="img/portfolio/portfolio-8.webp" class="img-fluid" alt="" loading="lazy">
                  <div class="entry-overlay">
                    <div class="overlay-content">
                      <div class="entry-meta">Fotosuratlar</div>
                      <h3 class="entry-title">Tabiat manzaralari</h3>
                      <div class="entry-links">
                        <a href="img/portfolio/portfolio-8.webp" class="glightbox" data-gallery="portfolio-gallery-photography" data-glightbox="title: Tabiat manzaralari; description: Go‘zal tabiiy joylarning professional suratlari.">
                          <i class="bi bi-arrows-angle-expand"></i>
                        </a>
                        <a href="portfolio-details.html">
                          <i class="bi bi-arrow-right"></i>
                        </a>
                      </div>
                    </div>
                  </div>
                </figure>
              </article>
            </div><!-- End Portfolio Item -->

            <div class="col-xl-3 col-lg-4 col-md-6 portfolio-item isotope-item filter-marketing">
              <article class="portfolio-entry">
                <figure class="entry-image">
                  <img src="img/portfolio/portfolio-5.webp" class="img-fluid" alt="" loading="lazy">
                  <div class="entry-overlay">
                    <div class="overlay-content">
                      <div class="entry-meta">Marketing</div>
                      <h3 class="entry-title">Brend strategiyasi</h3>
                      <div class="entry-links">
                        <a href="img/portfolio/portfolio-5.webp" class="glightbox" data-gallery="portfolio-gallery-marketing" data-glightbox="title: Brend strategiyasi; description: Bozor tahlili va raqobatchilar asosida ishlab chiqilgan strategiya.">
                          <i class="bi bi-arrows-angle-expand"></i>
                        </a>
                        <a href="portfolio-details.html">
                          <i class="bi bi-arrow-right"></i>
                        </a>
                      </div>
                    </div>
                  </div>
                </figure>
              </article>
            </div><!-- End Portfolio Item -->

          </div><!-- End Portfolio Container -->

        </div>

      </div>

    </section><!-- /Portfolio Section -->

    <!-- Team Section -->
    <section id="team" class="team section light-background">

      <!-- Section Title -->
      <div class="container section-title" data-aos="fade-up">
        <h2>Jamoamiz</h2>
        <div><span>Bizning</span> <span class="description-title">Professional Jamoamiz</span></div>
      </div>
      <!-- End Section Title -->

      <div class="container" data-aos="fade-up" data-aos-delay="100">

        <div class="row gy-4">

          <div class="col-lg-6" data-aos="fade-up" data-aos-delay="100">
            <div class="team-member d-flex">
              <div class="member-img">
                <img src="img/person/person-m-7.webp" class="img-fluid" alt="Rahbar" loading="lazy">
              </div>
              <div class="member-info flex-grow-1">
                <h4>Walter White</h4>
                <span>Bosh ijrochi direktor</span>
                <p>Kompaniyamizning rivojlanish strategiyasini ishlab chiqish va jamoani boshqarish bilan shug‘ullanadi.</p>
                <div class="social">
                  <a href="#"><i class="bi bi-facebook"></i></a>
                  <a href="#"><i class="bi bi-twitter-x"></i></a>
                  <a href="#"><i class="bi bi-linkedin"></i></a>
                  <a href="#"><i class="bi bi-youtube"></i></a>
                </div>
              </div>
            </div>
          </div>
          <!-- End Team Member -->

          <div class="col-lg-6" data-aos="fade-up" data-aos-delay="200">
            <div class="team-member d-flex">
              <div class="member-img">
                <img src="img/person/person-f-8.webp" class="img-fluid" alt="Mahsulot menejeri" loading="lazy">
              </div>
              <div class="member-info flex-grow-1">
                <h4>Sarah Jhonson</h4>
                <span>Mahsulot menejeri</span>
                <p>Foydalanuvchi tajribasi va mahsulot dizayniga e’tibor qaratib, mijoz ehtiyojlarini tahlil qiladi.</p>
                <div class="social">
                  <a href="#"><i class="bi bi-facebook"></i></a>
                  <a href="#"><i class="bi bi-twitter-x"></i></a>
                  <a href="#"><i class="bi bi-linkedin"></i></a>
                  <a href="#"><i class="bi bi-youtube"></i></a>
                </div>
              </div>
            </div>
          </div>
          <!-- End Team Member -->

          <div class="col-lg-6" data-aos="fade-up" data-aos-delay="300">
            <div class="team-member d-flex">
              <div class="member-img">
                <img src="img/person/person-m-6.webp" class="img-fluid" alt="Texnik direktor" loading="lazy">
              </div>
              <div class="member-info flex-grow-1">
                <h4>William Anderson</h4>
                <span>Texnik direktor (CTO)</span>
                <p>Texnologik yechimlar va dasturiy arxitektura uchun mas’ul. Innovatsion loyihalarni boshqaradi.</p>
                <div class="social">
                  <a href="#"><i class="bi bi-facebook"></i></a>
                  <a href="#"><i class="bi bi-twitter-x"></i></a>
                  <a href="#"><i class="bi bi-linkedin"></i></a>
                  <a href="#"><i class="bi bi-youtube"></i></a>
                </div>
              </div>
            </div>
          </div>
          <!-- End Team Member -->

          <div class="col-lg-6" data-aos="fade-up" data-aos-delay="400">
            <div class="team-member d-flex">
              <div class="member-img">
                <img src="img/person/person-f-4.webp" class="img-fluid" alt="Buxgalter" loading="lazy">
              </div>
              <div class="member-info flex-grow-1">
                <h4>Amanda Jepson</h4>
                <span>Buxgalter</span>
                <p>Moliya hisobotlari va byudjetni nazorat qiladi, kompaniya xarajatlarini tahlil qiladi.</p>
                <div class="social">
                  <a href="#"><i class="bi bi-facebook"></i></a>
                  <a href="#"><i class="bi bi-twitter-x"></i></a>
                  <a href="#"><i class="bi bi-linkedin"></i></a>
                  <a href="#"><i class="bi bi-youtube"></i></a>
                </div>
              </div>
            </div>
          </div>
          <!-- End Team Member -->

          <div class="col-lg-6" data-aos="fade-up" data-aos-delay="500">
            <div class="team-member d-flex">
              <div class="member-img">
                <img src="img/person/person-m-12.webp" class="img-fluid" alt="Marketing bo‘limi" loading="lazy">
              </div>
              <div class="member-info flex-grow-1">
                <h4>Brian Doe</h4>
                <span>Marketing bo‘limi rahbari</span>
                <p>Brend strategiyasini ishlab chiqadi va reklama kampaniyalarini tashkil etadi.</p>
                <div class="social">
                  <a href="#"><i class="bi bi-facebook"></i></a>
                  <a href="#"><i class="bi bi-twitter-x"></i></a>
                  <a href="#"><i class="bi bi-linkedin"></i></a>
                  <a href="#"><i class="bi bi-youtube"></i></a>
                </div>
              </div>
            </div>
          </div>
          <!-- End Team Member -->

          <div class="col-lg-6" data-aos="fade-up" data-aos-delay="600">
            <div class="team-member d-flex">
              <div class="member-img">
                <img src="img/person/person-f-9.webp" class="img-fluid" alt="Operatsiyalar menejeri" loading="lazy">
              </div>
              <div class="member-info flex-grow-1">
                <h4>Josepha Palas</h4>
                <span>Operatsiyalar menejeri</span>
                <p>Ichki jarayonlarni boshqaradi, jamoa samaradorligini oshirishga yo‘naltirilgan strategiyalar ishlab chiqadi.</p>
                <div class="social">
                  <a href="#"><i class="bi bi-facebook"></i></a>
                  <a href="#"><i class="bi bi-twitter-x"></i></a>
                  <a href="#"><i class="bi bi-linkedin"></i></a>
                  <a href="#"><i class="bi bi-youtube"></i></a>
                </div>
              </div>
            </div>
          </div>
          <!-- End Team Member -->

        </div>

      </div>

    </section>
    <!-- /Team Section -->

    <!-- Pricing Section -->
    <section id="pricing" class="pricing section">

      <!-- Section Title -->
      <div class="container section-title" data-aos="fade-up">
        <h2>Tariflar</h2>
        <div><span>Bizning</span> <span class="description-title">Narx Rejalarimiz</span></div>
      </div>
      <!-- End Section Title -->

      <div class="container" data-aos="fade-up" data-aos-delay="100">

        <div class="row gy-4">

          <!-- Basic Plan -->
          <div class="col-lg-4 col-md-6" data-aos="zoom-in" data-aos-delay="200">
            <div class="pricing-card">
              <div class="plan-header">
                <div class="plan-icon">
                  <i class="bi bi-box"></i>
                </div>
                <h3>Boshlang‘ich</h3>
                <p>Yangi foydalanuvchilar uchun eng oddiy yechim</p>
              </div>
              <div class="plan-pricing">
                <div class="price">
                  <span class="currency">$</span>
                  <span class="amount">12</span>
                  <span class="period">/oyiga</span>
                </div>
              </div>
              <div class="plan-features">
                <ul>
                  <li><i class="bi bi-check-circle-fill"></i> Asosiy funksiyalar</li>
                  <li><i class="bi bi-check-circle-fill"></i> Oddiy interfeys</li>
                  <li><i class="bi bi-check-circle-fill"></i> 24/7 qo‘llab-quvvatlash</li>
                  <li class="disabled"><i class="bi bi-x-circle-fill"></i> Maxsus tahlillar</li>
                  <li class="disabled"><i class="bi bi-x-circle-fill"></i> Jamoa uchun kirish</li>
                </ul>
              </div>
              <div class="plan-cta">
                <a href="#" class="btn-plan">Tanlash</a>
              </div>
            </div>
          </div>
          <!-- End Basic Plan -->

          <!-- Professional Plan -->
          <div class="col-lg-4 col-md-6" data-aos="zoom-in" data-aos-delay="300">
            <div class="pricing-card popular">
              <div class="popular-tag">Eng mashhur</div>
              <div class="plan-header">
                <div class="plan-icon">
                  <i class="bi bi-briefcase"></i>
                </div>
                <h3>Professional</h3>
                <p>Kichik jamoalar va o‘sib borayotgan bizneslar uchun</p>
              </div>
              <div class="plan-pricing">
                <div class="price">
                  <span class="currency">$</span>
                  <span class="amount">39</span>
                  <span class="period">/oyiga</span>
                </div>
              </div>
              <div class="plan-features">
                <ul>
                  <li><i class="bi bi-check-circle-fill"></i> Barcha asosiy funksiyalar</li>
                  <li><i class="bi bi-check-circle-fill"></i> Jamoa boshqaruvi</li>
                  <li><i class="bi bi-check-circle-fill"></i> Maxsus dizayn sozlamalari</li>
                  <li><i class="bi bi-check-circle-fill"></i> Loyihalarni kuzatish tizimi</li>
                  <li class="disabled"><i class="bi bi-x-circle-fill"></i> Shaxsiy server joylashuvi</li>
                </ul>
              </div>
              <div class="plan-cta">
                <a href="#" class="btn-plan">Tanlash</a>
              </div>
            </div>
          </div>
          <!-- End Professional Plan -->

          <!-- Enterprise Plan -->
          <div class="col-lg-4 col-md-6" data-aos="zoom-in" data-aos-delay="400">
            <div class="pricing-card">
              <div class="plan-header">
                <div class="plan-icon">
                  <i class="bi bi-building"></i>
                </div>
                <h3>Korporativ</h3>
                <p>Katta tashkilotlar va korporatsiyalar uchun</p>
              </div>
              <div class="plan-pricing">
                <div class="price">
                  <span class="currency">$</span>
                  <span class="amount">79</span>
                  <span class="period">/oyiga</span>
                </div>
              </div>
              <div class="plan-features">
                <ul>
                  <li><i class="bi bi-check-circle-fill"></i> Cheksiz foydalanuvchi</li>
                  <li><i class="bi bi-check-circle-fill"></i> Maxsus server integratsiyasi</li>
                  <li><i class="bi bi-check-circle-fill"></i> Xavfsizlik va backup tizimi</li>
                  <li><i class="bi bi-check-circle-fill"></i> To‘liq texnik qo‘llab-quvvatlash</li>
                  <li><i class="bi bi-check-circle-fill"></i> Shaxsiy hisob menejeri</li>
                </ul>
              </div>
              <div class="plan-cta">
                <a href="#" class="btn-plan">Tanlash</a>
              </div>
            </div>
          </div>
          <!-- End Enterprise Plan -->

        </div>

      </div>

    </section>
    <!-- /Pricing Section -->

    <!-- Faq Section -->
    <section class="faq-9 faq section" id="faq">
      <div class="container">
        <div class="row">

          <div class="col-lg-5" data-aos="fade-up">
            <h2 class="faq-title">Savolingiz bormi? Tez-tez so‘raladigan savollarni ko‘ring</h2>
            <p class="faq-description">Bizning xizmatlar, narxlar yoki jarayonlar haqida ko‘p beriladigan savollarni bu yerdan topishingiz mumkin.</p>
            <div class="faq-arrow d-none d-lg-block" data-aos="fade-up" data-aos-delay="200">
              <!-- SVG o‘zgarishsiz qoladi -->
            </div>
          </div>

          <div class="col-lg-7" data-aos="fade-up" data-aos-delay="300">
            <div class="faq-container">

              <div class="faq-item faq-active">
                <h3>Men buyurtmani qanday joylashtiraman?</h3>
                <div class="faq-content">
                  <p>Buyurtma berish uchun saytimizdagi “Aloqa” bo‘limi orqali bizga murojaat qiling yoki to‘g‘ridan-to‘g‘ri qo‘ng‘iroq qiling. Mutaxassislarimiz sizga tez yordam beradi.</p>
                </div>
                <i class="faq-toggle bi bi-chevron-right"></i>
              </div>

              <div class="faq-item">
                <h3>Xizmatlaringiz narxi qanday belgilanadi?</h3>
                <div class="faq-content">
                  <p>Narxlar loyiha hajmi va murakkabligiga qarab belgilanadi. Har bir mijoz uchun individual taklif tayyorlanadi.</p>
                </div>
                <i class="faq-toggle bi bi-chevron-right"></i>
              </div>

              <div class="faq-item">
                <h3>Loyihani bajarish qancha vaqt oladi?</h3>
                <div class="faq-content">
                  <p>Vaqt loyiha turiga bog‘liq, ammo odatda kichik loyihalar 3–5 ish kuni ichida tayyor bo‘ladi. Katta loyihalar uchun muddat kelishiladi.</p>
                </div>
                <i class="faq-toggle bi bi-chevron-right"></i>
              </div>

              <div class="faq-item">
                <h3>To‘lov qanday amalga oshiriladi?</h3>
                <div class="faq-content">
                  <p>To‘lovlar bank orqali yoki elektron to‘lov tizimlari orqali amalga oshiriladi. Oldindan to‘lov talab qilinadi.</p>
                </div>
                <i class="faq-toggle bi bi-chevron-right"></i>
              </div>

              <div class="faq-item">
                <h3>Agar natijadan norozi bo‘lsam, nima bo‘ladi?</h3>
                <div class="faq-content">
                  <p>Agar natija siz kutganingizdek bo‘lmasa, biz bepul tuzatishlar kiritamiz yoki muammoni hal qilish uchun qo‘shimcha yordam ko‘rsatamiz.</p>
                </div>
                <i class="faq-toggle bi bi-chevron-right"></i>
              </div>

              <div class="faq-item">
                <h3>Siz bilan qanday bog‘lanish mumkin?</h3>
                <div class="faq-content">
                  <p>Biz bilan telefon, elektron pochta yoki saytimizdagi aloqa formasidan foydalanib bog‘lanishingiz mumkin. 24/7 yordam ko‘rsatamiz.</p>
                </div>
                <i class="faq-toggle bi bi-chevron-right"></i>
              </div>

            </div>
          </div>

        </div>
      </div>
    </section>
    <!-- /Faq Section -->

    <!-- Contact Section -->
    <section id="contact" class="contact section">

      <!-- Section Title -->
      <div class="container section-title" data-aos="fade-up">
        <h2>Aloqa</h2>
        <div><span>Keling</span> <span class="description-title">bog‘lanamiz</span></div>
      </div>

      <div class="container" data-aos="fade-up" data-aos-delay="100">

        <!-- Contact Info Boxes -->
        <div class="row gy-4 mb-5">
          <div class="col-lg-4" data-aos="fade-up" data-aos-delay="100">
            <div class="contact-info-box">
              <div class="icon-box">
                <i class="bi bi-geo-alt"></i>
              </div>
              <div class="info-content">
                <h4>Manzilimiz</h4>
                <p>1842 Maple Avenue, Portland, Oregon 97204</p>
              </div>
            </div>
          </div>

          <div class="col-lg-4" data-aos="fade-up" data-aos-delay="200">
            <div class="contact-info-box">
              <div class="icon-box">
                <i class="bi bi-envelope"></i>
              </div>
              <div class="info-content">
                <h4>Elektron pochta</h4>
                <p>info@example.com</p>
                <p>contact@example.com</p>
              </div>
            </div>
          </div>

          <div class="col-lg-4" data-aos="fade-up" data-aos-delay="300">
            <div class="contact-info-box">
              <div class="icon-box">
                <i class="bi bi-headset"></i>
              </div>
              <div class="info-content">
                <h4>Ish vaqti</h4>
                <p>Yakshanba–Juma: 9:00 – 18:00</p>
                <p>Shanba: 9:00 – 16:00</p>
              </div>
            </div>
          </div>
        </div>

      </div>

      <!-- Google Map -->
      <div class="map-section" data-aos="fade-up" data-aos-delay="200">
        <iframe src="https://www.google.com/maps/embed?pb=!1m14!1m8!1m3!1d48389.78314118045!2d-74.006138!3d40.710059!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x89c25a22a3bda30d%3A0xb89d1fe6bc499443!2sDowntown%20Conference%20Center!5e0!3m2!1sen!2sus!4v1676961268712!5m2!1sen!2sus"
          width="100%" height="500" style="border:0;" allowfullscreen="" loading="lazy"
          referrerpolicy="no-referrer-when-downgrade"></iframe>
      </div>

      <!-- Contact Form Section -->
      <div class="container form-container-overlap">
        <div class="row justify-content-center" data-aos="fade-up" data-aos-delay="300">
          <div class="col-lg-10">
            <div class="contact-form-wrapper">
              <h2 class="text-center mb-4">Biz bilan bog‘laning</h2>

              <form action="forms/contact.php" method="post" class="php-email-form">
                <div class="row g-3">
                  <div class="col-md-6">
                    <div class="form-group">
                      <div class="input-with-icon">
                        <i class="bi bi-person"></i>
                        <input type="text" class="form-control" name="name" placeholder="Ismingiz" required="">
                      </div>
                    </div>
                  </div>

                  <div class="col-md-6">
                    <div class="form-group">
                      <div class="input-with-icon">
                        <i class="bi bi-envelope"></i>
                        <input type="email" class="form-control" name="email" placeholder="Elektron pochta" required="">
                      </div>
                    </div>
                  </div>

                  <div class="col-md-12">
                    <div class="form-group">
                      <div class="input-with-icon">
                        <i class="bi bi-text-left"></i>
                        <input type="text" class="form-control" name="subject" placeholder="Mavzu" required="">
                      </div>
                    </div>
                  </div>

                  <div class="col-12">
                    <div class="form-group">
                      <div class="input-with-icon">
                        <i class="bi bi-chat-dots message-icon"></i>
                        <textarea class="form-control" name="message" placeholder="Xabaringizni yozing..." style="height: 180px" required=""></textarea>
                      </div>
                    </div>
                  </div>

                  <div class="col-12">
                    <div class="loading">Yuklanmoqda...</div>
                    <div class="error-message"></div>
                    <div class="sent-message">Xabaringiz yuborildi. Rahmat!</div>
                  </div>

                  <div class="col-12 text-center">
                    <button type="submit" class="btn btn-primary btn-submit">YUBORISH</button>
                  </div>
                </div>
              </form>
            </div>
          </div>
        </div>

      </div>

    </section>
    <!-- /Contact Section -->