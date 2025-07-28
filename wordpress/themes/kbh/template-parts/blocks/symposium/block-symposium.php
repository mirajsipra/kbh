<?php
$blockRootClasses = 'block-media';

if (!empty($block['align'])) {
  $blockRootClasses .= ' align' . $block['align'];
}

require get_template_directory() . '/inc/block-start.php';

$image       = get_field('image');
$heading     = get_field('heading');
$description = get_field('description');
$button      = get_field('button');
?>

<section class="content-over-showcase symposium">
  <div class="container">
    <div class="content-over-showcase__inner has-overlay">

      <?php if ($image): ?>
        <div class="image-block">
          <div class="image-ratio image-ratio--16-9">
            <?php echo wp_get_attachment_image($image, 'full', false, ['class' => 'full']); ?>
          </div>
        </div>
      <?php endif; ?>

      <div class="showcase-content">
        <div class="showcase-content__inner">
          <?php if ($heading): ?>
            <h3 class="text-white mb-2"><?php echo esc_html($heading); ?></h3>
          <?php endif; ?>

          <?php if ($description): ?>
            <div class="about-event mb-2">
              <p class="text-white"><?php echo $description; ?></p>
          <?php endif; ?>

          <?php if (!empty($button) && !empty($button['url']) && !empty($button['title'])): ?>
            <div class="btn-wrapper">
              <a href="<?php echo esc_url($button['url']); ?>" 
                 class="btn btn-primary" 
                 <?php echo (!empty($button['target']) ? 'target="_blank"' : ''); ?>>
                <?php echo esc_html($button['title']); ?>
                <span class="icon-wrap">
                  <?php get_template_part('template-parts/svgs/svg-icon', 'arrow-right-small'); ?>
                </span>
              </a>
            </div>
          <?php endif; ?>
            </div> <!-- close about-event -->
        </div>
      </div>

    </div>
  </div>
</section>

<?php require get_template_directory() . '/inc/block-end.php'; ?>
