<?php defined('ABSPATH') || exit;

// Data dikirim via get_template_part args (WP 5.5+) atau variabel global
$services = $args['services'] ?? [];

$fallback = [
    [
        'icon'  => 'file-check',
        'title' => 'Pendampingan Akreditasi',
        'desc'  => 'Bimbingan menyeluruh dari gap analysis hingga lulus asesmen KAN — ISO/IEC 17025:2017, GLP, ISO 9001, 45001, 14001.',
        'url'   => home_url('/layanan/pendampingan'),
    ],
    [
        'icon'  => 'graduation-cap',
        'title' => 'Bootcamp & Webinar',
        'desc'  => 'Pelatihan teknis dan manajerial intensif — daring maupun luring, dengan kurikulum berbasis praktik nyata.',
        'url'   => home_url('/layanan/bootcamp'),
    ],
    [
        'icon'  => 'award',
        'title' => 'Sertifikasi Kompetensi SDM',
        'desc'  => 'Lead Implementer (CLLI) & Auditor Internal (CLIA) ISO/IEC 17025 — pertama di Indonesia, diakui IAF MLA.',
        'url'   => home_url('/layanan/sertifikasi'),
    ],
];

$items = !empty($services) ? $services : null;
?>

<section class="section">
    <div class="container-x">
        <div class="grid lg:grid-cols-[1fr_2fr] gap-12 mb-16 items-end">
            <div>
                <p class="eyebrow mb-4">Layanan Labnesia</p>
                <h2 class="heading-display text-balance">
                    Satu mitra untuk seluruh perjalanan mutu laboratorium Anda.
                </h2>
            </div>
            <p class="text-lg text-ink/70 lg:text-right text-pretty">
                Dari pendampingan akreditasi yang sistematis hingga sertifikasi kompetensi berstandar internasional —
                kami membantu setiap tahap, di setiap sektor.
            </p>
        </div>

        <div class="grid md:grid-cols-3 gap-6">
            <?php if ($items): ?>
                <?php foreach (array_slice($items, 0, 3) as $service):
                    $icon   = get_post_meta($service->ID, 'service_icon', true) ?: 'file-check';
                    $slug   = get_post_meta($service->ID, 'service_slug', true) ?: '';
                    $url    = $slug ? home_url('/layanan/' . $slug) : get_permalink($service->ID);
                ?>
                <a href="<?php echo esc_url($url); ?>"
                   class="group relative overflow-hidden p-8 bg-white border border-navy/10 rounded-3xl hover:border-navy hover:shadow-2xl hover:shadow-navy/10 transition-all duration-500">
                    <div class="absolute inset-0 bg-navy translate-y-full group-hover:translate-y-0 transition-transform duration-500"></div>
                    <div class="relative">
                        <div class="w-16 h-16 rounded-2xl bg-lime/10 group-hover:bg-lime grid place-items-center mb-6 transition-colors">
                            <?php echo labnesia_icon(strtolower(preg_replace('/([A-Z])/', '-$1', lcfirst($icon))), 28, 'text-lime-600 group-hover:text-navy'); ?>
                        </div>
                        <h3 class="font-display text-2xl text-navy group-hover:text-white transition-colors mb-3">
                            <?php echo esc_html($service->post_title); ?>
                        </h3>
                        <p class="text-ink/70 group-hover:text-white/80 transition-colors leading-relaxed">
                            <?php echo esc_html($service->post_excerpt); ?>
                        </p>
                        <div class="mt-8 inline-flex items-center gap-1.5 font-mono text-xs uppercase tracking-widest text-navy group-hover:text-lime transition-colors">
                            Selengkapnya
                            <?php echo labnesia_icon('arrow-up-right', 14, 'group-hover:translate-x-0.5 group-hover:-translate-y-0.5 transition-transform'); ?>
                        </div>
                    </div>
                </a>
                <?php endforeach; ?>

            <?php else: ?>
                <?php foreach ($fallback as $service): ?>
                <a href="<?php echo esc_url($service['url']); ?>"
                   class="group relative overflow-hidden p-8 bg-white border border-navy/10 rounded-3xl hover:border-navy hover:shadow-2xl hover:shadow-navy/10 transition-all duration-500">
                    <div class="absolute inset-0 bg-navy translate-y-full group-hover:translate-y-0 transition-transform duration-500"></div>
                    <div class="relative">
                        <div class="w-16 h-16 rounded-2xl bg-lime/10 group-hover:bg-lime grid place-items-center mb-6 transition-colors">
                            <?php echo labnesia_icon($service['icon'], 28, 'text-lime-600 group-hover:text-navy'); ?>
                        </div>
                        <h3 class="font-display text-2xl text-navy group-hover:text-white transition-colors mb-3">
                            <?php echo esc_html($service['title']); ?>
                        </h3>
                        <p class="text-ink/70 group-hover:text-white/80 transition-colors leading-relaxed">
                            <?php echo esc_html($service['desc']); ?>
                        </p>
                        <div class="mt-8 inline-flex items-center gap-1.5 font-mono text-xs uppercase tracking-widest text-navy group-hover:text-lime transition-colors">
                            Selengkapnya
                            <?php echo labnesia_icon('arrow-up-right', 14, 'group-hover:translate-x-0.5 group-hover:-translate-y-0.5 transition-transform'); ?>
                        </div>
                    </div>
                </a>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>
</section>
