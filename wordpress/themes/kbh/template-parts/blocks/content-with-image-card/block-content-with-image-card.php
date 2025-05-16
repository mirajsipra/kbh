<?php
$blockRootClasses = 'block-content-with-image-card';
if (!empty($block['align'])) {
    $blockRootClasses .= ' align' . $block['align'];
}

require get_template_directory() . '/inc/block-start.php';

$heading = get_field('heading');
$image = get_field('image');
$description = get_field('description');
$tagline = get_field('tagline');
$button = get_field('button');
$overlap_section = get_field('overlap_section') ? 'has-negative-margin' : '';
?>
<section class="image-with-content-card <?php echo esc_attr($overlap_section); ?>">
  <div class="container">

    <?php if (!empty($image)): ?>
    <div class="image-wrapper">
      <div class="image-ratio image-ratio--square">
        <?php echo wp_get_attachment_image($image, 'full', false, ['alt' => esc_attr($heading)]); ?>
      </div>
    </div>
    <?php endif; ?>

    <div class="description-block text-center">
      <div class="description-block__inner">
        <?php if (!empty($heading)): ?>
        <h6 class="mb-3 text-white"><?php echo esc_html($heading); ?></h6>
        <?php endif; ?>
        <?php if (!empty($description)): ?>
        <p class="text-white"><?php echo wp_kses_post($description); ?></p>
        <?php endif; ?>

        <?php if (!empty($tagline)): ?>
        <p class="tagline mt-4 text-white"><?php echo $tagline; ?></p>
        <?php endif; ?>

        <?php if (!empty($button) && !empty($button['url'])): ?>
        <a href="<?php echo esc_url($button['url']); ?>" class="btn btn-outline-yellow"
          <?php echo $button['target'] === '_blank' ? 'target="_blank" rel="noopener noreferrer"' : ''; ?>>
          <?php echo esc_html($button['title']); ?>
        </a>
        <?php endif; ?>
      </div>

    </div>
  </div>
</section>

<?php require get_template_directory() . '/inc/block-end.php'; ?>
