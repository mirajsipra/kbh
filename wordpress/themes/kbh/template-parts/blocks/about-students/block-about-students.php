<?php
$blockRootClasses = 'block-about-students';
if (!empty($block['align'])) {
  $blockRootClasses .= ' align' . $block['align'];
}

require get_template_directory() . '/inc/block-start.php';

$sub_heading = get_field('sub_heading');
$heading = get_field('heading');
$description = get_field('description');
$images = get_field('images'); 
$media_type = get_field('type'); // (swiper or video)
$video_type = get_field('video_type'); // (url or upload)
$video_url = get_field('video_url');
$upload_video = get_field('upload_video');
?>

<section class="about-students">
  <div class="container">
    <div class="about-students__inner">
      
      <div class="title-block">
        <?php if ($sub_heading) : ?>
          <span class="heading-label text-primary text-uppercase"><?php echo esc_html($sub_heading); ?></span>
        <?php endif; ?>
        <?php if ($heading) : ?>
          <h3 class="text-white"><?php echo esc_html($heading); ?></h3>
        <?php endif; ?>
        <?php if ($description) : ?>
          <p><?php echo esc_html($description); ?></p>
        <?php endif; ?>
      </div>

      <?php if ($media_type === 'swiper' && !empty($images) && is_array($images)) : ?>
        <div class="about-students__carousel-block">
          <div class="swiper students-swiper">
            <div class="swiper-wrapper">
              <?php foreach ($images as $image_id) : ?>
                <?php if ($image_id) : ?>
                  <div class="swiper-slide">
                    <div class="image-ratio image-ratio--square">
                      <?php echo wp_get_attachment_image($image_id, 'medium_large', false, ['alt' => esc_attr($heading)]); ?>
                    </div>
                  </div>
                <?php endif; ?>
              <?php endforeach; ?>
            </div>
            <?php if (count($images) > 1) : ?>
              <div class="swiper-pagination"></div>
            <?php endif; ?>
          </div>
        </div>

      <?php elseif ($media_type === 'video') : ?>
        <div class="about-students__video-block">
          <div class="video-wrapper image-ratio image-ratio--square">
            <?php if ($video_type === 'upload' && $upload_video): ?>
              <video playsinline webkit-playsinline loop muted autoplay controls>
                <source src="<?php echo esc_url($upload_video); ?>" type="video/mp4">
                Your browser does not support the video tag.
              </video>
            <?php elseif ($video_type === 'youtube' && $video_url): ?>
              <iframe src="https://www.youtube.com/embed/<?php echo esc_attr(youtube_id_from_url($video_url)); ?>" frameborder="0" allowfullscreen></iframe>
            <?php endif; ?>
          </div>
        </div>
      <?php endif; ?>

    </div>
  </div>
</section>

<?php
require get_template_directory() . '/inc/block-end.php';
?>
