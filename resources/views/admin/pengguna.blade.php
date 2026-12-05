@extends('layouts.app')

@section('title', 'Kelola Pengguna | Panel Admin')
@section('body-class', 'student-dashboard-page')

@section('content')
	<div class="student-layout">
		<x-admin-sidebar active="pengguna" />

		<main class="student-main">
			<header class="admin-header">
				<div>
					<span class="student-eyebrow"><x-icon name="users" /> Manajemen akun</span>
					<h1>Kelola pengguna</h1>
					<p>Pantau akun siswa dan administrator yang terdaftar di platform SuaraSekolah.</p>
				</div>
				<div class="admin-header-actions">
					<span class="admin-pill-stat">
						<x-icon name="users" />
						<span>{{ $totalUser }} Siswa</span>
					</span>
					<span class="admin-pill-stat">
						<x-icon name="shield-halved" />
						<span>{{ $totalAdmin }} Admin</span>
					</span>
				</div>
			</header>

			<x-flash-alert />

			<section class="student-panel" aria-labelledby="users-list-title">
				<div class="student-panel-head">
					<div>
						<h2 id="users-list-title">Daftar pengguna ({{ $users->total() }})</h2>
						<p>Kelola hak akses admin/siswa atau hapus akun yang tidak diperlukan.</p>
					</div>
				</div>

				<form class="admin-filter-bar" method="GET" action="{{ route('admin.pengguna.index') }}">
					<div class="admin-filter-search">
						<x-icon name="magnifying-glass" />
						<input
							type="search"
							name="q"
							value="{{ $filters['q'] }}"
							placeholder="Cari nama atau email pengguna..."
							aria-label="Cari pengguna"
						>
					</div>

					<select name="role" aria-label="Filter role">
						<option value="">Semua Role</option>
						<option value="user" @selected($filters['role'] === 'user')>Siswa (User)</option>
						<option value="admin" @selected($filters['role'] === 'admin')>Admin</option>
					</select>

					<button class="button button-primary" type="submit">Filter</button>
					@if ($filters['q'] !== '' || $filters['role'] !== '')
						<a class="button button-secondary" href="{{ route('admin.pengguna.index') }}">Reset</a>
					@endif
				</form>

				<div class="admin-table-wrap">
					<table class="admin-table">
						<thead>
							<tr>
								<th>Nama</th>
								<th>Email</th>
								<th>Role</th>
								<th>Aspirasi</th>
								<th>Terdaftar</th>
								<th>Aksi</th>
							</tr>
						</thead>
						<tbody>
							@forelse ($users as $user)
								<tr>
									<td><strong>{{ $user->name }}</strong></td>
									<td>{{ $user->email }}</td>
									<td>
										<span class="admin-role-badge {{ $user->role === 'admin' ? 'is-admin' : 'is-user' }}">
											{{ $user->role === 'admin' ? 'Admin' : 'Siswa' }}
										</span>
									</td>
									<td>{{ $user->aspirasis_count }} laporan</td>
									<td>{{ $user->created_at?->format('d M Y') ?? '-' }}</td>
									<td>
										<div class="admin-table-actions">
											@if (auth()->id() !== $user->id)
												<form action="{{ route('admin.pengguna.role', $user) }}" method="POST">
													@csrf
													@method('PATCH')
													<input type="hidden" name="role" value="{{ $user->role === 'admin' ? 'user' : 'admin' }}">
													<button class="button button-secondary admin-btn-sm" type="submit">
														{{ $user->role === 'admin' ? 'Jadikan Siswa' : 'Jadikan Admin' }}
													</button>
												</form>
												<form action="{{ route('admin.pengguna.destroy', $user) }}" method="POST" onsubmit="return confirm('Hapus akun {{ $user->name }}?');">
													@csrf
													@method('DELETE')
													<button class="admin-delete-btn" type="submit" title="Hapus pengguna" aria-label="Hapus pengguna {{ $user->name }}">
														<x-icon name="trash" />
													</button>
												</form>
											@else
												<span class="admin-self-label">Akun Anda</span>
											@endif
										</div>
									</td>
								</tr>
							@empty
								<tr>
									<td colspan="6">
										<div class="student-empty-state">
											<span class="student-empty-icon"><x-icon name="users" /></span>
											<h3>Pengguna tidak ditemukan</h3>
											<p>Coba ubah kata kunci pencarian atau filter role.</p>
										</div>
									</td>
								</tr>
							@endforelse
						</tbody>
					</table>
				</div>

				<div class="admin-pagination-wrap">
					{{ $users->links('vendor.pagination.suara') }}
				</div>
			</section>
		</main>
	</div>
@endsection
