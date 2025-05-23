<?php 
extract($args); 
if (!empty($hero_title)): ?>
<section class="title-with-bg bg-dark">
    <div class="container">
        <div class="title-block">
            <h2 class="text-white"><?php echo esc_html($hero_title); ?></h2>
        </div>
    </div>
</section>
<?php endif; ?>
