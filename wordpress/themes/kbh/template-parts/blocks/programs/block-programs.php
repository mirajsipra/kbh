<?php
$blockRootClasses = 'block-students-stats';
if (!empty($block['align'])) {
  $blockRootClasses .= ' align' . $block['align'];
}

require get_template_directory() . '/inc/block-start.php';
?>

<section class="admissions">
  <div class="container">
    <div class="title-block">
      <span class="heading-label">
        Apply for the Program
      </span>
      <h3 class="text-dark">Join the 2025 Summer Cohort</h3>
      <p class="text-dark copy-lg">Every year the Energy Management Minor (EMM) hosts up to XX students into the
        program. We
        welcome all to apply!
      </p>
    </div>
    <div class="row">
      <div class="col-md-6 col-lg-3">
        <div class="card">
          <div class="card__image pos-rel">
            <div class="image-ratio image-ratio--square">
              <img src="<?php echo get_template_directory_uri(); ?>/assets/img/admissions-card-image-1.png" alt="">
            </div>
          </div>
          <div class="card-content">
            <div class="card-content__inner">
              <h6 class="text-dark">UT Energy Week</h6>
              <p class="text-dark">All enrolled UT students are eligible to participate</p>
            </div>
          </div>
        </div>
      </div>
      <div class="col-md-6 col-lg-3">
        <div class="card">
          <div class="card__image pos-rel">
            <div class="image-ratio image-ratio--square">
              <img src="<?php echo get_template_directory_uri(); ?>/assets/img/admissions-card-image-2.png" alt="">
            </div>
          </div>
          <div class="card-content">
            <div class="card-content__inner">
              <h6 class="text-dark">A unique experience</h6>
              <p class="text-dark">Spend the summer outside the classroom participating in treks throughout Texas</p>
            </div>
          </div>
        </div>
      </div>
      <div class="col-md-6 col-lg-3">
        <div class="card">
          <div class="card__image pos-rel">
            <div class="image-ratio image-ratio--square">
              <img src="<?php echo get_template_directory_uri(); ?>/assets/img/admissions-card-image-3.png" alt="">
            </div>
          </div>
          <div class="card-content">
            <div class="card-content__inner">
              <h6 class="text-dark">Explore exciting projects</h6>
              <p class="text-dark">Tour solar farms, power plants, oil rigs, & more</p>
            </div>
          </div>
        </div>
      </div>
      <div class="col-md-6 col-lg-3">
        <div class="card">
          <div class="card__image pos-rel">
            <div class="image-ratio image-ratio--square">
              <img src="<?php echo get_template_directory_uri(); ?>/assets/img/admissions-card-image-4.png" alt="">
            </div>
          </div>
          <div class="card-content">
            <div class="card-content__inner">
              <h6 class="text-dark">Learn and connect</h6>
              <p class="text-dark">Meet potential employers & expand your network</p>
            </div>
          </div>
        </div>
      </div>
    </div>
    <div class="btn-wrapper text-center">
      <a href="#" class="btn btn-outline-black">APPLY NOW</a>
    </div>
  </div>
</section>
<?php require get_template_directory() . '/inc/block-end.php'; ?>