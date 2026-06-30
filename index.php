<?php
defined('ABSPATH') || exit;
get_header();
?>

<div class="container-x py-20">
    <?php if (have_posts()): ?>
        <h1 class="font-display text-display-lg text-navy mb-10">
            <?php the_archive_title(); ?>
        </h1>
        <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-6">
            <?php while (have_posts()): the_post(); ?>
            <article class="bg-white border border-navy/10 rounded-3xl overflow-hidden hover:shadow-xl hover:shadow-navy/10 transition-all duration-300">
                <?php if (has_post_thumbnail()): ?>
                <div class="aspect-[16/10] overflow-hidden">
                    <?php the_post_thumbnail('large', ['class' => 'w-full h-full object-cover']); ?>
                </div>
                <?php endif; ?>
                <div class="p-6">
                    <h2 class="font-display text-xl text-navy mb-2">
                        <a href="<?php the_permalink(); ?>" class="hover:text-lime-600 transition-colors">
                            <?php the_title(); ?>
                        </a>
                    </h2>
                    <p class="text-sm text-ink/60 mb-4"><?php the_excerpt(); ?></p>
                    <a href="<?php the_permalink(); ?>" class="btn-outline !py-2 !px-4 text-sm">
                        Baca Selengkapnya
                    </a>
                </div>
            </article>
            <?php endwhile; ?>
        </div>

        <div class="mt-12 flex justify-center">
            <?php the_posts_pagination(['mid_size' => 2]); ?>
        </div>

    <?php else: ?>
        <p class="text-ink/60 text-lg">Belum ada konten.</p>
    <?php endif; ?>
</div>

<?php get_footer(); ?>
