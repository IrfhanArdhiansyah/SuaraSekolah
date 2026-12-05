@php
	$perPageOptions = [10, 25, 50, 100];
	$currentPerPage = $paginator->perPage();
	$showPageSize = in_array($currentPerPage, $perPageOptions, true);
	$hasPages = $paginator->hasPages();
@endphp

@if ($hasPages || $showPageSize)
	<nav class="admin-pagination admin-pagination-card" role="navigation" aria-label="Navigasi halaman">
		@if ($showPageSize)
			<form class="admin-page-size-form" method="GET" action="{{ url()->current() }}">
				@foreach (request()->query() as $key => $value)
					@if (! in_array($key, ['page', 'per_page'], true) && ! is_array($value))
						<input type="hidden" name="{{ $key }}" value="{{ $value }}">
					@endif
				@endforeach
				<label for="admin-page-size">Baris per halaman</label>
				<select id="admin-page-size" name="per_page" onchange="this.form.submit()">
					@foreach ($perPageOptions as $pageSize)
						<option value="{{ $pageSize }}" @selected($currentPerPage === $pageSize)>{{ $pageSize }}</option>
					@endforeach
				</select>
			</form>
		@endif

		@if ($hasPages)
			<ul class="admin-pagination-list" aria-label="Pilih halaman">
					<li>
						@if ($paginator->onFirstPage())
							<span class="admin-page-link is-control is-disabled" aria-disabled="true" aria-label="Halaman sebelumnya">
								<svg viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">
									<path d="m12.5 15-5-5 5-5" />
								</svg>
								<span class="admin-page-label">Sebelumnya</span>
							</span>
						@else
							<a href="{{ $paginator->previousPageUrl() }}" rel="prev" class="admin-page-link is-control" aria-label="Halaman sebelumnya">
								<svg viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">
									<path d="m12.5 15-5-5 5-5" />
								</svg>
								<span class="admin-page-label">Sebelumnya</span>
							</a>
						@endif
					</li>

					@foreach ($elements as $element)
						@if (is_string($element))
							<li><span class="admin-page-link is-dots" aria-hidden="true">{{ $element }}</span></li>
						@endif

						@if (is_array($element))
							@foreach ($element as $page => $url)
								<li>
									@if ($page == $paginator->currentPage())
										<span class="admin-page-link is-active" aria-current="page" aria-label="Halaman {{ $page }}">{{ $page }}</span>
									@else
										<a href="{{ $url }}" class="admin-page-link" aria-label="Ke halaman {{ $page }}">{{ $page }}</a>
									@endif
								</li>
							@endforeach
						@endif
					@endforeach

					<li>
						@if ($paginator->hasMorePages())
							<a href="{{ $paginator->nextPageUrl() }}" rel="next" class="admin-page-link is-control" aria-label="Halaman berikutnya">
								<span class="admin-page-label">Berikutnya</span>
								<svg viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">
									<path d="m7.5 15 5-5-5-5" />
								</svg>
							</a>
						@else
							<span class="admin-page-link is-control is-disabled" aria-disabled="true" aria-label="Halaman berikutnya">
								<span class="admin-page-label">Berikutnya</span>
								<svg viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">
									<path d="m7.5 15 5-5-5-5" />
								</svg>
							</span>
						@endif
					</li>
			</ul>
		@endif
	</nav>
@endif
