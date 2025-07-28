<?php
$blockRootClasses = 'block-events';
if (!empty($block['align'])) {
  $blockRootClasses .= ' align' . $block['align'];
}
require get_template_directory() . '/inc/block-start.php';

$current_date = date('Y-m-d');
$grid_item = get_field('grid_item');
$events_per_page = get_field('events_per_page') ?: '-1';
$source_type = get_field('source_type');
$featured_event = get_field('featured_event');
$event = [];

// Exit entire block if no featured event is selected
if (empty($featured_event)) {
  require get_template_directory() . '/inc/block-end.php';
  return;
}

// Collect events excluding featured
if ($source_type === 'custom') {
  while (have_rows('select_event')) {
    the_row();
    $event_id = get_sub_field('event');
    if ($event_id && $event_id != $featured_event) {
      $event[] = $event_id;
    }
  }
} elseif ($source_type === 'by-types') {
  $event_types = get_field('event_types');
  $args = [
    'post_type' => 'events',
    'posts_per_page' => $events_per_page,
    'orderby' => 'meta_value',
    'order' => 'DESC',
    'meta_key' => 'start_date',
    'post__not_in' => [$featured_event],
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
    'posts_per_page' => $events_per_page,
    'post_status' => 'publish',
    'meta_key' => 'start_date',
    'orderby' => 'meta_value',
    'order' => 'ASC',
    'post__not_in' => [$featured_event],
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
    'posts_per_page' => $events_per_page,
    'order' => 'DESC',
    'meta_key' => 'start_date',
    'post__not_in' => [$featured_event],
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


  <!-- Featured Event -->
 <?php if (!empty($featured_event)): ?>
  <?php
    $featured_event_id = $featured_event; // Avoid variable conflict

    $start_date     = get_field('start_date', $featured_event_id);
    $end_date       = get_field('end_date', $featured_event_id);
    $terms          = get_the_terms($featured_event_id, 'event_types');
    $internal_link  = get_permalink($featured_event_id);
    $external_link  = get_field('external_link', $featured_event_id);
    $permalink      = !empty($external_link) ? $external_link : $internal_link;
  ?>
  <div class="content-over-showcase mb-4">
    <div class="content-over-showcase__inner has-overlay">
      <div class="image-block">
        <div class="image-ratio image-ratio--16-9">
          <?php if (has_post_thumbnail($featured_event_id)): ?>
            <?php echo wp_get_attachment_image(get_post_thumbnail_id($featured_event_id), 'full', false, ['class' => 'full', 'alt' => get_the_title($featured_event_id)]); ?>
          <?php else: ?>
            <img src="<?php echo get_template_directory_uri(); ?>/assets/img/placeholder-event.png" class="img-fluid" alt="<?php echo get_the_title($featured_event_id); ?>">
          <?php endif; ?>
        </div>
      </div>

      <div class="showcase-content">
        <div class="showcase-content__inner">
          <h3 class="text-white mb-2"><?php echo esc_html(get_the_title($featured_event_id)); ?></h3>
          <div class="about-event mb-2">
            <ul class="list-reset mb-2">
              <?php if ($start_date): ?>
                <li>
                  <div class="icon-wrap">
                    <?php get_template_part('template-parts/svgs/svg-icon', 'event-calender'); ?>
                  </div>
                  <p class="text-white"><?php echo esc_html(get_formatted_event_date($start_date, $end_date)); ?></p>
                </li>
              <?php endif; ?>

              <?php if (!empty($terms) && !is_wp_error($terms)): ?>
                <li>
                  <div class="icon-wrap">
                    <?php get_template_part('template-parts/svgs/svg-icon', 'job'); ?>
                  </div>
                  <p class="text-white"><?php echo esc_html(implode(', ', wp_list_pluck($terms, 'name'))); ?></p>
                </li>
              <?php endif; ?>
            </ul>

            <p class="text-white">
              <?php 
                $post_content = apply_filters('the_content', get_post_field('post_content', $featured_event_id));
                $bio = wp_trim_words(wp_strip_all_tags($post_content), 50, '...');
                echo $bio;
              ?>
            </p>

            <div class="btn-wrapper">
              <a href="<?php echo esc_url($permalink); ?>" class="btn btn-primary">
                <?php _e('LEARN MORE', 'kbh'); ?>
                <span class="icon-wrap">
                  <?php get_template_part('template-parts/svgs/svg-icon', 'arrow-right-small'); ?>
                </span>
              </a>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
<?php endif; ?>


    <!-- Events List -->
    <?php if (!empty($event)): ?>
      <div class="row gy-4">
        <?php foreach ($event as $event_id):
          $title = get_the_title($event_id);
          $start_date = get_field('start_date', $event_id);
          $end_date = get_field('end_date', $event_id);
          $internal_link = get_permalink($event_id);
          $external_link = get_field('external_link', $event_id);
          $permalink = !empty($external_link) ? $external_link : $internal_link;
          $is_external = !empty($external_link);
        ?>
          <div class="<?php echo esc_attr($grid_item); ?>">
            <div class="events-card__inner">
              <a href="<?php echo esc_url($permalink); ?>" <?php echo $is_external ? 'target="_blank" rel="noopener noreferrer"' : ''; ?>>
                <div class="card__image pos-rel">
                  <div class="image-ratio image-ratio--square">
                    <?php if (has_post_thumbnail($event_id)): ?>
                      <?php echo wp_get_attachment_image(get_post_thumbnail_id($event_id), 'full', false, ['alt' => $title]); ?>
                    <?php else: ?>
                      <img src="<?php echo get_template_directory_uri(); ?>/assets/img/placeholder-event.png"
                        class="img-fluid" alt="<?php echo esc_attr($title); ?>">
                    <?php endif; ?>
                  </div>
                </div>
              </a>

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
                    $term_names = wp_list_pluck($terms, 'name');
                    echo '<div class="event-date"><div class="icon-wrap">';
                    get_template_part('template-parts/svgs/svg-icon', 'job');
                    echo '</div><span class="date-text">' . esc_html(implode(', ', $term_names)) . '</span></div>';
                  }
                  ?>

                  <div class="event-content">
                    <?php
                    $full_bio = apply_filters('the_content', get_post_field('post_content', $event_id));
                    $bio_trimmed = wp_trim_words(wp_strip_all_tags($full_bio), 25, '...');
                    echo $bio_trimmed;
                    ?>
                  </div>

                  <div class="btn-wrapper mt-auto">
                    <a href="<?php echo esc_url($permalink); ?>" class="text-uppercase" <?php echo $is_external ? 'target="_blank" rel="noopener noreferrer"' : ''; ?>>
                      Learn More
                      <span class="icon-wrap adjust-icon ms-2">
                        <?php get_template_part('/template-parts/svgs/svg-icon-arrow', 'right-small'); ?>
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
