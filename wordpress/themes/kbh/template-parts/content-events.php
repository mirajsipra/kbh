<?php
/**
 * Template part for displaying single media posts.
 *
 * @package kbh
 */


$show_sponsors = get_field('show_sponsors');
$show_awards = get_field('show_awards');
$show_partner_with_us = get_field('show_partner_with_us');
?>

<article id="post-<?php the_ID(); ?>" <?php post_class(); ?> role="article" itemscope
    itemtype="https://schema.org/Article">
    <?php

    get_template_part('template-parts/partials/events/single/single-detail');

    get_template_part('template-parts/partials/events/single/content-with-carousel');
    
    if ($show_sponsors) {
        get_template_part('template-parts/partials/events/single/our-sponsor');
    }
    if ($show_awards) {
        get_template_part('template-parts/partials/events/single/awards');
    }
    if ($show_partner_with_us) {
        get_template_part('template-parts/partials/events/single/sponsorship');
    }

    ?>
</article>