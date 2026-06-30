<?php defined('ABSPATH') || exit;

$experts = $args['experts'] ?? [];

$fallback = [
    ['name' => 'Mulyono, S.TP.',                  'title' => 'Co-Founder & Pakar ISO 17025',    'expertise' => 'Konsultan Akreditasi, Kimia'],
    ['name' => 'Ir. Fajri Mulya Iresha, Ph.D.',   'title' => 'Trainer ISO/IEC 17025',            'expertise' => 'Lab Lingkungan'],
    ['name' => 'Dr. Joko Nugroho W. Karyadi',     'title' => 'Trainer ISO/IEC 17025',            'expertise' => 'Teknik Pertanian'],
    ['name' => 'Hanim Zuhrotul Amanah, Ph.D.',    'title' => 'Trainer GLP & ISO 17025',          'expertise' => 'Lab Pangan'],
    ['name' => 'Dr. Yuni Kilawati, M.Si.',        'title' => 'Trainer ISO/IEC 17025',            'expertise' => 'Biologi Perikanan'],
    ['name' => 'Mohamad Awaludin, M.T.Pn',        'title' => 'Quality Lead',                     'expertise' => 'Mikrobiologi, Pangan'],
];
?>

<section class="section bg-gradient-to-b from-white via-navy/[0.02] to-white">
    <div class="container-x">
        <div class="flex flex-wrap items-end justify-between gap-6 mb-12">
            <div>
                <p class="eyebrow mb-4">Tim Pakar</p>
                <h2 class="heading-display max-w-2xl">Dibimbing langsung oleh praktisi berpengalaman.</h2>
            </div>
            <a href="<?php echo esc_url(home_url('/pakar')); ?>" class="btn-outline">
                Lihat Tim Lengkap <?php echo labnesia_icon('arrow-right', 16); ?>
            </a>
        </div>

        <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-6 gap-4">
            <?php if (!empty($experts)):
                foreach (array_slice($experts, 0, 6) as $expert):
                    $title     = get_post_meta($expert->ID, 'expert_title', true);
                    $expertise = get_post_meta($expert->ID, 'expert_expertise', true);
                    $tags      = array_slice(array_map('trim', explode(',', $expertise)), 0, 2);
                    $thumb_id  = get_post_thumbnail_id($expert->ID);
                    $initials  = labnesia_get_initials($expert->post_title);
            ?>
            <div class="group">
                <div class="relative aspect-[3/4] rounded-2xl overflow-hidden bg-gradient-to-b from-navy/5 to-navy/20 mb-4">
                    <?php if ($thumb_id): ?>
                        <?php echo wp_get_attachment_image($thumb_id, 'expert-portrait', false, ['class' => 'absolute inset-0 w-full h-full object-cover grayscale group-hover:grayscale-0 transition-all duration-700']); ?>
                    <?php else: ?>
                        <div class="absolute inset-0 grid place-items-center">
                            <div class="font-display text-5xl text-navy/20 font-bold"><?php echo esc_html($initials); ?></div>
                        </div>
                    <?php endif; ?>
                    <div class="absolute inset-0 bg-gradient-to-t from-navy via-navy/60 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-500"></div>
                    <?php if (!empty($tags)): ?>
                    <div class="absolute bottom-0 left-0 right-0 p-4 translate-y-2 group-hover:translate-y-0 opacity-0 group-hover:opacity-100 transition-all duration-500">
                        <div class="flex flex-wrap gap-1">
                            <?php foreach ($tags as $tag): ?>
                            <span class="text-[10px] px-2 py-0.5 bg-lime/90 text-navy rounded-full font-mono">
                                <?php echo esc_html($tag); ?>
                            </span>
                            <?php endforeach; ?>
                        </div>
                    </div>
                    <?php endif; ?>
                </div>
                <div>
                    <div class="font-medium text-navy text-sm leading-tight"><?php echo esc_html($expert->post_title); ?></div>
                    <div class="text-xs text-ink/60 mt-1 line-clamp-2"><?php echo esc_html($title); ?></div>
                </div>
            </div>
            <?php endforeach;

            else:
                foreach ($fallback as $expert):
                    $tags     = array_slice(array_map('trim', explode(',', $expert['expertise'])), 0, 2);
                    $initials = labnesia_get_initials($expert['name']);
            ?>
            <div class="group">
                <div class="relative aspect-[3/4] rounded-2xl overflow-hidden bg-gradient-to-b from-navy/5 to-navy/20 mb-4">
                    <div class="absolute inset-0 grid place-items-center">
                        <div class="font-display text-5xl text-navy/20 font-bold"><?php echo esc_html($initials); ?></div>
                    </div>
                    <div class="absolute inset-0 bg-gradient-to-t from-navy via-navy/60 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-500"></div>
                    <div class="absolute bottom-0 left-0 right-0 p-4 translate-y-2 group-hover:translate-y-0 opacity-0 group-hover:opacity-100 transition-all duration-500">
                        <div class="flex flex-wrap gap-1">
                            <?php foreach ($tags as $tag): ?>
                            <span class="text-[10px] px-2 py-0.5 bg-lime/90 text-navy rounded-full font-mono">
                                <?php echo esc_html($tag); ?>
                            </span>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>
                <div>
                    <div class="font-medium text-navy text-sm leading-tight"><?php echo esc_html($expert['name']); ?></div>
                    <div class="text-xs text-ink/60 mt-1"><?php echo esc_html($expert['title']); ?></div>
                </div>
            </div>
            <?php endforeach;
            endif; ?>
        </div>
    </div>
</section>
