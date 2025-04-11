<?php
$blockRootClasses = 'block-banner-image';

if (!empty($block['align'])) {
  $blockRootClasses .= ' align' . $block['align'];
}

require get_template_directory() . '/inc/block-start.php';
?>
<section class="generic-banner">
  <div class="media-wrapper">
    <div class="image-ratio image-ratio--16-9">
      <video autoplay playsinline muted loop src="<?php echo get_template_directory_uri(); ?>/assets/img/generic-banner--video.mp4"></video>
    </div>
  </div>
</section>
<?php
  require get_template_directory() . '/inc/block-end.php';
?>