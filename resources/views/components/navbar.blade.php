<header class="site-header {{ request()->routeIs('home') ? 'is-transparent' : 'is-scrolled' }}" id="siteHeader">
	<div class="scroll-progress-container" aria-hidden="true">
		<div class="scroll-progress-bar" id="scrollProgress"></div>
	</div>

	<div class="nav-shell">
		<a class="brand" href="{{ route('home') }}" aria-label="SuaraSekolah, Beranda">
			<span class="brand-icon-wrapper">
				<x-icon name="paper-plane" class="brand-mark" aria-hidden="true" />
			</span>
			<span class="brand-name">Suara<span>Sekolah</span></span>
		</a>

		<button class="nav-toggle" id="navToggle" type="button" aria-expanded="false" aria-controls="primaryNav" aria-label="Buka menu navigasi">
			<span class="nav-toggle-bar"></span>
			<span class="nav-toggle-bar"></span>
			<span class="nav-toggle-bar"></span>
		</button>

		<nav class="nav-links" id="primaryNav" aria-label="Navigasi utama" data-lenis-prevent>
			<a class="nav-link active" href="{{ route('home') }}#beranda" aria-current="page">Beranda</a>
			<a class="nav-link" href="{{ route('home') }}#tentang">Tentang</a>
			<a class="nav-link" href="{{ route('home') }}#kategori">Kategori</a>
			<a class="nav-link" href="{{ route('home') }}#cara-kerja">Cara Kerja</a>
			<a class="nav-link" href="{{ route('home') }}#aspirasi">Aspirasi</a>
			<a class="nav-link" href="{{ route('home') }}#faq">Tanya Jawab</a>

			<div class="nav-actions">
				@auth
					<a class="button-nav-dashboard" href="{{ auth()->user()->role === 'admin' ? route('admin.dashboard') : route('dashboard') }}">
						<x-icon name="gauge-high" aria-hidden="true" />
						<span>Dashboard</span>
					</a>
					<form action="{{ route('logout') }}" method="POST" class="nav-logout-form">
						@csrf
						<button class="button-nav-logout" type="submit" title="Keluar">
							<x-icon name="arrow-right-from-bracket" aria-hidden="true" />
						</button>
					</form>
				@else
					<a class="button-nav-login" href="{{ route('login') }}">Masuk</a>
					<a class="button-nav-register" href="{{ route('register') }}">
						<span>Daftar Akun</span>
					</a>
				@endauth
			</div>
		</nav>
	</div>
</header>

@push('scripts')
	<script>
		(() => {
			const header = document.getElementById('siteHeader');
			const navToggle = document.getElementById('navToggle');
			const navigation = document.getElementById('primaryNav');
			const progressBar = document.getElementById('scrollProgress');
			const backToTopBtn = document.getElementById('backToTop');
			const isHomePage = document.body.classList.contains('is-home-page');

			if (!header || !navigation) return;

			// Keep --site-header-height in sync with the real navbar height
			const syncHeaderHeight = () => {
				document.documentElement.style.setProperty(
					'--site-header-height',
					`${header.getBoundingClientRect().height || 68}px`
				);
			};

			syncHeaderHeight();
			if ('ResizeObserver' in window) {
				new ResizeObserver(syncHeaderHeight).observe(header);
			} else {
				window.addEventListener('resize', syncHeaderHeight);
			}

			// Cache section positions so we never read layout during scroll
			const sectionLinks = Array.from(navigation.querySelectorAll('a[href*="#"]'))
				.map((link) => {
					const url = new URL(link.href, window.location.href);
					const sectionId = decodeURIComponent(url.hash.slice(1));
					const section = sectionId && url.pathname === window.location.pathname
						? document.getElementById(sectionId)
						: null;
					return section ? { link, section, top: 0 } : null;
				})
				.filter(Boolean);

			let viewportHeight = window.innerHeight;
			let scrollableHeight = 0;

			const recalcMetrics = () => {
				const scrollY = window.scrollY || window.pageYOffset;
				viewportHeight = window.innerHeight;
				scrollableHeight = Math.max(document.documentElement.scrollHeight - viewportHeight, 0);

				for (const item of sectionLinks) {
					item.top = item.section.getBoundingClientRect().top + scrollY;
				}
			};

			const updateActiveLink = () => {
				if (!sectionLinks.length) return;

				const activationLine = (window.scrollY || window.pageYOffset) + viewportHeight * 0.35;
				let activeItem = sectionLinks[0];

				for (const item of sectionLinks) {
					if (item.top <= activationLine) {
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

			recalcMetrics();

			// One rAF-throttled scroll handler for everything (progress, state, active link)
			let ticking = false;

			const updateScrollUI = () => {
				const currentScrollY = window.scrollY || window.pageYOffset;

				if (progressBar) {
					const progress = scrollableHeight > 0
						? Math.min(Math.max(currentScrollY / scrollableHeight, 0), 1)
						: 0;
					progressBar.style.transform = `scaleX(${progress})`;
				}

				if (backToTopBtn) {
					backToTopBtn.classList.toggle('is-visible', currentScrollY > 380);
				}

				if (isHomePage) {
					const isScrolled = currentScrollY > 25;
					header.classList.toggle('is-scrolled', isScrolled);
					header.classList.toggle('is-transparent', !isScrolled);
				}

				updateActiveLink();
				ticking = false;
			};

			window.addEventListener('scroll', () => {
				if (!ticking) {
					window.requestAnimationFrame(updateScrollUI);
					ticking = true;
				}
			}, { passive: true });

			let resizeTimer;
			window.addEventListener('resize', () => {
				clearTimeout(resizeTimer);
				resizeTimer = setTimeout(() => {
					recalcMetrics();
					updateScrollUI();
				}, 150);
			});

			window.addEventListener('load', () => {
				recalcMetrics();
				updateScrollUI();
			});

			updateScrollUI();

			// Back to top
			if (backToTopBtn) {
				backToTopBtn.addEventListener('click', () => {
					if (window.__lenis) {
						window.__lenis.scrollTo(0, { duration: 1.2 });
					} else {
						window.scrollTo({ top: 0, behavior: 'smooth' });
					}
				});
			}

			// Mobile menu toggle
			if (navToggle) {
				navToggle.addEventListener('click', () => {
					const isExpanded = navToggle.getAttribute('aria-expanded') === 'true';
					navToggle.setAttribute('aria-expanded', String(!isExpanded));
					navigation.classList.toggle('is-open', !isExpanded);
					navToggle.classList.toggle('is-active', !isExpanded);
				});

				navigation.querySelectorAll('.nav-link').forEach((link) => {
					link.addEventListener('click', () => {
						navToggle.setAttribute('aria-expanded', 'false');
						navigation.classList.remove('is-open');
						navToggle.classList.remove('is-active');
					});
				});
			}
		})();
	</script>
@endpush
