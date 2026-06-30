<?php defined('ABSPATH') || exit;

$partners = $args['partners'] ?? [];

$fallback_names = [
    'Universitas Islam Indonesia','Universitas Gadjah Mada','Universitas Muhammadiyah Jakarta',
    'Universitas Brawijaya','Laboratorium Riset Terpadu','Universitas Udayana',
    'Universitas Lampung','UIN Walisongo','CLE UBAYA','Universitas Jambi',
    'Trinovate Sigma Indonesia','Dishanpan Jawa Tengah','DLH Jawa Timur',
    'Kementerian Kelautan & Perikanan','SKY Pacific Indonesia','SIG Saraswanti','SSU',
    'Trusur','Charoen Pokphand Indonesia','CDU Lab','PPI','Inalum','HKA',
    'Merit Technology','Universitas Sumatera Utara','UMY',
];
?>

<section class="py-20 border-y border-navy/5 bg-white overflow-hidden">
    <div class="container-x mb-10">
        <div class="text-center">
            <p class="eyebrow mb-3 justify-center">Mitra Kami</p>
            <h2 class="font-display text-3xl md:text-4xl text-navy text-balance max-w-2xl mx-auto">
                Dipercaya oleh institusi pendidikan, pemerintah, dan industri terkemuka.
            </h2>
        </div>
    </div>

    <div class="relative marquee-mask overflow-hidden">
        <div class="flex gap-8 animate-marquee w-max" id="partners-track">
            <?php
            $items = !empty($partners) ? $partners : null;

            // Render dua kali untuk efek marquee seamless
            for ($pass = 0; $pass < 2; $pass++):
                if ($items):
                    foreach ($items as $partner):
                        $thumb_id = get_post_thumbnail_id($partner->ID);
            ?>
            <div class="shrink-0 w-48 h-24 rounded-2xl bg-white border border-navy/10 grid place-items-center px-6 hover:border-navy/30 hover:shadow-lg transition-all">
                <?php if ($thumb_id): ?>
                    <?php echo wp_get_attachment_image($thumb_id, 'partner-logo', false, ['class' => 'object-contain max-h-16']); ?>
                <?php else: ?>
                    <span class="text-xs text-center text-navy/60 font-medium leading-tight">
                        <?php echo esc_html($partner->post_title); ?>
                    </span>
                <?php endif; ?>
            </div>
            <?php   endforeach;
                else:
                    foreach ($fallback_names as $name): ?>
            <div class="shrink-0 w-48 h-24 rounded-2xl bg-white border border-navy/10 grid place-items-center px-6 hover:border-navy/30 hover:shadow-lg transition-all">
                <span class="text-xs text-center text-navy/60 font-medium leading-tight">
                    <?php echo esc_html($name); ?>
                </span>
            </div>
            <?php   endforeach;
                endif;
            endfor; ?>
        </div>
    </div>
</section>
