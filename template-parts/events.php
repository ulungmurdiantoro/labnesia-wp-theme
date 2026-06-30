<?php defined('ABSPATH') || exit;

$events = $args['events'] ?? [];

$fallback = [
    [
        'title'       => 'Bootcamp Lead Implementer ISO/IEC 17025:2017',
        'type'        => 'bootcamp',
        'sector'      => '',
        'desc'        => 'Pelatihan & sertifikasi internasional pertama di Indonesia.',
        'start_date'  => date('Y-m-d', strtotime('+14 days')),
        'mode'        => 'Hybrid',
        'duration'    => '40 JP',
        'price'       => 4500000,
        'early_bird'  => 3500000,
        'url'         => home_url('/event'),
        'thumbnail'   => null,
    ],
    [
        'title'       => 'Bootcamp Auditor Internal ISO/IEC 17025',
        'type'        => 'bootcamp',
        'sector'      => '',
        'desc'        => 'Bekali diri dengan keterampilan audit internal sistem manajemen mutu lab.',
        'start_date'  => date('Y-m-d', strtotime('+21 days')),
        'mode'        => 'Online',
        'duration'    => '32 JP',
        'price'       => 3500000,
        'early_bird'  => 0,
        'url'         => home_url('/event'),
        'thumbnail'   => null,
    ],
    [
        'title'       => 'Webinar: Optimalisasi Lab Lingkungan sebagai Income Generator',
        'type'        => 'webinar',
        'sector'      => 'Lab Lingkungan',
        'desc'        => 'Strategi mengubah lab lingkungan dari cost center jadi sumber pendapatan.',
        'start_date'  => date('Y-m-d', strtotime('+7 days')),
        'mode'        => 'Online',
        'duration'    => '2 jam',
        'price'       => 0,
        'early_bird'  => 0,
        'url'         => home_url('/event'),
        'thumbnail'   => null,
    ],
];

$use_fallback = empty($events);
?>

<section class="section">
    <div class="container-x">
        <div class="flex flex-wrap items-end justify-between gap-6 mb-12">
            <div>
                <p class="eyebrow mb-4">Event Mendatang</p>
                <h2 class="heading-display max-w-2xl">Bootcamp, webinar, dan sertifikasi terdekat.</h2>
            </div>
            <a href="<?php echo esc_url(home_url('/event')); ?>" class="btn-outline">
                Lihat Semua Event <?php echo labnesia_icon('arrow-right', 16); ?>
            </a>
        </div>

        <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-6">
            <?php if (!$use_fallback):
                foreach (array_slice($events, 0, 3) as $event):
                    $type        = get_post_meta($event->ID, 'event_type', true);
                    $sector      = get_post_meta($event->ID, 'event_sector', true);
                    $start_date  = get_post_meta($event->ID, 'event_start_date', true);
                    $mode        = get_post_meta($event->ID, 'event_mode', true);
                    $duration    = get_post_meta($event->ID, 'event_duration', true);
                    $price       = (int) get_post_meta($event->ID, 'event_price', true);
                    $early_bird  = (int) get_post_meta($event->ID, 'event_early_bird', true);
                    $url         = get_permalink($event->ID);
                    $thumb_id    = get_post_thumbnail_id($event->ID);
            ?>
            <a href="<?php echo esc_url($url); ?>"
               class="group relative overflow-hidden bg-white border border-navy/10 rounded-3xl hover:shadow-2xl hover:shadow-navy/10 hover:border-navy/20 transition-all duration-500">
                <!-- Cover -->
                <div class="relative aspect-[16/10] bg-gradient-to-br from-navy to-navy-700 overflow-hidden">
                    <?php if ($thumb_id): ?>
                        <?php echo wp_get_attachment_image($thumb_id, 'event-cover', false, ['class' => 'w-full h-full object-cover group-hover:scale-105 transition-transform duration-700']); ?>
                    <?php else: ?>
                        <div class="absolute inset-0 grid place-items-center">
                            <div class="font-display text-7xl text-white/10 font-bold">
                                <?php echo strtoupper(substr($type ?: 'EVT', 0, 3)); ?>
                            </div>
                        </div>
                    <?php endif; ?>
                    <div class="absolute top-4 left-4 flex gap-2">
                        <span class="px-3 py-1.5 bg-lime text-navy rounded-full text-xs font-mono uppercase tracking-wider font-bold">
                            <?php echo esc_html($type); ?>
                        </span>
                        <?php if ($sector && $sector !== 'Umum'): ?>
                        <span class="px-3 py-1.5 bg-white/90 backdrop-blur text-navy rounded-full text-xs font-medium">
                            <?php echo esc_html($sector); ?>
                        </span>
                        <?php endif; ?>
                    </div>
                </div>

                <div class="p-6">
                    <h3 class="font-display text-xl text-navy mb-2 group-hover:text-lime-600 transition-colors line-clamp-2">
                        <?php echo esc_html($event->post_title); ?>
                    </h3>
                    <p class="text-sm text-ink/60 mb-5 line-clamp-2"><?php echo esc_html($event->post_excerpt); ?></p>

                    <div class="flex flex-wrap gap-x-4 gap-y-2 text-xs text-ink/60 mb-5 pb-5 border-b border-navy/5">
                        <?php if ($start_date): ?>
                        <span class="flex items-center gap-1.5">
                            <?php echo labnesia_icon('calendar', 12); ?>
                            <?php echo esc_html(labnesia_format_date($start_date)); ?>
                        </span>
                        <?php endif; ?>
                        <?php if ($mode): ?>
                        <span class="flex items-center gap-1.5">
                            <?php echo labnesia_icon('map-pin', 12); ?>
                            <?php echo esc_html($mode); ?>
                        </span>
                        <?php endif; ?>
                        <?php if ($duration): ?>
                        <span class="flex items-center gap-1.5">
                            <?php echo labnesia_icon('clock', 12); ?>
                            <?php echo esc_html($duration); ?>
                        </span>
                        <?php endif; ?>
                    </div>

                    <div class="flex items-center justify-between">
                        <div>
                            <?php if ($price === 0): ?>
                                <span class="font-display text-2xl text-lime-600 font-bold">GRATIS</span>
                            <?php else: ?>
                                <?php if ($early_bird > 0): ?>
                                <div class="text-xs text-ink/50 line-through"><?php echo labnesia_format_price($price); ?></div>
                                <?php endif; ?>
                                <div class="font-display text-2xl text-navy font-bold">
                                    <?php echo labnesia_format_price($early_bird ?: $price); ?>
                                </div>
                            <?php endif; ?>
                        </div>
                        <span class="text-navy group-hover:translate-x-1 transition-transform">
                            <?php echo labnesia_icon('arrow-right', 20); ?>
                        </span>
                    </div>
                </div>
            </a>
            <?php endforeach;

            else:
                foreach ($fallback as $event): ?>
            <a href="<?php echo esc_url($event['url']); ?>"
               class="group relative overflow-hidden bg-white border border-navy/10 rounded-3xl hover:shadow-2xl hover:shadow-navy/10 hover:border-navy/20 transition-all duration-500">
                <div class="relative aspect-[16/10] bg-gradient-to-br from-navy to-navy-700 overflow-hidden">
                    <div class="absolute inset-0 grid place-items-center">
                        <div class="font-display text-7xl text-white/10 font-bold">
                            <?php echo strtoupper(substr($event['type'], 0, 3)); ?>
                        </div>
                    </div>
                    <div class="absolute top-4 left-4 flex gap-2">
                        <span class="px-3 py-1.5 bg-lime text-navy rounded-full text-xs font-mono uppercase tracking-wider font-bold">
                            <?php echo esc_html($event['type']); ?>
                        </span>
                        <?php if ($event['sector']): ?>
                        <span class="px-3 py-1.5 bg-white/90 text-navy rounded-full text-xs font-medium">
                            <?php echo esc_html($event['sector']); ?>
                        </span>
                        <?php endif; ?>
                    </div>
                </div>

                <div class="p-6">
                    <h3 class="font-display text-xl text-navy mb-2 group-hover:text-lime-600 transition-colors line-clamp-2">
                        <?php echo esc_html($event['title']); ?>
                    </h3>
                    <p class="text-sm text-ink/60 mb-5 line-clamp-2"><?php echo esc_html($event['desc']); ?></p>

                    <div class="flex flex-wrap gap-x-4 gap-y-2 text-xs text-ink/60 mb-5 pb-5 border-b border-navy/5">
                        <span class="flex items-center gap-1.5"><?php echo labnesia_icon('calendar', 12); ?> <?php echo esc_html(labnesia_format_date($event['start_date'])); ?></span>
                        <span class="flex items-center gap-1.5"><?php echo labnesia_icon('map-pin', 12); ?> <?php echo esc_html($event['mode']); ?></span>
                        <span class="flex items-center gap-1.5"><?php echo labnesia_icon('clock', 12); ?> <?php echo esc_html($event['duration']); ?></span>
                    </div>

                    <div class="flex items-center justify-between">
                        <div>
                            <?php if ($event['price'] === 0): ?>
                                <span class="font-display text-2xl text-lime-600 font-bold">GRATIS</span>
                            <?php else: ?>
                                <?php if ($event['early_bird'] > 0): ?>
                                <div class="text-xs text-ink/50 line-through"><?php echo labnesia_format_price($event['price']); ?></div>
                                <?php endif; ?>
                                <div class="font-display text-2xl text-navy font-bold">
                                    <?php echo labnesia_format_price($event['early_bird'] ?: $event['price']); ?>
                                </div>
                            <?php endif; ?>
                        </div>
                        <span class="text-navy group-hover:translate-x-1 transition-transform">
                            <?php echo labnesia_icon('arrow-right', 20); ?>
                        </span>
                    </div>
                </div>
            </a>
            <?php endforeach;
            endif; ?>
        </div>
    </div>
</section>
