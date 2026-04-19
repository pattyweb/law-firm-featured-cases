<?php
/*
Template Name: Featured Cases Page
*/

get_header();

$featured_cases = new WP_Query(array(
    'post_type'      => 'featured_case',
    'posts_per_page' => 3,
    'post_status'    => 'publish',
));
?>

<main>
    <section class="hero">
        <div class="container hero__grid">
            <div class="hero__content">
                <span class="hero__badge">Results That Matter</span>
                <h1>Featured Legal Cases</h1>
                <p>
                    A curated selection of notable case outcomes, presented through a custom
                    WordPress component built with a dedicated post type, ACF fields, and a
                    custom page template.
                </p>
                <a class="button" href="#featured-cases-list">View Featured Cases</a>
            </div>

            <aside class="hero__panel">
                <h2>Technical Highlights</h2>
                <p>
                    Clean WordPress structure, reusable custom content, and safe templating
                    practices focused on readability and maintainability.
                </p>

                <div class="hero__stats">
                    <div class="hero__stat">
                        <strong>1</strong>
                        <span>Custom Post Type</span>
                    </div>
                    <div class="hero__stat">
                        <strong>2</strong>
                        <span>ACF Data Fields</span>
                    </div>
                    <div class="hero__stat">
                        <strong>3+</strong>
                        <span>Featured Case Entries</span>
                    </div>
                </div>
            </aside>
        </div>
    </section>

    <section class="section" id="featured-cases-list">
        <div class="container">
            <div class="section__heading">
                <span class="section__eyebrow">Case Results</span>
                <h2>Recent Featured Outcomes</h2>
                <p>
                    Each entry below is powered by the Featured Case custom post type and enhanced
                    with ACF-managed metadata for case type and settlement amount.
                </p>
            </div>

            <?php if ($featured_cases->have_posts()) : ?>
                <div class="cases-grid">
                    <?php while ($featured_cases->have_posts()) : $featured_cases->the_post(); ?>
                        <?php
                        $case_type = get_field('case_type') ?: 'Not provided';
                        $settlement_amount = get_field('settlement_amount') ?: 'Not provided';
                        ?>
                        <article class="case-card">
                            <div class="case-card__top">
                                <span class="case-card__tag">Featured Case</span>
                                <h3><?php the_title(); ?></h3>
                            </div>

                            <div class="case-card__body">
                                <div class="case-meta">
                                    <div class="case-meta__item">
                                        <span class="case-meta__label">Case Type</span>
                                        <span class="case-meta__value"><?php echo esc_html($case_type); ?></span>
                                    </div>

                                    <div class="case-meta__item">
                                        <span class="case-meta__label">Settlement Amount</span>
                                        <span class="case-meta__value case-meta__value--amount"><?php echo esc_html($settlement_amount); ?></span>
                                    </div>
                                </div>
                            </div>
                        </article>
                    <?php endwhile; ?>
                </div>

                <?php wp_reset_postdata(); ?>
            <?php else : ?>
                <div class="empty-state">
                    <p>No featured cases found yet. Please add at least 3 Featured Case posts in the admin area.</p>
                </div>
            <?php endif; ?>
        </div>
    </section>
</main>

<?php get_footer(); ?>