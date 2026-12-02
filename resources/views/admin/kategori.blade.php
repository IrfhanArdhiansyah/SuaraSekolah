@extends('layouts.app')

@section('title', 'Kelola Kategori | Panel Admin')
@section('body-class', 'student-dashboard-page')

@section('content')
	<div class="student-layout">
		<x-admin-sidebar active="kategori" />

		<main class="student-main">
			<header class="admin-header">
				<div>
					<span class="student-eyebrow"><x-icon name="tag" /> Master data</span>
					<h1>Kelola kategori aspirasi</h1>
					<p>Tambah, ubah nama, atau hapus kategori yang digunakan siswa saat mengirim aspirasi.</p>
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
				<section class="student-panel" aria-labelledby="add-category-title">
					<div class="student-panel-head">
						<div>
							<h2 id="add-category-title">Tambah kategori baru</h2>
							<p>Kategori baru akan langsung tersedia untuk pengelompokan aspirasi.</p>
						</div>
					</div>

					<form class="admin-kategori-add-form" action="{{ route('admin.kategori.store') }}" method="POST">
						@csrf
						<div class="admin-form-field">
							<label for="nama_kategori">Nama Kategori</label>
							<input id="nama_kategori" name="nama_kategori" type="text" value="{{ old('nama_kategori') }}" placeholder="Contoh: Kebersihan Kantin" required>
						</div>
						<button class="button button-primary" type="submit">
							<x-icon name="plus" />
							<span>Tambah Kategori</span>
						</button>
					</form>
				</section>

				<section class="student-panel" aria-labelledby="list-category-title">
					<div class="student-panel-head">
						<div>
							<h2 id="list-category-title">Daftar kategori ({{ $kategoris->count() }})</h2>
							<p>Kategori yang masih memiliki aspirasi tidak dapat dihapus.</p>
						</div>
					</div>

					<div class="admin-kategori-list">
						@forelse ($kategoris as $kategori)
							<div class="admin-kategori-row">
								<form class="admin-kategori-edit-form" action="{{ route('admin.kategori.update', $kategori) }}" method="POST">
									@csrf
									@method('PATCH')
									<input type="text" name="nama_kategori" value="{{ $kategori->nama_kategori }}" aria-label="Nama kategori {{ $kategori->nama_kategori }}" required>
									<span class="admin-count-badge">{{ $kategori->aspirasis_count }} aspirasi</span>
									<button class="button button-secondary" type="submit">Simpan</button>
								</form>

								<form action="{{ route('admin.kategori.destroy', $kategori) }}" method="POST" onsubmit="return confirm('Hapus kategori {{ $kategori->nama_kategori }}?');">
									@csrf
									@method('DELETE')
									<button class="admin-delete-btn" type="submit" title="Hapus kategori" aria-label="Hapus kategori {{ $kategori->nama_kategori }}">
										<x-icon name="trash" />
									</button>
								</form>
							</div>
						@empty
							<div class="student-empty-state">
								<span class="student-empty-icon"><x-icon name="tag" /></span>
								<h3>Belum ada kategori</h3>
								<p>Tambahkan kategori pertama melalui formulir di samping.</p>
							</div>
						@endforelse
					</div>
				</section>
			</div>
		</main>
	</div>
@endsection
