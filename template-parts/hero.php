<?php defined('ABSPATH') || exit; ?>

<section class="relative pt-32 md:pt-40 pb-20 overflow-hidden">
    <!-- Decorative background -->
    <div class="absolute inset-0 bg-radial-navy"></div>
    <div class="absolute top-20 right-0 w-[500px] h-[500px] bg-lime/10 rounded-full blur-[120px]"></div>
    <div class="absolute -bottom-20 -left-20 w-[400px] h-[400px] bg-navy/5 rounded-full blur-[100px]"></div>

    <div class="relative container-x">
        <!-- Trust badges -->
        <div class="flex flex-wrap items-center gap-4 mb-8 animate-fade-in">
            <div class="inline-flex items-center gap-2 px-4 py-2 bg-white border border-navy/10 rounded-full text-xs font-mono uppercase tracking-wider text-navy shadow-sm">
                <?php echo labnesia_icon('shield-check', 14, 'text-lime-600'); ?>
                Terakreditasi KAN
            </div>
            <div class="inline-flex items-center gap-2 px-4 py-2 bg-white border border-navy/10 rounded-full text-xs font-mono uppercase tracking-wider text-navy shadow-sm">
                <?php echo labnesia_icon('award', 14, 'text-lime-600'); ?>
                Diakui IAF MLA
            </div>
            <div class="inline-flex items-center gap-2 px-4 py-2 bg-white border border-navy/10 rounded-full text-xs font-mono uppercase tracking-wider text-navy shadow-sm">
                <?php echo labnesia_icon('sparkles', 14, 'text-lime-600'); ?>
                LSP-033-IDN
            </div>
        </div>

        <div class="grid lg:grid-cols-[1.3fr_1fr] gap-16 items-end">
            <div>
                <h1 class="font-display text-display-xl text-navy text-balance leading-[0.95]">
                    Lab yang <em class="not-italic relative">
                        <span class="relative z-10">akurat</span>
                        <svg class="absolute -bottom-2 left-0 w-full" viewBox="0 0 200 8" preserveAspectRatio="none" aria-hidden="true">
                            <path d="M0 4 Q50 0 100 4 T200 4" fill="none" stroke="#94cc79" stroke-width="4" stroke-linecap="round"/>
                        </svg>
                    </em>,
                    <br>
                    dan jauh lebih <span class="text-lime-600">berdampak</span>.
                </h1>

                <p class="mt-8 text-xl text-ink/70 max-w-2xl text-pretty leading-relaxed">
                    Mitra pengembangan laboratorium berstandar internasional — dari pendampingan akreditasi
                    <strong class="text-navy">ISO/IEC 17025:2017</strong> hingga sertifikasi kompetensi SDM yang diakui global.
                </p>

                <div class="mt-10 flex flex-wrap gap-4">
                    <a href="<?php echo esc_url(home_url('/kontak')); ?>" class="btn-primary group">
                        Konsultasi Gratis
                        <?php echo labnesia_icon('arrow-up-right', 18, 'group-hover:translate-x-0.5 group-hover:-translate-y-0.5 transition-transform'); ?>
                    </a>
                    <a href="<?php echo esc_url(home_url('/layanan/pendampingan')); ?>" class="btn-outline">
                        Lihat Program Pendampingan
                    </a>
                </div>

                <!-- Quick stats -->
                <div class="mt-14 grid grid-cols-3 gap-6 max-w-2xl pt-8 border-t border-navy/10">
                    <div>
                        <div class="font-display text-4xl font-bold text-navy">30+</div>
                        <div class="text-xs uppercase tracking-wider text-ink/60 mt-1">Lab Terakreditasi</div>
                    </div>
                    <div>
                        <div class="font-display text-4xl font-bold text-navy">100+</div>
                        <div class="text-xs uppercase tracking-wider text-ink/60 mt-1">Personil Bersertifikat</div>
                    </div>
                    <div>
                        <div class="font-display text-4xl font-bold text-navy">30+</div>
                        <div class="text-xs uppercase tracking-wider text-ink/60 mt-1">Event Terselenggara</div>
                    </div>
                </div>
            </div>

            <!-- Visual card -->
            <div class="relative hidden lg:block">
                <div class="relative">
                    <!-- Main card -->
                    <div class="relative bg-gradient-to-br from-navy to-navy-700 rounded-3xl p-8 text-white shadow-2xl shadow-navy/30 rotate-2 hover:rotate-0 transition-transform duration-500">
                        <div class="flex items-start justify-between mb-8">
                            <div>
                                <div class="text-xs font-mono uppercase tracking-widest text-lime mb-2">Sertifikasi Aktif</div>
                                <div class="font-display text-3xl font-bold">ISO/IEC<br>17025:2017</div>
                            </div>
                            <div class="w-14 h-14 rounded-2xl bg-lime grid place-items-center">
                                <?php echo labnesia_icon('shield-check', 28, 'text-navy'); ?>
                            </div>
                        </div>
                        <div class="space-y-3 text-sm">
                            <div class="flex justify-between border-b border-white/10 pb-2">
                                <span class="text-white/60">Standard</span>
                                <span>Laboratory Quality</span>
                            </div>
                            <div class="flex justify-between border-b border-white/10 pb-2">
                                <span class="text-white/60">Recognized by</span>
                                <span>KAN · IAF MLA</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-white/60">Coverage</span>
                                <span>Global</span>
                            </div>
                        </div>
                    </div>

                    <!-- Floating sub-card -->
                    <div class="absolute -bottom-6 -left-8 bg-lime rounded-2xl p-5 shadow-xl shadow-lime/30 -rotate-3 hover:rotate-0 transition-transform duration-500 max-w-[200px]">
                        <div class="text-navy font-display text-2xl font-bold leading-tight">Jaminan<br>Lulus.</div>
                        <div class="text-navy/70 text-xs mt-2">Rekam jejak 30+ lab terakreditasi</div>
                    </div>

                    <!-- Floating badge -->
                    <div class="absolute -top-4 -right-4 bg-white rounded-full px-4 py-2 shadow-lg border border-navy/5 text-xs font-mono">
                        <span class="text-lime-600 font-bold">●</span> Live: 100+ alumni
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
