<?php
/**
 * Template Name: Student Engagement
 *
 * This is the template that displays all pages by default.
 * Please note that this is the WordPress construct of pages
 * and that other 'pages' on your WordPress site may use a
 * different template.
 *
 * @link https://codex.wordpress.org/Template_Hierarchy
 *
 * @package kbh
 */

get_header(); ?>

<section class="title-with-description">
  <div class="container">
    <h4 class="mb-4 pb-2 text-dark font-normal">Explore a range of energy-related opportunities available through our
      Center and beyond. This page highlights student organizations, programs, and academic centers that can help you
      connect with professionals, explore career paths, and expand your understanding of the energy sector.</h4>
  </div>
</section>

<section class="student-engagement">
  <div class="container">
    <div class="student-engagement__tabs">
      <ul class="nav nav-pills justify-content-center mb-3" id="engagementTabs" role="tablist">
        <li class="nav-item" role="presentation">
          <button class="nav-link active" id="engagementTab__1" data-bs-toggle="pill"
            data-bs-target="#engagementTabContent__1" type="button" role="tab" aria-controls="engagementTabContent__1"
            aria-selected="true">Events & Programs</button>
        </li>
        <li class="nav-item" role="presentation">
          <button class="nav-link" id="engagementTab__2" data-bs-toggle="pill" data-bs-target="#engagementTabContent__2"
            type="button" role="tab" aria-controls="engagementTabContent__2" aria-selected="false">Campus & Community
            Resources</button>
        </li>
        <li class="nav-item" role="presentation">
          <button class="nav-link" id="engagementTab__3" data-bs-toggle="pill" data-bs-target="#engagementTabContent__3"
            type="button" role="tab" aria-controls="engagementTabContent__3"
            aria-selected="false">ORGANIZATIONS</button>
        </li>
      </ul>
      <div class="tab-content" id="engagementTabsContent">
        <div class="tab-pane fade show active" id="engagementTabContent__1" role="tabpanel"
          aria-labelledby="engagementTab__1" tabindex="0">
          <div class="row gy-4">
            <div class="col-lg-3">
              <aside class="side-bar">
                <div class="side-bar__inner">
                  <ul class="list-reset">
                    <li>
                      <a href="#energyIndustryNights" class="current-item" scroll>Energy Industry Nights</a>
                    </li>
                    <li>
                      <a href="#energyFinanceCaseCompetition" class="" scroll>Energy-Finance Case Competition</a>
                    </li>
                    <li>
                      <a href="#studentTreks" class="" scroll>Student Treks</a>
                    </li>
                    <li>
                      <a href="#utEnergyWeek" class="" scroll>UT Energy Week</a>
                    </li>
                  </ul>
                </div>
              </aside>
            </div>
            <div class="col-lg-9">
              <div class="student-engagement-content">
                <div class="student-engagement__block" id="energyIndustryNights">
                  <div class="student-engagement__block__inner">
                    <div class="content-block">
                      <h6 class="text-charcoal-blue font-bold mb-3 pb-1">Energy Industry Nights</h6>
                      <p>Industry Nights provide UT students the opportunity to engage with leaders from various
                        sectors, including law, business, engineering, and geosciences. Through panel discussions,
                        students will hear about each professional's background, career journey, and advice for success.
                        Each event is followed by a networking reception, offering students a career fair-style
                        environment to expand their network.</p>
                      <div class="btn-wrapper mt-auto">
                        <a href="#" class="btn btn-outline-secondary text-dark">VIEW EVENTS</a>
                      </div>
                    </div>
                    <div class="image-wrapper">
                      <img class="image-fill"
                        src="<?php echo get_template_directory_uri(); ?>/assets/img/student-engagment-right-image--1.png"
                        alt="">
                    </div>
                  </div>
                </div>
                <div class="student-engagement__block" id="energyFinanceCaseCompetition">
                  <div class="student-engagement__block__inner">
                    <div class="content-block">
                      <h6 class="text-charcoal-blue font-bold mb-3 pb-1">Energy-Finance Case Competition</h6>
                      <p>Participate in our Energy-Finance Case Competition and compete for cash prizes! This
                        competition challenges students to conduct comprehensive financial, market, and valuation
                        analyses to develop and present a well-supported investment recommendation.</p>
                      <div class="text-wrapper mt-auto">
                        <p>Registration opens during the fall</p>
                      </div>
                    </div>
                    <div class="image-wrapper">
                      <img class="image-fill"
                        src="<?php echo get_template_directory_uri(); ?>/assets/img/student-engagment-right-image--1.png"
                        alt="">
                    </div>
                  </div>
                </div>
                <div class="student-engagement__block" id="studentTreks">
                  <div class="student-engagement__block__inner">
                    <div class="content-block">
                      <h6 class="text-charcoal-blue font-bold mb-3 pb-1">Student Treks</h6>
                      <p>Treks consist of visits to top energy companies where students connect with professionals, gain
                        industry insights, and learn about various career paths. Previous treks have included visits to
                        Dallas, Houston, and Midland, offering an excellent opportunity for students seeking exposure to
                        the energy industry. All expenses for these trips are fully funded by our Center.</p>
                      <div class="btn-wrapper mt-4">
                        <a href="#" class="btn btn-outline-secondary text-dark">VIEW EVENTS</a>
                      </div>
                    </div>
                    <div class="image-wrapper">
                      <img class="image-fill"
                        src="<?php echo get_template_directory_uri(); ?>/assets/img/student-engagment-right-image--1.png"
                        alt="">
                    </div>
                  </div>
                </div>
                <div class="student-engagement__block" id="utEnergyWeek">
                  <div class="student-engagement__block__inner">
                    <div class="content-block">
                      <h6 class="text-charcoal-blue font-bold mb-3 pb-1">UT Energy Week</h6>
                      <p>Energy Week, hosted in partnership with the UT Energy Institute, is an exciting five-day event
                        packed with talks and networking opportunities with top energy leaders. Engage in discussions,
                        collaborate with professionals, and discover new innovations shaping the future of energy. Don’t
                        miss out on this chance to learn and expand your network!</p>
                      <div class="btn-wrapper mt-4">
                        <a href="#" class="btn btn-outline-secondary text-dark">READ MORE</a>
                      </div>
                    </div>
                    <div class="image-wrapper">
                      <img class="image-fill"
                        src="<?php echo get_template_directory_uri(); ?>/assets/img/student-engagment-right-image--1.png"
                        alt="">
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
        <div class="tab-pane fade" id="engagementTabContent__2" role="tabpanel" aria-labelledby="engagementTab__2"
          tabindex="0">
            <div class="row gy-4">
            <div class="col-lg-3">
              <aside class="side-bar">
                <div class="side-bar__inner">
                  <ul class="list-reset">
                    <li>
                      <a href="#studentsGroups" class="current-item" scroll>Student Groups</a>
                    </li>
                    <li>
                      <a href="#fellowshipsPrograms" class="" scroll>Fellowships and Programs</a>
                    </li>
                    <li>
                      <a href="#academicCenters" class="" scroll>Academic Centers</a>
                    </li>
                  </ul>
                </div>
              </aside>
            </div>
            <div class="col-lg-9">
              <div class="student-engagement-content">
                <div class="student-engagement__block" id="studentsGroups">
                  <div class="student-engagement__block__inner">
                    <div class="content-block">
                      <h6 class="text-charcoal-blue font-bold mb-3 pb-1">Energy Industry Nights</h6>
                      <p>Industry Nights provide UT students the opportunity to engage with leaders from various
                        sectors, including law, business, engineering, and geosciences. Through panel discussions,
                        students will hear about each professional's background, career journey, and advice for success.
                        Each event is followed by a networking reception, offering students a career fair-style
                        environment to expand their network.</p>
                      <div class="btn-wrapper mt-auto">
                        <a href="#" class="btn btn-outline-secondary text-dark">VIEW EVENTS</a>
                      </div>
                    </div>
                    <div class="image-wrapper">
                      <img class="image-fill"
                        src="<?php echo get_template_directory_uri(); ?>/assets/img/student-engagment-right-image--1.png"
                        alt="">
                    </div>
                  </div>
                </div>
                <div class="student-engagement__block" id="fellowshipsPrograms">
                  <div class="student-engagement__block__inner">
                    <div class="content-block">
                      <h6 class="text-charcoal-blue font-bold mb-3 pb-1">Energy-Finance Case Competition</h6>
                      <p>Participate in our Energy-Finance Case Competition and compete for cash prizes! This
                        competition challenges students to conduct comprehensive financial, market, and valuation
                        analyses to develop and present a well-supported investment recommendation.</p>
                      <div class="text-wrapper mt-auto">
                        <p>Registration opens during the fall</p>
                      </div>
                    </div>
                    <div class="image-wrapper">
                      <img class="image-fill"
                        src="<?php echo get_template_directory_uri(); ?>/assets/img/student-engagment-right-image--1.png"
                        alt="">
                    </div>
                  </div>
                </div>
                <div class="student-engagement__block" id="academicCenters">
                  <div class="student-engagement__block__inner">
                    <div class="content-block">
                      <h6 class="text-charcoal-blue font-bold mb-3 pb-1">Student Treks</h6>
                      <p>Treks consist of visits to top energy companies where students connect with professionals, gain
                        industry insights, and learn about various career paths. Previous treks have included visits to
                        Dallas, Houston, and Midland, offering an excellent opportunity for students seeking exposure to
                        the energy industry. All expenses for these trips are fully funded by our Center.</p>
                      <div class="btn-wrapper mt-4">
                        <a href="#" class="btn btn-outline-secondary text-dark">VIEW EVENTS</a>
                      </div>
                    </div>
                    <div class="image-wrapper">
                      <img class="image-fill"
                        src="<?php echo get_template_directory_uri(); ?>/assets/img/student-engagment-right-image--1.png"
                        alt="">
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
        <div class="tab-pane fade" id="engagementTabContent__3" role="tabpanel" aria-labelledby="engagementTab__3"
          tabindex="0">
            <div class="row gy-4">
              <div class="col-lg-4">
                <div class="organizations-block">
                  <div class="organizations-block__inner">
                    <div class="content-block">
                    <h6 class="text-charcoal-blue font-bold mb-3 pb-1">Energy Industry Nights</h6>
                    <p>Industry Nights provide UT students the opportunity to engage with leaders from various
                      sectors, including law, business, engineering, and geosciences. Through panel discussions,
                      students will hear about each professional's background, career journey, and advice for success.
                      Each event is followed by a networking reception, offering students a career fair-style
                      environment to expand their network.</p>
                      <div class="btn-wrapper mt-auto">
                        <a href="#" class="btn btn-outline-secondary text-dark">LEARN MORE</a>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
              <div class="col-lg-4">
                <div class="organizations-block">
                  <div class="organizations-block__inner">
                    <div class="content-block">
                    <h6 class="text-charcoal-blue font-bold mb-3 pb-1">Texas Energy Capital</h6>
                    <p>Established in 2022, TEC strives to build interest in energy and teach the fundamentals of investing and capital markets to young student investors at UT Austin.</p>
                      <div class="btn-wrapper mt-auto">
                        <a href="#" class="btn btn-outline-secondary text-dark">VIEW EVENTS</a>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
              <div class="col-lg-4">
                <div class="organizations-block">
                  <div class="organizations-block__inner">
                    <div class="content-block">
                    <h6 class="text-charcoal-blue font-bold mb-3 pb-1">Texas Journal of Oil, Gas, and Energy Law</h6>
                    <p>TJOGEL is a bi-annual publication promoting legal scholarship in the energy field and is one of the largest student-led journals at the UT School of Law. The Journal has the twin purposes of publishing timely, quality, and practical legal analysis as well as cultivating a social and professional energy law community at Texas Law.</p>
                      <div class="btn-wrapper mt-auto">
                        <a href="#" class="btn btn-outline-secondary text-dark">LEARN MORE</a>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>
        </div>
      </div>
    </div>

    <div class="back-to-top-wrapper text-center">
      <a href="#" class="back-to-top text-uppercase text-black">
        Back to top
        <span class="icon-wrap adjust-icon">
          <svg xmlns="http://www.w3.org/2000/svg" width="8" height="10" viewBox="0 0 8 10" fill="none">
            <path
              d="M4.35355 0.646446C4.15829 0.451184 3.84171 0.451184 3.64645 0.646446L0.464466 3.82843C0.269204 4.02369 0.269204 4.34027 0.464466 4.53553C0.659728 4.7308 0.97631 4.7308 1.17157 4.53553L4 1.70711L6.82843 4.53553C7.02369 4.7308 7.34027 4.7308 7.53553 4.53553C7.7308 4.34027 7.7308 4.02369 7.53553 3.82843L4.35355 0.646446ZM4.5 10L4.5 1L3.5 1L3.5 10L4.5 10Z"
              fill="#122A3C" />
          </svg>
        </span>
      </a>
    </div>
  </div>
</section>
<div class="spacer"></div>

<?php get_footer(); ?>
