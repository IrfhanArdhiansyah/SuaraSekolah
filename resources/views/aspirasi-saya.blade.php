@extends('layouts.app')

@section('title', 'Aspirasi Saya | SuaraSekolah')
@section('body-class', 'student-dashboard-page')

@php
	$aspirasis ??= [];
	$aspirasiBaruId ??= null;
	$statusMap = [
		'Selesai' => ['icon' => 'circle-check', 'bg' => 'bg-green-soft'],
		'Diproses' => ['icon' => 'spinner', 'bg' => 'bg-amber-soft'],
		'Dikirim' => ['icon' => 'paper-plane', 'bg' => 'bg-blue-soft'],
	];
@endphp

@section('content')
	<div class="student-layout">
		<x-student-sidebar active="aspirasi" />

		<main class="student-main">
			<x-student-topbar
				eyebrow="Riwayat aspirasi"
				eyebrow-icon="folder-open"
				title="Aspirasi saya"
				subtitle="Lihat status dan perkembangan tindak lanjut atas aspirasi yang kamu kirim."
			>
				<a class="button button-primary student-topbar-cta" href="{{ route('kirim-aspirasi') }}">
					<x-icon name="plus" />
					<span>Buat aspirasi</span>
				</a>
			</x-student-topbar>

			<section class="student-panel" id="daftar-aspirasi" aria-labelledby="my-aspirations-title">
				<div class="student-panel-head">
					<div>
						<h2 id="my-aspirations-title">Daftar aspirasi</h2>
						<p>Seluruh riwayat aspirasi yang pernah kamu kirimkan ke sekolah.</p>
					</div>
					<span class="student-count">{{ count($aspirasis) }} aspirasi</span>
				</div>

				<div class="aspirations-toolbar">
					<div class="toolbar-search">
						<x-icon name="magnifying-glass" class="search-icon" />
						<input type="search" id="aspirationSearch" placeholder="Cari judul atau kategori aspirasi" aria-label="Cari aspirasi">
					</div>
					<div class="toolbar-filters" role="group" aria-label="Filter status aspirasi">
						<button class="filter-tab active" type="button" data-status="all" aria-pressed="true">Semua</button>
						<button class="filter-tab" type="button" data-status="Selesai" aria-pressed="false">Selesai</button>
						<button class="filter-tab" type="button" data-status="Diproses" aria-pressed="false">Diproses</button>
						<button class="filter-tab" type="button" data-status="Dikirim" aria-pressed="false">Dikirim</button>
					</div>
				</div>

				<div class="student-aspiration-list" id="aspirasiList">
					@forelse ($aspirasis as $aspirasi)
						@php($meta = $statusMap[$aspirasi['status']] ?? $statusMap['Dikirim'])
						<button
							type="button"
							class="student-aspiration-row aspiration-card-interactive{{ $aspirasiBaruId !== null && ($aspirasi['id'] ?? null) === $aspirasiBaruId ? ' is-new' : '' }}"
							data-status="{{ $aspirasi['status'] }}"
							data-status-class="{{ $aspirasi['status_class'] }}"
							data-title="{{ strtolower($aspirasi['judul']) }}"
							data-category="{{ strtolower($aspirasi['kategori']) }}"
							data-judul="{{ $aspirasi['judul'] }}"
							data-kategori="{{ $aspirasi['kategori'] }}"
							data-tanggal="{{ $aspirasi['tanggal'] }}"
							data-tanggal-label="{{ \Illuminate\Support\Carbon::parse($aspirasi['tanggal'])->format('d M Y') }}"
							data-lokasi="{{ $aspirasi['lokasi'] ?? '' }}"
							data-deskripsi="{{ $aspirasi['deskripsi'] }}"
							data-tanggapan="{{ $aspirasi['tanggapan'] ?? '' }}"
							data-foto="{{ $aspirasi['foto'] ?? '' }}"
						>
							<span class="student-aspiration-icon {{ $meta['bg'] }}">
								<x-icon name="{{ $aspirasi['icon'] }}" />
							</span>
							<span class="student-aspiration-copy">
								<strong>{{ $aspirasi['judul'] }}</strong>
								<span class="aspiration-card-meta">
									<small><x-icon name="tag" /> {{ $aspirasi['kategori'] }}</small>
									@if (!empty($aspirasi['tanggapan']))
										<span class="has-response-badge"><x-icon name="message-dots" /> Ada tanggapan</span>
									@endif
								</span>
								@if (!empty($aspirasi['deskripsi']))
									<span class="aspiration-snippet">{{ \Illuminate\Support\Str::limit($aspirasi['deskripsi'], 90) }}</span>
								@endif
							</span>
							<span class="student-status {{ $aspirasi['status_class'] }}">
								<x-icon name="{{ $meta['icon'] }}" class="{{ $aspirasi['status'] === 'Diproses' ? 'is-spinning' : '' }}" />
								{{ $aspirasi['status'] }}
							</span>
							<time datetime="{{ $aspirasi['tanggal'] }}">{{ \Illuminate\Support\Carbon::parse($aspirasi['tanggal'])->format('d M Y') }}</time>
							<span class="student-row-arrow" aria-hidden="true"><x-icon name="chevron-right" /></span>
						</button>
					@empty
						<div class="student-empty-state">
							<span class="student-empty-icon"><x-icon name="clipboard-question" /></span>
							<h3>Belum ada aspirasi</h3>
							<p>Kamu belum pernah mengirimkan aspirasi. Suaramu penting bagi sekolah kita.</p>
							<a class="button button-primary" href="{{ route('kirim-aspirasi') }}">Kirim aspirasi sekarang</a>
						</div>
					@endforelse
				</div>

				<div class="student-no-results" id="aspirationEmpty" hidden>
					<span class="student-empty-icon"><x-icon name="magnifying-glass" /></span>
					<h3>Tidak ada aspirasi yang cocok</h3>
					<p>Coba ubah kata kunci pencarian atau pilih filter status lain.</p>
				</div>
			</section>
		</main>
	</div>

	<div class="aspiration-modal" id="aspirationModal" hidden>
		<div class="aspiration-modal-backdrop" data-modal-close></div>
		<div
			class="aspiration-modal-dialog"
			role="dialog"
			aria-modal="true"
			aria-labelledby="aspirationModalTitle"
			tabindex="-1"
		>
			<header class="aspiration-modal-header">
				<span class="aspiration-modal-icon" id="aspirationModalIcon" aria-hidden="true"></span>
				<div class="aspiration-modal-heading">
					<p class="aspiration-modal-eyebrow" id="aspirationModalKategori"></p>
					<h2 id="aspirationModalTitle"></h2>
				</div>
				<button type="button" class="aspiration-modal-close" aria-label="Tutup detail aspirasi" data-modal-close>
					<x-icon name="xmark" />
				</button>
			</header>

			<div class="aspiration-modal-body" data-lenis-prevent>
				<dl class="aspiration-modal-meta">
					<div>
						<dt>Status</dt>
						<dd><span class="student-status" id="aspirationModalStatus"></span></dd>
					</div>
					<div>
						<dt>Tanggal kejadian</dt>
						<dd><time id="aspirationModalTanggal" datetime=""></time></dd>
					</div>
					<div>
						<dt>Lokasi</dt>
						<dd id="aspirationModalLokasi"></dd>
					</div>
				</dl>

				<section class="aspiration-modal-section" aria-labelledby="aspirationModalDeskripsiTitle">
					<h3 id="aspirationModalDeskripsiTitle">Deskripsi &amp; usulan</h3>
					<p id="aspirationModalDeskripsi"></p>
				</section>

				<figure class="aspiration-modal-figure" id="aspirationModalFigure" hidden>
					<figcaption>Galeri/Gambar Bukti</figcaption>
					<div class="aspiration-modal-photo-gallery">
						<button
							type="button"
							class="aspiration-modal-photo-trigger"
							id="aspirationModalPhotoTrigger"
							aria-label="Perbesar gambar bukti"
						>
							<span class="aspiration-modal-photo-frame">
								<img
									class="aspiration-modal-photo-background"
									id="aspirationModalFotoBackground"
									alt=""
									aria-hidden="true"
									loading="lazy"
									decoding="async"
								>
								<span class="aspiration-modal-photo-skeleton" id="aspirationModalPhotoSkeleton" aria-hidden="true"></span>
								<img
									class="aspiration-modal-photo-image"
									id="aspirationModalFoto"
									alt=""
									loading="lazy"
									decoding="async"
								>
								<span class="aspiration-modal-photo-error" id="aspirationModalPhotoError" role="status" hidden>
									<x-icon name="image" />
									<span>Gambar tidak dapat dimuat</span>
								</span>
							</span>
						</button>
						<div
							class="aspiration-modal-thumbnails"
							id="aspirationModalThumbnails"
							role="group"
							aria-label="Pilih gambar bukti"
							hidden
						></div>
					</div>
				</figure>

				<section class="aspiration-modal-section" aria-labelledby="aspirationModalTanggapanTitle">
					<h3 id="aspirationModalTanggapanTitle">Tanggapan sekolah</h3>
					<p id="aspirationModalTanggapan"></p>
					<p class="aspiration-modal-empty" id="aspirationModalTanggapanEmpty" hidden>
						Belum ada tanggapan. Aspirasi kamu masih menunggu tindak lanjut dari pihak sekolah.
					</p>
				</section>
			</div>

			<footer class="aspiration-modal-footer">
				<button type="button" class="aspiration-modal-dismiss" data-modal-close>Tutup</button>
			</footer>
		</div>
	</div>
	<div
		class="aspiration-photo-lightbox"
		id="aspirationPhotoLightbox"
		role="dialog"
		aria-modal="true"
		aria-label="Gambar bukti"
		hidden
	>
		<button
			type="button"
			class="aspiration-photo-lightbox-close"
			id="aspirationPhotoLightboxClose"
			aria-label="Tutup gambar bukti"
		>
			<x-icon name="xmark" />
		</button>
		<img
			class="aspiration-photo-lightbox-image"
			id="aspirationPhotoLightboxImage"
			alt=""
			loading="lazy"
			decoding="async"
		>
	</div>
@endsection

@push('scripts')
	<script>
		document.addEventListener('DOMContentLoaded', () => {
			const searchInput = document.getElementById('aspirationSearch');
			const filterTabs = document.querySelectorAll('.filter-tab');
			const cards = document.querySelectorAll('.aspiration-card-interactive');
			const emptyState = document.getElementById('aspirationEmpty');

			let currentStatus = 'all';
			let searchQuery = '';

			function applyFilters() {
				let visible = 0;

				cards.forEach((card) => {
					const cardStatus = card.getAttribute('data-status');
					const title = card.getAttribute('data-title') || '';
					const category = card.getAttribute('data-category') || '';

					const matchesStatus = currentStatus === 'all' || cardStatus === currentStatus;
					const matchesSearch = title.includes(searchQuery) || category.includes(searchQuery);
					const show = matchesStatus && matchesSearch;

					card.style.display = show ? 'grid' : 'none';
					if (show) visible++;
				});

				if (emptyState) emptyState.hidden = visible !== 0 || cards.length === 0;
			}

			if (searchInput) {
				searchInput.addEventListener('input', (event) => {
					searchQuery = event.target.value.toLowerCase().trim();
					applyFilters();
				});
			}

			filterTabs.forEach((tab) => {
				tab.addEventListener('click', () => {
					filterTabs.forEach((item) => {
						item.classList.remove('active');
						item.setAttribute('aria-pressed', 'false');
					});
					tab.classList.add('active');
					tab.setAttribute('aria-pressed', 'true');
					currentStatus = tab.getAttribute('data-status');
					applyFilters();
				});
			});

			// Modal detail aspirasi
			const modal = document.getElementById('aspirationModal');
			const dialog = modal.querySelector('.aspiration-modal-dialog');
			const fields = {
				icon: document.getElementById('aspirationModalIcon'),
				kategori: document.getElementById('aspirationModalKategori'),
				judul: document.getElementById('aspirationModalTitle'),
				status: document.getElementById('aspirationModalStatus'),
				tanggal: document.getElementById('aspirationModalTanggal'),
				lokasi: document.getElementById('aspirationModalLokasi'),
				figure: document.getElementById('aspirationModalFigure'),
				foto: document.getElementById('aspirationModalFoto'),
				fotoBackground: document.getElementById('aspirationModalFotoBackground'),
				photoTrigger: document.getElementById('aspirationModalPhotoTrigger'),
				photoSkeleton: document.getElementById('aspirationModalPhotoSkeleton'),
				photoError: document.getElementById('aspirationModalPhotoError'),
				thumbnails: document.getElementById('aspirationModalThumbnails'),
				deskripsi: document.getElementById('aspirationModalDeskripsi'),
				tanggapan: document.getElementById('aspirationModalTanggapan'),
				tanggapanEmpty: document.getElementById('aspirationModalTanggapanEmpty'),
			};
			const lightbox = document.getElementById('aspirationPhotoLightbox');
			const lightboxImage = document.getElementById('aspirationPhotoLightboxImage');
			const lightboxClose = document.getElementById('aspirationPhotoLightboxClose');

			let lastFocused = null;
			let lastLightboxFocus = null;
			let lockedScrollY = 0;
			let lenisWasStopped = false;
			let galleryImages = [];
			let activePhotoIndex = 0;
			let photoLoadId = 0;

			function getGalleryImages(photoValue) {
				if (!photoValue) return [];

				try {
					const parsedPhotos = JSON.parse(photoValue);
					if (Array.isArray(parsedPhotos)) {
						return parsedPhotos.filter((photo) => typeof photo === 'string' && photo.trim() !== '');
					}
				} catch {
					return [photoValue];
				}

				return [photoValue];
			}

			function selectPhoto(index, title) {
				activePhotoIndex = index;
				const loadId = ++photoLoadId;
				const source = galleryImages[index];
				const alt = 'Foto bukti untuk aspirasi ' + (title || '');

				fields.photoSkeleton.hidden = false;
				fields.photoError.hidden = true;
				fields.fotoBackground.hidden = false;
				fields.foto.hidden = false;
				fields.photoTrigger.disabled = false;
				fields.photoTrigger.setAttribute('aria-label', 'Perbesar gambar bukti');

				fields.foto.onload = () => {
					if (activePhotoIndex !== index || photoLoadId !== loadId) return;
					fields.photoSkeleton.hidden = true;
				};
				fields.foto.onerror = () => {
					if (activePhotoIndex !== index || photoLoadId !== loadId) return;
					fields.photoSkeleton.hidden = true;
					fields.fotoBackground.hidden = true;
					fields.foto.hidden = true;
					fields.photoError.hidden = false;
					fields.photoTrigger.disabled = true;
					fields.photoTrigger.setAttribute('aria-label', 'Gambar bukti tidak dapat dimuat');
				};

				fields.foto.alt = alt;
				fields.foto.src = source;
				fields.fotoBackground.src = source;

				fields.thumbnails.querySelectorAll('button').forEach((thumbnail, thumbnailIndex) => {
					thumbnail.classList.toggle('is-active', thumbnailIndex === index);
					thumbnail.setAttribute('aria-pressed', String(thumbnailIndex === index));
				});
			}

			function renderGallery(photoValue, title) {
				galleryImages = getGalleryImages(photoValue);
				activePhotoIndex = 0;
				fields.figure.hidden = galleryImages.length === 0;
				fields.thumbnails.replaceChildren();
				fields.thumbnails.hidden = galleryImages.length < 2;

				if (galleryImages.length === 0) {
					photoLoadId++;
					fields.foto.removeAttribute('src');
					fields.fotoBackground.removeAttribute('src');
					fields.foto.hidden = true;
					fields.photoTrigger.disabled = true;
					return;
				}

				galleryImages.forEach((source, index) => {
					const thumbnail = document.createElement('button');
					thumbnail.type = 'button';
					thumbnail.className = 'aspiration-modal-thumbnail';
					thumbnail.setAttribute('aria-label', 'Tampilkan gambar ' + (index + 1));
					thumbnail.setAttribute('aria-pressed', String(index === 0));
					thumbnail.classList.toggle('is-active', index === 0);

					const image = document.createElement('img');
					image.src = source;
					image.alt = '';
					image.width = 56;
					image.height = 56;
					image.loading = 'lazy';
					image.decoding = 'async';
					thumbnail.append(image);
					thumbnail.addEventListener('click', () => selectPhoto(index, title));
					fields.thumbnails.append(thumbnail);
				});

				selectPhoto(0, title);
			}

			function fillModal(card) {
				const data = card.dataset;

				const cardIcon = card.querySelector('.student-aspiration-icon');
				fields.icon.replaceChildren(cardIcon ? cardIcon.cloneNode(true) : document.createTextNode(''));

				fields.kategori.textContent = data.kategori || '';
				fields.judul.textContent = data.judul || '';
				fields.status.textContent = data.status || '';
				fields.status.className = 'student-status ' + (data.statusClass || 'status-sent');

				fields.tanggal.textContent = data.tanggalLabel || '';
				fields.tanggal.setAttribute('datetime', data.tanggal || '');
				fields.lokasi.textContent = data.lokasi || 'Tidak disebutkan';

				fields.deskripsi.textContent = data.deskripsi || '';

				const tanggapan = data.tanggapan || '';
				fields.tanggapan.textContent = tanggapan;
				fields.tanggapan.hidden = tanggapan === '';
				fields.tanggapanEmpty.hidden = tanggapan !== '';

				renderGallery(data.foto, data.judul);
			}

			function openLightbox() {
				if (fields.photoTrigger.disabled || !galleryImages[activePhotoIndex]) return;

				lastLightboxFocus = document.activeElement;
				lightboxImage.src = galleryImages[activePhotoIndex];
				lightboxImage.alt = fields.foto.alt;
				dialog.setAttribute('aria-modal', 'false');
				dialog.setAttribute('aria-hidden', 'true');
				dialog.setAttribute('inert', '');
				lightbox.hidden = false;
				lightboxClose.focus();
			}

			function closeLightbox() {
				if (lightbox.hidden) return;

				lightbox.hidden = true;
				lightboxImage.removeAttribute('src');
				lightboxImage.alt = '';
				dialog.setAttribute('aria-modal', 'true');
				dialog.removeAttribute('aria-hidden');
				dialog.removeAttribute('inert');

				if (lastLightboxFocus && lastLightboxFocus.isConnected) {
					lastLightboxFocus.focus();
				} else {
					fields.photoTrigger.focus();
				}
			}

			function openModal(card) {
				lastFocused = card;
				const lenis = window.__lenis;
				lockedScrollY = lenis?.scroll ?? window.scrollY;
				lenisWasStopped = Boolean(lenis?.isStopped);
				lenis?.stop();
				fillModal(card);
				modal.hidden = false;
				document.body.classList.add('is-modal-open');
				document.documentElement.classList.add('is-modal-open');

				const firstControl = dialog.querySelector('.aspiration-modal-close');
				(firstControl || dialog).focus();
			}

			function closeModal() {
				if (modal.hidden) return;
				closeLightbox();
				modal.hidden = true;
				document.body.classList.remove('is-modal-open');
				document.documentElement.classList.remove('is-modal-open');

				const lenis = window.__lenis;
				if (lenis && !lenisWasStopped) {
					lenis.start();
					lenis.scrollTo(lockedScrollY, { immediate: true });
				} else if (!lenis) {
					window.scrollTo(0, lockedScrollY);
				}

				if (lastFocused) lastFocused.focus();
			}

			cards.forEach((card) => {
				card.addEventListener('click', () => openModal(card));
			});

			modal.querySelectorAll('[data-modal-close]').forEach((element) => {
				element.addEventListener('click', closeModal);
			});

			fields.photoTrigger.addEventListener('click', openLightbox);
			lightboxClose.addEventListener('click', closeLightbox);
			lightbox.addEventListener('click', (event) => {
				if (event.target === lightbox) closeLightbox();
			});

			document.addEventListener('keydown', (event) => {
				if (modal.hidden) return;

				if (event.key === 'Escape') {
					event.preventDefault();
					if (!lightbox.hidden) {
						closeLightbox();
					} else {
						closeModal();
					}
					return;
				}

				if (event.key !== 'Tab') return;

				if (!lightbox.hidden) {
					event.preventDefault();
					lightboxClose.focus();
					return;
				}

				const focusable = dialog.querySelectorAll(
					'button:not([disabled]), a[href], input:not([disabled]), select:not([disabled]), textarea:not([disabled]), [tabindex]:not([tabindex="-1"])'
				);

				if (focusable.length === 0) {
					event.preventDefault();
					dialog.focus();
					return;
				}

				const first = focusable[0];
				const last = focusable[focusable.length - 1];

				if (event.shiftKey && document.activeElement === first) {
					event.preventDefault();
					last.focus();
				} else if (!event.shiftKey && document.activeElement === last) {
					event.preventDefault();
					first.focus();
				} else if (!dialog.contains(document.activeElement)) {
					event.preventDefault();
					first.focus();
				}
			});
		});
	</script>
@endpush
