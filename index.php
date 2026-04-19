<?php get_header(); ?>

<main class="container section">
    <div class="section__heading">
        <span class="section__eyebrow">Custom WordPress Theme</span>
        <h1><?php bloginfo('name'); ?></h1>
        <p>
            This custom theme was built for a technical exercise featuring a dedicated
            Custom Post Type and ACF-powered content fields.
        </p>
    </div>

    <p>
        Visit the <a href="<?php echo esc_url(home_url('/featured-cases')); ?>">Featured Cases page</a>
        to see the main deliverable.
    </p>
</main>

<?php get_footer(); ?>