@extends('layouts.app')

@section('title', 'Panel Admin | SuaraSekolah')
@section('body-class', 'student-dashboard-page')

@section('content')
	<div class="student-layout">
		<x-admin-sidebar active="dashboard" />

		<main class="student-main">
			<header class="admin-header">
				<div>
					<span class="student-eyebrow"><x-icon name="shield-halved" /> Panel pengelola</span>
					<h1>Kelola aspirasi siswa</h1>
					<p>Tinjau laporan masuk, perbarui status penanganan, dan kirim tanggapan resmi sekolah.</p>
				</div>
				<div class="admin-header-actions">
					<span class="admin-pill-stat">
						<x-icon name="users" />
						<span>{{ $totalStudents }} Siswa Terdaftar</span>
					</span>
					<a class="button button-secondary" href="{{ route('admin.kategori.index') }}">
						<x-icon name="tag" />
						<span>Kategori</span>
					</a>
				</div>
			</header>

			<x-flash-alert />
			@if ($errors->any())
				<div class="form-error-banner" role="alert">{{ $errors->first() }}</div>
			@endif

			<section class="student-summary-cards admin-summary-cards" aria-label="Ringkasan aspirasi">
				<article class="summary-stat-card is-sent">
					<span class="summary-stat-icon"><x-icon name="paper-plane" /></span>
					<strong class="summary-stat-value">{{ $counts->get('Dikirim', 0) }}</strong>
					<span class="summary-stat-label">Menunggu Verifikasi</span>
				</article>

				<article class="summary-stat-card is-progress">
					<span class="summary-stat-icon"><x-icon name="clock" /></span>
					<strong class="summary-stat-value">{{ $counts->get('Diproses', 0) }}</strong>
					<span class="summary-stat-label">Sedang Diproses</span>
				</article>

				<article class="summary-stat-card is-total">
					<span class="summary-stat-icon"><x-icon name="stack-2" /></span>
					<strong class="summary-stat-value">{{ $totalAspirasi }}</strong>
					<span class="summary-stat-label">Total Aspirasi</span>
				</article>

				<article class="summary-stat-card is-done">
					<span class="summary-stat-icon"><x-icon name="circle-check" /></span>
					<strong class="summary-stat-value">{{ $counts->get('Selesai', 0) }}</strong>
					<span class="summary-stat-label">Selesai Ditangani</span>
				</article>
			</section>

			<section class="student-panel admin-aspiration-panel" aria-labelledby="admin-aspirations-title">
				<div class="student-panel-head">
					<div>
						<h2 id="admin-aspirations-title">Semua laporan aspirasi</h2>
						<p>Menampilkan {{ $aspirasis->total() }} aspirasi tercatat di sistem.</p>
					</div>
					@if ($counts->get('Selesai', 0) > 0)
						<form id="admin-recap-export-form" class="admin-recap-export-form" action="{{ route('admin.aspirasi.export-selected-pdf') }}" method="POST">
							@csrf
							<div id="admin-recap-selected-ids"></div>
							<span id="admin-recap-selected-count" class="admin-recap-selected-count" aria-live="polite">0 dipilih</span>
							<button class="button button-secondary admin-pdf-recap-btn" type="submit" data-export-selected>
								<x-icon name="download" />
								<span>Ekspor pilihan</span>
							</button>
							<button class="button button-secondary admin-recap-clear-btn" type="button" data-clear-recap-selection>Reset pilihan</button>
						</form>
					@endif
				</div>

				<form class="admin-filter-bar" method="GET" action="{{ route('admin.dashboard') }}">
					<input type="hidden" name="per_page" value="{{ $filters['per_page'] }}">
					<div class="admin-filter-search">
						<x-icon name="magnifying-glass" />
						<input
							type="search"
							name="q"
							value="{{ $filters['q'] }}"
							placeholder="Cari judul, lokasi, atau nama siswa..."
							aria-label="Cari aspirasi"
						>
					</div>

					<select name="status" aria-label="Filter status">
						<option value="">Semua Status</option>
						@foreach (['Dikirim', 'Diproses', 'Selesai'] as $status)
							<option value="{{ $status }}" @selected($filters['status'] === $status)>{{ $status }}</option>
						@endforeach
					</select>

					<select name="kategori_id" aria-label="Filter kategori">
						<option value="">Semua Kategori</option>
						@foreach ($kategoris as $kategori)
							<option value="{{ $kategori->id }}" @selected($filters['kategori_id'] === $kategori->id)>{{ $kategori->nama_kategori }}</option>
						@endforeach
					</select>

					<select name="unit_id" aria-label="Filter unit penanganan">
						<option value="">Semua Unit</option>
						@foreach ($units as $unit)
							<option value="{{ $unit->id }}" @selected($filters['unit_id'] === $unit->id)>{{ $unit->nama_unit }}</option>
						@endforeach
					</select>

					<select name="sort" aria-label="Urutkan aspirasi">
						<option value="">Urutan: Terbaru ditambahkan</option>
						<option value="tanggal_desc" @selected($filters['sort'] === 'tanggal_desc')>Tanggal kejadian terbaru</option>
						<option value="tanggal_asc" @selected($filters['sort'] === 'tanggal_asc')>Tanggal kejadian terlama</option>
					</select>

					<button class="button button-primary" type="submit">Terapkan</button>
					@if ($filters['q'] !== '' || $filters['status'] !== '' || $filters['kategori_id'] > 0 || $filters['unit_id'] > 0 || $filters['sort'] !== '')
						<a class="button button-secondary" href="{{ route('admin.dashboard') }}">Reset</a>
					@endif
				</form>

				<div class="admin-aspiration-list">
					@forelse ($aspirasis as $aspirasi)
						<article class="admin-aspiration-item">
							<div class="admin-aspiration-summary">
								<div>
									<div class="admin-item-badges">
										<span class="admin-aspiration-category">{{ $aspirasi->kategori?->nama_kategori ?? 'Lainnya' }}</span>
										<span class="student-status {{ $aspirasi->status === 'Selesai' ? 'status-complete' : ($aspirasi->status === 'Diproses' ? 'status-progress' : 'status-sent') }}">
											{{ $aspirasi->status }}
										</span>
										@if ($aspirasi->penugasan?->unit)
											<span class="admin-unit-badge">
												<x-icon name="tools" />
												<span>{{ $aspirasi->penugasan->unit->nama_unit }}</span>
											</span>
										@endif
										@if ($aspirasi->status === 'Selesai')
											<label class="admin-recap-choice" for="admin-recap-aspirasi-{{ $aspirasi->id }}">
												<input id="admin-recap-aspirasi-{{ $aspirasi->id }}" type="checkbox" value="{{ $aspirasi->id }}" data-recap-selection>
												<span>Pilih rekap</span>
											</label>
										@endif
									</div>
									<h3>{{ $aspirasi->judul }}</h3>
								</div>
								<div class="admin-item-top-actions">
									<span class="admin-item-date">
										<x-icon name="calendar" />
										<span>Kejadian {{ $aspirasi->tanggal->format('d M Y') }}</span>
									</span>
									<time datetime="{{ $aspirasi->created_at->toDateString() }}">{{ $aspirasi->created_at->format('d M Y') }}</time>
									<form action="{{ route('admin.aspirasi.destroy', $aspirasi) }}" method="POST" onsubmit="return confirm('Hapus aspirasi ini secara permanen?');">
										@csrf
										@method('DELETE')
										<button class="admin-delete-btn" type="submit" title="Hapus aspirasi" aria-label="Hapus aspirasi {{ $aspirasi->judul }}">
											<x-icon name="trash" />
										</button>
									</form>
								</div>
							</div>

							<p class="admin-aspiration-description">{{ $aspirasi->isi_aspirasi }}</p>

							<div class="admin-aspiration-owner">
								<span><x-icon name="user" /> {{ $aspirasi->user?->name ?? 'Pengguna' }}</span>
								<span><x-icon name="envelope" /> {{ $aspirasi->user?->email }}</span>
								<span><x-icon name="location-dot" /> {{ $aspirasi->lokasi ?: 'Lokasi tidak dicantumkan' }}</span>
							</div>

							@if ($aspirasi->foto)
								<a class="admin-aspiration-photo" href="{{ \Illuminate\Support\Facades\Storage::url($aspirasi->foto) }}" target="_blank" rel="noopener">
									<x-icon name="photo" />
									<span>Lihat foto lampiran</span>
								</a>
							@endif

							@if ($aspirasi->status === 'Selesai')
								<div class="admin-aspiration-done-box">
									<div class="admin-done-top">
										<div class="admin-done-badge">
											<x-icon name="circle-check" />
											<span>Penanganan selesai</span>
										</div>
										<a class="admin-download-pdf-btn" href="{{ route('admin.aspirasi.pdf', $aspirasi) }}">
											<x-icon name="download" />
											<span>Download PDF</span>
										</a>
									</div>
									@if ($aspirasi->tanggapan)
										<p class="admin-done-response"><strong>Tanggapan Sekolah:</strong> {{ $aspirasi->tanggapan }}</p>
									@endif
									@if ($aspirasi->penilaian)
										<div class="admin-done-rating">
											<span class="admin-done-stars" aria-label="Rating {{ $aspirasi->penilaian->rating }} dari 5">
												<x-icon name="star" />
												<strong>{{ $aspirasi->penilaian->rating }}/5</strong>
											</span>
											@if ($aspirasi->penilaian->komentar)
												<span class="admin-done-comment">"{{ $aspirasi->penilaian->komentar }}"</span>
											@endif
										</div>
									@endif
								</div>
							@else
								<form class="admin-aspiration-update" action="{{ route('admin.aspirasi.update', $aspirasi) }}" method="POST">
									@csrf
									@method('PATCH')
									<div class="admin-form-field">
										<label for="aspirasi-status-{{ $aspirasi->id }}">Status</label>
										<select id="aspirasi-status-{{ $aspirasi->id }}" name="status" required>
											@foreach (['Dikirim', 'Diproses', 'Selesai'] as $status)
												<option value="{{ $status }}" @selected($aspirasi->status === $status)>{{ $status }}</option>
											@endforeach
										</select>
									</div>
									<div class="admin-form-field admin-unit-field">
										<label for="aspirasi-unit-{{ $aspirasi->id }}">Unit Penanganan</label>
										<select id="aspirasi-unit-{{ $aspirasi->id }}" name="unit_id">
											<option value="">-- Belum ditugaskan --</option>
											@foreach ($units as $unit)
												<option value="{{ $unit->id }}" @selected($aspirasi->penugasan?->unit_id === $unit->id)>{{ $unit->nama_unit }}</option>
											@endforeach
										</select>
									</div>
									<div class="admin-form-field admin-response-field">
										<label for="aspirasi-response-{{ $aspirasi->id }}">Tanggapan Sekolah</label>
										<textarea id="aspirasi-response-{{ $aspirasi->id }}" name="tanggapan" rows="2" maxlength="2000" placeholder="Tulis tanggapan resmi untuk siswa...">{{ $aspirasi->tanggapan }}</textarea>
									</div>
									<button class="button button-primary" type="submit">Simpan pembaruan</button>
								</form>
							@endif
						</article>
					@empty
						<div class="student-empty-state">
							<span class="student-empty-icon"><x-icon name="clipboard-question" /></span>
							<h3>Belum ada aspirasi</h3>
							<p>Tidak ada laporan yang cocok dengan filter atau belum ada aspirasi masuk.</p>
						</div>
					@endforelse
				</div>

				<div class="admin-pagination-wrap">
					{{ $aspirasis->links('vendor.pagination.suara', ['filters' => $filters]) }}
				</div>
			</section>
		</main>
	</div>
@endsection

@push('scripts')
	<script>
		(() => {
			const exportForm = document.getElementById('admin-recap-export-form');
			if (!exportForm) {
				return;
			}

			const storageKey = @json('suara-sekolah-recap-selection-' . auth()->id());
			const checkboxes = Array.from(document.querySelectorAll('[data-recap-selection]'));
			const selectedIdsContainer = document.getElementById('admin-recap-selected-ids');
			const selectedCount = document.getElementById('admin-recap-selected-count');
			const exportButton = exportForm.querySelector('[data-export-selected]');
			const clearButton = exportForm.querySelector('[data-clear-recap-selection]');
			let selectedIds = new Set();

			try {
				const savedIds = JSON.parse(sessionStorage.getItem(storageKey) || '[]');
				if (Array.isArray(savedIds)) {
					selectedIds = new Set(savedIds.map(String));
				}
			} catch (error) {
				selectedIds = new Set();
			}

			const saveSelection = () => {
				try {
					sessionStorage.setItem(storageKey, JSON.stringify(Array.from(selectedIds)));
				} catch (error) {
					return;
				}
			};

			const renderSelection = () => {
				checkboxes.forEach((checkbox) => {
					checkbox.checked = selectedIds.has(checkbox.value);
				});

				selectedIdsContainer.replaceChildren();
				selectedIds.forEach((id) => {
					const input = document.createElement('input');
					input.type = 'hidden';
					input.name = 'aspirasi_ids[]';
					input.value = id;
					selectedIdsContainer.append(input);
				});

				selectedCount.textContent = `${selectedIds.size} dipilih`;
				exportButton.disabled = selectedIds.size === 0;
				clearButton.disabled = selectedIds.size === 0;
				saveSelection();
			};

			checkboxes.forEach((checkbox) => {
				checkbox.addEventListener('change', () => {
					if (checkbox.checked) {
						selectedIds.add(checkbox.value);
					} else {
						selectedIds.delete(checkbox.value);
					}
					renderSelection();
				});
			});

			clearButton.addEventListener('click', () => {
				selectedIds.clear();
				renderSelection();
			});

			renderSelection();
		})();
	</script>
@endpush
