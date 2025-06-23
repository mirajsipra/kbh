<?php
$poster_image = get_field('poster_image');
$featured_video = get_field('video');
$title = get_field('title');
$description = get_field('description');

// Set default poster if not provided
$poster_image = $poster_image ? $poster_image : get_template_directory_uri() . '/assets/img/default-poster.png';
?>

<?php if ($featured_video): ?>
<section class="content-with-video">
  <div class="content-with-video__inner">
    <div class="video-block">
      <div class="media-wrapper image-ratio image-ratio--square">
        <video src="<?php echo esc_url($featured_video); ?>" poster="<?php echo esc_url($poster_image); ?>" controls playsinline muted loop></video>
      </div>
      <div class="video-caption">
        <a href="#" class="btn btn-outline-white text-uppercase">
          <div class="icon-wrapper adjust-icon">
            <?php get_template_part('template-parts/svgs/svg-icon', 'video-play'); ?>
          </div>
          <?php echo esc_html__('PLAY VIDEO', 'kbh'); ?>
        </a>
      </div>
    </div>
  </div>
</section>
<?php endif; ?>

<?php if ($title || $description): ?>
<section class="about-students">
  <div class="container">
    <div class="about-students__inner">
      <div class="title-block">
        <?php if ($title): ?>
          <h3 class="text-white"><?php echo esc_html($title); ?></h3>
        <?php endif; ?>

        <?php if ($description): ?>
          <p><?php echo $description; ?></p>
        <?php endif; ?>
      </div>
    </div>
  </div>
</section>
<?php endif; ?>
