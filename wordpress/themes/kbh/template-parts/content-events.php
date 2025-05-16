<?php
/**
 * Template part for displaying single media posts.
 *
 * @package kbh
 */

$hide_video_section = get_field('hide_video_section');
$hide_sponsors = get_field('hide_sponsors');
$hide_awards = get_field('hide_awards');
$hide_partner_with_us = get_field('hide_partner_with_us');
?>

<article id="post-<?php the_ID(); ?>" <?php post_class(); ?> role="article" itemscope
    itemtype="https://schema.org/Article">
    <?php

    get_template_part('template-parts/partials/events/single/single-detail');
    
    if (!$hide_video_section) {
        get_template_part('template-parts/partials/events/single/content-with-video');
    }
    if (!$hide_sponsors) {
        get_template_part('template-parts/partials/events/single/our-sponsor');
    }
    if (!$hide_awards) {

        get_template_part('template-parts/partials/events/single/awards');
    }
    if (!$hide_partner_with_us) {
        get_template_part('template-parts/partials/events/single/sponsorship');
    }

    ?>
</article>