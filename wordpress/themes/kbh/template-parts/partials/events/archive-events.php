<?php

$hero_title = get_field('events_archive_hero_title', 'option');
$featured_event = get_field('events_archive_featured_event', 'option');
$hide_footer_gradiant = get_field('events_archive_hide_footer_gradiant');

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
                        type="button" role="tab" aria-controls="nav-home" aria-selected="true">Upcoming Events</button>
                    <button class="nav-link" id="past-tab" data-bs-toggle="tab" data-bs-target="#past" type="button"
                        role="tab" aria-controls="nav-profile" aria-selected="false" tabindex="-1">Past Events</button>
                </div>
            </nav>
            <div class="tab-content" id="nav-tabContent">
                <!-- Upcoming Events Tab -->
                <div class="tab-pane fade show active" id="upcoming" role="tabpanel" aria-labelledby="upcoming-tab"
                    tabindex="0">
                    <div class="row gy-4">
                        <?php
                        $upcoming_events = new WP_Query([
                            'post_type' => 'events',
                            'post_status' => 'publish',
                            'meta_key' => 'start_date',
                            'orderby' => 'meta_value',
                            'order' => 'DESC', // Change to 'ASC' for upcoming events to appear first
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
                        ?>
                    </div>
                </div>

                <!-- Past Events Tab -->
                <div class="tab-pane fade" id="past" role="tabpanel" aria-labelledby="past-tab" tabindex="0">
                    <div class="row gy-4">
                        <?php
                        // Query for Past Events
                        $past_events = new WP_Query([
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
                        ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>