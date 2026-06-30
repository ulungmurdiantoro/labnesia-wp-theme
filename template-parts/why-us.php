<?php defined('ABSPATH') || exit;

$reasons = [
    ['icon' => 'star',         'title' => 'Dijamin Lulus Akreditasi (KAN)',   'desc' => 'Rekam jejak lebih dari 30 laboratorium sukses terakreditasi adalah bukti nyata komitmen mutu kami.', 'featured' => true],
    ['icon' => 'wallet',       'title' => 'Biaya Terjangkau & Fleksibel',     'desc' => 'Skema disesuaikan dengan anggaran dan kebutuhan laboratorium Anda.'],
    ['icon' => 'users',        'title' => 'Praktik Langsung dari Pakarnya',   'desc' => 'Dibimbing oleh praktisi berpengalaman dengan pendekatan sistematis.'],
    ['icon' => 'graduation-cap','title'=> 'Jaminan Kompetensi SDM',           'desc' => 'Fokus pada penguatan pengetahuan mutu dan teknis dengan sertifikasi berstandar.'],
    ['icon' => 'clock',        'title' => 'Progress Terpantau',               'desc' => 'Pendampingan dipantau tim internal dengan dukungan administratif penuh.'],
    ['icon' => 'target',       'title' => 'Output Jelas, Outcome Berdampak',  'desc' => 'Program dirancang untuk memberikan hasil nyata bagi laboratorium & institusi.'],
    ['icon' => 'trending-up',  'title' => 'Lab Jadi Income Generator',        'desc' => 'Ubah lab dari cost center menjadi revenue center yang mendukung institusi.'],
];
?>

<section class="section bg-navy text-white relative overflow-hidden">
    <div class="absolute inset-0 bg-grid-pattern opacity-20 pointer-events-none"></div>
    <div class="absolute top-0 left-1/4 w-[400px] h-[400px] bg-lime/10 rounded-full blur-3xl pointer-events-none"></div>

    <div class="relative container-x">
        <div class="text-center mb-16">
            <p class="eyebrow !text-lime mb-4 justify-center">7 Alasan</p>
            <h2 class="font-display text-display-lg text-white text-balance max-w-3xl mx-auto">
                Mengapa lab terkemuka memilih Labnesia sebagai mitra mereka.
            </h2>
        </div>

        <div class="grid md:grid-cols-2 lg:grid-cols-4 gap-4">
            <?php foreach ($reasons as $r):
                $is_featured = !empty($r['featured']);
            ?>
            <div class="group relative p-6 rounded-2xl transition-all hover:-translate-y-1 <?php echo $is_featured
                ? 'lg:col-span-2 lg:row-span-2 bg-lime text-navy p-10'
                : 'bg-white/5 border border-white/10 hover:bg-white/10'; ?>">

                <div class="w-12 h-12 rounded-xl grid place-items-center mb-5 <?php echo $is_featured ? 'bg-navy text-lime' : 'bg-lime/20 text-lime'; ?>">
                    <?php echo labnesia_icon($r['icon'], $is_featured ? 28 : 20); ?>
                </div>

                <h3 class="font-display <?php echo $is_featured ? 'text-3xl mb-3' : 'text-lg mb-2'; ?>">
                    <?php echo esc_html($r['title']); ?>
                </h3>

                <p class="<?php echo $is_featured ? 'text-navy/80 text-base' : 'text-white/60 text-sm'; ?> leading-relaxed">
                    <?php echo esc_html($r['desc']); ?>
                </p>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>
