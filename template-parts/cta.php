<?php defined('ABSPATH') || exit; ?>

<section class="section relative overflow-hidden">
    <div class="container-x">
        <div class="relative bg-lime rounded-[3rem] p-12 md:p-20 overflow-hidden">
            <!-- Decorative stripes -->
            <svg class="absolute top-0 right-0 h-full opacity-10 pointer-events-none" viewBox="0 0 200 400" preserveAspectRatio="xMaxYMid slice" aria-hidden="true">
                <defs>
                    <pattern id="stripes" x="0" y="0" width="20" height="20" patternUnits="userSpaceOnUse" patternTransform="rotate(45)">
                        <line x1="0" y1="0" x2="0" y2="20" stroke="#1e196a" stroke-width="10"/>
                    </pattern>
                </defs>
                <rect width="200" height="400" fill="url(#stripes)"/>
            </svg>

            <div class="relative grid md:grid-cols-[1.5fr_1fr] gap-12 items-center">
                <div>
                    <p class="font-mono text-xs uppercase tracking-widest text-navy/70 mb-4">
                        — Kelas Pendampingan ISO/IEC 17025:2017
                    </p>
                    <h2 class="font-display text-display-md text-navy text-balance leading-[1.05] mb-6">
                        Upgrade lab Anda dari
                        <em class="not-italic underline decoration-4 decoration-navy/40">cost center</em>
                        menjadi <em class="not-italic">revenue center</em>.
                    </h2>
                    <p class="text-lg text-navy/80 max-w-xl text-pretty">
                        Pendampingan menyeluruh 14 hari + akses penuh 12 bulan ke webinar & bootcamp.
                        Slot terbatas — amankan sekarang sebelum kuota penuh.
                    </p>
                </div>

                <div class="flex flex-col gap-3">
                    <a href="<?php echo esc_url(home_url('/layanan/pendampingan')); ?>"
                       class="btn bg-navy text-white hover:bg-navy-700 hover:shadow-xl hover:shadow-navy/20 hover:-translate-y-0.5 text-lg !py-5 justify-between group">
                        <span>Daftar Sekarang</span>
                        <?php echo labnesia_icon('arrow-up-right', 20, 'group-hover:translate-x-0.5 group-hover:-translate-y-0.5 transition-transform'); ?>
                    </a>
                    <a href="https://wa.me/6282172221567?text=Halo%20Labnesia%2C%20saya%20tertarik%20dengan%20program%20pendampingan%20ISO%2017025"
                       class="btn bg-white text-navy hover:bg-navy hover:text-white text-lg !py-5 justify-between group">
                        <span>Chat via WhatsApp</span>
                        <?php echo labnesia_icon('message-circle', 20); ?>
                    </a>
                    <p class="text-xs text-navy/60 text-center mt-2">
                        Atau hubungi <strong>+62 821-7222-1567</strong> (Endang)
                    </p>
                </div>
            </div>
        </div>
    </div>
</section>
