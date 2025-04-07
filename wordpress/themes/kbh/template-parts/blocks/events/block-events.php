<?php
$blockRootClasses = 'block-events';

if (!empty($block['align'])) {
  $blockRootClasses .= ' align' . $block['align'];
}

require get_template_directory() . '/inc/block-start.php';
?>

<section class="upcoming-events">
  <div class="container">
    <div class="title-block">
      <span class="heading-label">Upcoming Events</span>
      <h3 class="text-dark mb-4 pb-1">What’s Happening at the KBH Energy Center</h3>
      <div class="btn-wrapper">
        <a href="#" class="btn btn-outline-secondary">ALL EVENTS</a>
      </div>
    </div>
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
                <h6 class="text-charcoal-blue font-normal">UT Energy Week</h6>
                <div class="event-date">
                  <div class="icon-wrapper">
                    <svg xmlns="http://www.w3.org/2000/svg" width="15" height="12" viewBox="0 0 15 12" fill="none">
                      <g clip-path="url(#clip0_6_181)">
                        <path fill-rule="evenodd" clip-rule="evenodd"
                          d="M3.795 0.185059C3.57 0.185059 3.39 0.365059 3.39 0.575059V1.04006H2.25C1.425 1.04006 0.75 1.73006 0.75 2.55506V9.56006C0.75 10.3851 1.425 11.0751 2.265 11.0751H12.735C13.56 11.0751 14.25 10.3851 14.25 9.56006V2.55506C14.25 1.73006 13.56 1.04006 12.735 1.04006H11.595V0.575059C11.595 0.365059 11.415 0.185059 11.19 0.185059C10.965 0.185059 10.8 0.365059 10.8 0.575059V1.04006H4.185V0.575059C4.185 0.365059 4.02 0.185059 3.795 0.185059ZM2.265 1.83506H3.405V2.42006C3.405 2.64506 3.585 2.81006 3.81 2.81006C4.035 2.81006 4.2 2.63006 4.2 2.42006V1.83506H10.815V2.42006C10.815 2.64506 10.995 2.81006 11.205 2.81006C11.43 2.81006 11.61 2.63006 11.61 2.42006V1.83506H12.75C13.155 1.83506 13.47 2.15006 13.47 2.55506V3.95006H1.545V2.55506C1.545 2.15006 1.86 1.83506 2.265 1.83506ZM1.545 4.74506H13.455V9.56006C13.455 9.96506 13.14 10.2801 12.735 10.2801H2.265C1.86 10.2801 1.545 9.96506 1.545 9.56006V4.74506Z"
                          fill="#0F1F2B" />
                      </g>
                      <defs>
                        <clipPath id="clip0_6_181">
                          <rect width="13.5" height="10.89" fill="white" transform="translate(0.75 0.185059)" />
                        </clipPath>
                      </defs>
                    </svg>
                  </div>
                   <span class="date-text">March 31 - April 4, 2025</span>
                </div>
                <p>Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo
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
                <h6 class="text-charcoal-blue font-normal">UT Energy Week</h6>
                <div class="event-date">
                  <div class="icon-wrapper">
                    <svg xmlns="http://www.w3.org/2000/svg" width="15" height="12" viewBox="0 0 15 12" fill="none">
                      <g clip-path="url(#clip0_6_181)">
                        <path fill-rule="evenodd" clip-rule="evenodd"
                          d="M3.795 0.185059C3.57 0.185059 3.39 0.365059 3.39 0.575059V1.04006H2.25C1.425 1.04006 0.75 1.73006 0.75 2.55506V9.56006C0.75 10.3851 1.425 11.0751 2.265 11.0751H12.735C13.56 11.0751 14.25 10.3851 14.25 9.56006V2.55506C14.25 1.73006 13.56 1.04006 12.735 1.04006H11.595V0.575059C11.595 0.365059 11.415 0.185059 11.19 0.185059C10.965 0.185059 10.8 0.365059 10.8 0.575059V1.04006H4.185V0.575059C4.185 0.365059 4.02 0.185059 3.795 0.185059ZM2.265 1.83506H3.405V2.42006C3.405 2.64506 3.585 2.81006 3.81 2.81006C4.035 2.81006 4.2 2.63006 4.2 2.42006V1.83506H10.815V2.42006C10.815 2.64506 10.995 2.81006 11.205 2.81006C11.43 2.81006 11.61 2.63006 11.61 2.42006V1.83506H12.75C13.155 1.83506 13.47 2.15006 13.47 2.55506V3.95006H1.545V2.55506C1.545 2.15006 1.86 1.83506 2.265 1.83506ZM1.545 4.74506H13.455V9.56006C13.455 9.96506 13.14 10.2801 12.735 10.2801H2.265C1.86 10.2801 1.545 9.96506 1.545 9.56006V4.74506Z"
                          fill="#0F1F2B" />
                      </g>
                      <defs>
                        <clipPath id="clip0_6_181">
                          <rect width="13.5" height="10.89" fill="white" transform="translate(0.75 0.185059)" />
                        </clipPath>
                      </defs>
                    </svg>
                  </div>
                   <span class="date-text">March 31 - April 4, 2025</span>
                </div>
                <p>Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo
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
                <h6 class="text-charcoal-blue font-normal">UT Energy Week</h6>
                <div class="event-date">
                  <div class="icon-wrapper">
                    <svg xmlns="http://www.w3.org/2000/svg" width="15" height="12" viewBox="0 0 15 12" fill="none">
                      <g clip-path="url(#clip0_6_181)">
                        <path fill-rule="evenodd" clip-rule="evenodd"
                          d="M3.795 0.185059C3.57 0.185059 3.39 0.365059 3.39 0.575059V1.04006H2.25C1.425 1.04006 0.75 1.73006 0.75 2.55506V9.56006C0.75 10.3851 1.425 11.0751 2.265 11.0751H12.735C13.56 11.0751 14.25 10.3851 14.25 9.56006V2.55506C14.25 1.73006 13.56 1.04006 12.735 1.04006H11.595V0.575059C11.595 0.365059 11.415 0.185059 11.19 0.185059C10.965 0.185059 10.8 0.365059 10.8 0.575059V1.04006H4.185V0.575059C4.185 0.365059 4.02 0.185059 3.795 0.185059ZM2.265 1.83506H3.405V2.42006C3.405 2.64506 3.585 2.81006 3.81 2.81006C4.035 2.81006 4.2 2.63006 4.2 2.42006V1.83506H10.815V2.42006C10.815 2.64506 10.995 2.81006 11.205 2.81006C11.43 2.81006 11.61 2.63006 11.61 2.42006V1.83506H12.75C13.155 1.83506 13.47 2.15006 13.47 2.55506V3.95006H1.545V2.55506C1.545 2.15006 1.86 1.83506 2.265 1.83506ZM1.545 4.74506H13.455V9.56006C13.455 9.96506 13.14 10.2801 12.735 10.2801H2.265C1.86 10.2801 1.545 9.96506 1.545 9.56006V4.74506Z"
                          fill="#0F1F2B" />
                      </g>
                      <defs>
                        <clipPath id="clip0_6_181">
                          <rect width="13.5" height="10.89" fill="white" transform="translate(0.75 0.185059)" />
                        </clipPath>
                      </defs>
                    </svg>
                  </div>
                   <span class="date-text">March 31 - April 4, 2025</span>
                </div>
                <p>Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo
                  consequat.</p>
              </div>
            </div>
          </a>
        </div>
      </div>
    </div>
  </div>
</section>


<?php
  require get_template_directory() . '/inc/block-end.php';
?>
