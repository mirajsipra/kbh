<?php
$hero_title = get_field('media_archive_hero_title', 'option');
$featured_media = get_field('media_archive_featured_media', 'option');

// Get all media types terms
$media_types = get_terms([
  'taxonomy' => 'media_types',
  'hide_empty' => true,
]);

$custom_tab_names = [
  'article' => 'Read',
  'podcast' => 'Listen',
  'video' => 'Watch',
];

// Get current tab and its page
$current_tab = isset($_GET['tab']) ? sanitize_text_field($_GET['tab']) : 'featured';
$paged = isset($_GET['page']) ? max(1, intval($_GET['page'])) : 1;
?>

<section class="media">
  <div class="container">
    <?php if ($hero_title): ?>
      <div class="title-block">
        <h2 class="text-charcoal-blue"><?php echo esc_html($hero_title); ?></h2>
      </div>
    <?php endif; ?>

    <div class="media__tabs-block">
      <ul class="nav nav-tabs mb-5 list-reset" id="mediaTab" role="tablist">
        <li class="nav-item" role="presentation">
          <a class="nav-link <?php echo $current_tab === 'featured' ? 'active' : ''; ?>"
            href="?tab=featured"><?php _e('FEATURED', 'kbh'); ?></a>
        </li>
        <?php foreach ($media_types as $term):
          $tab_name = $custom_tab_names[$term->slug] ?? $term->name; ?>
          <li class="nav-item" role="presentation">
            <a class="nav-link <?php echo $current_tab === $term->slug ? 'active' : ''; ?>"
              href="?tab=<?php echo esc_attr($term->slug); ?>"><?php echo esc_html($tab_name); ?></a>
          </li>
        <?php endforeach; ?>
      </ul>

      <div class="tab-content" id="mediaTabContent">
        <!-- Featured Tab -->
        <?php if ($current_tab === 'featured'): ?>
          <div class="tab-pane fade show active" id="featured-tab-pane" role="tabpanel">
            <div class="media__cards-block">
              <?php
                if ($featured_media) {
                  get_template_part('/template-parts/partials/media/featured-media', null, ['featured_media' => $featured_media]);
                }
                ?>
              <div class="row gy-4">
                <?php

                $args = [
                  'post_type' => 'media',
                  'posts_per_page' => 6,
                  'paged' => $paged,
                  'post_status' => 'publish',
                ];
                $featured_query = new WP_Query($args);

                if ($featured_query->have_posts()):
                  while ($featured_query->have_posts()):
                    $featured_query->the_post();
                    get_template_part('template-parts/partials/media/media', 'card');
                  endwhile;
                  wp_reset_postdata();
                else:
                  echo '<p>No media found.</p>';
                endif;
                ?>
              </div>
            </div>
            <?php if ($featured_query->found_posts > 6): ?>
              <div class="pagination-wrapper">
                <?php
                echo paginate_links([
                  'format' => '?tab=featured&page=%#%',
                  'current' => $paged,
                  'total' => $featured_query->max_num_pages,
                  'prev_text' => __('«'),
                  'next_text' => __('»'),
                  'type' => 'list', 
                ]);
                ?>
              </div>
            <?php endif; ?>
          </div>
        <?php endif; ?>

        <!-- Dynamic Media Type Tabs -->
        <?php foreach ($media_types as $term):
          if ($current_tab === $term->slug): ?>
            <div class="tab-pane fade show active" id="tab-<?php echo esc_attr($term->slug); ?>-pane" role="tabpanel">
              <div class="media__cards-block">
                <div class="row gy-4">
                  <?php
                  $args = [
                    'post_type' => 'media',
                    'posts_per_page' => 6,
                    'paged' => $paged,
                    'post_status' => 'publish',
                    'tax_query' => [
                      [
                        'taxonomy' => 'media_types',
                        'field' => 'slug',
                        'terms' => $term->slug,
                      ],
                    ],
                  ];
                  $term_query = new WP_Query($args);

                  if ($term_query->have_posts()):
                    while ($term_query->have_posts()):
                      $term_query->the_post();
                      get_template_part('template-parts/partials/media/media', 'card');
                    endwhile;
                    wp_reset_postdata();
                  else:
                    echo '<p>No media found for ' . esc_html($term->name) . '.</p>';
                  endif;
                  ?>
                </div>
              </div>
              <?php if ($term_query->found_posts > 6): ?>
                <div class="pagination-wrapper">
                  <?php
                  echo paginate_links([
                    'format' => '?tab=' . esc_attr($term->slug) . '&page=%#%',
                    'current' => $paged,
                    'total' => $term_query->max_num_pages,
                    'prev_text' => __('«'),
                    'next_text' => __('»'),
                    'type' => 'list',
                  ]);
                  ?>
                </div>
              <?php endif; ?>
            </div>
          <?php endif; endforeach; ?>
      </div>
    </div>
  </div>
</section>