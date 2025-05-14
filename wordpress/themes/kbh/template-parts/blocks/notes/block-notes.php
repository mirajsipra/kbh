<?php
$blockRootClasses = 'block-notes';
if (!empty($block['align'])) {
  $blockRootClasses .= ' align' . $block['align'];
}

require get_template_directory() . '/inc/block-start.php';

// ACF fields
$sub_heading = get_field('sub_heading');
$heading = get_field('heading');
$description = get_field('description');
$notes = get_field('notes'); // repeater
$bg_class = get_field('background_color'); // e.g. 'bg-dusty-blue'

?>

<section class="notes <?php echo esc_attr($bg_class); ?>">
  <div class="container">
    <div class="notes__title text-center">
      <?php if ($sub_heading): ?>
        <span class="heading-label text-white m-0"><?php echo esc_html($sub_heading); ?></span>
      <?php endif; ?>
      
      <?php if ($heading): ?>
        <h4 class="text-white mt-2"><?php echo esc_html($heading); ?></h4>
      <?php endif; ?>
  
    </div>

    <?php if (have_rows('notes')): ?>
      
        <?php while (have_rows('notes')): the_row(); 
          $note_title = get_sub_field('title');
          $note_desc = get_sub_field('description');
        ?>
          <div class="notes-block text-center text-white">
            <?php if ($note_title): ?>
              <h6><?php echo esc_html($note_title); ?></h6>
            <?php endif; ?>
            <?php if ($note_desc): ?>
              <p><?php echo $note_desc; ?></p>
            <?php endif; ?>
          </div>
        <?php endwhile; ?>
    <?php endif; ?>
  </div>
</section>

<?php require get_template_directory() . '/inc/block-end.php'; ?>
