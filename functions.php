<?php
defined('ABSPATH') || exit;

// ─── Theme Setup ────────────────────────────────────────────────────────────
function labnesia_setup() {
    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');
    add_theme_support('html5', ['search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'script', 'style']);
    add_theme_support('customize-selective-refresh-widgets');

    register_nav_menus([
        'primary' => __('Menu Utama', 'labnesia'),
        'footer'  => __('Menu Footer', 'labnesia'),
    ]);

    add_image_size('expert-portrait', 400, 533, true);
    add_image_size('event-cover', 800, 500, true);
    add_image_size('partner-logo', 280, 140, false);
}
add_action('after_setup_theme', 'labnesia_setup');

// ─── Enqueue Scripts & Styles ───────────────────────────────────────────────
function labnesia_enqueue_assets() {
    // Google Fonts
    wp_enqueue_style(
        'labnesia-fonts',
        'https://fonts.googleapis.com/css2?family=Fraunces:ital,opsz,wght@0,9..144,400;0,9..144,500;0,9..144,600;0,9..144,700;0,9..144,900&family=Plus+Jakarta+Sans:wght@400;500;600;700&family=JetBrains+Mono:wght@400;500&display=swap',
        [],
        null
    );

    // Tailwind CDN (Play CDN — untuk production ganti dengan compiled Tailwind)
    wp_enqueue_script(
        'tailwindcss',
        'https://cdn.tailwindcss.com',
        [],
        null,
        false
    );

    wp_enqueue_style(
        'labnesia-main',
        get_template_directory_uri() . '/assets/css/main.css',
        ['labnesia-fonts'],
        '1.0.0'
    );

    wp_enqueue_script(
        'labnesia-main',
        get_template_directory_uri() . '/assets/js/main.js',
        [],
        '1.0.0',
        true
    );

    // Pass data to JS
    wp_localize_script('labnesia-main', 'labnesiaData', [
        'ajaxUrl' => admin_url('admin-ajax.php'),
        'nonce'   => wp_create_nonce('labnesia_nonce'),
    ]);
}
add_action('wp_enqueue_scripts', 'labnesia_enqueue_assets');

// Tailwind config inline (setelah script tailwind dimuat)
function labnesia_tailwind_config() {
    ?>
    <script>
    tailwind.config = {
        theme: {
            extend: {
                colors: {
                    navy: {
                        DEFAULT: '#1e196a',
                        50:  '#eef0fa',
                        100: '#d4d6f0',
                        200: '#a5a9e0',
                        300: '#777cd0',
                        400: '#484fc0',
                        500: '#1e196a',
                        600: '#181555',
                        700: '#121040',
                        800: '#0c0a2b',
                        900: '#060515',
                    },
                    lime: {
                        DEFAULT: '#94cc79',
                        50:  '#f4faf0',
                        100: '#e3f3d6',
                        200: '#c6e6ad',
                        300: '#94cc79',
                        400: '#7ab85a',
                        500: '#60a440',
                        600: '#4d8333',
                        700: '#3a6226',
                        800: '#26421a',
                        900: '#13210d',
                    },
                    ink: '#0a0823',
                },
                fontFamily: {
                    display: ['Fraunces', 'serif'],
                    sans:    ['Plus Jakarta Sans', 'system-ui', 'sans-serif'],
                    mono:    ['JetBrains Mono', 'monospace'],
                },
                fontSize: {
                    'display-xl': ['clamp(3rem, 8vw, 7rem)',  { lineHeight: '0.95', letterSpacing: '-0.04em' }],
                    'display-lg': ['clamp(2.5rem, 6vw, 5rem)',{ lineHeight: '1',    letterSpacing: '-0.035em' }],
                    'display-md': ['clamp(2rem, 4vw, 3.5rem)',{ lineHeight: '1.05', letterSpacing: '-0.03em' }],
                },
                animation: {
                    'fade-up':  'fadeUp 0.8s cubic-bezier(0.16,1,0.3,1) forwards',
                    'fade-in':  'fadeIn 1s ease-out forwards',
                    'marquee':  'marquee 40s linear infinite',
                },
                keyframes: {
                    fadeUp:  { '0%': { opacity:'0', transform:'translateY(30px)' }, '100%': { opacity:'1', transform:'translateY(0)' } },
                    fadeIn:  { '0%': { opacity:'0' }, '100%': { opacity:'1' } },
                    marquee: { '0%': { transform:'translateX(0)' }, '100%': { transform:'translateX(-50%)' } },
                },
                backgroundImage: {
                    'grid-pattern': "url(\"data:image/svg+xml,%3Csvg width='60' height='60' viewBox='0 0 60 60' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='none' fill-rule='evenodd'%3E%3Cg fill='%231e196a' fill-opacity='0.03'%3E%3Cpath d='M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z'/%3E%3C/g%3E%3C%2Fg%3E%3C/svg%3E\")",
                },
            }
        }
    }
    </script>
    <?php
}
add_action('wp_head', 'labnesia_tailwind_config', 5);

// ─── Includes ───────────────────────────────────────────────────────────────
require_once get_template_directory() . '/inc/custom-post-types.php';
require_once get_template_directory() . '/inc/icons.php';

// ─── Helper Functions ────────────────────────────────────────────────────────
function labnesia_format_price(int $price): string {
    if ($price <= 0) return 'GRATIS';
    return 'Rp ' . number_format($price, 0, ',', '.');
}

function labnesia_format_date(string $date): string {
    $ts = strtotime($date);
    if (!$ts) return $date;
    $bulan = ['Jan','Feb','Mar','Apr','Mei','Jun','Jul','Agu','Sep','Okt','Nov','Des'];
    return date('d', $ts) . ' ' . $bulan[date('n', $ts) - 1] . ' ' . date('Y', $ts);
}

function labnesia_get_initials(string $name): string {
    $words = array_filter(explode(' ', $name));
    $initials = array_slice(array_map(fn($w) => strtoupper($w[0]), $words), 0, 2);
    return implode('', $initials);
}

// ─── Contact Form AJAX ───────────────────────────────────────────────────────
function labnesia_handle_contact() {
    check_ajax_referer('labnesia_nonce', 'nonce');

    $name    = sanitize_text_field($_POST['name'] ?? '');
    $email   = sanitize_email($_POST['email'] ?? '');
    $phone   = sanitize_text_field($_POST['phone'] ?? '');
    $message = sanitize_textarea_field($_POST['message'] ?? '');

    if (!$name || !is_email($email)) {
        wp_send_json_error(['message' => 'Data tidak valid.']);
    }

    $to      = 'info@labnesia.id';
    $subject = "Pesan Kontak dari $name";
    $body    = "Nama: $name\nEmail: $email\nTelepon: $phone\n\nPesan:\n$message";
    $headers = ['Content-Type: text/plain; charset=UTF-8', "Reply-To: $email"];

    $sent = wp_mail($to, $subject, $body, $headers);

    if ($sent) {
        wp_send_json_success(['message' => 'Pesan berhasil dikirim!']);
    } else {
        wp_send_json_error(['message' => 'Gagal mengirim pesan. Coba lagi.']);
    }
}
add_action('wp_ajax_labnesia_contact', 'labnesia_handle_contact');
add_action('wp_ajax_nopriv_labnesia_contact', 'labnesia_handle_contact');
