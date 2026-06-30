<?php
defined('ABSPATH') || exit;
get_header();
?>

<div class="pt-32 pb-20">
    <?php while (have_posts()): the_post(); ?>
    <article>
        <div class="relative pt-10 pb-16 overflow-hidden">
            <div class="absolute inset-0 bg-radial-navy"></div>
            <div class="relative container-x">
                <h1 class="font-display text-display-lg text-navy text-balance">
                    <?php the_title(); ?>
                </h1>
            </div>
        </div>

        <div class="container-x">
            <div class="prose-labnesia max-w-4xl">
                <?php the_content(); ?>
            </div>
        </div>
    </article>
    <?php endwhile; ?>
</div>

<?php get_footer(); ?>
