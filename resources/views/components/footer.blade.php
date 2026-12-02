<footer class="site-footer" aria-label="Footer platform SuaraSekolah">
    <div class="footer-shell">
        <div class="footer-top">
            <div class="footer-brand-col">
                <a class="footer-brand" href="{{ route('home') }}" aria-label="SuaraSekolah, Beranda">
                    <span class="footer-brand-icon">
                        <x-icon name="paper-plane" aria-hidden="true" />
                    </span>
                    <span class="footer-brand-text">Suara<span>Sekolah</span></span>
                </a>
                <p class="footer-description">
                    Wadah digital resmi bagi seluruh siswa untuk menyampaikan aspirasi, kritik, dan ide inovatif secara aman, transparan, dan konstruktif demi kemajuan sekolah tercinta.
                </p>
                <div class="footer-badges">
                    <span class="footer-badge-pill">
                        <x-icon name="shield-halved" aria-hidden="true" /> 100% Aman &amp; Terpercaya
                    </span>
                    <span class="footer-badge-pill">
                        <x-icon name="bolt" aria-hidden="true" /> Respon Terbuka
                    </span>
                </div>
            </div>

            <div class="footer-col">
                <h3 class="footer-heading">Navigasi Utama</h3>
                <ul class="footer-links">
                    <li><a href="{{ route('home') }}#beranda"><x-icon name="chevron-right" aria-hidden="true" /> Beranda</a></li>
                    <li><a href="{{ route('home') }}#tentang"><x-icon name="chevron-right" aria-hidden="true" /> Tentang Kami</a></li>
                    <li><a href="{{ route('home') }}#kategori"><x-icon name="chevron-right" aria-hidden="true" /> Kategori Aspirasi</a></li>
                    <li><a href="{{ route('home') }}#cara-kerja"><x-icon name="chevron-right" aria-hidden="true" /> Alur Pelaporan</a></li>
                    <li><a href="{{ route('home') }}#aspirasi"><x-icon name="chevron-right" aria-hidden="true" /> Aspirasi Publik</a></li>
                    <li><a href="{{ route('home') }}#faq"><x-icon name="chevron-right" aria-hidden="true" /> Tanya Jawab</a></li>
                </ul>
            </div>

            <div class="footer-col">
                <h3 class="footer-heading">Kategori Populer</h3>
                <ul class="footer-links">
                    <li><a href="{{ route('home') }}#aspirasi"><x-icon name="screwdriver-wrench" aria-hidden="true" /> Fasilitas &amp; Kelas</a></li>
                    <li><a href="{{ route('home') }}#aspirasi"><x-icon name="wifi" aria-hidden="true" /> Teknologi &amp; Internet</a></li>
                    <li><a href="{{ route('home') }}#aspirasi"><x-icon name="broom" aria-hidden="true" /> Kebersihan Lingkungan</a></li>
                    <li><a href="{{ route('home') }}#aspirasi"><x-icon name="book-open-reader" aria-hidden="true" /> Fasilitas Belajar</a></li>
                    <li><a href="{{ route('home') }}#aspirasi"><x-icon name="medal" aria-hidden="true" /> Kegiatan &amp; Ekstrakurikuler</a></li>
                </ul>
            </div>

            <div class="footer-col footer-contact-col">
                <h3 class="footer-heading">Pusat Layanan Siswa</h3>
                <div class="footer-contact-item">
                    <x-icon name="school-flag" aria-hidden="true" />
                    <div>
                        <strong>Ruang Layanan Kesiswaan &amp; BK</strong>
                        <span>Gedung Utama Lantai 1, Kampus Sekolah</span>
                    </div>
                </div>
                <div class="footer-contact-item">
                    <x-icon name="envelope" aria-hidden="true" />
                    <div>
                        <strong>Surel Bantuan</strong>
                        <a href="mailto:aspirasi@suarasekolah.sch.id">aspirasi@suarasekolah.sch.id</a>
                    </div>
                </div>
                <div class="footer-contact-item">
                    <x-icon name="clock" aria-hidden="true" />
                    <div>
                        <strong>Jam Layanan Peninjauan</strong>
                        <span>Senin - Jumat, 07:00 - 15:30 WIB</span>
                    </div>
                </div>
            </div>
        </div>

        <div class="footer-bottom">
            <p class="footer-copyright">
                &copy; {{ date('Y') }} <strong>SuaraSekolah</strong>. Bersama kita wujudkan sekolah yang lebih berprestasi dan nyaman.
            </p>
            <div class="footer-socials">
                <a href="#instagram" aria-label="Instagram SuaraSekolah"><x-icon name="instagram" aria-hidden="true" /></a>
                <a href="#youtube" aria-label="YouTube SuaraSekolah"><x-icon name="youtube" aria-hidden="true" /></a>
                <a href="#twitter" aria-label="Twitter SuaraSekolah"><x-icon name="x-twitter" aria-hidden="true" /></a>
                <a href="#tiktok" aria-label="TikTok SuaraSekolah"><x-icon name="tiktok" aria-hidden="true" /></a>
            </div>
        </div>

        <div class="footer-wordmark" aria-hidden="true">Suara Sekolah</div>
    </div>
</footer>
