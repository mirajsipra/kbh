<?php
$blockRootClasses = 'block-media';

if (!empty($block['align'])) {
  $blockRootClasses .= ' align' . $block['align'];
}

require get_template_directory() . '/inc/block-start.php';
?>
<section class="our-legacy bg-dark-skin">
  <div class="container">
    <div class="our-legacy__inner">
      <div class="title-block">
        <span class="heading-label">Get to Know the KBH Energy Center</span>
        <h3 class="text-dark">A Legacy of Impact for Over 10 Years</h3>
      </div>
      <div class="legacy__main-block">
        <div class="video-block">
          <div class="media-wrapper image-ratio image-ratio--square">
            <video poster="<?php echo get_template_directory_uri(); ?>/assets/img/hero-bg.png" src="<?php echo get_template_directory_uri(); ?>/assets/img/hero-video.mp4"></video>
          </div>
          <div class="video-caption">
            <a href="#" class="btn btn-primary text-uppercase">
              <div class="icon-wrapper adjust-icon">
                <svg xmlns="http://www.w3.org/2000/svg" width="19" height="22" viewBox="0 0 19 22" fill="none">
                  <path fill-rule="evenodd" clip-rule="evenodd"
                    d="M17.7818 12.7743C18.9346 12.1093 18.9346 10.4455 17.7818 9.78057L2.80744 1.14339C1.65544 0.478922 0.216065 1.31035 0.216065 2.64024L0.216064 19.9146C0.216064 21.2445 1.65544 22.0759 2.80744 21.4114L17.7818 12.7743Z"
                    fill="currentColor" />
                </svg>
              </div>
              PLAY VIDEO
            </a>
          </div>
        </div>

        <div class="legacy__cards-block">
          <div class="row gy-4">
            <div class="col-lg-4">
              <div class="events-card">
                <a href="#" class="events-card__inner">
                  <div class="card__image pos-rel">
                    <div class="image-ratio image-ratio--square">
                      <img src="<?php echo get_template_directory_uri(); ?>/assets/img/upcoming-events__card-image-1.png" alt="">
                    </div>
                    <div class="card-label">
                      <p>PARTNER EVENT</p>
                    </div>
                  </div>
                  <div class="card-content">
                    <div class="card-content__inner">
                      <h6 class="text-dark font-normal">UT Energy Week</h6>
                      <p>Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea
                        commodo
                        consequat.</p>
                    </div>
                  </div>
                </a>
              </div>
            </div>
            <div class="col-lg-4">
              <div class="events-card">
                <a href="#" class="events-card__inner">
                  <div class="card__image pos-rel">
                    <div class="image-ratio image-ratio--square">
                      <img src="<?php echo get_template_directory_uri(); ?>/assets/img/upcoming-events__card-image-1.png" alt="">
                    </div>
                    <div class="card-label">
                      <p>PARTNER EVENT</p>
                    </div>
                  </div>
                  <div class="card-content">
                    <div class="card-content__inner">
                      <h6 class="text-dark font-normal">UT Energy Week</h6>
                      <p>Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea
                        commodo
                        consequat.</p>
                    </div>
                  </div>
                </a>
              </div>
            </div>
            <div class="col-lg-4">
              <div class="events-card">
                <a href="#" class="events-card__inner">
                  <div class="card__image pos-rel">
                    <div class="image-ratio image-ratio--square">
                      <img src="<?php echo get_template_directory_uri(); ?>/assets/img/upcoming-events__card-image-1.png" alt="">
                    </div>
                    <div class="card-label">
                      <p>PARTNER EVENT</p>
                    </div>
                  </div>
                  <div class="card-content">
                    <div class="card-content__inner">
                      <h6 class="text-dark font-normal">UT Energy Week</h6>
                      <p>Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea
                        commodo
                        consequat.</p>
                    </div>
                  </div>
                </a>
              </div>
            </div>
          </div>

          <div class="btn-wrapper mt-5 text-center">
            <a href="#" class="btn btn-outline-secondary text-uppercase">ALL MEDIA</a>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>
<?php
  require get_template_directory() . '/inc/block-end.php';
?>
