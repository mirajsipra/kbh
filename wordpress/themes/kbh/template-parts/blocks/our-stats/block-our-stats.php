<?php
$blockRootClasses = 'block-our-stats';

if (!empty($block['align'])) {
  $blockRootClasses .= ' align' . $block['align'];
}

require get_template_directory() . '/inc/block-start.php';
$sub_heading = get_field('sub_heading');
$heading = get_field('heading');
$description = get_field('description');
?>

<section class="our-stats">
  <div class="container">
    <?php if ($sub_heading || $heading || $description): ?>
      <div class="title-block">
        <?php if ($sub_heading): ?>
          <span class="heading-label"><?php echo esc_html($sub_heading); ?></span>
        <?php endif; ?>
        <?php if ($heading): ?>
          <h3><?php echo esc_html($heading); ?></h3>
        <?php endif; ?>
        <?php if ($description): ?>
          <p><?php echo esc_html($description); ?></p>
        <?php endif; ?>
      </div>
    <?php endif; ?>

    <?php if (have_rows('stats')): ?>
      <div class="stats-main-wrapper">
        <div class="row">
          <?php while (have_rows('stats')): the_row(); 
            $number = get_sub_field('number');
            $title = get_sub_field('title');
            $sign = get_sub_field('sign');

            // Determine the suffix
            $suffix = '';
            if ($sign === 'plus') {
              $suffix = '+';
            } elseif ($sign === 'percentage') {
              $suffix = '%';
            }
          ?>
            <div class="col">
              <div class="stats-block">
                <h2 data-target="<?php echo esc_html($number); ?>"><?php echo esc_html($number); ?><span><?php echo esc_html($suffix); ?></span></h2>
                <div class="ctg-text">
                  <p class="text-uppercase"><?php echo esc_html($title); ?></p>
                </div>
              </div>
            </div>
          <?php endwhile; ?>
        </div>
      </div>
    <?php endif; ?>
  </div>
</section>

<?php require get_template_directory() . '/inc/block-end.php'; ?>
