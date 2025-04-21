<?php
/**
 * Template Name: Page Media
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

<section class="media">
  <div class="container">
    <div class="title-block">
      <h2 class="text-charcoal-blue">Media</h2>
    </div>

    <div class="media__tabs-block">
      <ul class="nav nav-tabs mb-5 list-reset" id="mediaTab" role="tablist">
        <li class="nav-item" role="presentation">
          <button class="nav-link active" id="home-tab" data-bs-toggle="tab" data-bs-target="#featured-tab-pane"
            type="button" role="tab" aria-controls="featured-tab-pane" aria-selected="true">FEATURED</button>
        </li>
        <li class="nav-item" role="presentation">
          <button class="nav-link" id="profile-tab" data-bs-toggle="tab" data-bs-target="#read-tab-pane" type="button"
            role="tab" aria-controls="read-tab-pane" aria-selected="false">READ</button>
        </li>
        <li class="nav-item" role="presentation">
          <button class="nav-link" id="contact-tab" data-bs-toggle="tab" data-bs-target="#listen-tab-pane" type="button"
            role="tab" aria-controls="listen-tab-pane" aria-selected="false">LISTEN</button>
        </li>
        <li class="nav-item" role="presentation">
          <button class="nav-link" id="watch-tab" data-bs-toggle="tab" data-bs-target="#watch-tab-pane" type="button"
            role="tab" aria-controls="watch-tab-pane" aria-selected="false">WATCH</button>
        </li>
      </ul>
      <div class="tab-content" id="mediaTabContent">
        <div class="tab-pane fade show active" id="featured-tab-pane" role="tabpanel" aria-labelledby="featured-tab"
          tabindex="0">
          <div class="image-with-content bg-dark">
            <div class="row">
              <div class="col-md-6">
                <div class="content-block">
                  <div class="card-label">
                    PARTNER EVENT
                  </div>
                  <div class="text-wrapper">
                    <h3 class="text-white mb-3">How to Start and Build an Energy Company</h3>
                    <p>In this episode, you’ll listen to our Morning Keynote, “How to Start and Build an Energy Company”
                      featuring Matt Gallagher (Founder, President, and CEO of Greenlake Energy). Moderated by Cameron
                      Andrews (Masters of Public Affairs Student at the LBJ School of Public Affairs; Regulatory Policy
                      Analyst at Austin Energy). Mr. Gallagher’s keynote keynote discusses his journey from Parsley
                      Energy to founding Greenlake Energy, sharing insights and career advice for aspiring
                      professionals.</p>
                    <div class="btn-wrapper">
                      <a href="#" class="btn btn-primary">VIEW EPISODE
                        <span class="arrow-icon">
                          <svg xmlns="http://www.w3.org/2000/svg" width="10" height="8"
                            viewBox="0 0 10 8" fill="none">
                            <path
                              d="M9.35355 4.35355C9.54882 4.15829 9.54882 3.84171 9.35355 3.64645L6.17157 0.464466C5.97631 0.269204 5.65973 0.269204 5.46447 0.464466C5.2692 0.659728 5.2692 0.976311 5.46447 1.17157L8.29289 4L5.46447 6.82843C5.2692 7.02369 5.2692 7.34027 5.46447 7.53553C5.65973 7.7308 5.97631 7.7308 6.17157 7.53553L9.35355 4.35355ZM0 4.5H9V3.5H0L0 4.5Z"
                              fill="currentColor" />
                          </svg>
                        </span>
                      </a>
                    </div>
                  </div>
                </div>
              </div>
              <div class="col-md-6">
                <div class="image-block">
                  <div class="image-wrapper">
                      <img src="<?php echo get_template_directory_uri(); ?>/assets/img/media-tabs__image-with-content.png" alt="">
                  </div>
                </div>
              </div>
            </div>
          </div>

          <div class="media__cards-block">
            <div class="row gy-4">
              <div class="col-md-6">
                <div class="media-card">
                  <div class="media-card__inner">
                    <div class="card__image pos-rel">
                      <a href="#">
                        <div class="image-ratio image-ratio--square">
                          <img src="<?php echo get_template_directory_uri(); ?>/assets/img/upcoming-events__card-image-1.png" alt="">
                        </div>
                      </a>
                      <div class="card-label">
                        <p>PARTNER EVENT</p>
                      </div>
                    </div>
                    <div class="card-content">
                      <div class="card-content__inner">
                        <h6>Mapping a Career in Energy, and Opportunities and Pitfalls Along the Way</h6>
                        <p>This panel explored both speakers’ transition into CEO roles, discussing the guiding
                          influences and experiences shaping their leadership paths. They emphasized essential skills
                          across industries, opportunities in the current energy landscape, and offered advice for
                          students considering careers in the industry.</p>
                        <div class="btn-wrapper">
                          <a href="#" class="text-uppercase">READ MORE</a>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
              <div class="col-md-6">
                <div class="media-card">
                  <div class="media-card__inner">
                    <div class="card__image pos-rel">
                      <a href="#">
                        <div class="image-ratio image-ratio--square">
                          <img src="<?php echo get_template_directory_uri(); ?>/assets/img/upcoming-events__card-image-2.png" alt="">
                        </div>
                      </a>
                      <div class="card-label">
                        <p>PARTNER EVENT</p>
                      </div>
                    </div>
                    <div class="card-content">
                      <div class="card-content__inner">
                        <h6>Mapping a Career in Energy, and Opportunities and Pitfalls Along the Way</h6>
                        <p>This panel explored both speakers’ transition into CEO roles, discussing the guiding
                          influences and experiences shaping their leadership paths. They emphasized essential skills
                          across industries, opportunities in the current energy landscape, and offered advice for
                          students considering careers in the industry.</p>
                        <div class="btn-wrapper">
                          <a href="#" class="text-uppercase">READ MORE</a>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
              <div class="col-md-6">
                <div class="media-card">
                  <div class="media-card__inner">
                    <div class="card__image pos-rel">
                      <a href="#">
                        <div class="image-ratio image-ratio--square">
                          <img src="<?php echo get_template_directory_uri(); ?>/assets/img/upcoming-events__card-image-3.png" alt="">
                        </div>
                      </a>
                      <div class="card-label">
                        <p>PARTNER EVENT</p>
                      </div>
                    </div>
                    <div class="card-content">
                      <div class="card-content__inner">
                        <h6>Mapping a Career in Energy, and Opportunities and Pitfalls Along the Way</h6>
                        <p>This panel explored both speakers’ transition into CEO roles, discussing the guiding
                          influences and experiences shaping their leadership paths. They emphasized essential skills
                          across industries, opportunities in the current energy landscape, and offered advice for
                          students considering careers in the industry.</p>
                        <div class="btn-wrapper">
                          <a href="#" class="text-uppercase">READ MORE</a>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
              <div class="col-md-6">
                <div class="media-card">
                  <div class="media-card__inner">
                    <div class="card__image pos-rel">
                      <a href="#">
                        <div class="image-ratio image-ratio--square">
                          <img src="<?php echo get_template_directory_uri(); ?>/assets/img/upcoming-events__card-image-1.png" alt="">
                        </div>
                      </a>
                      <div class="card-label">
                        <p>PARTNER EVENT</p>
                      </div>
                    </div>
                    <div class="card-content">
                      <div class="card-content__inner">
                        <h6>Mapping a Career in Energy, and Opportunities and Pitfalls Along the Way</h6>
                        <p>This panel explored both speakers’ transition into CEO roles, discussing the guiding
                          influences and experiences shaping their leadership paths. They emphasized essential skills
                          across industries, opportunities in the current energy landscape, and offered advice for
                          students considering careers in the industry.</p>
                        <div class="btn-wrapper">
                          <a href="#" class="text-uppercase">READ MORE</a>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
              <div class="col-md-6">
                <div class="media-card">
                  <div class="media-card__inner">
                    <div class="card__image pos-rel">
                      <a href="#">
                        <div class="image-ratio image-ratio--square">
                          <img src="<?php echo get_template_directory_uri(); ?>/assets/img/upcoming-events__card-image-2.png" alt="">
                        </div>
                      </a>
                      <div class="card-label">
                        <p>PARTNER EVENT</p>
                      </div>
                    </div>
                    <div class="card-content">
                      <div class="card-content__inner">
                        <h6>Mapping a Career in Energy, and Opportunities and Pitfalls Along the Way</h6>
                        <p>This panel explored both speakers’ transition into CEO roles, discussing the guiding
                          influences and experiences shaping their leadership paths. They emphasized essential skills
                          across industries, opportunities in the current energy landscape, and offered advice for
                          students considering careers in the industry.</p>
                        <div class="btn-wrapper">
                          <a href="#" class="text-uppercase">READ MORE</a>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
              <div class="col-md-6">
                <div class="media-card">
                  <div class="media-card__inner">
                    <div class="card__image pos-rel">
                      <a href="#">
                        <div class="image-ratio image-ratio--square">
                          <img src="<?php echo get_template_directory_uri(); ?>/assets/img/upcoming-events__card-image-3.png" alt="">
                        </div>
                      </a>
                      <div class="card-label">
                        <p>PARTNER EVENT</p>
                      </div>
                    </div>
                    <div class="card-content">
                      <div class="card-content__inner">
                        <h6>Mapping a Career in Energy, and Opportunities and Pitfalls Along the Way</h6>
                        <p>This panel explored both speakers’ transition into CEO roles, discussing the guiding
                          influences and experiences shaping their leadership paths. They emphasized essential skills
                          across industries, opportunities in the current energy landscape, and offered advice for
                          students considering careers in the industry.</p>
                        <div class="btn-wrapper">
                          <a href="#" class="text-uppercase">READ MORE</a>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>

          <nav aria-label="">
            <ul class="pagination">
              <li class="page-item active" aria-current="page">
                <span class="page-link">1</span>
              </li>
              <li class="page-item"><a class="page-link" href="#">2</a></li>
              <li class="page-item"><a class="page-link" href="#">3</a></li>
              <li class="page-item"><a class="page-link" href="#">4</a></li>
              <li class="page-item"><a class="page-link" href="#">5</a></li>
            </ul>
          </nav>
        </div>
        <div class="tab-pane fade" id="read-tab-pane" role="tabpanel" aria-labelledby="read-tab" tabindex="0">
          <div class="media__cards-block">
            <div class="row gy-4">
              <div class="col-md-6">
                <div class="media-card">
                  <div class="media-card__inner">
                    <div class="card__image pos-rel">
                      <a href="#">
                        <div class="image-ratio image-ratio--square">
                          <img src="<?php echo get_template_directory_uri(); ?>/assets/img/upcoming-events__card-image-1.png" alt="">
                        </div>
                      </a>
                      <div class="card-label">
                        <p>PARTNER EVENT</p>
                      </div>
                    </div>
                    <div class="card-content">
                      <div class="card-content__inner">
                        <h6>Mapping a Career in Energy, and Opportunities and Pitfalls Along the Way</h6>
                        <p>This panel explored both speakers’ transition into CEO roles, discussing the guiding
                          influences and experiences shaping their leadership paths. They emphasized essential skills
                          across industries, opportunities in the current energy landscape, and offered advice for
                          students considering careers in the industry.</p>
                        <div class="btn-wrapper">
                          <a href="#" class="text-uppercase">READ MORE</a>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
              <div class="col-md-6">
                <div class="media-card">
                  <div class="media-card__inner">
                    <div class="card__image pos-rel">
                      <a href="#">
                        <div class="image-ratio image-ratio--square">
                          <img src="<?php echo get_template_directory_uri(); ?>/assets/img/upcoming-events__card-image-2.png" alt="">
                        </div>
                      </a>
                      <div class="card-label">
                        <p>PARTNER EVENT</p>
                      </div>
                    </div>
                    <div class="card-content">
                      <div class="card-content__inner">
                        <h6>Mapping a Career in Energy, and Opportunities and Pitfalls Along the Way</h6>
                        <p>This panel explored both speakers’ transition into CEO roles, discussing the guiding
                          influences and experiences shaping their leadership paths. They emphasized essential skills
                          across industries, opportunities in the current energy landscape, and offered advice for
                          students considering careers in the industry.</p>
                        <div class="btn-wrapper">
                          <a href="#" class="text-uppercase">READ MORE</a>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
              <div class="col-md-6">
                <div class="media-card">
                  <div class="media-card__inner">
                    <div class="card__image pos-rel">
                      <a href="#">
                        <div class="image-ratio image-ratio--square">
                          <img src="<?php echo get_template_directory_uri(); ?>/assets/img/upcoming-events__card-image-3.png" alt="">
                        </div>
                      </a>
                      <div class="card-label">
                        <p>PARTNER EVENT</p>
                      </div>
                    </div>
                    <div class="card-content">
                      <div class="card-content__inner">
                        <h6>Mapping a Career in Energy, and Opportunities and Pitfalls Along the Way</h6>
                        <p>This panel explored both speakers’ transition into CEO roles, discussing the guiding
                          influences and experiences shaping their leadership paths. They emphasized essential skills
                          across industries, opportunities in the current energy landscape, and offered advice for
                          students considering careers in the industry.</p>
                        <div class="btn-wrapper">
                          <a href="#" class="text-uppercase">READ MORE</a>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
              <div class="col-md-6">
                <div class="media-card">
                  <div class="media-card__inner">
                    <div class="card__image pos-rel">
                      <a href="#">
                        <div class="image-ratio image-ratio--square">
                          <img src="<?php echo get_template_directory_uri(); ?>/assets/img/upcoming-events__card-image-1.png" alt="">
                        </div>
                      </a>
                      <div class="card-label">
                        <p>PARTNER EVENT</p>
                      </div>
                    </div>
                    <div class="card-content">
                      <div class="card-content__inner">
                        <h6>Mapping a Career in Energy, and Opportunities and Pitfalls Along the Way</h6>
                        <p>This panel explored both speakers’ transition into CEO roles, discussing the guiding
                          influences and experiences shaping their leadership paths. They emphasized essential skills
                          across industries, opportunities in the current energy landscape, and offered advice for
                          students considering careers in the industry.</p>
                        <div class="btn-wrapper">
                          <a href="#" class="text-uppercase">READ MORE</a>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>

          <nav aria-label="">
            <ul class="pagination">
              <li class="page-item active" aria-current="page">
                <span class="page-link">1</span>
              </li>
              <li class="page-item"><a class="page-link" href="#">2</a></li>
              <li class="page-item"><a class="page-link" href="#">3</a></li>
              <li class="page-item"><a class="page-link" href="#">4</a></li>
              <li class="page-item"><a class="page-link" href="#">5</a></li>
            </ul>
          </nav>
        </div>
        <div class="tab-pane fade" id="listen-tab-pane" role="tabpanel" aria-labelledby="listen-tab" tabindex="0">
          <div class="media__cards-block">
            <div class="row gy-4">
              <div class="col-md-6">
                <div class="media-card">
                  <div class="media-card__inner">
                    <div class="card__image pos-rel">
                      <a href="#">
                        <div class="image-ratio image-ratio--square">
                          <img src="<?php echo get_template_directory_uri(); ?>/assets/img/upcoming-events__card-image-1.png" alt="">
                        </div>
                      </a>
                      <div class="card-label">
                        <p>PARTNER EVENT</p>
                      </div>
                    </div>
                    <div class="card-content">
                      <div class="card-content__inner">
                        <h6>Mapping a Career in Energy, and Opportunities and Pitfalls Along the Way</h6>
                        <p>This panel explored both speakers’ transition into CEO roles, discussing the guiding
                          influences and experiences shaping their leadership paths. They emphasized essential skills
                          across industries, opportunities in the current energy landscape, and offered advice for
                          students considering careers in the industry.</p>
                        <div class="btn-wrapper">
                          <a href="#" class="text-uppercase">READ MORE</a>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
              <div class="col-md-6">
                <div class="media-card">
                  <div class="media-card__inner">
                    <div class="card__image pos-rel">
                      <a href="#">
                        <div class="image-ratio image-ratio--square">
                          <img src="<?php echo get_template_directory_uri(); ?>/assets/img/upcoming-events__card-image-2.png" alt="">
                        </div>
                      </a>
                      <div class="card-label">
                        <p>PARTNER EVENT</p>
                      </div>
                    </div>
                    <div class="card-content">
                      <div class="card-content__inner">
                        <h6>Mapping a Career in Energy, and Opportunities and Pitfalls Along the Way</h6>
                        <p>This panel explored both speakers’ transition into CEO roles, discussing the guiding
                          influences and experiences shaping their leadership paths. They emphasized essential skills
                          across industries, opportunities in the current energy landscape, and offered advice for
                          students considering careers in the industry.</p>
                        <div class="btn-wrapper">
                          <a href="#" class="text-uppercase">READ MORE</a>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
              <div class="col-md-6">
                <div class="media-card">
                  <div class="media-card__inner">
                    <div class="card__image pos-rel">
                      <a href="#">
                        <div class="image-ratio image-ratio--square">
                          <img src="<?php echo get_template_directory_uri(); ?>/assets/img/upcoming-events__card-image-2.png" alt="">
                        </div>
                      </a>
                      <div class="card-label">
                        <p>PARTNER EVENT</p>
                      </div>
                    </div>
                    <div class="card-content">
                      <div class="card-content__inner">
                        <h6>Mapping a Career in Energy, and Opportunities and Pitfalls Along the Way</h6>
                        <p>This panel explored both speakers’ transition into CEO roles, discussing the guiding
                          influences and experiences shaping their leadership paths. They emphasized essential skills
                          across industries, opportunities in the current energy landscape, and offered advice for
                          students considering careers in the industry.</p>
                        <div class="btn-wrapper">
                          <a href="#" class="text-uppercase">READ MORE</a>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
        <div class="tab-pane fade" id="watch-tab-pane" role="tabpanel" aria-labelledby="watch-tab" tabindex="0">
          <div class="media__cards-block">
            <div class="row gy-4">
              <div class="col-md-6">
                <div class="media-card">
                  <div class="media-card__inner">
                    <div class="card__image pos-rel">
                      <a href="#">
                        <div class="image-ratio image-ratio--square">
                          <img src="<?php echo get_template_directory_uri(); ?>/assets/img/upcoming-events__card-image-1.png" alt="">
                        </div>
                      </a>
                      <div class="card-label">
                        <p>PARTNER EVENT</p>
                      </div>
                    </div>
                    <div class="card-content">
                      <div class="card-content__inner">
                        <h6>Mapping a Career in Energy, and Opportunities and Pitfalls Along the Way</h6>
                        <p>This panel explored both speakers’ transition into CEO roles, discussing the guiding
                          influences and experiences shaping their leadership paths. They emphasized essential skills
                          across industries, opportunities in the current energy landscape, and offered advice for
                          students considering careers in the industry.</p>
                        <div class="btn-wrapper">
                          <a href="#" class="text-uppercase">READ MORE</a>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
              <div class="col-md-6">
                <div class="media-card">
                  <div class="media-card__inner">
                    <div class="card__image pos-rel">
                      <a href="#">
                        <div class="image-ratio image-ratio--square">
                          <img src="<?php echo get_template_directory_uri(); ?>/assets/img/upcoming-events__card-image-2.png" alt="">
                        </div>
                      </a>
                      <div class="card-label">
                        <p>PARTNER EVENT</p>
                      </div>
                    </div>
                    <div class="card-content">
                      <div class="card-content__inner">
                        <h6>Mapping a Career in Energy, and Opportunities and Pitfalls Along the Way</h6>
                        <p>This panel explored both speakers’ transition into CEO roles, discussing the guiding
                          influences and experiences shaping their leadership paths. They emphasized essential skills
                          across industries, opportunities in the current energy landscape, and offered advice for
                          students considering careers in the industry.</p>
                        <div class="btn-wrapper">
                          <a href="#" class="text-uppercase">READ MORE</a>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
              <div class="col-md-6">
                <div class="media-card">
                  <div class="media-card__inner">
                    <div class="card__image pos-rel">
                      <a href="#">
                        <div class="image-ratio image-ratio--square">
                          <img src="assets/img/upcoming-events__card-image-1.png" alt="">
                          <img src="<?php echo get_template_directory_uri(); ?>/assets/img/upcoming-events__card-image-3.png" alt="">
                        </div>
                      </a>
                      <div class="card-label">
                        <p>PARTNER EVENT</p>
                      </div>
                    </div>
                    <div class="card-content">
                      <div class="card-content__inner">
                        <h6>Mapping a Career in Energy, and Opportunities and Pitfalls Along the Way</h6>
                        <p>This panel explored both speakers’ transition into CEO roles, discussing the guiding
                          influences and experiences shaping their leadership paths. They emphasized essential skills
                          across industries, opportunities in the current energy landscape, and offered advice for
                          students considering careers in the industry.</p>
                        <div class="btn-wrapper">
                          <a href="#" class="text-uppercase">READ MORE</a>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
              <div class="col-md-6">
                <div class="media-card">
                  <div class="media-card__inner">
                    <div class="card__image pos-rel">
                      <a href="#">
                        <div class="image-ratio image-ratio--square">
                          <img src="<?php echo get_template_directory_uri(); ?>/assets/img/upcoming-events__card-image-1.png" alt="">
                        </div>
                      </a>
                      <div class="card-label">
                        <p>PARTNER EVENT</p>
                      </div>
                    </div>
                    <div class="card-content">
                      <div class="card-content__inner">
                        <h6>Mapping a Career in Energy, and Opportunities and Pitfalls Along the Way</h6>
                        <p>This panel explored both speakers’ transition into CEO roles, discussing the guiding
                          influences and experiences shaping their leadership paths. They emphasized essential skills
                          across industries, opportunities in the current energy landscape, and offered advice for
                          students considering careers in the industry.</p>
                        <div class="btn-wrapper">
                          <a href="#" class="text-uppercase">READ MORE</a>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
              <div class="col-md-6">
                <div class="media-card">
                  <div class="media-card__inner">
                    <div class="card__image pos-rel">
                      <a href="#">
                        <div class="image-ratio image-ratio--square">
                          <img src="<?php echo get_template_directory_uri(); ?>/assets/img/upcoming-events__card-image-2.png" alt="">
                        </div>
                      </a>
                      <div class="card-label">
                        <p>PARTNER EVENT</p>
                      </div>
                    </div>
                    <div class="card-content">
                      <div class="card-content__inner">
                        <h6>Mapping a Career in Energy, and Opportunities and Pitfalls Along the Way</h6>
                        <p>This panel explored both speakers’ transition into CEO roles, discussing the guiding
                          influences and experiences shaping their leadership paths. They emphasized essential skills
                          across industries, opportunities in the current energy landscape, and offered advice for
                          students considering careers in the industry.</p>
                        <div class="btn-wrapper">
                          <a href="#" class="text-uppercase">READ MORE</a>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
              <div class="col-md-6">
                <div class="media-card">
                  <div class="media-card__inner">
                    <div class="card__image pos-rel">
                      <a href="#">
                        <div class="image-ratio image-ratio--square">
                          <img src="<?php echo get_template_directory_uri(); ?>/assets/img/upcoming-events__card-image-3.png" alt="">
                        </div>
                      </a>
                      <div class="card-label">
                        <p>PARTNER EVENT</p>
                      </div>
                    </div>
                    <div class="card-content">
                      <div class="card-content__inner">
                        <h6>Mapping a Career in Energy, and Opportunities and Pitfalls Along the Way</h6>
                        <p>This panel explored both speakers’ transition into CEO roles, discussing the guiding
                          influences and experiences shaping their leadership paths. They emphasized essential skills
                          across industries, opportunities in the current energy landscape, and offered advice for
                          students considering careers in the industry.</p>
                        <div class="btn-wrapper">
                          <a href="#" class="text-uppercase">READ MORE</a>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>

          <nav aria-label="">
            <ul class="pagination">
              <li class="page-item active" aria-current="page">
                <span class="page-link">1</span>
              </li>
              <li class="page-item"><a class="page-link" href="#">2</a></li>
              <li class="page-item"><a class="page-link" href="#">3</a></li>
              <li class="page-item"><a class="page-link" href="#">4</a></li>
              <li class="page-item"><a class="page-link" href="#">5</a></li>
            </ul>
          </nav>
        </div>
      </div>
    </div>
  </div>
</section>

<div class="spacer"></div>
<?php get_footer(); ?>
