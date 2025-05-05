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
    'video'   => 'Watch',
];
?>
<section class="media">
  <div class="container">
    <?php if ($hero_title) : ?>
      <div class="title-block">
        <h2 class="text-charcoal-blue"><?php echo esc_html($hero_title); ?></h2>
      </div>
    <?php endif; ?>

    <div class="media__tabs-block">
      <ul class="nav nav-tabs mb-5 list-reset" id="mediaTab" role="tablist">
        <li class="nav-item" role="presentation">
          <button class="nav-link active" id="featured-tab" data-bs-toggle="tab" data-bs-target="#featured-tab-pane"
            type="button" role="tab" aria-controls="featured-tab-pane" aria-selected="true">FEATURED</button>
        </li>
        <?php foreach ($media_types as $term) :  $tab_name = $custom_tab_names[$term->slug] ?? $term->name; ?>
          <li class="nav-item" role="presentation">
            <button class="nav-link" id="tab-<?php echo esc_attr($term->slug); ?>" data-bs-toggle="tab"
              data-bs-target="#tab-<?php echo esc_attr($term->slug); ?>-pane" type="button" role="tab"
              aria-controls="tab-<?php echo esc_attr($term->slug); ?>-pane" aria-selected="false">
              <?php echo esc_html($tab_name); ?>
            </button>
          </li>
        <?php endforeach; ?>
      </ul>

      <div class="tab-content" id="mediaTabContent">
        <!-- Featured Tab -->
        <div class="tab-pane fade show active" id="featured-tab-pane" role="tabpanel" aria-labelledby="featured-tab" tabindex="0">
          <div class="media__cards-block">
            <div class="row gy-4">
              <?php
              // Display featured media if set
              if ($featured_media) {
                  get_template_part('/template-parts/partials/media/featured-media', null, ['featured_media' => $featured_media]);
              }

              // Query all media posts
              $args = [
                  'post_type' => 'media',
                  'posts_per_page' => -1, // Change as needed
                  'post_status' => 'publish',
              ];
              $featured_query = new WP_Query($args);

              if ($featured_query->have_posts()) :
                  while ($featured_query->have_posts()) : $featured_query->the_post();
                    get_template_part('template-parts/partials/media/media', 'card');
                  endwhile;
                  wp_reset_postdata();
              else :
                  echo '<p>No media found.</p>';
              endif;
              ?>
            </div>
          </div>
          <!-- Pagination could go here -->
        </div>

        <!-- Dynamic Media Type Tabs -->
        <?php foreach ($media_types as $term) : ?>
          <div class="tab-pane fade" id="tab-<?php echo esc_attr($term->slug); ?>-pane" role="tabpanel"
            aria-labelledby="tab-<?php echo esc_attr($term->slug); ?>" tabindex="0">
            <div class="media__cards-block">
              <div class="row gy-4">
                <?php
                $args = [
                    'post_type' => 'media',
                    'posts_per_page' => 6, // Adjust as needed
                    'post_status' => 'publish',
                    'tax_query' => [
                        [
                            'taxonomy' => 'media_types',
                            'field'    => 'slug',
                            'terms'    => $term->slug,
                        ],
                    ],
                ];
                $term_query = new WP_Query($args);

                if ($term_query->have_posts()) :
                    while ($term_query->have_posts()) : $term_query->the_post();
                      get_template_part('template-parts/partials/media/media', 'card');
                    endwhile;
                    wp_reset_postdata();
                else :
                    echo '<p>No media found for ' . esc_html($term->name) . '.</p>';
                endif;
                ?>
              </div>
            </div>
          </div>
        <?php endforeach; ?>
      </div>
    </div>
  </div>
</section>
