<?php
$blockRootClasses = 'block-students-stats';
if (!empty($block['align'])) {
  $blockRootClasses .= ' align' . $block['align'];
}

require get_template_directory() . '/inc/block-start.php';

$sub_heading = get_field('sub_heading');
$heading = get_field('heading');
$description = get_field('description');
$button = get_field('button'); 
$background_color = get_field('background_color'); 
 
?>
<section class="students-stats">
  <div class="container">
    <div class="title-block mb-5">
      <h3 class="text-dark">A Diverse Student-Wide Education Program</h3>
      <p class="text-dark">The Energy Management Minor (EMM) has welcome students from across five UT schools, making it
        one of the most
        diverse programs at the University.</p>
    </div>
    <!-- Chart Section -->
    <div class="chart-title">5 UNIVERSITY OF TEXAS SCHOOLS</div>
    <div class="chart-container">
      <canvas id="myChart"></canvas>
    </div>
  </div>
</section>

<?php require get_template_directory() . '/inc/block-end.php'; ?>