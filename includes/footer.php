<!-- ==========================================================
    RICH FOOTER SECTION (Clean, Red Accents & Rich Information)
========================================================== -->
<footer class="app-footer">
    <div class="container">
        <div class="row gy-4 mb-5">
            <!-- Kolom 1: Tentang EMU Japan -->
            <div class="col-lg-4 col-md-6">
                <div class="footer-brand d-flex align-items-center gap-2 mb-3">
                    <span class="brand-text">EMU Japan</span>
                    <span class="badge-version">v1.0.0</span>
                </div>
                <p class="footer-about-text">
                    Platform edukasi dan persiapan karir terbaik untuk membantu mewujudkan impianmu belajar, bekerja, dan bertumbuh di Jepang.
                </p>
            </div>

            <!-- Kolom 2: Komunitas Belajar Bersama -->
            <div class="col-lg-4 col-md-6">
                <h6 class="footer-title">Komunitas Belajar</h6>
                <p class="footer-about-text mb-3">Gabung bersama ribuan pelajar lainnya untuk diskusi, berbagi materi, dan tanya jawab harian.</p>
                <div class="d-flex flex-column gap-2">
                    <a href="https://chat.whatsapp.com/..." target="_blank" class="community-link-item">
                        <div class="icon-box whatsapp"><i class="bi bi-whatsapp"></i></div>
                        <div>
                            <span class="d-block link-label">Study Room 1</span>
                            <span class="d-block link-desc">Diskusi harian & tanya jawab cepat</span>
                        </div>
                    </a>
                    <a href="https://chat.whatsapp.com/..." target="_blank" class="community-link-item">
                        <div class="icon-box whatsapp"><i class="bi bi-whatsapp"></i></div>
                        <div>
                            <span class="d-block link-label">Study Room 2</span>
                            <span class="d-block link-desc">Ruang diskusi tambahan & teman belajar</span>
                        </div>
                    </a>
                </div>
            </div>

            <!-- Kolom 3: Media Sosial & Hubungi Kami -->
            <div class="col-lg-4 col-md-12">
                <h6 class="footer-title">Ikuti Media Sosial</h6>
                <p class="footer-about-text mb-3">Dapatkan konten edukasi gratis dan update harian seputar kehidupan di Jepang.</p>
                
                <div class="social-icon-wrapper d-flex align-items-center gap-2">
                    <!-- TikTok (Media Sosial Utama) -->
                    <a href="https://tiktok.com/@..." target="_blank" class="social-icon-btn featured-tiktok" title="TikTok Utama">
                        <i class="bi bi-tiktok"></i>
                    </a>
                    <!-- Instagram -->
                    <a href="https://instagram.com/..." target="_blank" class="social-icon-btn" title="Instagram">
                        <i class="bi bi-instagram"></i>
                    </a>
                    <!-- Channel WhatsApp -->
                    <a href="https://whatsapp.com/channel/..." target="_blank" class="social-icon-btn" title="WhatsApp Channel">
                        <i class="bi bi-whatsapp"></i>
                    </a>
                </div>

                <div class="mt-4">
                    <h6 class="footer-title-sub">Butuh Bantuan?</h6>
                    <a href="mailto:info@emujapan.com" class="footer-contact-link">
                        <i class="bi bi-envelope-fill"></i> info@emujapan.com
                    </a>
                </div>
            </div>
        </div>

        <hr class="footer-divider">

        <!-- Baris Paling Bawah: Hak Cipta & Tautan Cepat -->
        <div class="row align-items-center justify-content-between pt-2">
            <div class="col-md-6 text-center text-md-start">
                <p class="footer-copyright mb-0">
                    &copy; <?= date('Y'); ?> EMU Japan. All rights reserved. 
                </p>
            </div>
            <div class="col-md-6 text-center text-md-end mt-2 mt-md-0">
                <div class="footer-links d-flex justify-content-center justify-content-md-end gap-3">
                    <a href="#" class="footer-link">Panduan</a>
                    <a href="#" class="footer-link">Kebijakan Privasi</a>
                    <a href="#" class="footer-link">Syarat & Ketentuan</a>
                </div>
            </div>
        </div>
    </div>
</footer>

<?php include __DIR__.'/scripts.php'; ?>

</body>
</html>