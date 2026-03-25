@include('partials/header1')
  <style>
    #typewriter {
      font-family: 'Courier New', Courier, monospace;
      font-size: 50px;
      white-space: nowrap;
      border-right: 2px solid;
      width: fit-content;
      overflow: hidden;
      color: white;
      font-weight: 900;
      position: absolute;
      z-index: 10;
      top: 40vh;
      left: 15vw;
    }
  </style>


<div class="container-fluid p-0">
  <div class="row g-0">
    <div class="col-12">

      <!-- Optional: Typewriter div on top of carousel -->
      <div id="typewriter" style="position: absolute; z-index: 10; top: 40%; left: 50%; transform: translate(-50%, -50%); color: white; text-align: center;"></div>

      <!-- Carousel -->
      <div id="hero-carousel" class="carousel slide carousel-fade" data-bs-ride="carousel" data-bs-interval="2000" style="height: 100vh; overflow: hidden;">
        
        <!-- Slide 1 -->
        <div class="carousel-item active">
          <img src="assets/img/tech_banner.jpg" class="d-block w-100 vh-100 object-fit-cover" alt="Tech Banner">
        </div>

        <!-- Slide 2 -->
        <div class="carousel-item">
          <img src="assets/img/employment_banner.jpg" class="d-block w-100 vh-100 object-fit-cover" alt="Employment Banner">
        </div>

        <!-- Slide 3 -->
        <div class="carousel-item">
          <img src="assets/img/food_banner.jpg" class="d-block w-100 vh-100 object-fit-cover" alt="Food Banner">
        </div>

        <!-- Controls -->
        <button class="carousel-control-prev" type="button" data-bs-target="#hero-carousel" data-bs-slide="prev">
          <span class="carousel-control-prev-icon" aria-hidden="true"></span>
        </button>
        <button class="carousel-control-next" type="button" data-bs-target="#hero-carousel" data-bs-slide="next">
          <span class="carousel-control-next-icon" aria-hidden="true"></span>
        </button>

      </div>
    </div>
  </div>
</div>


    <!-- About Section -->
 <section id="about" class="about section">

      <!-- Section Title -->
      <div class="container section-title" data-aos="fade-up">
        <h2>About</h2>
        <p>Who we are</p>
      </div><!-- End Section Title -->

      <div class="container">

        <div class="row gy-4">

          <div class="col-lg-4 content" data-aos="fade-up" data-aos-delay="100">
            <p style="font-family: raleway">
             Our mission is to equip and empower a new generation of African youth to become solution-driven leaders through education, innovation, and practical exposure.
            </p>We aim to confront ten of the most urgent social challenges:
            <ul>
              <li><i class="bi bi-check2-circle" style="color: #50C878"></i> <span style="font-family: raleway">including unemployment</span></li>
              <li><i class="bi bi-check2-circle" style="color: #50C878"></i> <span style="font-family: raleway">climate change, inequality, digital exclusion.</span></li>
              <li><i class="bi bi-check2-circle" style="color: #50C878"></i> <span style="font-family: raleway">and governance by nurturing capable minds and hands to build sustainable</span></li>
            </ul>
          </div>

          <div class="col-lg-4" data-aos="fade-up" data-aos-delay="200">
                <img src="assets/img/insecurity.jpg" alt="" class="img-fluid">
          </div>

          <div class="col-lg-4" data-aos="fade-up" data-aos-delay="200">
                <img src="assets/img/corruption.jpg" alt="" class="img-fluid">
          </div>

        </div>

      </div>

    </section><!-- /About Section -->

    <div class="container">
      <div class="row">
        <div class="col-md-6">
          <div class="card" style="box-shadow: 5px 5px 5px rgba(0,0,0,0.3)">
            <div class="card-header bg-white" style="font-size: 18px">
              <p>Our Vision</p>
            </div>
            <div class="card-body">
                <P style="font-size: 16px; font-family: raleway">
                    We aim to confront ten of the most urgent social challenges anticipated in the coming decades including unemployment, digital exclusion, and governance by nurturing capable minds and hands to build sustainable, scalable solutions.
                </P>
            </div>
          </div>
        </div>

        <div class="col-md-6">
          <div class="card" style="box-shadow: 5px 5px 5px rgba(0,0,0,0.3)">
            <div class="card-header bg-white" style="font-size: 20px">
              <p>Our Mission</p>
            </div>
            <div class="card-body">
              <P style="font-size: 16px; font-family: raleway">
                  Our mission is to equip and empower a new generation of African youth to become solution-driven leaders through education, innovation, and practical exposure. 
              </P>
            </div>
          </div>
        </div>

      </div>
    </div>
    <!-- Features Section -->

        <!-- Testimonials Section -->
    <section id="testimonials" class="testimonials section">

      <!-- Section Title -->
      <div class="container section-title" data-aos="fade-up">
        <p style="font-family: raleway">Core Beliefs and Values</p>
      </div><!-- End Section Title -->

      <div class="container" data-aos="fade-up" data-aos-delay="100">

        <div class="swiper init-swiper">
          <script type="application/json" class="swiper-config">
            {
              "loop": true,
              "speed": 600,
              "autoplay": {
                "delay": 5000
              },
              "slidesPerView": "auto",
              "pagination": {
                "el": ".swiper-pagination",
                "type": "bullets",
                "clickable": true
              },
              "breakpoints": {
                "320": {
                  "slidesPerView": 1,
                  "spaceBetween": 40
                },
                "1200": {
                  "slidesPerView": 3,
                  "spaceBetween": 10
                }
              }
            }
          </script>
          <div class="swiper-wrapper">

            <div class="swiper-slide">
              <div class="testimonial-item">
                <!-- <img src="assets/img/testimonials/testimonials-1.jpg" class="testimonial-img" alt=""> -->
                <p>
                  <span style="font-family: raleway">We believe in the power of education as a tool for liberation and innovation as a driver of transformation. </span>
                </p>
              </div>
            </div><!-- End testimonial item -->

            <div class="swiper-slide">
              <div class="testimonial-item">
                <p>
                  <span style="font-family: raleway">At our core, we hold firm to the values of inclusion, integrity, sustainability, and collaboration.</span>
                </p>
              </div>
            </div><!-- End testimonial item -->

            <div class="swiper-slide">
              <div class="testimonial-item">
                <p>
                  <span style="font-family: raleway">We also believe that social change must be locally led but globally connected. By equipping youth with the tools to think critically and act creatively</span>
                </p>
              </div>
            </div><!-- End testimonial item -->

            <div class="swiper-slide">
              <div class="testimonial-item">
                <p>
                  <span>we enable them to design culturally relevant solutions that resonate in their communities while remaining globally competitive and adaptable..</span>
                </p>
              </div>
            </div><!-- End testimonial item -->

            <div class="swiper-slide">
              <div class="testimonial-item">
                <p>
                  <span style="font-family: raleway">These guide our decision-making, partnerships, and daily operations.</span>
                </p>
              </div>
            </div><!-- End testimonial item -->

          </div>
          <div class="swiper-pagination"></div>
        </div>


    <section id="features" class="features section">

      <div class="container">

        <ul class="nav nav-tabs row  d-flex" data-aos="fade-up" data-aos-delay="100">
          <li class="nav-item col-3">
            <a class="nav-link active show" data-bs-toggle="tab" data-bs-target="#features-tab-1" style="background-color: rgba(31.4, 78.4, 47.1, 1.0); border: none">
              <!-- <i class="bi bi-binoculars"></i> -->
              <h4 class="d-none d-lg-block" style="color: white; font-family: raleway">Mission Clarity</h4>
            </a>
          </li>
          <li class="nav-item col-3">
            <a class="nav-link" data-bs-toggle="tab" data-bs-target="#features-tab-2" style="background-color: rgba(31.4, 78.4, 47.1, 1.0); border: none">
              <!-- <i class="bi bi-box-seam"></i> -->
              <h4 class="d-none d-lg-block" style="color: white; font-family: raleway">Target Beneficiaries</h4>
            </a>
          </li>
          <li class="nav-item col-3">
            <a class="nav-link" data-bs-toggle="tab" data-bs-target="#features-tab-3" style="background-color: rgba(31.4, 78.4, 47.1, 1.0); border: none">
              <!-- <i class="bi bi-brightness-high"></i> -->
              <h4 class="d-none d-lg-block" style="color: white; font-family: raleway">Core Beliefs and Values</h4>
            </a>
          </li>
          <li class="nav-item col-3">
            <a class="nav-link" data-bs-toggle="tab" data-bs-target="#features-tab-4" style="background-color: rgba(31.4, 78.4, 47.1, 1.0); border: none">
              <!-- <i class="bi bi-command"></i> -->
              <h4 class="d-none d-lg-block" style="color: white; font-family: raleway">Program Ideas</h4>
            </a>
          </li>
        </ul><!-- End Tab Nav -->

        <div class="tab-content" data-aos="fade-up" data-aos-delay="200">

          <div class="tab-pane fade active show" id="features-tab-1">
            <div class="row">
              <div class="col-lg-6 order-2 order-lg-1 mt-3 mt-lg-0">
                <h3 style="font-family: raleway">Mission Clarity</h3>
                <p class="fst-italic" style="font-family: raleway">
                  Our mission is to equip and empower a new generation of African youth to become solution-driven leaders through education, 
                  innovation, and practical exposure
                </p>
                <ul>
                  <li><i class="bi bi-check2-all" style="color: #50C878"></i>
                    <spab style="font-family: raleway">This mission is anchored in the belief that Africa’s most valuable resource is its youth.</spab>
                  </li>
                  <li><i class="bi bi-check2-all" style="color: #50C878"></i> <span style="font-family: raleway">By providing structured learning experiences, </span>.</li>
                  <li><i class="bi bi-check2-all" style="color: #50C878"></i> <span style="font-family: raleway">mentorship, and access to global opportunities, .</span></li>
                </ul>
                <p style="font-family: raleway">
                 We’re laying the foundation for a socially conscious, innovation-led generation that will drive systemic 
                 change from the grassroots to the policy level.
                </p>
              </div>
              <div class="col-lg-6 order-1 order-lg-2 text-center">
                <img src="assets/img/climate.jpg" alt="" class="img-fluid">
              </div>
            </div>
          </div><!-- End Tab Content Item -->

          <div class="tab-pane fade" id="features-tab-2">
            <div class="row">
              <div class="col-lg-6 order-2 order-lg-1 mt-3 mt-lg-0">
                <h3 style="font-family: raleway">Target Beneficiaries</h3>
                <p style="font-family: raleway">
                 Our primary beneficiaries are young Africans aged 16–28 who are passionate about social impact and innovation
                  but often face limited access to quality education, mentoring, and employment opportunities. 
                  These include recent graduates, final-year university students, and early-career professionals,
                   especially from underserved or marginalized communities across the continent.
                </p>
                <p class="fst-italic" style="font-family: raleway">
                 We intentionally target this demographic due to their strategic positioning at the intersection 
                 of education and employment. 
                </p>
                
              </div>
              <div class="col-lg-6 order-1 order-lg-2 text-center">
                <img src="assets/img/working-2.jpg" alt="" class="img-fluid">
              </div>
            </div>
          </div><!-- End Tab Content Item -->

          <div class="tab-pane fade" id="features-tab-3">
            <div class="row">
              <div class="col-lg-6 order-2 order-lg-1 mt-3 mt-lg-0">
                <h3 style="font-family: raleway">Core Beliefs and Values</h3>
                <p style="font-family: raleway">
                 We believe in the power of education as a tool for liberation and innovation as a driver of transformation. 
                 At our core, we hold firm to the values of inclusion, integrity, sustainability,
                  and collaboration. These guide our decision-making, partnerships, and daily operations.
                </p>
                <p class="fst-italic" style="font-family: raleway">
                 We also believe that social change must be locally led but globally connected. By equipping youth with the tools to think 
                 critically and act creatively, we enable them to design culturally 
                </p>
              </div>
              <div class="col-lg-6 order-1 order-lg-2 text-center">
                <img src="assets/img/working-3.jpg" alt="" class="img-fluid">
              </div>
            </div>
          </div><!-- End Tab Content Item -->

          <div class="tab-pane fade" id="features-tab-4">
            <div class="row">
              <div class="col-lg-6 order-2 order-lg-1 mt-3 mt-lg-0">
                <h3 style="font-family: raleway">Program Ideas</h3>
                <p style="font-family: raleway">
                 Our programs are built around three pillars: Education for Impact, Innovation Labs, and Leadership Development.
                  Education for Impact delivers intensive online and in-person boot camps on social entrepreneurship, digital 
                  literacy, and systems thinking. Innovation Labs support youth-led teams with mentorship, seed funding, and a
                   safe space to prototype and test ideas.
                </p>
                <p class="fst-italic" style="font-family: raleway">
                 Leadership Development includes policy engagement training, job placement pipelines into social impact roles, and networking 
                 forums with thought leaders and practitioners. 
                </p>
              </div>
              <div class="col-lg-6 order-1 order-lg-2 text-center">
                <img src="assets/img/working-4.jpg" alt="" class="img-fluid">
              </div>
            </div>
          </div><!-- End Tab Content Item -->

        </div>

      </div>

    </section><!-- /Features Section -->

    <!-- Call To Action Section -->
    <section id="call-to-action" class="call-to-action section dark-background" style="background-color: rgba(31.4, 78.4, 47.1, 0.7)">

      <div class="container">

        <div class="row" data-aos="zoom-in" data-aos-delay="100">
          <div class="col-xl-9 text-center text-xl-start">
            <h3 style="font-family: raleway">We engage a broad network of stakeholders</h3>
            <p style="font-family: raleway">Actively building partnerships with universities, government agencies, and leading tech firms to enhance program reach and effectiveness. </p>
          </div>
          <div class="col-xl-3 cta-btn-container text-center">
            <a class="cta-btn align-middle bg-success" href="#" style="font-family: raleway">Partner With Us</a>
          </div>
        </div>

      </div>

    </section><!-- /Call To Action Section -->

    <!-- Services Section -->
    <section id="services" class="services section">

      <!-- Section Title -->
      <div class="container section-title" data-aos="fade-up">

        <p>What we do offer</p>
      </div><!-- End Section Title -->

      <style>
        #a{
          color: #50C878;
        }
      </style>
      <div class="container">

        <div class="row gy-4">


         <div class="col-6 col-lg-3 col-md-3" data-aos="fade-up" data-aos-delay="200">
            <div class="card">
              <div class="card-header bg-white text-success"  style="font-size: 14px; font-family: raleway; font-weight: 700; text-align: center">
                Conflict Resolution
              </div>
              <div class="card-body">
                <img src="/focus/conflict.jpg" style="width: 100%; height: auto" />
              </div>
              <div class="card-footer bg-white">
                <p  style="font-size: 14px; font-family: raleway">Strengthen regional cooperation, invest in community-led peacebuilding, and address root causes such as inequality and marginalization.
                  <i><a href="/conflict" class="btn btn-link text-success" style="font-family: raleway; font-weight: 500; font-size: 12px; text-decoration: none">
                    Read More
                  </a></i>
                </p>
              </div>
            </div>
          </div>



          <div class="col-6 col-lg-3 col-md-3" data-aos="fade-up" data-aos-delay="200">
            <div class="card">
              <div class="card-header bg-white text-success"  style="font-size: 14px; font-family: raleway; font-weight: 700; text-align: center">
                Food Security
              </div>
              <div class="card-body">
                <img src="/focus/food.jpg" style="width: 100%; height: auto" />
              </div>
               <div class="card-footer bg-white">
                <p  style="font-size: 14px; font-family: raleway">Support smallholder farmers with technology, finance, and market access to boost food production and reduce hunger.
                   <i><a href="/food" class="btn btn-link text-success" style="font-family: raleway; font-weight: 500; font-size: 12px; text-decoration: none">
                    Read More
                  </a></i>
                </p>
              </div>
            </div>
          </div>



          <div class="col-6 col-lg-3 col-md-3" data-aos="fade-up" data-aos-delay="200">
            <div class="card">
              <div class="card-header bg-white text-success"  style="font-size: 14px; font-family: raleway ; font-weight: 700; text-align: center">
                Promoting Good Governance
              </div>
              <div class="card-body">
                <img src="/focus/governance.jpg" style="width: 100%; height: auto" />
              </div>
              <div class="card-footer bg-white">
                <p  style="font-size: 14px; font-family: raleway">Implement strong accountability systems, support civic engagement, and ensure transparent leadership at all levels.
                   <i><a href="/gov" class="btn btn-link text-success" style="font-family: raleway; font-weight: 500; font-size: 12px; text-decoration: none">
                    Read More
                  </a></i>
                </p>
              </div>
            </div>
          </div>



          <div class="col-6 col-lg-3 col-md-3" data-aos="fade-up" data-aos-delay="200">
            <div class="card">
              <div class="card-header bg-white text-success"  style="font-size: 14px; font-family: raleway; font-weight: 700; text-align: center">
                Public Health
              </div>
              <div class="card-body">
                <img src="/focus/health.jpg" style="width: 100%; height: auto" />
              </div>
              <div class="card-footer bg-white">
                <p  style="font-size: 14px; font-family: raleway">Strengthen healthcare infrastructure, train health workers, and increase access to affordable care and essential services.
                   <i><a href="/health" class="btn btn-link text-success" style="font-family: raleway; font-weight: 500; font-size: 12px; text-decoration: none">
                    Read More
                  </a></i>
                </p>
              </div>
            </div>
          </div>




          <div class="col-6 col-lg-3 col-md-3" data-aos="fade-up" data-aos-delay="200">
            <div class="card">
              <div class="card-header bg-white text-success"  style="font-size: 14px; font-family: raleway; font-weight: 700; text-align: center">
                Sustainable Climate & Energy
              </div>
              <div class="card-body">
                <img src="/focus/sustainable.jpg" style="width: 100%; height: auto" />
              </div>
              <div class="card-footer bg-white">
                <p  style="font-size: 14px; font-family: raleway">Invest in renewable energy, reforestation, and climate-smart agriculture to build resilience and drive sustainable development.
                   <i><a href="/climate" class="btn btn-link text-success" style="font-family: raleway; font-weight: 500; font-size: 12px; text-decoration: none">
                    Read More
                  </a></i>
                </p>
              </div>
            </div>
          </div>




          <div class="col-6 col-lg-3 col-md-3" data-aos="fade-up" data-aos-delay="200">
            <div class="card">
              <div class="card-header bg-white text-success"  style="font-size: 14px; font-family: raleway; font-weight: 700; text-align: center">
                Congestion & Urbanization
              </div>
              <div class="card-body">
                <img src="/focus/congestion.jpg" style="width: 100%; height: auto" />
              </div>
              <div class="card-footer bg-white">
                <p  style="font-size: 14px; font-family: raleway">Develop smart urban planning strategies with efficient transport systems, affordable housing, and green spaces.
                   <i><a href="/congestion" class="btn btn-link text-success" style="font-family: raleway; font-weight: 500; font-size: 12px; text-decoration: none">
                    Read More
                  </a></i>
                </p>
              </div>

            </div>
          </div>



         <div class="col-6 col-lg-3 col-md-3" data-aos="fade-up" data-aos-delay="200">
            <div class="card">
              <div class="card-header bg-white text-success" style="font-size: 14px; font-family: raleway; font-weight: 700; text-align: center">
                Youth Unemployment
              </div>
              <div class="card-body">
                <img src="/focus/unemployment.jpg" style="width: 100%; height: auto" />
              </div>
             <div class="card-footer bg-white">
                <p  style="font-size: 14px; font-family: raleway">Promote skills development, entrepreneurship, and inclusive economic policies to create sustainable job opportunities for Africa’s growing youth population.
                   <i><a href="/youth" class="btn btn-link text-success" style="font-family: raleway; font-weight: 500; font-size: 12px; text-decoration: none">
                    Read More
                  </a></i>
                </p>
              </div>

            </div>
          </div>


          <div class="col-6 col-lg-3 col-md-3" data-aos="fade-up" data-aos-delay="200">
            <div class="card">
              <div class="card-header bg-white text-success"  style="font-size: 14px; font-family: raleway; font-weight: 700; text-align: center">
                Technology Access
              </div>
              <div class="card-body">
                <img src="/focus/technology.jpg" style="width: 100%; height: auto" />
              </div>
              <div class="card-footer bg-white">
                <p  style="font-size: 14px; font-family: raleway">Expand digital infrastructure, promote digital literacy, and ensure affordable internet access for all communities.
                   <i><a href="/tech" class="btn btn-link text-success" style="font-family: raleway; font-weight: 500; font-size: 12px; text-decoration: none">
                    Read More
                  </a></i>
                </p>
              </div>
            </div>
          </div>


        </div>

      </div>

    </section><!-- /Services Section -->

   <div class="container my-5">
  <h2 class="text-center mb-4">Frequently Asked Questions</h2>
  <div class="accordion" id="faqAccordion">

    <!-- 1 -->
    <div class="accordion-item">
      <h2 class="accordion-header" id="headingOne">
        <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#collapseOne">
          What is the Meza Initiative?
        </button>
      </h2>
      <div id="collapseOne" class="accordion-collapse collapse show" data-bs-parent="#faqAccordion">
        <div class="accordion-body text-small">
          Meza Initiative is a youth-led social enterprise empowering over 1,000 African youth through education, innovation, and leadership. We tackle ten of the continent’s most pressing challenges by equipping young people to become active changemakers in their communities.
        </div>
      </div>
    </div>

    <!-- 2 -->
    <div class="accordion-item">
      <h2 class="accordion-header" id="headingTwo">
        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseTwo">
          What is your mission?
        </button>
      </h2>
      <div id="collapseTwo" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
        <div class="accordion-body text-small">
          Our mission is to equip Africa’s next generation with the mindset, skills, and tools to build sustainable, scalable solutions to future challenges like unemployment, climate change, digital exclusion, and inequality.
        </div>
      </div>
    </div>

    <!-- 3 -->
    <div class="accordion-item">
      <h2 class="accordion-header" id="headingThree">
        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseThree">
          Who do you work with?
        </button>
      </h2>
      <div id="collapseThree" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
        <div class="accordion-body text-small">
          We work with young Africans aged 18–30, especially university students, recent graduates, and early-career professionals from underserved communities—who are passionate about social impact and innovation.
        </div>
      </div>
    </div>

    <!-- 4 -->
    <div class="accordion-item">
      <h2 class="accordion-header" id="headingFour">
        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseFour">
          What kind of programs do you offer?
        </button>
      </h2>
      <div id="collapseFour" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
        <div class="accordion-body text-small">
          Our core programs include:
          <ul>
            <li>Education for Impact (bootcamps in social innovation)</li>
            <li>Innovation Labs (mentorship and seed funding)</li>
            <li>Leadership Development (policy training, career support, and networking)</li>
          </ul>
        </div>
      </div>
    </div>

    <!-- 5 -->
    <div class="accordion-item">
      <h2 class="accordion-header" id="headingFive">
        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseFive">
          What makes Meza different?
        </button>
      </h2>
      <div id="collapseFive" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
        <div class="accordion-body text-small">
          We focus on future-oriented challenges, integrate foresight thinking with local innovation, and combine grassroots action with systems-level advocacy. We don’t just train youth—we deploy them to solve real problems.
        </div>
      </div>
    </div>

    <!-- 6 -->
    <div class="accordion-item">
      <h2 class="accordion-header" id="headingSix">
        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseSix">
          How can I join or apply for your programs?
        </button>
      </h2>
      <div id="collapseSix" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
        <div class="accordion-body text-small">
          Opportunities are posted on our website and social media. You can apply during open calls for fellows, volunteers, or program participants, or subscribe to our newsletter to stay updated.
        </div>
      </div>
    </div>

    <!-- 7 -->
    <div class="accordion-item">
      <h2 class="accordion-header" id="headingSeven">
        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseSeven">
          Who are your partners and supporters?
        </button>
      </h2>
      <div id="collapseSeven" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
        <div class="accordion-body text-small">
          We work with universities, tech companies, NGOs, and government agencies to design impactful programs, expand reach, and drive policy change. Our supporters provide funding, expertise, and strategic backing.
        </div>
      </div>
    </div>

    <!-- 8 -->
    <div class="accordion-item">
      <h2 class="accordion-header" id="headingEight">
        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseEight">
          How do you measure success?
        </button>
      </h2>
      <div id="collapseEight" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
        <div class="accordion-body text-small">
          We track metrics like the number of youth trained, employment outcomes, community impact, and the number of solutions scaled. Annual reports and stakeholder roundtables ensure accountability and transparency.
        </div>
      </div>
    </div>

    <!-- 9 -->
    <div class="accordion-item">
      <h2 class="accordion-header" id="headingNine">
        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseNine">
          How can I support or partner with Meza Initiative?
        </button>
      </h2>
      <div id="collapseNine" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
        <div class="accordion-body text-small">
          We welcome collaboration in funding, mentorship, tech innovation, research, and advocacy. To partner with us, please send us an email to start the conversation.
        </div>
      </div>
    </div>

  </div>
</div>
      </div>

       <script>
  const texts = [
    "Meza Initiative",
    "Empowering African youth",
    "We engage a broad network of stakeholder",
    "Equiping Africa’s next generation"
  ];

  let textIndex = 0;
  let charIndex = 0;
  let isDeleting = false;
  const speed = 100; // typing speed
  const deleteSpeed = 50;
  const delayBetweenTexts = 1500; // milliseconds pause at end of full word

  const element = document.getElementById("typewriter");

  function type() {
    const currentText = texts[textIndex];
    if (isDeleting) {
      charIndex--;
      element.textContent = currentText.substring(0, charIndex);
    } else {
      charIndex++;
      element.textContent = currentText.substring(0, charIndex);
    }

    let currentSpeed = isDeleting ? deleteSpeed : speed;

    if (!isDeleting && charIndex === currentText.length) {
      isDeleting = true;
      currentSpeed = delayBetweenTexts;
    } else if (isDeleting && charIndex === 0) {
      isDeleting = false;
      textIndex = (textIndex + 1) % texts.length;
      currentSpeed = speed;
    }

    setTimeout(type, currentSpeed);
  }

  type();
</script>
 @include('partials/footer')
