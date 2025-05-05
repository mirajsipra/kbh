<?php
/**
 * Template Name: Page Media Read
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


<section class="generic-content">
  <div class="container-fluid">
    <div class="btn-wrapper breadcrumb">
      <a href="#" class="btn text-uppercase text-dark">
        <span>
          <svg xmlns="http://www.w3.org/2000/svg" width="11" height="8" viewBox="0 0 11 8" fill="none">
            <path d="M0.646447 3.64645C0.451184 3.84171 0.451184 4.15829 0.646447 4.35355L3.82843 7.53553C4.02369 7.7308 4.34027 7.7308 4.53553 7.53553C4.7308 7.34027 4.7308 7.02369 4.53553 6.82843L1.70711 4L4.53553 1.17157C4.7308 0.976311 4.7308 0.659728 4.53553 0.464466C4.34027 0.269204 4.02369 0.269204 3.82843 0.464466L0.646447 3.64645ZM1 4.5H11V3.5H1V4.5Z" fill="currentColor"/>
          </svg>
        </span>
        back to all read
      </a>
    </div>
    <div class="generic-image">
       <img src="<?php echo get_template_directory_uri(); ?>/assets/img/generic-read-image.png" alt="">
    </div>
  </div>
  <div class="generic-content__inner">
        <div class="title-block">
          <h2 class="text-black font-demi">Energy in the New Year</h2>
          <div class="text-with-link">
            <p class="text-black">UT’s KBH Energy Center hosts conversation with leading energy policy experts</p>
            <div class="btn-wrapper">
              <a href="#" class="btn btn-primary">SHARE ARTICLE</a>
            </div>
          </div>
        </div>
        <p>
          <strong>The challenge of meeting increased energy demand shaped a panel discussion hosted jointly by The University of Texas at Austin’s KBH Energy Center and Bracewell LLP Houston on Feb. 4.</strong>
          <br><br>
          The event, titled “Energy in the New Year,” was moderated by Bracewell partner Scott Segal, co-chair of the firm’s Policy Resolution Group. Former Sen. Kay Bailey Hutchison, founding member of the KBH Energy Center, gave opening remarks, advocating for an approach to energy policy that includes renewable options along with fossil fuels.
          <br><br>
          “Texas is leading the way with an ‘all of the above’ approach,” she said. “It has always led the country in oil and gas, but today it is also a top generator of wind and solar energy. This is the strategy that will provide true energy security, not only for the U.S. but for our foreign allies.”
          Panelists were Dax Sanders, president of Products Pipelines for Kinder Morgan; Jason Ryan, executive vice president for Regulatory Services and Government Affairs at CenterPoint Energy; and Jim Lucier, founding partner of Capital Alpha Partners, where he leads the energy, environmental, and macro strategy practices.
          <br><br>
          Lucier said an executive order President Donald Trump signed Jan. 20 declaring a National Energy Emergency may be a step in the right direction.
        </p>
        <blockquote>
            <h5>This order is a road map, hopefully clearing away the preconceptions and clearing out obstacles</h5>
            <h6>Jim Lucier</h6>
        </blockquote>

        <p>Permitting reform is key to that progress, Sanders said, noting today’s burgeoning natural gas demand requires a substantial increase in pipeline infrastructure. “It becomes difficult to risk capital on building pipelines when there’s uncertainty around permits that may cause delays,” he said. “What we need is reform with clear expectations so we have a clear path and timeline to getting to thumbs-up or down.”
        <br><br>
        Ryan agreed, noting infrastructure is a major challenge in meeting increased energy demand. CenterPoint forecasts that customer usage of natural gas could increase by another 30 billion cubic feet in its mid-continent footprint by the end of the decade, and power usage in Houston will continue to grow rapidly each year.</p>

        <img src="<?php echo get_template_directory_uri(); ?>/assets/img/generic-read-image-secondary.png" alt="">

        <p>
          <strong>The Path Forward</strong>
          <br><br>
          “The growth in power usage is driven in part by the growth in population in Houston, but also by the electrification of fleets and at our port,” Ryan said. “We have the largest port in the country in foreign tonnage, and as you plug in those ships, that adds a tremendous amount of usage.”
          <br><br>
          He said permitting reform would help CenterPoint in the process of expanding its facilities and undergrounding its system to improve resilience.
          <br><br>
          Such reform may be on the horizon, said Lucier, noting the current administration is moving quickly. But progress will require legislators working together. “We need a true bipartisan coalition and true ‘all of the above’ legislation,” he said.
        </p>
        <div class="generic-CTA">
          <div class="generic-CTA__inner">
            <h3 class="text-black font-demi">Stay on Top of the Latest Ideas in Energy</h3>
            <div class="cta-btn-wrapper text-center">
              <a href="#" class="text-uppercase btn btn-primary">view more ARTICLES</a>
            </div>
          </div>
        </div>
    </div>
</section>

<div class="spacer"></div>
<?php get_footer(); ?>
