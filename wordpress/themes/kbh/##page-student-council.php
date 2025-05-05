<?php
/**
 * Template Name: Students Councils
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

<section class="title-with-description">
    <div class="container">
        <div class="title-with-description__block">
            <h4 class="mb-4 pb-2 text-dark font-normal">The Student Advisory Council offers a valuable opportunity for students interested in the energy industry to grow their professional networks.</h4>
            <p class="font-ligh text-dark">Members gain access to exclusive benefits, including mentorship matching, speaker lunches, and networking opportunities supporting career development. Open to both undergraduate and graduate students, the council is committed to fostering growth and leadership in the next generation of energy professionals.</p>
        </div>
    </div>
</section>

<section class="generic-image-with-content">
    <div class="container">
        <div class="row gy-lg-5 gy-4">
            <div class="col-lg-6">
                <div class="image-wrapper">
                    <div class="image-ratio image-ratio--square">
                        <img src="<?php echo get_template_directory_uri(); ?>/assets/img/generic-content-with-image.png" alt="">
                    </div>
                </div>
            </div>
            <div class="col-lg-6">
                <div class="content-block text-dark"> 
                    <span class="d-block copy-sm text-slate-blue mb-4 pb-2">Responsibilities</span>
                    <h6 class="mb-2 font-demi">Student Advisory Council members serve and support the energy learning community. </h6>
                    <p>Student Advisory Council members play an important role in supporting the Center’s student efforts. They serve as ambassadors for the Center, promoting its programs to peers and supporting engagement efforts across campus. Members participate in select events each semester, including the annual Spring Summit and Fall Energy Symposium. They also provide feedback on student-focused events and initiatives.</p>
                    <ul class="list-reset mt-4">
                        <li>Represent the KBH Energy Center as an ambassador</li>
                        <li>Participate in the KBH Energy Center events, treks, and conferences</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Reverse Direction -->
<section class="generic-image-with-content">
    <div class="container">
        <div class="row flex-lg-row-reverse gy-5">
            <div class="col-lg-6">
                <div class="image-wrapper">
                    <div class="image-ratio image-ratio--square">
                        <img src="<?php echo get_template_directory_uri(); ?>/assets/img/generic-content-with-image.png" alt="">
                    </div>
                </div>
            </div>
            <div class="col-lg-6">
                
                <div class="content-block text-dark"> 
                    <span class="d-block copy-sm text-slate-blue mb-4 pb-2">Opportunities</span>
                    <h6 class="mb-2 font-demi">Get a front row seat to what’s happening in the world of energy. </h6>
                    <p>Student Council member get to experience things like:</p>
                    <ul class="list-reset mt-4">
                        <li>Attend exclusive monthly speaker luncheons</li>
                        <li>Invitation to serve on the Associate Advisory Council for one year upon graduation (no donation required for first two years).  Contingent on student serving on the council for two years and attending monthly lunches and the Center’s Symposium</li>
                        <li>Grow your leadership skills</li>
                        <li>Connect with the KBH Center network</li>
                        <li>Get priority access to KBH Center events</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="generic-image-with-content">
    <div class="container">
        <div class="row gy-lg-5 gy-4">
            <div class="col-lg-6">
                <div class="image-wrapper">
                    <div class="image-ratio image-ratio--square">
                        <img src="<?php echo get_template_directory_uri(); ?>/assets/img/generic-content-with-image.png" alt="">
                    </div>
                </div>
            </div>
            <div class="col-lg-6">
                
                <div class="content-block text-dark"> 
                    <span class="d-block copy-sm text-slate-blue mb-4 pb-2">Responsibilities</span>
                    <h6 class="mb-2 font-demi">Student Advisory Council members serve and support the energy learning community. </h6>
                    <p>Student Advisory Council members play an important role in supporting the Center’s student efforts. They serve as ambassadors for the Center, promoting its programs to peers and supporting engagement efforts across campus. Members participate in select events each semester, including the annual Spring Summit and Fall Energy Symposium. They also provide feedback on student-focused events and initiatives.</p>
                    <ul class="list-reset mt-4">
                        <li>Represent the KBH Energy Center as an ambassador</li>
                        <li>Participate in the KBH Energy Center events, treks, and conferences</li>

                    </ul>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="join-the-council">
    <div class="container">
        <div class="join-the-council__inner bg-slate-blue text-dark-skin">
            <div class="content-block text-center">
                <span class="d-block font-medium mb-3">Join the Council</span>
                <h3 class="font-demi mb-3 pb-1">We’re currently accepting new applications</h3>
                <p class="text-dark copy-lg">Applications for undergraduate and graduate students to serve on the Student Advisory Council are open.</p>
                <div class="btn-wrapper">
                    <a href="#" class="btn btn-white text-slate-blue">APPLY NOW</a>
                </div>
            </div>
        </div>
    </div>
</section>
<div class="spacer"></div>

<?php get_footer(); ?>