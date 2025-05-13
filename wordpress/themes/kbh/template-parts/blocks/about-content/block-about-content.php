<?php
$blockRootClasses = 'block-about-content';

if (!empty($block['align'])) {
  $blockRootClasses .= ' align' . $block['align'];
}
require get_template_directory() . '/inc/block-start.php';
$heading = get_field('heading');
$description = get_field('description');

if ($heading || $description) :
?>

<section class="about-content">
  <div class="container">
    <div class="about-content__inner">
      <?php if ($heading) : ?>
      <div class="icon-wrapper">
        <?php get_template_part('template-parts/svgs/svg-icon', 'sunbrust'); ?>
      </div>
      <h3><?php echo $heading; ?></h3>
      <?php endif; ?>
      <?php if ($description) : ?>
      <p class="copy-xl"><?php echo $description; ?></p>
      <?php endif; ?>
    </div>
  </div>
</section>

<?php
  endif;
  require get_template_directory() . '/inc/block-end.php';
?>
