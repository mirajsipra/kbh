<?php
$blockRootClasses = 'block-title-with-description';

if (!empty($block['align'])) {
  $blockRootClasses .= ' align' . esc_attr($block['align']);
}

require get_template_directory() . '/inc/block-start.php';

$section_class = get_field('section_class');
$content_alignment = get_field('content_alignment');
$title            = get_field('title');
$description      = get_field('description');
$button           = get_field('button');
?>

<section class="title-with-description <?php echo esc_attr($section_class); ?>" aria-label="<?php echo $title; ?>">
  <div class="container">
    <div class="title-with-description__block small-container <?php echo esc_attr($content_alignment); ?>">
      
      <?php if ($title) : ?>
          <h2 class="mb-4 pb-2 text-dark"><?php echo esc_html($title); ?></h2>
      <?php endif; ?>

      <?php if ($description) : ?>
        <p class="text-dark"><?php echo $description; ?></p>
      <?php endif; ?>

      <?php if (!empty($button) && !empty($button['url']) && !empty($button['title'])): 
        $target = !empty($button['target']) && $button['target'] === '_blank' ? ' target="_blank" rel="noopener noreferrer"' : '';
      ?>
        <div class="button-wrapper mt-5">
          <a href="<?php echo esc_url($button['url']); ?>" class="btn btn-primary"<?php echo $target; ?>>
            <?php echo esc_html($button['title']); ?>
          </a>
        </div>
      <?php endif; ?>

    </div>
  </div>
</section>

<?php
require get_template_directory() . '/inc/block-end.php';
?>
