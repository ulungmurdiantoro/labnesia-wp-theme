<?php defined('ABSPATH') || exit;

$testimonials = $args['testimonials'] ?? [];

$fallback_name  = 'Wawan Abdullah Setiawan, S.Si., M.Si.';
$fallback_role  = 'Ketua Divisi Biomolekuler — UPT Laboratorium Terpadu Universitas Lampung';
$fallback_quote = 'Kami mendapatkan pendampingan dari Labnesia saat persiapan hingga proses perolehan ISO/IEC 17025. Metode pendampingan yang baik dan menyenangkan menjadi kunci kelancaran kami dalam proses Akreditasi KAN. Kami merasa sangat terbantu, mendapat wawasan baru, serta info terupdate seputar laboratorium.';
$fallback_rating = 5;

if (!empty($testimonials)) {
    $t       = $testimonials[0];
    $name    = $t->post_title;
    $role    = get_post_meta($t->ID, 'testimonial_role', true);
    $quote   = get_the_content(null, false, $t);
    $rating  = (int) (get_post_meta($t->ID, 'testimonial_rating', true) ?: 5);
    $thumb   = get_post_thumbnail_id($t->ID);
} else {
    $name   = $fallback_name;
    $role   = $fallback_role;
    $quote  = $fallback_quote;
    $rating = $fallback_rating;
    $thumb  = null;
}

$initials = labnesia_get_initials($name);
?>

<section class="section">
    <div class="container-x">
        <div class="relative max-w-5xl mx-auto bg-gradient-to-br from-navy via-navy-700 to-navy text-white rounded-[2.5rem] p-10 md:p-16 overflow-hidden">
            <!-- Decorative -->
            <div class="absolute top-8 right-8 text-lime/20 pointer-events-none">
                <?php echo labnesia_icon('quote', 120, ''); ?>
            </div>
            <div class="absolute -bottom-20 -left-20 w-[400px] h-[400px] bg-lime/10 rounded-full blur-3xl pointer-events-none"></div>

            <div class="relative">
                <p class="eyebrow !text-lime mb-6">Testimoni</p>

                <!-- Stars -->
                <div class="flex gap-1 mb-8">
                    <?php for ($i = 0; $i < $rating; $i++): ?>
                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24"
                         fill="#94cc79" stroke="#94cc79" stroke-width="1" aria-hidden="true">
                        <polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/>
                    </svg>
                    <?php endfor; ?>
                </div>

                <blockquote class="font-display text-2xl md:text-4xl leading-snug text-balance mb-10">
                    "<?php echo esc_html($quote); ?>"
                </blockquote>

                <div class="flex items-center gap-4 pt-8 border-t border-white/10">
                    <div class="w-14 h-14 rounded-full bg-lime grid place-items-center text-navy font-bold text-lg shrink-0 overflow-hidden">
                        <?php if ($thumb): ?>
                            <?php echo wp_get_attachment_image($thumb, [56, 56], false, ['class' => 'w-full h-full object-cover rounded-full']); ?>
                        <?php else: ?>
                            <?php echo esc_html($initials); ?>
                        <?php endif; ?>
                    </div>
                    <div>
                        <div class="font-medium"><?php echo esc_html($name); ?></div>
                        <div class="text-sm text-white/60"><?php echo esc_html($role); ?></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
