<?php defined('ABSPATH') || exit;

$stats = [
    ['value' => '30+',  'label' => 'Laboratorium',       'sub' => 'sukses akreditasi KAN'],
    ['value' => '100+', 'label' => 'SDM Tersertifikasi', 'sub' => 'kompetensi diakui internasional'],
    ['value' => '15+',  'label' => 'Sektor Lab',         'sub' => 'lingkungan, pangan, kimia, dll'],
    ['value' => '12',   'label' => 'Pakar Berpengalaman','sub' => 'dari berbagai institusi'],
];
?>

<section class="border-y border-navy/5 bg-gradient-to-b from-white to-navy/[0.02]">
    <div class="container-x py-16">
        <div class="grid grid-cols-2 lg:grid-cols-4 gap-12">
            <?php foreach ($stats as $s): ?>
            <div class="group">
                <div class="font-display text-5xl md:text-6xl font-bold text-navy group-hover:text-lime-600 transition-colors">
                    <?php echo esc_html($s['value']); ?>
                </div>
                <div class="mt-3 font-medium text-ink"><?php echo esc_html($s['label']); ?></div>
                <div class="text-sm text-ink/60 mt-1"><?php echo esc_html($s['sub']); ?></div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>
