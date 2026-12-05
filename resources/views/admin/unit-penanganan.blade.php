@extends('layouts.app')

@section('title', 'Kelola Unit Penanganan | Panel Admin')
@section('body-class', 'student-dashboard-page')

@section('content')
	<div class="student-layout">
		<x-admin-sidebar active="unit" />

		<main class="student-main">
			<header class="admin-header">
				<div>
					<span class="student-eyebrow"><x-icon name="tools" /> Master data</span>
					<h1>Kelola unit penanganan</h1>
					<p>Atur unit sekolah yang dapat ditugaskan untuk menindaklanjuti aspirasi siswa (Sarpras, Tim Kebersihan, OSIS, Guru, dll).</p>
				</div>
				<div class="admin-header-actions">
					<a class="button button-secondary" href="{{ route('admin.dashboard') }}">
						<x-icon name="arrow-left" />
						<span>Kembali ke Aspirasi</span>
					</a>
				</div>
			</header>

			<x-flash-alert />
			@if ($errors->any())
				<div class="form-error-banner" role="alert">{{ $errors->first() }}</div>
			@endif

			<div class="admin-kategori-grid">
				<section class="student-panel" aria-labelledby="add-unit-title">
					<div class="student-panel-head">
						<div>
							<h2 id="add-unit-title">Tambah unit baru</h2>
							<p>Unit yang ditambahkan langsung tersedia pada pilihan penugasan di Kelola Aspirasi.</p>
						</div>
					</div>

					<form class="admin-kategori-add-form" action="{{ route('admin.unit.store') }}" method="POST">
						@csrf
						<div class="admin-form-field">
							<label for="nama_unit">Nama Unit Penanganan</label>
							<input id="nama_unit" name="nama_unit" type="text" value="{{ old('nama_unit') }}" placeholder="Contoh: Tata Usaha" required>
						</div>
						<div class="admin-form-field">
							<label for="deskripsi_unit">Deskripsi Tugas (opsional)</label>
							<textarea id="deskripsi_unit" name="deskripsi" rows="3" maxlength="500" placeholder="Jelaskan lingkup tugas unit ini...">{{ old('deskripsi') }}</textarea>
						</div>
						<button class="button button-primary" type="submit">
							<x-icon name="plus" />
							<span>Tambah Unit</span>
						</button>
					</form>
				</section>

				<section class="student-panel" aria-labelledby="list-unit-title">
					<div class="student-panel-head">
						<div>
							<h2 id="list-unit-title">Daftar unit penanganan ({{ $units->count() }})</h2>
							<p>Unit yang sedang ditugaskan pada aspirasi tidak dapat dihapus.</p>
						</div>
					</div>

					<div class="admin-kategori-list">
						@forelse ($units as $unit)
							<div class="admin-unit-row">
								<form class="admin-unit-edit-form" action="{{ route('admin.unit.update', $unit) }}" method="POST">
									@csrf
									@method('PATCH')
									<div class="admin-unit-inputs">
										<input type="text" name="nama_unit" value="{{ $unit->nama_unit }}" aria-label="Nama unit {{ $unit->nama_unit }}" required>
										<input type="text" name="deskripsi" value="{{ $unit->deskripsi }}" placeholder="Deskripsi tugas (opsional)" aria-label="Deskripsi unit {{ $unit->nama_unit }}">
									</div>
									<span class="admin-count-badge">{{ $unit->penugasan_aspirasis_count }} tugas</span>
									<button class="button button-secondary" type="submit">Simpan</button>
								</form>

								<form action="{{ route('admin.unit.destroy', $unit) }}" method="POST" onsubmit="return confirm('Hapus unit {{ $unit->nama_unit }}?');">
									@csrf
									@method('DELETE')
									<button class="admin-delete-btn" type="submit" title="Hapus unit" aria-label="Hapus unit {{ $unit->nama_unit }}">
										<x-icon name="trash" />
									</button>
								</form>
							</div>
						@empty
							<div class="student-empty-state">
								<span class="student-empty-icon"><x-icon name="tools" /></span>
								<h3>Belum ada unit penanganan</h3>
								<p>Tambahkan unit pertama melalui formulir di samping.</p>
							</div>
						@endforelse
					</div>
				</section>
			</div>
		</main>
	</div>
@endsection
