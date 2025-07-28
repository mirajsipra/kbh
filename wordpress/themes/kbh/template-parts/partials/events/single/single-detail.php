<?php

   $featured_video = get_field('featured_video');
   $start_date = get_field('start_date');
   $end_date = get_field('end_date');
   $location = get_field('location');
   $view_all_details_url = get_field('view_all_details_url');
   $external_url = get_field('external_url');

?>


   <?php if ($featured_video || has_post_thumbnail()): ?>
  <section class="event-featured-image">
    <div class="image-wrapper">
      <figure class="image-ratio image-ratio--16-9">
        <?php if ($featured_video): ?>
          <video src="<?php echo esc_url($featured_video); ?>" 
                 autoplay
                 playsinline 
                 muted 
                 preload="metadata"
                 class="img-fluid">
            Your browser does not support the video tag.
          </video>
        <?php elseif (has_post_thumbnail()): ?>
          <?php
          the_post_thumbnail('full', [
            'alt' => get_the_title(),
            'class' => 'img-fluid',
            'loading' => 'lazy',
            'decoding' => 'async'
          ]);
          ?>
        <?php endif; ?>
      </figure>
    </div>
  </section>
<?php endif; ?>


<section class="event-detail-info">
    <div class="container">
        <div class="title-block">
            <h2 class="text-dark"><?php the_title(); ?></h2>
                <div class="reservation text-center">
                
                   
            <ul class="list-reset">
                <?php if ($start_date):
                    $date = get_formatted_event_date($start_date, $end_date);
                ?>
                  <li><p class="font-bold"><?php echo esc_html($date); ?></p></li>
                <?php endif; ?>
                <?php if ($location): ?>
                 <li><p class="font-medium"><?php echo $location; ?></p></l>
                 <?php endif; ?>
            </ul>
        </div>
        <div id="toggleContent" class="toggle-content text-dark copy-lg mt-4">
            <?php
              $full_bio     = apply_filters('the_content', get_post_field('post_content'));
              //$bio_trimmed  = wp_trim_words(wp_strip_all_tags($full_bio), 20, '...');
              echo '<div class="full-bio">' . $full_bio . '</div>'; 
            ?>
        </div>
        </div>
        <?php if ($view_all_details_url) : ?>
        <div class="btn-wrapper text-center">
            <a href="<?php echo $view_all_details_url; ?>"  class="btn btn-outline-primary text-uppercase" target="_blank"><?php echo __('view all details', 'kbh'); ?></a>
        </div>
        <?php endif; ?>
    </div>
</section>