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
$chart_title = get_field('chart_title');

// Initialize arrays to store chart data
$labels = [];
$percentages = [];
$colors = [];

if (have_rows('chart_data')) {
    while (have_rows('chart_data')) {
        the_row();
        $labels[] = get_sub_field('name');
        $percentages[] = get_sub_field('percentage');
        $colors[] = get_sub_field('color');
    }
}
?>

<section class="students-stats">
  <div class="container">
    <div class="title-block mb-5">
      <?php if($heading) : ?>
        <h3 class="text-dark"><?php echo esc_html($heading); ?></h3>
      <?php endif; ?> 

      <?php if ($description) : ?>
        <p class="text-dark"><?php echo ($description) ?></p>
      <?php endif; ?>
    </div>

    <?php if($chart_title) : ?>
      <div class="chart-title text-dusty-blue"><?php echo esc_html($chart_title); ?></div>
    <?php endif; ?> 

    <div class="chart-container">
      <canvas id="myChart"></canvas>
      <div id="chartCenterLabel" class="chart-center-label"><?php echo esc_html($percentages[1] ?? '1'); ?>%</div>
    </div>

    <?php if (!empty($labels)) : ?>
      <div class="custom-legend mt-4">
        <?php foreach ($labels as $index => $label): ?>
          <?php if($label) : ?>
          <div class="legend-item" data-index="<?php echo esc_attr($index); ?>">
            <span class="legend-color" style="background-color:<?php echo esc_attr($colors[$index]); ?>"></span>
            <?php echo esc_html($label); ?>
          </div>
          <?php endif; ?>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>
  </div>
</section>

<script>
  const chartLabels = <?php echo json_encode($labels); ?>;
  const chartData = <?php echo json_encode($percentages); ?>;
  const chartColors = <?php echo json_encode($colors); ?>;
</script>

<?php require get_template_directory() . '/inc/block-end.php'; ?>
