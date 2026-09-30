<header class="site-header">
	<div class="nav-shell">
		<a class="brand" href="{{ route('home') }}" aria-label="SuaraSekolah, Beranda">
			<i class="fa-solid fa-paper-plane brand-mark" aria-hidden="true"></i>
			<span class="brand-name">Suara<span>Sekolah</span></span>
		</a>

		<nav class="nav-links" aria-label="Navigasi utama">
			<a class="active" href="{{ route('home') }}#beranda" aria-current="page">Beranda</a>
			<a href="{{ route('home') }}#tentang">Tentang</a>
			<a href="{{ route('home') }}#cara-kerja">Cara Kerja</a>
			<a href="{{ route('home') }}#aspirasi">Aspirasi</a>
			<a class="login-link" href="{{ route('home') }}#masuk">Masuk</a>
		</nav>
	</div>
</header>

@push('scripts')
	<script>
		(() => {
			const navigation = document.querySelector('.nav-links');
			if (!navigation) return;
			const header = document.querySelector('.site-header');

			if (header) {
				const syncHeaderHeight = () => {
					document.documentElement.style.setProperty(
						'--site-header-height',
						`${header.getBoundingClientRect().height}px`
					);
				};

				syncHeaderHeight();
				if ('ResizeObserver' in window) {
					new ResizeObserver(syncHeaderHeight).observe(header);
				} else {
					window.addEventListener('resize', syncHeaderHeight);
				}
			}

			const sectionLinks = Array.from(navigation.querySelectorAll('a[href*="#"]'))
				.map((link) => {
					const url = new URL(link.href, window.location.href);
					const sectionId = decodeURIComponent(url.hash.slice(1));
					return url.pathname === window.location.pathname && sectionId
						? { link, section: document.getElementById(sectionId) }
						: null;
				})
				.filter((item) => item && item.section);

			if (!sectionLinks.length) return;

			const updateActiveLink = () => {
				let activeItem = sectionLinks[0];
				const activationLine = window.innerHeight * 0.35;

				for (const item of sectionLinks) {
					if (item.section.getBoundingClientRect().top <= activationLine) {
						activeItem = item;
					}
				}

				for (const item of sectionLinks) {
					const isActive = item === activeItem;
					item.link.classList.toggle('active', isActive);
					if (isActive) {
						item.link.setAttribute('aria-current', 'location');
					} else {
						item.link.removeAttribute('aria-current');
					}
				}
			};

			window.addEventListener('scroll', updateActiveLink, { passive: true });
			window.addEventListener('resize', updateActiveLink);
			const initialSection = sectionLinks.find(
				(item) => item.section.id === decodeURIComponent(window.location.hash.slice(1))
			);
			if (initialSection) initialSection.section.scrollIntoView();
			updateActiveLink();
		})();
	</script>
@endpush
