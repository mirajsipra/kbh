<?php

$hero_title = get_field('events_archive_hero_title', 'option');
$featured_event = get_field('events_archive_featured_event', 'option');

if ($hero_title) {
    get_template_part('/template-parts/partials/events/hero', null, ['hero_title' => $hero_title]);
}

if ($featured_event) {
    get_template_part('/template-parts/partials/events/featured-event', null, ['featured_event' => $featured_event]);
}
?>
<section class="upcoming-events">
    <div class="container">
        <div class="upcoming-events__tabs">
            <nav>
                <div class="nav nav-tabs" id="nav-tab" role="tablist">
                    <button class="nav-link active" id="upcoming-tab" data-bs-toggle="tab" data-bs-target="#upcoming"
                        type="button" role="tab" aria-controls="nav-home" aria-selected="true"><?php echo __('Upcoming Events'); ?></button>
                    <button class="nav-link" id="past-tab" data-bs-toggle="tab" data-bs-target="#past" type="button"
                        role="tab" aria-controls="nav-profile" aria-selected="false" tabindex="-1"><?php echo __('Past Events'); ?></button>
                </div>
            </nav>
            <div class="tab-content" id="nav-tabContent">
                <!-- Upcoming Events Tab -->
                <div class="tab-pane fade show active" id="upcoming" role="tabpanel" aria-labelledby="upcoming-tab"
                    tabindex="0">
                    <div class="row gy-4">
                        <?php
                        $paged = get_query_var('paged') ? get_query_var('paged') : 1;
                        $upcoming_events = new WP_Query([
                            'post_type' => 'events',
                            'post_status' => 'publish',
                            'meta_key' => 'start_date',
                            'orderby' => 'meta_value',
                            'posts_per_page' => 9,
                            'paged' => $paged,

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
                        ]);

                        if ($upcoming_events->have_posts()):
                            while ($upcoming_events->have_posts()):
                                $upcoming_events->the_post();
                                get_template_part('template-parts/partials/events/event', 'card');

                            endwhile;
                        else:
                            echo '<p>No upcoming events found.</p>';
                        endif;
                        wp_reset_postdata();
                        echo '<div class="pagination-wrapper d-flex justify-content-center mt-4">';

                        if ($upcoming_events->found_posts > 9) {
                            echo paginate_links([
                                'total' => $upcoming_events->max_num_pages,
                                'current' => $paged,
                                'prev_text' => '&laquo;',
                                'next_text' => '&raquo;',
                                'mid_size' => 2,
                                'type' => 'list', // Outputs a <ul>
                            ]);
                        }
                        ?>
                    </div>

                    </div>
                </div>

                <!-- Past Events Tab -->
                <div class="tab-pane fade" id="past" role="tabpanel" aria-labelledby="past-tab" tabindex="0">
                    <div class="row gy-4">
                        <?php
                        // Query for Past Events
                        $past_paged = get_query_var('past_paged') ? get_query_var('past_paged') : 1;
                        $past_paged = isset($_GET['past_paged']) ? max(1, intval($_GET['past_paged'])) : 1;

                        $past_events = new WP_Query([
                            'post_type' => 'events',
                            'orderby' => 'meta_value',
                            'posts_per_page' => 9,
                            'paged' => $past_paged,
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
                        ]);

                        if ($past_events->have_posts()):
                            while ($past_events->have_posts()):
                                $past_events->the_post();

                                get_template_part('template-parts/partials/events/event', 'card');

                            endwhile;
                        else:
                            echo '<p>No past events found.</p>';
                        endif;
                        wp_reset_postdata();

                        // Pagination
                        if ($past_events->found_posts > 9) {
                        echo '<div class="pagination-wrapper d-flex justify-content-center mt-4">';
                        $big = 999999999; 
                            echo paginate_links([
                                'base' => get_post_type_archive_link('events') . '%_%',
                                'format' => '?past_paged=%#%',
                                'current' => $past_paged,
                                'total' => $past_events->max_num_pages,
                                'prev_text' => __('«'),
                                'next_text' => __('»'),
                                'type' => 'list', 
                            ]);
                        }
                        ?>
                    </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>