<?php
/**
 * Template Name: Page connect
 *
 * This is the template that displays all pages by default.
 * Please note that this is the WordPress construct of pages
 * and that other 'pages' on your WordPress site may use a
 * different template.
 *
 * @link https://codex.wordpress.org/Template_Hierarchy
 *
 * @package kbh
 */

get_header(); ?>

<section class="contact-us">
  <div class="container">
    <div class="row gy-5">
      <div class="col-md-6 col-lg-4">
        <div class="form-block">
          <h6 class="text-dark font-demi">Join the Newsletter</h6>
          <form class="contact-us__form">
              <input type="text" class="form-control" placeholder="Enter your email address">
              <div class="submit-button-wrapper mt-2">
                <button type="submit" class="btn btn-dark text-uppercase">Submit</button>
              </div>
          </form>
        </div>
      </div>
       <div class="col-md-6 col-lg-4">
        <div class="form-block">
          <h6 class="text-dark font-demi">Reach out to talk</h6>
          <form class="contact-us__form">
              <input type="text" class="form-control mb-2" name="userName" placeholder="Your name" aria-label="Your name">
              <input type="text" class="form-control mb-2" placeholder="Your email address" aria-label="Email">
              <textarea name="" id="" class="form-control" placeholder="Message (optional)" name="message"></textarea>
              <div class="submit-button-wrapper mt-3">
                <button type="submit" class="btn btn-dark text-uppercase">Submit</button>
              </div>
          </form>
        </div>
      </div>

      <div class="col-md-6 col-lg-4">
        <div class="form-block">
          <h6 class="text-dark font-demi mb-3">Press/Media Inquiries</h6>
          <p class="text-light">Please contact Molly Dannenmaier, Director of Publicity and External Communications.</p>
          <div class="btn-wrapper mt-3">
            <a href="#" class="btn btn-dark">EMAIL</a>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<div class="spacer"></div>
<?php get_footer(); ?>
