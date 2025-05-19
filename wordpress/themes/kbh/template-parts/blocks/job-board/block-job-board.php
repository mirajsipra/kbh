<?php
$blockRootClasses = 'block-media';
if (!empty($block['align'])) {
  $blockRootClasses .= ' align' . $block['align'];
}

require get_template_directory() . '/inc/block-start.php';

// Get all job types (taxonomy: job-type)
$job_types = get_terms([
  'taxonomy' => 'job-type',
  'hide_empty' => true,
]);

 $section_class = get_field('section_class'); 
 $link = get_field('want_to_list_your_job'); 

?>

<section class="job-board <?php echo esc_attr($section_class); ?>">
  <div class="container">
    <div class="job-board__tabs">
      <div class="job-board__tabs__nav">
        <!-- All Tab -->
        <ul class="nav nav-pills justify-content-start" id="jobBoardTabs" role="tablist">
          <li class="nav-item" role="presentation">
            <button class="nav-link active" id="tab-all" data-bs-toggle="pill" data-bs-target="#tab-content-all"
              type="button" role="tab" aria-controls="tab-content-all" aria-selected="true">All</button>
          </li>
  
          <!-- Dynamic Job Types -->
          <?php foreach ($job_types as $index => $term): ?>
            <li class="nav-item" role="presentation">
              <button class="nav-link" id="tab-<?php echo $term->slug; ?>" data-bs-toggle="pill"
                data-bs-target="#tab-content-<?php echo $term->slug; ?>" type="button" role="tab"
                aria-controls="tab-content-<?php echo $term->slug; ?>" aria-selected="false">
                <?php echo esc_html($term->name); ?>
              </button>
            </li>
          <?php endforeach; ?>
        </ul>
  
        <div class="right-text">
          <p>WANT TO LIST YOUR JOB? <a href="<?php echo esc_url($link); ?>" class="text-primary"> SUBMIT IT HERE</a></p>
        </div>
      </div>
      <!-- Tabs -->

      <!-- Tab Content -->
      <div class="tab-content" id="jobBoardTabsContent">
        <div class="tab-pane fade show active" id="tab-content-all" role="tabpanel" aria-labelledby="tab-all">
          <?php
          $args = [
            'post_type' => 'job',
            'post_status' => 'publish',
            'orderby' => 'date',
            'order' => 'DESC',
          ];
          $query = new WP_Query($args);
          if ($query->have_posts()):
            while ($query->have_posts()): $query->the_post();
              get_template_part('template-parts/partials/job/job-loop');
            endwhile;
            wp_reset_postdata();
          else:
            echo '<p>No jobs found.</p>';
          endif;
          ?>
        </div>

        <!-- Jobs by Type -->
        <?php foreach ($job_types as $term): ?>
          <div class="tab-pane fade" id="tab-content-<?php echo $term->slug; ?>" role="tabpanel"
            aria-labelledby="tab-<?php echo $term->slug; ?>">
            <?php
            $args = [
              'post_type' => 'job',
              'post_status' => 'publish',
              'orderby' => 'date',
              'order' => 'DESC',
              'tax_query' => [
                [
                  'taxonomy' => 'job-type',
                  'field' => 'slug',
                  'terms' => $term->slug,
                ],
              ],
            ];
            $query = new WP_Query($args);
            if ($query->have_posts()):
              while ($query->have_posts()): $query->the_post();
                get_template_part('template-parts/partials/job/job-loop');
              endwhile;
              wp_reset_postdata();
            else:
              echo '<p>No jobs found for this category.</p>';
            endif;
            ?>
          </div>
        <?php endforeach; ?>
      </div>
    </div>
  </div>
</section>
