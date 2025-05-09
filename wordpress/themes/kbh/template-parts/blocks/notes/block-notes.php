<?php
$blockRootClasses = 'block-impact';
if (!empty($block['align'])) {
  $blockRootClasses .= ' align' . $block['align'];
}

require get_template_directory() . '/inc/block-start.php';

$sub_heading = get_field('sub_heading');
$heading = get_field('heading');
$description = get_field('description');
$button = get_field('button'); 
$background_color = get_field('background_color'); 
?>
<section class="notes bg-dusty-blue">
    <div class="container">
        <div class="notes__title text-center">
            <span class="heading-label text-white m-0">notable accomplishments</span>
        </div>
        <div class="notes-block text-center text-white">
            <h6>Energy and Infrastructure Advocate</h6>
            <p>Championed legislation supporting domestic energy production and infrastructure development.</p>
        </div>
        <div class="notes-block text-center text-white">
            <h6>Defense and National Security</h6>
            <p>Served on the Senate Armed Services Committee, ensuring strong military readiness and security policies.</p>
        </div>
        <div class="notes-block text-center text-white">
            <h6>Economic Growth and Business Development</h6>
            <p>Supported pro-business policies, tax cuts, and economic development initiatives.</p>
        </div>
        <div class="notes-block text-center text-white">
            <h6>Education and Research Funding</h6>
            <p>Secured funding for Texas universities, research programs, and STEM education.</p>
        </div>
        <div class="notes-block text-center text-white">
            <h6>Energy and Infrastructure Advocate</h6>
            <p>Championed legislation supporting domestic energy production and infrastructure development.</p>
        </div>
    </div>
</section>
<?php require get_template_directory() . '/inc/block-end.php'; ?>