<?php
/**
 * Template part for displaying single media posts.
 *
 * @package kbh
 */

$company = get_field('company', get_the_ID());
$location = get_field('location', get_the_ID());
?>

<article id="post-<?php the_ID(); ?>" <?php post_class('pt-0'); ?> role="article" itemscope
    itemtype="https://schema.org/Article">
    <section class="generic-content">

        <div class="generic-content__inner">
            <header class="title-block">
                <h1 class="text-black font-demi" itemprop="headline"><?php the_title(); ?></h1>
                <div class="text-with-link">
                    <p class="text-black"><?php echo esc_html(strip_tags(get_the_excerpt())); ?></p>
                </div>
            </header>

            <div class="media-content-detail" itemprop="articleBody">
                <div class="category-tag">
                    <div class="icon-wrapper">
                        <?php get_template_part('template-parts/svgs/svg-icon', 'job'); ?>
                    </div>
                    <?php
                    $terms = get_the_terms(get_the_ID(), 'job-type');
                    $term_name = $terms && !is_wp_error($terms) ? $terms[0]->name : '';
                    ?>
                    <span class="font-normal"><?php echo esc_html($term_name); ?></span>
                </div>
                <div class="text-block-wrapper">
                    <?php if ($company): ?>
                        <p class="name mb-2"><?php echo esc_html($company); ?></p>
                    <?php endif; ?>
                    <?php if ($location): ?>
                        <p class="designation"><?php echo esc_html($location); ?></p>
                    <?php endif; ?>
                </div>
                <?php the_content(); ?>
            </div>

        </div>
    </section>
</article>