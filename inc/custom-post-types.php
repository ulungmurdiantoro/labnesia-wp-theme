<?php
defined('ABSPATH') || exit;

// ─── Custom Post Types ───────────────────────────────────────────────────────
function labnesia_register_post_types() {

    // Event / Pelatihan
    register_post_type('labnesia_event', [
        'labels' => [
            'name'          => 'Event',
            'singular_name' => 'Event',
            'add_new_item'  => 'Tambah Event Baru',
            'edit_item'     => 'Edit Event',
        ],
        'public'       => true,
        'has_archive'  => true,
        'rewrite'      => ['slug' => 'event'],
        'show_in_rest' => true,
        'menu_icon'    => 'dashicons-calendar-alt',
        'supports'     => ['title', 'editor', 'thumbnail', 'excerpt'],
    ]);

    // Pakar / Tim
    register_post_type('labnesia_expert', [
        'labels' => [
            'name'          => 'Pakar',
            'singular_name' => 'Pakar',
            'add_new_item'  => 'Tambah Pakar Baru',
            'edit_item'     => 'Edit Pakar',
        ],
        'public'       => true,
        'has_archive'  => true,
        'rewrite'      => ['slug' => 'pakar'],
        'show_in_rest' => true,
        'menu_icon'    => 'dashicons-groups',
        'supports'     => ['title', 'editor', 'thumbnail'],
    ]);

    // Mitra
    register_post_type('labnesia_partner', [
        'labels' => [
            'name'          => 'Mitra',
            'singular_name' => 'Mitra',
            'add_new_item'  => 'Tambah Mitra Baru',
        ],
        'public'       => false,
        'show_ui'      => true,
        'show_in_rest' => true,
        'menu_icon'    => 'dashicons-building',
        'supports'     => ['title', 'thumbnail'],
    ]);

    // Testimoni
    register_post_type('labnesia_testimonial', [
        'labels' => [
            'name'          => 'Testimoni',
            'singular_name' => 'Testimoni',
            'add_new_item'  => 'Tambah Testimoni Baru',
        ],
        'public'       => false,
        'show_ui'      => true,
        'show_in_rest' => true,
        'menu_icon'    => 'dashicons-format-quote',
        'supports'     => ['title', 'editor', 'thumbnail'],
    ]);

    // Layanan
    register_post_type('labnesia_service', [
        'labels' => [
            'name'          => 'Layanan',
            'singular_name' => 'Layanan',
            'add_new_item'  => 'Tambah Layanan Baru',
        ],
        'public'       => true,
        'has_archive'  => true,
        'rewrite'      => ['slug' => 'layanan'],
        'show_in_rest' => true,
        'menu_icon'    => 'dashicons-awards',
        'supports'     => ['title', 'editor', 'thumbnail', 'excerpt'],
    ]);
}
add_action('init', 'labnesia_register_post_types');

// ─── Meta Boxes ──────────────────────────────────────────────────────────────
function labnesia_add_meta_boxes() {
    add_meta_box('labnesia_event_meta',    'Detail Event',      'labnesia_event_meta_cb',    'labnesia_event',      'normal', 'high');
    add_meta_box('labnesia_expert_meta',   'Detail Pakar',      'labnesia_expert_meta_cb',   'labnesia_expert',     'normal', 'high');
    add_meta_box('labnesia_partner_meta',  'Detail Mitra',      'labnesia_partner_meta_cb',  'labnesia_partner',    'normal', 'high');
    add_meta_box('labnesia_testimonial_meta', 'Detail Testimoni', 'labnesia_testimonial_meta_cb', 'labnesia_testimonial', 'normal', 'high');
    add_meta_box('labnesia_service_meta',  'Detail Layanan',    'labnesia_service_meta_cb',  'labnesia_service',    'normal', 'high');
}
add_action('add_meta_boxes', 'labnesia_add_meta_boxes');

// ─── Meta Box Callbacks ──────────────────────────────────────────────────────
function labnesia_event_meta_cb($post) {
    wp_nonce_field('labnesia_save_meta', 'labnesia_meta_nonce');
    $meta = [
        'event_type'       => get_post_meta($post->ID, 'event_type', true) ?: '',
        'event_sector'     => get_post_meta($post->ID, 'event_sector', true) ?: '',
        'event_start_date' => get_post_meta($post->ID, 'event_start_date', true) ?: '',
        'event_duration'   => get_post_meta($post->ID, 'event_duration', true) ?: '',
        'event_mode'       => get_post_meta($post->ID, 'event_mode', true) ?: '',
        'event_price'      => get_post_meta($post->ID, 'event_price', true) ?: '',
        'event_early_bird' => get_post_meta($post->ID, 'event_early_bird', true) ?: '',
    ];
    ?>
    <table class="form-table">
        <tr><th>Tipe</th><td>
            <select name="event_type">
                <?php foreach(['bootcamp','webinar','sertifikasi','event'] as $t): ?>
                <option value="<?php echo esc_attr($t); ?>" <?php selected($meta['event_type'], $t); ?>><?php echo ucfirst($t); ?></option>
                <?php endforeach; ?>
            </select>
        </td></tr>
        <tr><th>Sektor</th><td><input type="text" name="event_sector" value="<?php echo esc_attr($meta['event_sector']); ?>" class="regular-text" placeholder="Umum, Lab Lingkungan, dll"></td></tr>
        <tr><th>Tanggal Mulai</th><td><input type="date" name="event_start_date" value="<?php echo esc_attr($meta['event_start_date']); ?>"></td></tr>
        <tr><th>Durasi</th><td><input type="text" name="event_duration" value="<?php echo esc_attr($meta['event_duration']); ?>" class="regular-text" placeholder="40 JP, 2 jam, dll"></td></tr>
        <tr><th>Mode</th><td>
            <select name="event_mode">
                <?php foreach(['Online','Offline','Hybrid'] as $m): ?>
                <option value="<?php echo esc_attr($m); ?>" <?php selected($meta['event_mode'], $m); ?>><?php echo esc_html($m); ?></option>
                <?php endforeach; ?>
            </select>
        </td></tr>
        <tr><th>Harga (Rp)</th><td><input type="number" name="event_price" value="<?php echo esc_attr($meta['event_price']); ?>" class="regular-text" placeholder="0 untuk Gratis"></td></tr>
        <tr><th>Early Bird (Rp)</th><td><input type="number" name="event_early_bird" value="<?php echo esc_attr($meta['event_early_bird']); ?>" class="regular-text"></td></tr>
    </table>
    <?php
}

function labnesia_expert_meta_cb($post) {
    wp_nonce_field('labnesia_save_meta', 'labnesia_meta_nonce');
    $title     = get_post_meta($post->ID, 'expert_title', true);
    $expertise = get_post_meta($post->ID, 'expert_expertise', true);
    ?>
    <table class="form-table">
        <tr><th>Jabatan/Titel</th><td><input type="text" name="expert_title" value="<?php echo esc_attr($title); ?>" class="regular-text" placeholder="Co-Founder & Pakar ISO 17025"></td></tr>
        <tr><th>Keahlian</th><td><input type="text" name="expert_expertise" value="<?php echo esc_attr($expertise); ?>" class="regular-text" placeholder="Konsultan Akreditasi, Kimia (pisahkan dengan koma)"></td></tr>
    </table>
    <?php
}

function labnesia_partner_meta_cb($post) {
    wp_nonce_field('labnesia_save_meta', 'labnesia_meta_nonce');
    $url = get_post_meta($post->ID, 'partner_url', true);
    ?>
    <table class="form-table">
        <tr><th>Website</th><td><input type="url" name="partner_url" value="<?php echo esc_attr($url); ?>" class="regular-text"></td></tr>
    </table>
    <p class="description">Logo mitra: gunakan Featured Image di atas.</p>
    <?php
}

function labnesia_testimonial_meta_cb($post) {
    wp_nonce_field('labnesia_save_meta', 'labnesia_meta_nonce');
    $role   = get_post_meta($post->ID, 'testimonial_role', true);
    $rating = get_post_meta($post->ID, 'testimonial_rating', true) ?: 5;
    ?>
    <table class="form-table">
        <tr><th>Jabatan/Institusi</th><td><input type="text" name="testimonial_role" value="<?php echo esc_attr($role); ?>" class="large-text" placeholder="Ketua Lab — Universitas X"></td></tr>
        <tr><th>Rating (1-5)</th><td><input type="number" name="testimonial_rating" value="<?php echo esc_attr($rating); ?>" min="1" max="5"></td></tr>
    </table>
    <p class="description">Isi kutipan di editor di atas. Foto: gunakan Featured Image.</p>
    <?php
}

function labnesia_service_meta_cb($post) {
    wp_nonce_field('labnesia_save_meta', 'labnesia_meta_nonce');
    $icon = get_post_meta($post->ID, 'service_icon', true);
    $slug = get_post_meta($post->ID, 'service_slug', true);
    ?>
    <table class="form-table">
        <tr><th>Ikon</th><td>
            <select name="service_icon">
                <?php foreach(['FileCheck','GraduationCap','Award','Users','Microscope','Lightbulb'] as $ic): ?>
                <option value="<?php echo esc_attr($ic); ?>" <?php selected($icon, $ic); ?>><?php echo esc_html($ic); ?></option>
                <?php endforeach; ?>
            </select>
        </td></tr>
        <tr><th>Slug URL</th><td><input type="text" name="service_slug" value="<?php echo esc_attr($slug); ?>" class="regular-text" placeholder="pendampingan"></td></tr>
    </table>
    <?php
}

// ─── Save Meta ───────────────────────────────────────────────────────────────
function labnesia_save_meta($post_id) {
    if (!isset($_POST['labnesia_meta_nonce']) || !wp_verify_nonce($_POST['labnesia_meta_nonce'], 'labnesia_save_meta')) return;
    if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) return;
    if (!current_user_can('edit_post', $post_id)) return;

    $event_fields = ['event_type','event_sector','event_start_date','event_duration','event_mode','event_price','event_early_bird'];
    foreach ($event_fields as $field) {
        if (isset($_POST[$field])) {
            update_post_meta($post_id, $field, sanitize_text_field($_POST[$field]));
        }
    }

    $other_fields = ['expert_title','expert_expertise','partner_url','testimonial_role','testimonial_rating','service_icon','service_slug'];
    foreach ($other_fields as $field) {
        if (isset($_POST[$field])) {
            update_post_meta($post_id, $field, sanitize_text_field($_POST[$field]));
        }
    }
}
add_action('save_post', 'labnesia_save_meta');

// ─── Query Helpers ────────────────────────────────────────────────────────────
function labnesia_get_events(int $count = 3): array {
    $query = new WP_Query([
        'post_type'      => 'labnesia_event',
        'posts_per_page' => $count,
        'post_status'    => 'publish',
        'meta_key'       => 'event_start_date',
        'orderby'        => 'meta_value',
        'order'          => 'ASC',
        'meta_query'     => [[
            'key'     => 'event_start_date',
            'value'   => date('Y-m-d'),
            'compare' => '>=',
            'type'    => 'DATE',
        ]],
    ]);
    return $query->posts ?: [];
}

function labnesia_get_experts(int $count = 6): array {
    $query = new WP_Query([
        'post_type'      => 'labnesia_expert',
        'posts_per_page' => $count,
        'post_status'    => 'publish',
        'orderby'        => 'menu_order',
        'order'          => 'ASC',
    ]);
    return $query->posts ?: [];
}

function labnesia_get_partners(): array {
    $query = new WP_Query([
        'post_type'      => 'labnesia_partner',
        'posts_per_page' => -1,
        'post_status'    => 'publish',
        'orderby'        => 'menu_order',
        'order'          => 'ASC',
    ]);
    return $query->posts ?: [];
}

function labnesia_get_testimonials(int $count = 1): array {
    $query = new WP_Query([
        'post_type'      => 'labnesia_testimonial',
        'posts_per_page' => $count,
        'post_status'    => 'publish',
        'orderby'        => 'menu_order',
        'order'          => 'ASC',
    ]);
    return $query->posts ?: [];
}

function labnesia_get_services(int $count = 3): array {
    $query = new WP_Query([
        'post_type'      => 'labnesia_service',
        'posts_per_page' => $count,
        'post_status'    => 'publish',
        'orderby'        => 'menu_order',
        'order'          => 'ASC',
    ]);
    return $query->posts ?: [];
}
