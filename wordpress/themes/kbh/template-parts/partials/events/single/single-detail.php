<?php

   $start_date = get_field('start_date');
   $end_date = get_field('end_date');
   $location = get_field('location');
   $external_url = get_field('external_url');

?>

<?php if (has_post_thumbnail()): ?>
    <section class="event-featured-image">
        <div class="image-wrapper">
                <figure class="image-ratio image-ratio--16-9">
                    <?php
                    the_post_thumbnail('full', [
                        'alt' => get_the_title(),
                        'class' => 'img-fluid',
                        'loading' => 'lazy',
                        'decoding' => 'async'
                    ]);
                    ?>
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
                <li>
                    <p class="font-medium"><?php echo $location; ?></p>
                </li>
                 <?php endif; ?>
            </ul>
        </div>
            <div id="toggleContent" class="toggle-content text-dark copy-lg mt-4">
             <?php
             $full_bio     = apply_filters('the_content', get_post_field('post_content'));
             $bio_trimmed  = wp_trim_words(wp_strip_all_tags($full_bio), 20, '...');
             echo '<div class="full-bio">' . $full_bio . '</div>'; 
             ?>

            </div>
        </div>

        <div class="btn-wrapper text-center">
            <a href="javascript:void(0)" id="toggleBtn" class="btn btn-outline-primary text-uppercase">view all details</a>
        </div>
    </div>
</section>