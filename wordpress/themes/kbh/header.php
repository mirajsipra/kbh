<?php
/**
 * The header for our theme.
 *
 * This is the template that displays all of the <head> section and everything up until <div id="content">
 *
 * @link https://developer.wordpress.org/themes/basics/template-files/#template-partials
 *
 * @package kbh
 */

?><!DOCTYPE html>
<html class="no-js" <?php language_attributes(); ?>>

<head>
  <meta charset="<?php bloginfo('charset'); ?>">
  <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
  <link rel="profile" href="http://gmpg.org/xfn/11">
  <?php the_field('code_in_header_area', 'option'); ?>
  <?php wp_head(); ?>
  <script>(function (H) { H.className = H.className.replace(/\bno-js\b/, 'js') })(document.documentElement)</script>
  <?php /* Detect if JavaScript is enabled and change class in html element */ ?>
  <?php theme_rich_snippets(); ?>
</head>

<body <?php if (defined('WP_DEBUG') && true === WP_DEBUG) {
  body_class('show-screen-size');
} else {
  body_class();
} ?>>
  <?php the_field('code_after_body_opening_tag', 'option'); ?>
  <!--[if lt IE 11]>
<div class="browserupgrade"><?php the_field('notice_for_outdated_browsers', 'option'); ?></div>
<![endif]-->

  <div class="l-outline">

    <header class="site-header">
      <div class="container-fluid">
        <nav class="navbar navbar-expand-lg py-0">
          <div class="row align-items-center flex-grow-1">
            <div class="col-9 col-lg-3">
              <a href="<?php echo get_site_url(); ?>" class="site-logo d-block">
                <?php get_template_part('template-parts/svgs/svg-icon', 'header-logo'); ?>
              </a>
            </div>
            <div class="col-3 col-lg-9">
              <div class="site-header__nav d-flex align-items-center justify-content-end">
                <div class="navbar--inner d-flex align-items-center">
                  <button class="navbar-toggler" type="button" data-bs-toggle="collapse"
                    data-bs-target="#siteNavigation" aria-controls="navbarNavAltMarkup" aria-expanded="false"
                    aria-label="Toggle navigation">
                    <span></span>
                    <span></span>
                    <span></span>
                  </button>
                  <div class="collapse navbar-collapse justify-content-end w-100 text-charcoal-blue"
                    id="siteNavigation">
                    <div class="navbar-nav-wrapper d-lg-flex align-items-lg-center h-100">

                      <div class="desktop-menu d-none d-lg-block">
                        <?php
                        if (has_nav_menu('primary')) {
                          echo wp_nav_menu(
                            [
                              'theme_location' => 'primary',
                              'menu_class' => 'navbar-nav',
                              'container' => 'ul',
                            ]
                          );
                        }
                        ?>
                      </div>
                      <div class="mobile-menu d-lg-none d-block">
                        <?php
                        if (has_nav_menu('mobile')) {
                          echo wp_nav_menu(
                            [
                              'theme_location' => 'mobile',
                              'menu_class' => 'navbar-nav',
                              'container' => false,
                              'walker' => new Walker_Mobile_Menu(),
                            ]
                          );
                        }
                        ?>
                    <!-- <ul class="navbar-nav">
                          <li class="nav-item dropdown">
                            <a href="#" class="nav-link">About</a>
                            <a class="dropdown-toggle adjust-icon" role="button" data-bs-toggle="dropdown"
                              aria-expanded="false">
                              <svg xmlns="http://www.w3.org/2000/svg" width="17" height="18" viewBox="0 0 17 18"
                                fill="none">
                                <line x1="8.5" y1="0.439453" x2="8.5" y2="17.4395" stroke="#BF5700" />
                                <line x1="17" y1="8.93945" y2="8.93945" stroke="#BF5700" />
                              </svg>
                            </a>
                            <ul class="dropdown-menu">
                              <li><a class="dropdown-item" href="#">Action</a></li>
                              <li><a class="dropdown-item" href="#">Another action</a></li>
                              <li><a class="dropdown-item" href="#">Something else here</a></li>
                            </ul>
                          </li>
                          <li class="nav-item dropdown">
                            <a href="#" class="nav-link">students</a>
                            <a class="dropdown-toggle adjust-icon" role="button" data-bs-toggle="dropdown"
                              aria-expanded="false">
                              <svg xmlns="http://www.w3.org/2000/svg" width="17" height="18" viewBox="0 0 17 18"
                                fill="none">
                                <line x1="8.5" y1="0.439453" x2="8.5" y2="17.4395" stroke="#BF5700" />
                                <line x1="17" y1="8.93945" y2="8.93945" stroke="#BF5700" />
                              </svg>
                            </a>
                            <ul class="dropdown-menu">
                              <li><a class="dropdown-item" href="#">Action</a></li>
                              <li><a class="dropdown-item" href="#">Another action</a></li>
                              <li><a class="dropdown-item" href="#">Something else here</a></li>
                            </ul>
                          </li>
                        </ul>  -->
                      </div>
                      <?php

                      if ($button = get_field('header_button', 'option')) {
                        $target = ($button['target']) ? 'target="_blank"' : '';
                        echo '<div class="site-header__cta">';
                        echo '<a href="' . $button['url'] . '" class="btn btn-primary" ' . $target . '>' . $button['title'] . '</a>';
                        echo '</di>';
                      }
                      ?>

                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </nav>
      </div>
    </header>

    <main id="content" class="relative">