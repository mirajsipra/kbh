<?php
$blockRootClasses = 'block-hero';

if (!empty($block['align'])) {
  $blockRootClasses .= ' align' . $block['align'];
}

$heading = get_field('title');
$description = get_field('description');
$button = get_field('button');
$background_color = get_field('background_color');

require get_template_directory() . '/inc/block-start.php';
?>
<section class="hero-inner <?php echo esc_attr($background_color); ?>">
  <div class="container">
    <div class="content-block text-center">

      <?php if (!empty($heading)): ?>
        <div class="title-block text-white">
          <h1><?php echo esc_html($heading); ?></h1>
        </div>
      <?php endif; ?>
      
      <?php if (!empty($description)): ?>
        <p class="copy-lg mt-4 text-white">
          <?php echo $description; ?>
        </p>
      <?php endif; ?>

      <?php if (!empty($button) && is_array($button)):
        $button_url = esc_url($button['url']);
        $button_title = esc_html($button['title']);
        $button_target = !empty($button['target']) ? 'target="' . esc_attr($button['target']) . '"' : '';
        ?>
        <div class="btn-wrapper">
          <a href="<?php echo $button_url; ?>" <?php echo $button_target; ?> class="btn btn-primary">
            <?php echo $button_title; ?>
          </a>
        </div>
      <?php endif; ?>
    </div>
  </div>
</section>

<?php
require get_template_directory() . '/inc/block-end.php';
?>