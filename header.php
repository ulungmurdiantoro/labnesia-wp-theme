<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#1e196a">
    <?php wp_head(); ?>
</head>
<body <?php body_class('min-h-screen flex flex-col bg-white text-ink font-sans'); ?>>
<?php wp_body_open(); ?>

<header id="site-header" class="fixed top-0 inset-x-0 z-50 transition-all duration-500 bg-transparent py-5">
    <div class="container-x flex items-center justify-between gap-8">

        <!-- Logo -->
        <a href="<?php echo esc_url(home_url('/')); ?>" class="group flex items-center gap-2.5">
            <div class="relative w-10 h-10 flex items-center justify-center">
                <svg viewBox="0 0 40 40" class="w-full h-full" aria-hidden="true">
                    <path d="M12 8 L20 32 L28 8 L24 8 L20 22 L16 8 Z" fill="#94cc79" />
                    <path d="M14 12 L20 28 L26 12 L23 12 L20 22 L17 12 Z" fill="#1e196a" />
                </svg>
            </div>
            <div class="flex items-baseline">
                <span class="font-display text-2xl font-bold text-navy">lab</span>
                <span class="font-display text-2xl font-bold text-lime">nesia</span>
            </div>
        </a>

        <!-- Desktop Nav -->
        <nav class="hidden lg:flex items-center gap-1" aria-label="Menu Utama">

            <!-- Layanan dropdown -->
            <div class="relative group">
                <button class="flex items-center gap-1 px-4 py-2 rounded-full text-sm font-medium text-ink/80 hover:text-navy hover:bg-navy/5 transition-colors">
                    Layanan
                    <?php echo labnesia_icon('chevron-down', 14, 'transition-transform group-hover:rotate-180'); ?>
                </button>
                <div class="absolute top-full left-0 pt-3 opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-200">
                    <div class="bg-white border border-navy/5 shadow-2xl rounded-2xl p-2 w-72">
                        <?php
                        $layanan = [
                            ['label' => 'Pendampingan Akreditasi ISO/IEC 17025', 'url' => home_url('/layanan/pendampingan')],
                            ['label' => 'Bootcamp & Pelatihan',                   'url' => home_url('/layanan/bootcamp')],
                            ['label' => 'Sertifikasi Kompetensi',                 'url' => home_url('/layanan/sertifikasi')],
                            ['label' => 'Webinar',                                'url' => home_url('/layanan/webinar')],
                        ];
                        foreach ($layanan as $item): ?>
                        <a href="<?php echo esc_url($item['url']); ?>"
                           class="block px-4 py-3 rounded-xl text-sm hover:bg-navy/5 hover:text-navy transition-colors">
                            <?php echo esc_html($item['label']); ?>
                        </a>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>

            <?php
            $nav_items = [
                ['label' => 'Event',   'url' => home_url('/event')],
                ['label' => 'Pakar',   'url' => home_url('/pakar')],
                ['label' => 'Mitra',   'url' => home_url('/mitra')],
                ['label' => 'Blog',    'url' => home_url('/blog')],
                ['label' => 'Tentang', 'url' => home_url('/tentang')],
            ];
            foreach ($nav_items as $item): ?>
            <a href="<?php echo esc_url($item['url']); ?>"
               class="px-4 py-2 rounded-full text-sm font-medium text-ink/80 hover:text-navy hover:bg-navy/5 transition-colors">
                <?php echo esc_html($item['label']); ?>
            </a>
            <?php endforeach; ?>
        </nav>

        <div class="flex items-center gap-3">
            <a href="<?php echo esc_url(home_url('/kontak')); ?>"
               class="hidden md:inline-flex btn-primary !py-2.5 !px-5 text-sm">
                Konsultasi Gratis
            </a>
            <button id="mobile-menu-toggle"
                    class="lg:hidden p-2 text-navy"
                    aria-label="Buka menu"
                    aria-expanded="false"
                    aria-controls="mobile-menu">
                <span id="icon-menu"><?php echo labnesia_icon('menu', 24); ?></span>
                <span id="icon-close" class="hidden"><?php echo labnesia_icon('x', 24); ?></span>
            </button>
        </div>
    </div>

    <!-- Mobile Menu -->
    <div id="mobile-menu"
         class="lg:hidden hidden bg-white border-t border-navy/5 max-h-[80vh] overflow-y-auto">
        <nav class="container-x py-6 flex flex-col gap-2">
            <!-- Layanan group -->
            <details class="group">
                <summary class="flex items-center justify-between py-3 cursor-pointer font-medium list-none">
                    Layanan
                    <?php echo labnesia_icon('chevron-down', 16, 'group-open:rotate-180 transition-transform'); ?>
                </summary>
                <div class="pl-4 pb-2 space-y-1">
                    <?php foreach ($layanan as $item): ?>
                    <a href="<?php echo esc_url($item['url']); ?>"
                       class="block py-2 text-sm text-ink/70 hover:text-navy transition-colors">
                        <?php echo esc_html($item['label']); ?>
                    </a>
                    <?php endforeach; ?>
                </div>
            </details>

            <?php foreach ($nav_items as $item): ?>
            <a href="<?php echo esc_url($item['url']); ?>"
               class="block py-3 font-medium hover:text-navy transition-colors">
                <?php echo esc_html($item['label']); ?>
            </a>
            <?php endforeach; ?>

            <a href="<?php echo esc_url(home_url('/kontak')); ?>"
               class="btn-primary mt-4 justify-center">
                Konsultasi Gratis
            </a>
        </nav>
    </div>
</header>

<main class="flex-1">
