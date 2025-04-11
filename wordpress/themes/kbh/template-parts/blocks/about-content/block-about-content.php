<?php
$blockRootClasses = 'block-about-content';

if (!empty($block['align'])) {
  $blockRootClasses .= ' align' . $block['align'];
}

require get_template_directory() . '/inc/block-start.php';
$heading = get_field('heading');
$description = get_field('description');
$source_type = get_field('type');
$video_type = get_field('video_type');
$image = get_field('image');
$video_url = get_field('url');
$upload_video = get_field('upload_video');
$content_color = get_field('content_color');
$content_aligment = get_field('content_aligment');

?>

<section class="about-content">
  <div class="container">
    <div class="about-content__inner">
      <div class="icon-wrapper">
        <svg xmlns="http://www.w3.org/2000/svg" width="89" height="88" viewBox="0 0 89 88" fill="none">
          <g clip-path="url(#clip0_6_116)">
            <path d="M45.5866 66.8148H43.3389V87.5812H45.5866V66.8148Z" fill="#ECFD06" />
            <path d="M45.5866 0H43.3389V20.7664H45.5866V0Z" fill="#ECFD06" />
            <path d="M51.5156 65.7368L49.3445 66.3186L54.7192 86.3774L56.8904 85.7956L51.5156 65.7368Z"
              fill="#ECFD06" />
            <path d="M34.2144 1.19583L32.0432 1.77759L37.4179 21.8364L39.5891 21.2546L34.2144 1.19583Z"
              fill="#ECFD06" />
            <path d="M56.9469 63.171L55.0002 64.2949L65.3834 82.2791L67.33 81.1553L56.9469 63.171Z" fill="#ECFD06" />
            <path d="M23.5506 5.298L21.604 6.42188L31.9872 24.4061L33.9338 23.2822L23.5506 5.298Z" fill="#ECFD06" />
            <path d="M61.5318 59.2719L59.9424 60.8613L74.6264 75.5454L76.2158 73.956L61.5318 59.2719Z" fill="#ECFD06" />
            <path d="M14.2901 12.0285L12.7007 13.6179L27.3847 28.302L28.9741 26.7126L14.2901 12.0285Z" fill="#ECFD06" />
            <path d="M64.9598 54.3265L63.8359 56.2731L81.8201 66.6563L82.944 64.7096L64.9598 54.3265Z" fill="#ECFD06" />
            <path d="M7.10532 20.924L5.98145 22.8706L23.9657 33.2538L25.0895 31.3072L7.10532 20.924Z" fill="#ECFD06" />
            <path d="M88.2532 42.6669H67.4868V44.9146H88.2532V42.6669Z" fill="#ECFD06" />
            <path d="M21.4382 42.6669H0.671875V44.9146H21.4382V42.6669Z" fill="#ECFD06" />
            <path d="M66.9848 48.6571L66.4031 50.8282L86.4619 56.203L87.0436 54.0318L66.9848 48.6571Z" fill="#ECFD06" />
            <path d="M2.45383 31.3708L1.87207 33.542L21.9308 38.9167L22.5126 36.7456L2.45383 31.3708Z" fill="#ECFD06" />
            <path d="M21.9216 48.6595L1.86377 54.0377L2.44591 56.2088L22.5037 50.8305L21.9216 48.6595Z"
              fill="#ECFD06" />
            <path d="M86.4697 31.3685L66.4119 36.7467L66.994 38.9178L87.0518 33.5395L86.4697 31.3685Z" fill="#ECFD06" />
            <path d="M23.9595 54.3296L5.97534 64.7128L7.09922 66.6594L25.0834 56.2762L23.9595 54.3296Z"
              fill="#ECFD06" />
            <path d="M81.8283 20.9174L63.8459 31.3037L64.9702 33.2501L82.9526 22.8638L81.8283 20.9174Z"
              fill="#ECFD06" />
            <path d="M27.3951 59.2618L12.709 73.9581L14.2989 75.547L28.985 60.8506L27.3951 59.2618Z" fill="#ECFD06" />
            <path d="M74.6367 12.0461L59.9475 26.725L61.5364 28.3149L76.2255 13.636L74.6367 12.0461Z" fill="#ECFD06" />
            <path d="M65.3825 5.31086L55.0024 23.2969L56.9492 24.4204L67.3293 6.43439L65.3825 5.31086Z"
              fill="#ECFD06" />
            <path d="M31.9648 63.1682L21.5847 81.1542L23.5315 82.2777L33.9116 64.2917L31.9648 63.1682Z"
              fill="#ECFD06" />
            <path d="M37.4104 65.7386L32.0356 85.7974L34.2068 86.3791L39.5815 66.3203L37.4104 65.7386Z"
              fill="#ECFD06" />
            <path d="M54.7051 1.21169L49.3269 21.2695L51.498 21.8517L56.8762 1.79383L54.7051 1.21169Z" fill="#ECFD06" />
          </g>
          <defs>
            <clipPath id="clip0_6_116">
              <rect width="87.5812" height="87.5812" fill="white" transform="translate(0.671875)" />
            </clipPath>
          </defs>
        </svg>
      </div>
      <h3>At the intersection of business, law, engineering, and geoscience, the KBH Energy Center delivers a unique,
        interdisciplinary perspective on the evolving energy landscape.</h3>

      <p class="copy-xl">This collaboration among UT Austin’s McCombs School of Business, School of Law, Cockrell School
        of
        Engineering, and Jackson School of Geosciences, allows the Center to offer students a comprehensive view of
        energy and enrich the energy dialogue on campus and beyond.
      </p>
    </div>
  </div>
</section>

<?php
  require get_template_directory() . '/inc/block-end.php';
?>
