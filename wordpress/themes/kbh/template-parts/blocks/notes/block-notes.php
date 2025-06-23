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
$notes = get_field('notes'); 
$bg_class = get_field('background_color');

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

<section class="honors">
  <div class="container">
    <div class="title-block text-center">
      <span class="heading-label">Honors</span>
    </div>
    <div class="row gy-3 py-1">
      <div class="col-lg-6">
        <div class="honors-block">
          <p class="copy-lg">Presidential Citation Award, University of Texas at Austin, 2025</p>
        </div>
      </div>
      <div class="col-lg-6">
        <div class="honors-block">
          <p class="copy-lg">Center for American and International Law Great Leaders Award, 2022</p>
        </div>
      </div>
      <div class="col-lg-6">
        <div class="honors-block">
          <p class="copy-lg">DFW World Affairs Council Award for Leadership in International Relations, 2020</p>
        </div>
      </div>
      <div class="col-lg-6">
        <div class="honors-block">
          <p class="copy-lg">UT Business School Hall of Fame, 2019</p>
        </div>
      </div>
      <div class="col-lg-6">
        <div class="honors-block">
          <p class="copy-lg">American Institute for Medical and Biological Engineering Congressional Champion, 2014</p>
        </div>
      </div>
      <div class="col-lg-6">
        <div class="honors-block">
          <p class="copy-lg">Southern Methodist University Literati Award, 2014</p>
        </div>
      </div>
      <div class="col-lg-6">
        <div class="honors-block">
          <p class="copy-lg">Outstanding Alumnus, University of Texas, 1995</p>
        </div>
      </div>
      <div class="col-lg-6">
        <div class="honors-block">
          <p class="copy-lg">Forbes Magazine World’s 100 Most Powerful Women, 2005</p>
        </div>
      </div>
      <div class="col-lg-6">
        <div class="honors-block">
          <p class="copy-lg">Woodrow Wilson Center Award for Public Service, 2003</p>
        </div>
      </div>
      <div class="col-lg-6">
        <div class="honors-block">
          <p class="copy-lg">Ladies Home Journal 30 Most Powerful Women in America, 2001</p>
        </div>
      </div>
    </div>
  </div>
</section>

<?php require get_template_directory() . '/inc/block-end.php'; ?>
