<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<header class="site-header">
    <div class="container site-header__inner">
        <div class="site-branding">
            <a href="<?php echo esc_url(home_url('/featured-cases')); ?>">
                <?php bloginfo('name'); ?>
            </a>
        </div>
    </div>
</header>