<?php
$blockRootClasses = 'block-student-groups';
if (!empty($block['align'])) {
  $blockRootClasses .= ' align' . $block['align'];
}

require get_template_directory() . '/inc/block-start.php';

$bg_color = get_field('background_color');
$show_border = get_field('show_border');
$border = ($show_border) ? 'border-container' : '' ;
$logo_image = get_field('logo_image');
?>

<section class="student-orgs <?php echo esc_attr($bg_color); ?>">
  <div class="container">
    <div class="student-orgs__content-wrapper <?php echo esc_attr($border); ?>">

      <?php if ($logo_image): ?>
        <div class="student-orgs__logo">
          <?php echo wp_get_attachment_image($logo_image, 'full', false); ?>
        </div>
      <?php endif; ?>

      <?php 
      if (have_rows('content_with_image')): 
         while (have_rows('content_with_image')): the_row();
            $heading = get_sub_field('heading');
            $description = get_sub_field('description');
            $button = get_sub_field('button');
            $content_image = get_sub_field('image'); // per-row image
            $reverse_column = get_sub_field('reverse_column');
            $reverse = $reverse_column ? 'flex-lg-row-reverse' : '';
          ?>
          <div class="row content-with-image__row align-items-center <?php echo esc_attr($reverse); ?>">
            <?php if ($content_image): ?>
            <div class="col-lg-6">
              <div class="image-wrapper">
                <div class="image-ratio image-ratio--square">
                    <?php echo wp_get_attachment_image($content_image, 'full', false, ['class' => 'full', 'alt' => esc_attr($heading)]); ?>
                </div>
              </div>
            </div>
            <?php endif; ?>
            <div class="col-lg-6">
              <div class="content-block text-white">
                <?php if ($heading): ?>
                  <h6><?php echo esc_html($heading); ?></h6>
                <?php endif; ?>

                <?php if ($description): ?>
                  <p class="copy-lg"><?php echo $description; ?></p>
                <?php endif; ?>

                <?php if ($button): ?>
                  <div class="btn-wrapper">
                    <a href="<?php echo esc_url($button['url']); ?>" 
                       class="btn btn-outline-slate-blue" 
                       <?php if ($button['target']) echo 'target="' . esc_attr($button['target']) . '"'; ?>>
                      <?php echo esc_html($button['title']); ?>
                    </a>
                  </div>
                <?php endif; ?>
              </div>
            </div>
          </div>
        <?php endwhile; ?>
      <?php endif; ?>

    </div>
  </div>
</section>

<?php require get_template_directory() . '/inc/block-end.php'; ?>
