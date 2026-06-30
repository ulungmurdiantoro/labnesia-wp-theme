</main><!-- /.main -->

<footer class="relative bg-navy text-white overflow-hidden">
    <!-- Decorative -->
    <div class="absolute inset-0 bg-grid-pattern opacity-30 pointer-events-none"></div>
    <div class="absolute top-0 right-0 w-[600px] h-[600px] bg-lime/10 rounded-full blur-3xl -translate-y-1/2 translate-x-1/2 pointer-events-none"></div>

    <div class="relative container-x pt-20 pb-10">

        <!-- CTA dalam footer -->
        <div class="border-b border-white/10 pb-16 mb-16">
            <div class="grid md:grid-cols-[1fr_auto] gap-8 items-end">
                <div>
                    <p class="eyebrow !text-lime mb-4">Siap mengembangkan lab Anda?</p>
                    <h2 class="font-display text-display-md text-white text-balance max-w-2xl">
                        Mari ubah laboratorium Anda dari
                        <em class="not-italic text-lime">cost center</em> menjadi
                        <em class="not-italic text-lime">revenue center</em>.
                    </h2>
                </div>
                <a href="<?php echo esc_url(home_url('/kontak')); ?>"
                   class="btn-secondary !py-4 !px-8 whitespace-nowrap">
                    Mulai Konsultasi →
                </a>
            </div>
        </div>

        <!-- Grid Kolom -->
        <div class="grid md:grid-cols-2 lg:grid-cols-4 gap-12 mb-16">

            <!-- Brand -->
            <div class="lg:col-span-1">
                <div class="flex items-baseline mb-4">
                    <span class="font-display text-3xl font-bold text-white">lab</span>
                    <span class="font-display text-3xl font-bold text-lime">nesia</span>
                </div>
                <p class="text-white/60 text-sm leading-relaxed mb-6">
                    Mitra terpercaya dalam membangun laboratorium berdaya saing dan terakreditasi global.
                </p>
                <div class="flex gap-3">
                    <a href="https://instagram.com/labnesia.id"
                       aria-label="Instagram"
                       class="w-10 h-10 grid place-items-center rounded-full bg-white/5 hover:bg-lime hover:text-navy transition-colors">
                        <?php echo labnesia_icon('instagram', 18); ?>
                    </a>
                    <a href="#"
                       aria-label="LinkedIn"
                       class="w-10 h-10 grid place-items-center rounded-full bg-white/5 hover:bg-lime hover:text-navy transition-colors">
                        <?php echo labnesia_icon('linkedin', 18); ?>
                    </a>
                    <a href="https://labnesia.id"
                       aria-label="Website"
                       class="w-10 h-10 grid place-items-center rounded-full bg-white/5 hover:bg-lime hover:text-navy transition-colors">
                        <?php echo labnesia_icon('globe', 18); ?>
                    </a>
                </div>
            </div>

            <!-- Layanan -->
            <div>
                <h3 class="font-mono text-xs uppercase tracking-widest text-lime mb-5">Layanan</h3>
                <ul class="space-y-3 text-sm text-white/70">
                    <li><a href="<?php echo esc_url(home_url('/layanan/pendampingan')); ?>" class="hover:text-lime transition-colors">Pendampingan ISO 17025</a></li>
                    <li><a href="<?php echo esc_url(home_url('/layanan/bootcamp')); ?>" class="hover:text-lime transition-colors">Bootcamp</a></li>
                    <li><a href="<?php echo esc_url(home_url('/layanan/sertifikasi')); ?>" class="hover:text-lime transition-colors">Sertifikasi Kompetensi</a></li>
                    <li><a href="<?php echo esc_url(home_url('/layanan/webinar')); ?>" class="hover:text-lime transition-colors">Webinar</a></li>
                </ul>
            </div>

            <!-- Perusahaan -->
            <div>
                <h3 class="font-mono text-xs uppercase tracking-widest text-lime mb-5">Perusahaan</h3>
                <ul class="space-y-3 text-sm text-white/70">
                    <li><a href="<?php echo esc_url(home_url('/tentang')); ?>" class="hover:text-lime transition-colors">Tentang Kami</a></li>
                    <li><a href="<?php echo esc_url(home_url('/pakar')); ?>" class="hover:text-lime transition-colors">Tim Pakar</a></li>
                    <li><a href="<?php echo esc_url(home_url('/mitra')); ?>" class="hover:text-lime transition-colors">Mitra</a></li>
                    <li><a href="<?php echo esc_url(home_url('/blog')); ?>" class="hover:text-lime transition-colors">Blog & Artikel</a></li>
                    <li><a href="<?php echo esc_url(home_url('/event')); ?>" class="hover:text-lime transition-colors">Event Mendatang</a></li>
                </ul>
            </div>

            <!-- Kontak -->
            <div>
                <h3 class="font-mono text-xs uppercase tracking-widest text-lime mb-5">Hubungi Kami</h3>
                <ul class="space-y-4 text-sm text-white/70">
                    <li class="flex gap-3">
                        <?php echo labnesia_icon('map-pin', 18, 'text-lime shrink-0 mt-0.5'); ?>
                        <span>Kompleks Ruko Bali, Jl. Teras Bali No.12, Bubakan, Kec. Mijen, Kota Semarang, Jawa Tengah 50216</span>
                    </li>
                    <li class="flex gap-3">
                        <?php echo labnesia_icon('mail', 18, 'text-lime shrink-0'); ?>
                        <a href="mailto:info@labnesia.id" class="hover:text-lime transition-colors">info@labnesia.id</a>
                    </li>
                    <li class="flex gap-3">
                        <?php echo labnesia_icon('phone', 18, 'text-lime shrink-0'); ?>
                        <div class="space-y-1">
                            <a href="https://wa.me/6282172221567" class="block hover:text-lime transition-colors">+62 821-7222-1567 (Endang)</a>
                            <a href="https://wa.me/6285185000367" class="block hover:text-lime transition-colors">+62 851-8500-0367 (Atikah)</a>
                        </div>
                    </li>
                </ul>
            </div>
        </div>

        <!-- Bottom bar -->
        <div class="flex flex-wrap items-center justify-between gap-6 pt-8 border-t border-white/10 text-xs text-white/50">
            <div>&copy; <?php echo date('Y'); ?> Labnesia by PT Padma Global Nusatama. All rights reserved.</div>
            <div class="flex items-center gap-6">
                <span>LSP-033-IDN</span>
                <span>•</span>
                <span>Terakreditasi KAN</span>
                <span>•</span>
                <span>Diakui IAF MLA</span>
            </div>
        </div>
    </div>
</footer>

<?php wp_footer(); ?>
</body>
</html>
