@extends('layouts.app')

@section('title', 'Aspirasi Saya | SuaraSekolah')
@section('body-class', 'student-dashboard-page')

@php
	$aspirasis ??= [];
	$aspirasiBaruId ??= null;
	$categories ??= [];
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
			<x-flash-alert />
			@if ($errors->any())
				<div class="form-error-banner" role="alert">{{ $errors->first() }}</div>
			@endif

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
					<div class="student-panel-head-actions">
						@if (collect($aspirasis)->contains('status', 'Selesai'))
							<a class="admin-download-pdf-btn" href="{{ route('aspirasi-saya.export-pdf') }}">
								<x-icon name="download" />
								<span>Download PDF (Selesai)</span>
							</a>
						@endif
						<span class="student-count">{{ count($aspirasis) }} aspirasi</span>
					</div>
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
							data-update-url="{{ route('aspirasi.update', $aspirasi['id']) }}"
							data-delete-url="{{ route('aspirasi.destroy', $aspirasi['id']) }}"
							data-rating-url="{{ route('aspirasi.penilaian.store', $aspirasi['id']) }}"
							data-pdf-url="{{ route('aspirasi.pdf', $aspirasi['id']) }}"
							data-rating="{{ $aspirasi['rating'] ?? '' }}"
							data-ulasan="{{ $aspirasi['ulasan'] ?? '' }}"
							data-title="{{ strtolower($aspirasi['judul']) }}"
							data-category="{{ strtolower($aspirasi['kategori']) }}"
							data-judul="{{ $aspirasi['judul'] }}"
							data-kategori="{{ $aspirasi['kategori'] }}"
							data-kategori-value="{{ $aspirasi['kategori_value'] }}"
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
									@if (!empty($aspirasi['unit_penanganan']))
										<small><x-icon name="tools" /> {{ $aspirasi['unit_penanganan'] }}</small>
									@endif
									@if (!empty($aspirasi['tanggapan']))
										<span class="has-response-badge"><x-icon name="message-dots" /> Ada tanggapan</span>
									@endif
									@if ($aspirasi['status'] === 'Selesai')
										@if (!empty($aspirasi['rating']))
											<span class="aspiration-rating-badge"><x-icon name="star" /> {{ $aspirasi['rating'] }}/5</span>
										@else
											<span class="aspiration-rating-cta"><x-icon name="star" /> Beri rating</span>
										@endif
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
				<div id="aspirationModalDetails">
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

					<ol class="aspiration-modal-timeline" id="aspirationModalTimeline" aria-label="Tahapan aspirasi">
						<li class="aspiration-modal-timeline-step" data-timeline-status="Dikirim">
							<span class="aspiration-modal-timeline-number">1</span>
							<span class="aspiration-modal-timeline-label">Dikirim</span>
						</li>
						<li class="aspiration-modal-timeline-step" data-timeline-status="Diproses">
							<span class="aspiration-modal-timeline-number">2</span>
							<span class="aspiration-modal-timeline-label">Diproses</span>
						</li>
						<li class="aspiration-modal-timeline-step" data-timeline-status="Selesai">
							<span class="aspiration-modal-timeline-number">3</span>
							<span class="aspiration-modal-timeline-label">Selesai</span>
						</li>
					</ol>

					<section class="aspiration-modal-section" aria-labelledby="aspirationModalDeskripsiTitle">
						<h3 id="aspirationModalDeskripsiTitle">Deskripsi &amp; usulan</h3>
						<p id="aspirationModalDeskripsi"></p>
					</section>

					<figure class="aspiration-modal-figure" id="aspirationModalFigure">
						<figcaption>Gambar bukti</figcaption>
						<div class="aspiration-modal-photo-gallery">
							<div class="aspiration-modal-photo-empty" id="aspirationModalPhotoEmpty" role="status" hidden>
								<x-icon name="image" />
								<span>Belum ada gambar bukti</span>
							</div>
							<button
								type="button"
								class="aspiration-modal-photo-trigger"
								id="aspirationModalPhotoTrigger"
								aria-label="Perbesar gambar bukti"
								hidden
							>
								<span class="aspiration-modal-photo-frame">
									<img
										class="aspiration-modal-photo-background"
										id="aspirationModalFotoBackground"
										width="960"
										height="540"
										alt=""
										aria-hidden="true"
										loading="lazy"
										decoding="async"
									>
									<span class="aspiration-modal-photo-skeleton" id="aspirationModalPhotoSkeleton" aria-hidden="true"></span>
									<img
										class="aspiration-modal-photo-image"
										id="aspirationModalFoto"
										width="960"
										height="540"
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

					<section class="aspiration-modal-section aspiration-rating-box" id="aspirationModalRatingSection" aria-labelledby="aspirationModalRatingTitle" hidden>
						<div class="aspiration-rating-head">
							<div>
								<h3 id="aspirationModalRatingTitle">Penilaian &amp; ulasan</h3>
								<p>Bagaimana tingkat kepuasanmu atas penanganan aspirasi ini?</p>
							</div>
							<span class="aspiration-rating-label" id="ratingLabelText">Pilih bintang</span>
						</div>

						<form class="aspiration-rating-form" id="aspirationRatingForm" method="POST">
							@csrf
							<input type="hidden" name="rating" id="ratingValueInput" value="">

							<div class="rating-star-picker" role="radiogroup" aria-label="Pilih rating 1 sampai 5 bintang">
								@for ($star = 1; $star <= 5; $star++)
									<button
										type="button"
										class="rating-star-btn"
										data-star="{{ $star }}"
										role="radio"
										aria-checked="false"
										aria-label="{{ $star }} bintang"
									>
										<x-icon name="star" />
									</button>
								@endfor
							</div>

							<div class="aspiration-modal-form-field">
								<label for="ratingKomentar">Ulasan (opsional)</label>
								<textarea id="ratingKomentar" name="komentar" rows="3" maxlength="1000" placeholder="Tulis pengalaman atau masukanmu setelah aspirasi ditangani..."></textarea>
							</div>

							<div class="aspiration-rating-actions">
								<a class="admin-download-pdf-btn" id="aspirationModalPdfButton" href="#" hidden>
									<x-icon name="download" />
									<span>Download PDF</span>
								</a>
								<button class="button button-primary" id="ratingSubmitBtn" type="submit">Kirim penilaian</button>
							</div>
						</form>
					</section>
				</div>

				<form
					class="aspiration-modal-edit-form"
					id="aspirationEditForm"
					method="POST"
					enctype="multipart/form-data"
					hidden
				>
					@csrf
					@method('PATCH')
					<h3 id="aspirationEditTitle">Edit aspirasi</h3>

					<div class="aspiration-modal-form-grid">
						<div class="aspiration-modal-form-field">
							<label for="aspirationEditKategori">Kategori</label>
							<select id="aspirationEditKategori" name="kategori" required>
								@foreach ($categories as $category)
									<option value="{{ $category['value'] }}">{{ $category['label'] }}</option>
								@endforeach
							</select>
						</div>
						<div class="aspiration-modal-form-field">
							<label for="aspirationEditTanggal">Tanggal kejadian</label>
							<input id="aspirationEditTanggal" name="tanggal" type="date" required>
						</div>
						<div class="aspiration-modal-form-field">
							<label for="aspirationEditLokasi">Lokasi</label>
							<select id="aspirationEditLokasi" name="lokasi" required>
								<option value="" disabled>Pilih gedung</option>
								<option value="Gedung A">Gedung A</option>
								<option value="Gedung B">Gedung B</option>
								<option value="Gedung C">Gedung C</option>
								<option value="Gedung D">Gedung D</option>
								<option value="Gedung E">Gedung E</option>
							</select>
						</div>
						<div class="aspiration-modal-form-field">
							<label for="aspirationEditJudul">Judul aspirasi</label>
							<input id="aspirationEditJudul" name="judul" type="text" maxlength="120" required>
						</div>
						<div class="aspiration-modal-form-field aspiration-modal-form-field-wide">
							<label for="aspirationEditDeskripsi">Deskripsi dan usulan</label>
							<textarea id="aspirationEditDeskripsi" name="isi_aspirasi" rows="5" maxlength="500" required></textarea>
						</div>
						<div class="aspiration-modal-form-field aspiration-modal-form-field-wide">
							<label for="aspirationEditFoto">Ganti foto bukti (opsional)</label>
							<input id="aspirationEditFoto" name="foto" type="file" accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp">
							<p>Foto saat ini tetap digunakan jika kamu tidak memilih foto baru. Maksimal 5 MB.</p>
						</div>
					</div>
				</form>
			</div>

			<footer class="aspiration-modal-footer" id="aspirationModalFooter">
				<div class="aspiration-modal-actions" id="aspirationModalViewActions">
					<button type="button" class="aspiration-modal-edit" id="aspirationModalEditButton">
						<x-icon name="pen" />
						<span>Edit</span>
					</button>
					<form class="aspiration-modal-delete-form" id="aspirationDeleteForm" method="POST">
						@csrf
						@method('DELETE')
						<button type="submit" class="aspiration-modal-delete" id="aspirationModalDeleteButton">
							<x-icon name="trash-can" />
							<span>Hapus</span>
						</button>
					</form>
				</div>
				<div class="aspiration-modal-actions" id="aspirationModalEditActions" hidden>
					<button type="button" class="aspiration-modal-cancel" id="aspirationModalCancelEdit">Batal edit</button>
					<button type="submit" class="aspiration-modal-edit" id="aspirationModalSaveButton" form="aspirationEditForm">
						<x-icon name="check" />
						<span>Simpan perubahan</span>
					</button>
				</div>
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
			width="1600"
			height="900"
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

					card.hidden = !show;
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
			const modalDetails = document.getElementById('aspirationModalDetails');
			const editForm = document.getElementById('aspirationEditForm');
			const deleteForm = document.getElementById('aspirationDeleteForm');
			const editButton = document.getElementById('aspirationModalEditButton');
			const saveButton = document.getElementById('aspirationModalSaveButton');
			const modalFooter = document.getElementById('aspirationModalFooter');
			const viewActions = document.getElementById('aspirationModalViewActions');
			const editActions = document.getElementById('aspirationModalEditActions');
			const editFields = {
				kategori: document.getElementById('aspirationEditKategori'),
				tanggal: document.getElementById('aspirationEditTanggal'),
				lokasi: document.getElementById('aspirationEditLokasi'),
				judul: document.getElementById('aspirationEditJudul'),
				deskripsi: document.getElementById('aspirationEditDeskripsi'),
			};
			const fields = {
				icon: document.getElementById('aspirationModalIcon'),
				kategori: document.getElementById('aspirationModalKategori'),
				judul: document.getElementById('aspirationModalTitle'),
				status: document.getElementById('aspirationModalStatus'),
				tanggal: document.getElementById('aspirationModalTanggal'),
				lokasi: document.getElementById('aspirationModalLokasi'),
				figure: document.getElementById('aspirationModalFigure'),
				timeline: document.getElementById('aspirationModalTimeline'),
				photoEmpty: document.getElementById('aspirationModalPhotoEmpty'),
				foto: document.getElementById('aspirationModalFoto'),
				fotoBackground: document.getElementById('aspirationModalFotoBackground'),
				photoTrigger: document.getElementById('aspirationModalPhotoTrigger'),
				photoSkeleton: document.getElementById('aspirationModalPhotoSkeleton'),
				photoError: document.getElementById('aspirationModalPhotoError'),
				thumbnails: document.getElementById('aspirationModalThumbnails'),
				deskripsi: document.getElementById('aspirationModalDeskripsi'),
				tanggapan: document.getElementById('aspirationModalTanggapan'),
				tanggapanEmpty: document.getElementById('aspirationModalTanggapanEmpty'),
				timelineSteps: Array.from(document.querySelectorAll('[data-timeline-status]')),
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
			let activeCard = null;

			function setEditMode(isEditing, shouldFocus = true) {
				modalDetails.hidden = isEditing;
				editForm.hidden = !isEditing;
				viewActions.hidden = isEditing;
				editActions.hidden = !isEditing;

				if (isEditing && shouldFocus) {
					editFields.judul.focus();
				} else if (!isEditing && shouldFocus) {
					editButton.focus();
				}
			}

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
				fields.figure.hidden = false;
				fields.thumbnails.replaceChildren();
				fields.thumbnails.hidden = galleryImages.length < 2;
				fields.photoEmpty.hidden = galleryImages.length !== 0;

				if (galleryImages.length === 0) {
					photoLoadId++;
					fields.foto.removeAttribute('src');
					fields.fotoBackground.removeAttribute('src');
					fields.foto.hidden = true;
					fields.fotoBackground.hidden = true;
					fields.photoTrigger.hidden = true;
					fields.photoTrigger.disabled = true;
					return;
				}

				fields.photoTrigger.hidden = false;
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
				activeCard = card;
				editForm.action = data.updateUrl;
				deleteForm.action = data.deleteUrl;
				editFields.kategori.value = data.kategoriValue || 'lainnya';
				editFields.tanggal.value = data.tanggal || '';
				const existingLocation = data.lokasi || '';
				editFields.lokasi.querySelectorAll('[data-legacy="true"]').forEach((option) => option.remove());
				if (existingLocation && !Array.from(editFields.lokasi.options).some((option) => option.value === existingLocation)) {
					const legacyOption = new Option(existingLocation, existingLocation, true, true);
					legacyOption.dataset.legacy = 'true';
					editFields.lokasi.add(legacyOption, 1);
				}
				editFields.lokasi.value = existingLocation;
				editFields.judul.value = data.judul || '';
				editFields.deskripsi.value = data.deskripsi || '';

				const canManage = data.status === 'Dikirim';
				editButton.hidden = !canManage;
				deleteForm.hidden = !canManage;
				modalFooter.hidden = !canManage;
				setEditMode(false, false);

				const cardIcon = card.querySelector('.student-aspiration-icon');
				fields.icon.replaceChildren(cardIcon ? cardIcon.cloneNode(true) : document.createTextNode(''));

				fields.kategori.textContent = data.kategori || '';
				fields.judul.textContent = data.judul || '';
				fields.status.textContent = data.status || '';
				fields.status.className = 'student-status ' + (data.statusClass || 'status-sent');
				const activeStep = Math.max(0, ['Dikirim', 'Diproses', 'Selesai'].indexOf(data.status));
				fields.timelineSteps.forEach((step, index) => {
					step.classList.toggle('is-complete', index < activeStep);
					step.classList.toggle('is-current', index === activeStep);
					if (index === activeStep) {
						step.setAttribute('aria-current', 'step');
					} else {
						step.removeAttribute('aria-current');
					}
				});
				fields.timeline.classList.toggle('is-in-progress', activeStep === 1);
				fields.timeline.classList.toggle('is-finished', activeStep === 2);

				fields.tanggal.textContent = data.tanggalLabel || '';
				fields.tanggal.setAttribute('datetime', data.tanggal || '');
				fields.lokasi.textContent = data.lokasi || 'Tidak disebutkan';

				fields.deskripsi.textContent = data.deskripsi || '';

				const tanggapan = data.tanggapan || '';
				fields.tanggapan.textContent = tanggapan;
				fields.tanggapan.hidden = tanggapan === '';
				fields.tanggapanEmpty.hidden = tanggapan !== '';

				const ratingSection = document.getElementById('aspirationModalRatingSection');
				const ratingForm = document.getElementById('aspirationRatingForm');
				const ratingInput = document.getElementById('ratingValueInput');
				const ratingKomentar = document.getElementById('ratingKomentar');
				const ratingSubmitBtn = document.getElementById('ratingSubmitBtn');
				const pdfButton = document.getElementById('aspirationModalPdfButton');
				const isCompleted = data.status === 'Selesai';

				if (ratingSection && ratingForm) {
					ratingSection.hidden = !isCompleted;
					if (pdfButton) {
						pdfButton.hidden = !isCompleted;
						pdfButton.href = isCompleted ? (data.pdfUrl || '#') : '#';
					}
					if (isCompleted) {
						ratingForm.action = data.ratingUrl || '#';
						const existingRating = parseInt(data.rating || '0', 10) || 0;
						if (ratingInput) ratingInput.value = existingRating > 0 ? String(existingRating) : '';
						if (ratingKomentar) ratingKomentar.value = data.ulasan || '';
						if (ratingSubmitBtn) {
							ratingSubmitBtn.textContent = existingRating > 0 ? 'Perbarui ulasan' : 'Kirim penilaian';
						}
						if (window.__setAspirationRatingStars) {
							window.__setAspirationRatingStars(existingRating);
						}
					}
				}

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

			editButton.addEventListener('click', () => setEditMode(true));
			document.getElementById('aspirationModalCancelEdit').addEventListener('click', () => setEditMode(false));
			deleteForm.addEventListener('submit', (event) => {
				const title = activeCard?.dataset.judul || 'aspirasi ini';
				if (!window.confirm(`Hapus "${title}"? Aspirasi yang sudah dihapus tidak dapat dipulihkan.`)) {
					event.preventDefault();
				}
			});
			editForm.addEventListener('submit', () => {
				saveButton.disabled = true;
				saveButton.querySelector('span').textContent = 'Menyimpan...';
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

				const focusable = Array.from(dialog.querySelectorAll(
					'button:not([disabled]), a[href], input:not([disabled]), select:not([disabled]), textarea:not([disabled]), [tabindex]:not([tabindex="-1"])'
				)).filter((element) => !element.closest('[hidden]'));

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

			const ratingButtons = Array.from(document.querySelectorAll('.rating-star-btn'));
			const ratingValueInput = document.getElementById('ratingValueInput');
			const ratingLabelText = document.getElementById('ratingLabelText');
			const ratingFormEl = document.getElementById('aspirationRatingForm');
			const ratingLabels = {
				1: 'Sangat Kurang',
				2: 'Kurang',
				3: 'Cukup',
				4: 'Puas',
				5: 'Sangat Puas',
			};
			let currentRating = 0;

			const paintStars = (value) => {
				ratingButtons.forEach((btn) => {
					const star = parseInt(btn.dataset.star || '0', 10);
					const active = star <= value;
					btn.classList.toggle('is-active', active);
					btn.setAttribute('aria-checked', String(star === currentRating));
				});
				if (ratingLabelText) {
					ratingLabelText.textContent = value > 0
						? `${value}/5 • ${ratingLabels[value] || ''}`
						: 'Pilih bintang';
				}
			};

			window.__setAspirationRatingStars = (value) => {
				currentRating = value || 0;
				if (ratingValueInput) {
					ratingValueInput.value = currentRating > 0 ? String(currentRating) : '';
				}
				paintStars(currentRating);
			};

			ratingButtons.forEach((btn) => {
				const star = parseInt(btn.dataset.star || '0', 10);
				btn.addEventListener('mouseenter', () => paintStars(star));
				btn.addEventListener('mouseleave', () => paintStars(currentRating));
				btn.addEventListener('click', () => {
					window.__setAspirationRatingStars(star);
				});
			});

			if (ratingFormEl) {
				ratingFormEl.addEventListener('submit', (event) => {
					if (!ratingValueInput || !ratingValueInput.value) {
						event.preventDefault();
						if (ratingLabelText) {
							ratingLabelText.textContent = 'Pilih 1–5 bintang dulu';
							ratingLabelText.classList.add('is-error');
						}
					}
				});
			}
		});
	</script>
@endpush
