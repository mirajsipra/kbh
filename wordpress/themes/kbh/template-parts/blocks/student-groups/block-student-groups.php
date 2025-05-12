<?php
$blockRootClasses = 'block-student-groups';
if (!empty($block['align'])) {
  $blockRootClasses .= ' align' . $block['align'];
}

require get_template_directory() . '/inc/block-start.php';
?>

<section class="student-orgs bg-dark">
  <div class="container">
    <div class="student-orgs__content-wrapper">
      <div class="student-orgs__logo">
        <img src="<?php echo get_template_directory_uri(); ?>/assets/img/student-orgs-logo.png" alt="">
      </div>
      <div class="row content-with-image__row align-items-center">
        <div class="col-lg-6">
          <div class="image-wrapper">
            <div class="image-ratio image-ratio--square">
            <img src="http://kbh.local/wp-content/uploads/2025/04/54377584192_870c4c1117_k-1.png" class="full" alt="">
            </div>
          </div>
        </div>
        <div class="col-lg-6">
          <div class="content-block text-white">
            <h6>UTexas Energy</h6>
            <p class="copy-lg">UTEXAS Energy is a pioneering student-run club at UT Austin dedicated to cultivating a deep understanding and passion for energy trading. This club bridges the gap between academic knowledge and real-world trading practices by providing a platform for learning, innovation, and professional development.</p>
            <div class="btn-wrapper">
              <a href="#" class="btn btn-outline-slate-blue">READ MORE</a>
            </div>
          </div>
        </div>
      </div>
      <div class="row content-with-image__row align-items-center flex-lg-row-reverse">
        <div class="col-lg-6">
          <div class="image-wrapper">
            <div class="image-ratio image-ratio--square">
            <img src="http://kbh.local/wp-content/uploads/2025/04/54377584192_870c4c1117_k-1.png" class="full" alt="">
            </div>
          </div>
        </div>
        <div class="col-lg-6">
          <div class="content-block text-white">
            <h6>UTexas Energy</h6>
            <p class="copy-lg">UTEXAS Energy is a pioneering student-run club at UT Austin dedicated to cultivating a deep understanding and passion for energy trading. This club bridges the gap between academic knowledge and real-world trading practices by providing a platform for learning, innovation, and professional development.</p>
            <div class="btn-wrapper">
              <a href="#" class="btn btn-outline-slate-blue">READ MORE</a>
            </div>
          </div>
        </div>
      </div>
      <div class="row content-with-image__row align-items-center">
        <div class="col-lg-6">
          <div class="image-wrapper">
            <div class="image-ratio image-ratio--square">
            <img src="http://kbh.local/wp-content/uploads/2025/04/54377584192_870c4c1117_k-1.png" class="full" alt="">
            </div>
          </div>
        </div>
        <div class="col-lg-6">
          <div class="content-block text-white">
            <h6>UTexas Energy</h6>
            <p class="copy-lg">UTEXAS Energy is a pioneering student-run club at UT Austin dedicated to cultivating a deep understanding and passion for energy trading. This club bridges the gap between academic knowledge and real-world trading practices by providing a platform for learning, innovation, and professional development.</p>
            <div class="btn-wrapper">
              <a href="#" class="btn btn-outline-slate-blue">READ MORE</a>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>
<?php

require get_template_directory() . '/inc/block-end.php'; ?>
