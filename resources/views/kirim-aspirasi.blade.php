@extends('layouts.app')

@section('title', 'Kirim Aspirasi | SuaraSekolah')
@section('body-class', 'student-dashboard-page')

@php
	$kategoriDipilih = old('kategori');
@endphp

@section('content')
	<div class="student-layout">
		<x-student-sidebar active="kirim" />

		<main class="student-main">
			<x-flash-alert />

			<x-student-topbar
				eyebrow="Formulir aspirasi"
				eyebrow-icon="pen-nib"
				title="Kirim aspirasi baru"
				subtitle="Sampaikan keluhan fasilitas atau ide kreatifmu agar segera ditindaklanjuti pihak sekolah."
			>
				<a class="student-back-link" href="{{ route('dashboard') }}">
					<x-icon name="arrow-left" />
					<span>Kembali ke Dashboard</span>
				</a>
			</x-student-topbar>

			<div class="aspiration-form-layout kirim-layout">
				<section class="student-panel aspiration-form-panel kirim-form-card" aria-label="Form kirim aspirasi">
				<form
					class="aspiration-form"
					id="formAspirasi"
					action="{{ route('aspirasi.store') }}"
					method="POST"
					enctype="multipart/form-data"
					novalidate
				>
					@csrf


						{{-- Bagian 1: Kategori & Lokasi --}}
						<div class="kirim-section">
							<div class="kirim-section-head">
								<span class="kirim-step-num">1</span>
								<div>
									<h2>Kategori &amp; Lokasi</h2>
									<p>Pilih topik yang paling sesuai agar laporan langsung diteruskan ke unit terkait.</p>
								</div>
							</div>

							<div class="kirim-category-field">
								<label id="kategoriLabel" for="kategori">
									<x-icon name="border-all" />
									<span>Kategori aspirasi <span class="is-required">*</span></span>
								</label>

								<div class="kirim-category-grid" role="radiogroup" aria-labelledby="kategoriLabel">
									@foreach ($categories as $cat)
										<button
											type="button"
											class="kirim-cat-chip{{ $kategoriDipilih === $cat['value'] ? ' is-selected' : '' }}"
											data-category-value="{{ $cat['value'] }}"
											role="radio"
											aria-checked="{{ $kategoriDipilih === $cat['value'] ? 'true' : 'false' }}"
										>
											<span class="kirim-cat-icon"><x-icon name="{{ $cat['icon'] }}" /></span>
											<span>{{ $cat['label'] }}</span>
										</button>
									@endforeach
								</div>

								<select id="kategori" name="kategori" class="kirim-sr-select" required aria-hidden="true" tabindex="-1">
									<option value="" selected disabled>Pilih kategori</option>
									@foreach ($categories as $cat)
										<option value="{{ $cat['value'] }}"{{ $kategoriDipilih === $cat['value'] ? ' selected' : '' }}>{{ $cat['label'] }}</option>
									@endforeach
								</select>
							</div>

							<div class="aspiration-form-grid kirim-two-col">
								<div class="aspiration-form-field">
									<label for="tanggal">Tanggal kejadian <span class="is-required">*</span></label>
									<div class="kirim-input-wrap">
										<span class="kirim-input-icon"><x-icon name="calendar-days" /></span>
										<input id="tanggal" name="tanggal" type="date" value="{{ old('tanggal', date('Y-m-d')) }}" required>
									</div>
								</div>

								<div class="aspiration-form-field">
									<label for="lokasi">Lokasi spesifik <span class="is-required">*</span></label>
									<div class="kirim-input-wrap">
										<span class="kirim-input-icon"><x-icon name="location-dot" /></span>
										<select id="lokasi" name="lokasi" required>
											<option value="" selected disabled>Pilih gedung</option>
											@foreach (['Gedung A', 'Gedung B', 'Gedung C', 'Gedung D', 'Gedung E'] as $gedung)
												<option value="{{ $gedung }}" @selected(old('lokasi') === $gedung)>{{ $gedung }}</option>
											@endforeach
										</select>
									</div>
								</div>
							</div>
						</div>

						<div class="kirim-divider" role="separator"></div>

						{{-- Bagian 2: Detail Aspirasi --}}
						<div class="kirim-section">
							<div class="kirim-section-head">
								<span class="kirim-step-num">2</span>
								<div>
									<h2>Detail Aspirasi</h2>
									<p>Tulis judul yang jelas dan jelaskan kronologi atau usulan perbaikanmu.</p>
								</div>
							</div>

							<div class="aspiration-form-grid">
								<div class="aspiration-form-field aspiration-form-field-wide">
									<label for="judul">Judul aspirasi <span class="is-required">*</span></label>
									<div class="kirim-input-wrap">
										<span class="kirim-input-icon"><x-icon name="heading" /></span>
										<input id="judul" name="judul" type="text" maxlength="120" placeholder="Contoh: AC ruang laboratorium komputer tidak dingin" value="{{ old('judul') }}" required>
									</div>
								</div>

								<div class="aspiration-form-field aspiration-form-field-wide">
									<label for="isi-aspirasi">Deskripsi &amp; usulan <span class="is-required">*</span></label>
									<div class="kirim-composer">
										<textarea id="isi-aspirasi" name="isi_aspirasi" rows="5" maxlength="500" placeholder="Jelaskan kendala, dampaknya terhadap kegiatan belajar, dan usulan perbaikan yang kamu harapkan..." required>{{ old('isi_aspirasi') }}</textarea>
										<div class="kirim-composer-bar">
											<span class="kirim-composer-hint">
												<x-icon name="message" />
												<span>Sampaikan dengan jelas dan santun</span>
											</span>
											<span class="kirim-char-count" id="charCount">0 / 500</span>
										</div>
									</div>
								</div>
							</div>
						</div>

						<div class="kirim-divider" role="separator"></div>

						{{-- Bagian 3: Lampiran Bukti --}}
						<div class="kirim-section">
							<div class="kirim-section-head">
								<span class="kirim-step-num">3</span>
								<div>
									<h2>Lampiran Foto <span class="kirim-optional-tag">Opsional</span></h2>
									<p>Sertakan foto kondisi di lapangan untuk mempercepat verifikasi.</p>
								</div>
							</div>

							<div class="upload-dropzone kirim-dropzone" id="uploadDropzone">
								<input type="file" id="foto" name="foto" accept="image/*" class="upload-file-input" aria-label="Unggah foto pendukung">

								<div class="kirim-dropzone-empty" id="dropzoneEmpty">
									<span class="upload-icon"><x-icon name="cloud-arrow-up" /></span>
									<p class="upload-text"><strong>Klik untuk unggah foto</strong> atau seret file ke area ini</p>
									<span class="upload-hint">Format JPG, PNG, atau WebP • Maksimal 5MB</span>
								</div>

								<div class="kirim-dropzone-preview" id="dropzonePreview" hidden>
									<img id="previewImage" src="" alt="Pratinjau foto lampiran">
									<div class="kirim-preview-meta">
										<strong id="previewFilename">file.jpg</strong>
										<span id="previewFilesize">0 KB</span>
									</div>
									<button type="button" class="kirim-remove-file" id="removeFileBtn" aria-label="Hapus foto lampiran">
										<x-icon name="xmark" />
										<span>Hapus</span>
									</button>
								</div>
							</div>
						</div>

						@if ($errors->any())
							<div class="form-error-banner" role="alert">
								<x-icon name="alert-circle" />
								<span>{{ $errors->first() }}</span>
							</div>
						@endif

						<div class="form-error-banner" id="formErrorBanner" role="alert" hidden>
							<x-icon name="alert-circle" />
							<span id="formErrorText">Mohon lengkapi semua kolom wajib terlebih dahulu.</span>
						</div>

						<div class="aspiration-form-actions kirim-actions">
							<a class="aspiration-cancel" href="{{ route('dashboard') }}">
								<x-icon name="xmark" />
								<span>Batal</span>
							</a>
							<button class="aspiration-submit" type="submit">
								<x-icon name="paper-plane" />
								<span>Kirim Aspirasi</span>
							</button>
						</div>
					</form>
				</section>

				<aside class="kirim-aside">
					<div class="aspiration-tips-card kirim-tips-card" aria-labelledby="tips-title">
						<div class="tips-card-header">
							<span class="tips-card-icon"><x-icon name="bulb" /></span>
							<div>
								<h2 id="tips-title">Panduan aspirasi efektif</h2>
								<small>Agar laporan cepat diproses</small>
							</div>
						</div>

						<ul class="tips-list">
							<li>
								<span class="tips-icon tone-blue"><x-icon name="message" /></span>
								<div>
									<strong>Gunakan bahasa santun</strong>
									<p>Sampaikan kritik atau saran secara objektif, sopan, dan membangun.</p>
								</div>
							</li>
							<li>
								<span class="tips-icon tone-indigo"><x-icon name="map-pin" /></span>
								<div>
									<strong>Sebutkan lokasi spesifik</strong>
									<p>Tulis ruang kelas, gedung, atau lantai agar petugas cepat menemukan titiknya.</p>
								</div>
							</li>
							<li>
								<span class="tips-icon tone-emerald"><x-icon name="photo" /></span>
								<div>
									<strong>Sertakan foto pendukung</strong>
									<p>Foto bukti mempercepat verifikasi tim Sarana Prasarana.</p>
								</div>
							</li>
							<li>
								<span class="tips-icon tone-amber"><x-icon name="history" /></span>
								<div>
									<strong>Pantau secara berkala</strong>
									<p>Cek tanggapan resmi sekolah melalui menu Aspirasi Saya.</p>
								</div>
							</li>
						</ul>
					</div>

					<div class="kirim-flow-card" aria-label="Alur tindak lanjut">
						<h3>Alur tindak lanjut</h3>
						<ol class="kirim-flow-steps">
							<li>
								<span class="flow-dot is-blue"></span>
								<div>
									<strong>1. Dikirim</strong>
									<span>Masuk antrean verifikasi admin</span>
								</div>
							</li>
							<li>
								<span class="flow-dot is-amber"></span>
								<div>
									<strong>2. Diproses</strong>
									<span>Ditangani unit sekolah terkait</span>
								</div>
							</li>
							<li>
								<span class="flow-dot is-green"></span>
								<div>
									<strong>3. Selesai</strong>
									<span>Tanggapan &amp; bukti perbaikan dikirim</span>
								</div>
							</li>
						</ol>
					</div>
				</aside>
			</div>
		</main>
	</div>
@endsection

@push('scripts')
	<script>
		(() => {
			const form = document.getElementById('formAspirasi');
			const categorySelect = document.getElementById('kategori');
			const categoryChips = document.querySelectorAll('.kirim-cat-chip');
			const textarea = document.getElementById('isi-aspirasi');
			const charCount = document.getElementById('charCount');
			const errorBanner = document.getElementById('formErrorBanner');
			const errorText = document.getElementById('formErrorText');

			// Interactive category chip selector synced to <select>
			categoryChips.forEach((chip) => {
				chip.addEventListener('click', () => {
					const val = chip.getAttribute('data-category-value');
					categoryChips.forEach((c) => {
						const active = c === chip;
						c.classList.toggle('is-selected', active);
						c.setAttribute('aria-checked', String(active));
					});
					if (categorySelect) categorySelect.value = val;
					if (errorBanner) errorBanner.hidden = true;
				});
			});

			// Live character counter for description
			if (textarea && charCount) {
				const updateCount = () => {
					charCount.textContent = `${textarea.value.length} / 500`;
				};
				textarea.addEventListener('input', updateCount);
				updateCount();
			}

			// File upload + drag & drop + live image preview
			const fileInput = document.getElementById('foto');
			const dropzone = document.getElementById('uploadDropzone');
			const dropEmpty = document.getElementById('dropzoneEmpty');
			const dropPreview = document.getElementById('dropzonePreview');
			const previewImg = document.getElementById('previewImage');
			const previewName = document.getElementById('previewFilename');
			const previewSize = document.getElementById('previewFilesize');
			const removeBtn = document.getElementById('removeFileBtn');

			const formatBytes = (bytes) => {
				if (bytes < 1024) return `${bytes} B`;
				if (bytes < 1048576) return `${(bytes / 1024).toFixed(1)} KB`;
				return `${(bytes / 1048576).toFixed(2)} MB`;
			};

			const showFile = (file) => {
				if (!file || !dropzone) return;
				dropzone.classList.add('has-file');
				if (dropEmpty) dropEmpty.hidden = true;
				if (dropPreview) dropPreview.hidden = false;
				if (previewName) previewName.textContent = file.name;
				if (previewSize) previewSize.textContent = formatBytes(file.size);
				if (previewImg && file.type.startsWith('image/')) {
					const reader = new FileReader();
					reader.onload = (e) => { previewImg.src = e.target.result; };
					reader.readAsDataURL(file);
				}
			};

			const clearFile = () => {
				if (fileInput) fileInput.value = '';
				if (dropzone) dropzone.classList.remove('has-file');
				if (dropEmpty) dropEmpty.hidden = false;
				if (dropPreview) dropPreview.hidden = true;
				if (previewImg) previewImg.src = '';
			};

			if (fileInput && dropzone) {
				fileInput.addEventListener('change', () => {
					if (fileInput.files && fileInput.files[0]) {
						showFile(fileInput.files[0]);
					} else {
						clearFile();
					}
				});

				['dragenter', 'dragover'].forEach((evt) => {
					dropzone.addEventListener(evt, (e) => {
						e.preventDefault();
						dropzone.classList.add('is-dragover');
					});
				});

				['dragleave', 'drop'].forEach((evt) => {
					dropzone.addEventListener(evt, (e) => {
						e.preventDefault();
						dropzone.classList.remove('is-dragover');
					});
				});

				dropzone.addEventListener('drop', (e) => {
					const files = e.dataTransfer?.files;
					if (files && files[0]) {
						fileInput.files = files;
						showFile(files[0]);
					}
				});

				if (removeBtn) {
					removeBtn.addEventListener('click', (e) => {
						e.preventDefault();
						e.stopPropagation();
						clearFile();
					});
				}
			}

			// Form submission validation
			if (form) {
				form.addEventListener('submit', (event) => {
					event.preventDefault();

					if (!categorySelect || !categorySelect.value) {
						if (errorBanner && errorText) {
							errorText.textContent = 'Silakan pilih kategori aspirasi terlebih dahulu.';
							errorBanner.hidden = false;
						}
						return;
					}

					if (!form.checkValidity()) {
						if (errorBanner && errorText) {
							errorText.textContent = 'Mohon lengkapi semua kolom wajib yang bertanda bintang (*).';
							errorBanner.hidden = false;
						}
						form.reportValidity();
						return;
					}

					if (errorBanner) errorBanner.hidden = true;

					const submit = form.querySelector('.aspiration-submit');
					if (submit) {
						submit.disabled = true;
						const label = submit.querySelector('span');
						if (label) label.textContent = 'Mengirim aspirasi...';
					}

					form.submit();
				});
			}
		})();
	</script>
@endpush
