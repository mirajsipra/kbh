<?php
$blockRootClasses = 'block-events';
if (!empty($block['align'])) {
  $blockRootClasses .= ' align' . $block['align'];
}
require get_template_directory() . '/inc/block-start.php';

$current_date = date('Y-m-d');
$grid_item = get_field('grid_item');
$event_per_page = get_field('event_per_page') ?: '-1';
$source_type = get_field('source_type');
$event = [];
if ($source_type === 'custom') {
  while (have_rows('select_event')) {
    the_row();
    $event[] = get_sub_field('event');
  }
} elseif ($source_type === 'by-types') {
  $event_types = get_field('event_types');
  $args = [
    'post_type' => 'events',
    'posts_per_page' => $event_per_page,
    'orderby' => 'meta_value',
    'order' => 'DESC',
    'meta_key' => 'start_date',
    'tax_query' => [
      [
        'taxonomy' => 'event_types',
        'field' => 'term_id',
        'terms' => $event_types
      ]
    ]
  ];
  $event_query = new WP_Query($args);
  while ($event_query->have_posts()) {
    $event_query->the_post();
    $event[] = get_the_ID();
  }
  wp_reset_postdata();
} elseif ($source_type === 'upcomming') {
  $args = [
    'post_type' => 'events',
    'posts_per_page' => $event_per_page,
    'post_status' => 'publish',
    'meta_key' => 'start_date',
    'orderby' => 'meta_value',
    'order' => 'DESC',
    'meta_query' => [
      'relation' => 'OR',
      [
        'key' => 'start_date',
        'value' => date('Ymd'),
        'compare' => '>=',
        'type' => 'NUMERIC',
      ],
      [
        'key' => 'end_date',
        'value' => date('Ymd'),
        'compare' => '>=',
        'type' => 'NUMERIC',
      ],
    ],
  ];
  $event_query = new WP_Query($args);
  while ($event_query->have_posts()) {
    $event_query->the_post();
    $event[] = get_the_ID();
  }
  wp_reset_postdata();
} else {
  $args = [
    'post_type' => 'events',
    'orderby' => 'meta_value',
    'order' => 'DESC',
    'meta_key' => 'start_date',
    'meta_query' => [
      'relation' => 'AND',
      [
        'key' => 'start_date',
        'value' => date('Ymd'),
        'compare' => '<',
        'type' => 'NUMERIC',
      ],
      [
        'key' => 'end_date',
        'value' => date('Ymd'),
        'compare' => '<',
        'type' => 'NUMERIC',
      ],
    ],
  ];
  $event_query = new WP_Query($args);
  while ($event_query->have_posts()) {
    $event_query->the_post();
    $event[] = get_the_ID();
  }
  wp_reset_postdata();
}
?>

<section class="upcoming-events">
  <div class="container">
    <div class="title-block">
      <?php if ($sub_heading = get_field('sub_heading')): ?>
        <span class="heading-label mb-4 pb-1"><?php echo esc_html($sub_heading); ?></span>
      <?php endif; ?>

      <?php if ($heading = get_field('heading')): ?>
        <h3 class="text-dark mb-4 pb-1"><?php echo esc_html($heading); ?></h3>
      <?php endif; ?>

      <?php if ($button = get_field('button')): ?>
        <div class="btn-wrapper">
          <a href="<?php echo esc_url($button['url']); ?>" class="btn btn-md btn-outline-primary" <?php echo $button['target'] ? 'target="_blank"' : ''; ?>>
            <?php echo esc_html($button['title']); ?>
          </a>
        </div>
      <?php endif; ?>
    </div>

    <?php if (!empty($event)): ?>
      <div class="row gy-4">
        <?php foreach ($event as $event_id):
          $permalink = get_permalink($event_id);
          $title = get_the_title($event_id);
          $start_date = get_field('start_date', $event_id);
          $end_date = get_field('end_date', $event_id);
          ?>
          <div class="<?php echo esc_attr($grid_item); ?>">
            <div class="events-card__inner">
             <a href="<?php echo esc_url($permalink); ?>">
              <?php if (has_post_thumbnail($event_id)): ?>
                <div class="card__image pos-rel">
                  <div class="image-ratio image-ratio--square">
                    <?php echo wp_get_attachment_image(get_post_thumbnail_id($event_id), 'full', false, ['class' => 'full']); ?>
                  </div>
                </div>
              </a>
              <?php endif; ?>

              <div class="card-content">
                <div class="card-content__inner">
                  <h6 class="text-charcoal-blue font-normal"><?php echo esc_html($title); ?></h6>

                  <?php if ($start_date):
                    $date = get_formatted_event_date($start_date, $end_date);
                    ?>
                    <div class="event-date">
                      <div class="icon-wrap">
                        <?php get_template_part('template-parts/svgs/svg-icon', 'event-calender'); ?>
                      </div>
                      <span class="date-text"><?php echo esc_html($date); ?></span>
                    </div>
                  <?php endif; ?>
                  <?php
                    $terms = get_the_terms($event_id, 'event_types');
                    if (!empty($terms) && !is_wp_error($terms)) {
                      $term_names = wp_list_pluck($terms, 'name'); // Extract names only
                      echo '<div class="event-date"><div class="icon-wrap">';
                      get_template_part('template-parts/svgs/svg-icon', 'job');
                      echo '</div>';
                      echo '<span class="date-text">' . esc_html(implode(', ', $term_names)) . '</span></div>';
                    }
                    ?>

                  <div class="event-content">
                    <?php echo apply_filters('the_content', get_post_field('post_content', $event_id)); ?>
                  </div>
                  <div class="btn-wrapper mt-auto">
                    <a href="<?php echo esc_url($permalink); ?>" class="text-uppercase">Learn More
                      <span class="icon-wrap adjust-icon ms-2">
                        <svg xmlns="http://www.w3.org/2000/svg" width="10" height="9" viewBox="0 0 10 9" fill="none">
                          <path d="M9.35355 4.79301C9.54882 4.59774 9.54882 4.28116 9.35355 4.0859L6.17157 0.903919C5.97631 0.708657 5.65973 0.708657 5.46447 0.903919C5.2692 1.09918 5.2692 1.41576 5.46447 1.61103L8.29289 4.43945L5.46447 7.26788C5.2692 7.46314 5.2692 7.77972 5.46447 7.97499C5.65973 8.17025 5.97631 8.17025 6.17157 7.97499L9.35355 4.79301ZM0 4.43945L0 4.93945H9V4.43945V3.93945H0L0 4.43945Z" fill="currentColor"/>
                        </svg>
                      </span>
                    </a>
                  </div>
                </div>
              </div>
              </div>
          </div>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>
  </div>
</section>

<?php require get_template_directory() . '/inc/block-end.php'; ?>