<?php
if (have_rows('social_media_profiles', 'option')) {
    echo '<div class="social-block"><ul class="list-reset d-flex">';
    while (have_rows('social_media_profiles', 'option')) {
        the_row();
        $icon = get_sub_field('icon');
        $link = get_sub_field('link');
        $target = get_sub_field('open_in_the_new_window') ? 'target="_blank"' : '';

        echo '<li><a href="' . esc_url($link) . '"' . $target . '>';
        echo get_template_part('template-parts/svgs/svg-icon', $icon);
        echo '</a></li>';
    }
    echo '</ul></div>';
}
?>