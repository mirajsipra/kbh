<?php
$blockRootClasses = 'block-banner-image';

if (!empty($block['align'])) {
  $blockRootClasses .= ' align' . $block['align'];
}

require get_template_directory() . '/inc/block-start.php';

$type = get_field('type');
$image_id = get_field('image');
$video_type = get_field('video_type');
$video_url = get_field('video_url');
$upload_video = get_field('upload_video');
?>

<section class="generic-banner">
  <div class="media-wrapper">
    <div class="image-ratio image-ratio--16-9">

      <?php if ($type === 'image' && $image_id): ?>
        <?php echo wp_get_attachment_image($image_id, 'full'); ?>

      <?php elseif ($type === 'video'): ?>
        <?php
          $video_src = '';
          if ($video_type === 'upload' && $upload_video) {
            $video_src = esc_url($upload_video);
          } elseif ($video_type === 'url' && $video_url) {
            $video_src = esc_url($video_url);
          }
        ?>
        <?php if ($video_src): ?>
          <video autoplay playsinline muted loop src="<?php echo $video_src; ?>"></video>
        <?php endif; ?>
      <?php endif; ?>

    </div>
  </div>
</section>

<?php require get_template_directory() . '/inc/block-end.php'; ?>
