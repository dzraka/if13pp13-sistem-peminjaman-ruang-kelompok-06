@extends('layouts.base')

@section('body')
@php
    $currentUser = Auth::user();
    $dashboardRole = $dashboardRole ?? ($currentUser?->role?->value ?? 'mahasiswa');
    $dashboardName = $currentUser?->name ?? ($dashboardRole === 'admin' ? 'Administrator' : 'Mahasiswa UISI');
    $dashboardInitials = \Illuminate\Support\Str::of($dashboardName)
        ->explode(' ')
        ->filter()
        ->take(2)
        ->map(fn (string $part): string => mb_strtoupper(mb_substr($part, 0, 1)))
        ->implode('');
    $dashboardHome = $dashboardRole === 'admin' ? 'admin.dashboard' : 'mahasiswa.dashboard';
@endphp

@include('layouts.partials.dashboard.foundation-styles')
@include('layouts.partials.dashboard.component-styles')
@include('layouts.partials.dashboard.overlay-responsive-styles')

<div class="dashboard-shell" id="dashboard-shell">
    <aside class="dashboard-sidebar" id="dashboard-sidebar">
        <a class="dashboard-brand" href="{{ route($dashboardHome) }}" aria-label="Dashboard UISI">
            <img class="dashboard-brand-mark" src="{{ asset('images/logo-uisi.png') }}" alt="Logo UISI">
            <span class="dashboard-brand-copy">
                <strong>Sistem Informasi Peminjaman Ruang</strong>
                <small>UNIVERSITAS INTERNASIONAL SEMEN INDONESIA</small>
            </span>
        </a>

        <p class="dashboard-menu-label">Menu utama</p>
        <nav class="dashboard-menu" aria-label="Navigasi dashboard">
            @yield('sidebar-menu')
        </nav>

    </aside>

    <div class="dashboard-workspace">
        <header class="dashboard-topbar">
            <div class="dashboard-topbar-heading">
                <button
                    class="btn-quiet dashboard-sidebar-toggle"
                    type="button"
                    data-sidebar-toggle
                    aria-controls="dashboard-sidebar"
                    aria-expanded="true"
                    aria-label="Ciutkan navigasi"
                    title="Ciutkan navigasi"
                >
                    <i class="bi bi-list" aria-hidden="true"></i>
                </button>
                <div class="dashboard-topbar-title">
                    <strong>Sistem Informasi Peminjaman Ruang Kelas UISI</strong>
                    <small>Universitas Internasional Semen Indonesia</small>
                </div>
            </div>
            <div class="dashboard-topbar-user">
                @if ($dashboardRole === 'mahasiswa')
                    <a class="btn-quiet" href="#notifications" data-view-link="notifications" aria-label="Buka notifikasi">
                        <i class="bi bi-bell" aria-hidden="true"></i>
                    </a>
                @else
                    <button class="btn-quiet" type="button" data-toast="Tidak ada notifikasi baru." aria-label="Notifikasi">
                        <i class="bi bi-bell" aria-hidden="true"></i>
                    </button>
                @endif
                <span class="dashboard-avatar" aria-hidden="true">{{ $dashboardInitials }}</span>
                <span class="dashboard-user-copy">
                    <strong>{{ $dashboardName }}</strong>
                    <small>{{ $dashboardRole === 'admin' ? 'Administrator' : 'Mahasiswa' }}</small>
                </span>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button class="dashboard-logout" type="submit">
                        <i class="bi bi-box-arrow-right" aria-hidden="true"></i>
                        <span>Keluar</span>
                    </button>
                </form>
            </div>
        </header>

        <main class="dashboard-main">
            @yield('content')
        </main>
    </div>
</div>

<dialog class="dialog" id="detail-dialog" aria-labelledby="detail-dialog-title">
    <div class="dialog-header">
        <h2 id="detail-dialog-title">Detail informasi</h2>
        <button class="dialog-close" type="button" data-close-dialog aria-label="Tutup">
            <i class="bi bi-x-lg" aria-hidden="true"></i>
        </button>
    </div>
    <div class="dialog-body" id="detail-dialog-body"></div>
    <div class="dialog-footer">
        <button class="btn-secondary" type="button" data-close-dialog>Tutup</button>
    </div>
</dialog>

<div class="toast" id="dashboard-toast" role="status" aria-live="polite" hidden></div>

<script>
    (() => {
        const navLinks = [...document.querySelectorAll('.dashboard-menu a[href^="#"]')];
        const views = [...document.querySelectorAll('[data-dashboard-view]')];
        const toast = document.getElementById('dashboard-toast');
        const detailDialog = document.getElementById('detail-dialog');
        const detailBody = document.getElementById('detail-dialog-body');
        const detailTitle = document.getElementById('detail-dialog-title');
        const dashboardShell = document.getElementById('dashboard-shell');
        const sidebarToggle = document.querySelector('[data-sidebar-toggle]');
        let sidebarClosed = false;
        let toastTimeout;

        const updateSidebarState = () => {
            const isMobile = window.matchMedia('(max-width: 760px)').matches;
            dashboardShell.classList.toggle('sidebar-collapsed', sidebarClosed && !isMobile);
            dashboardShell.classList.toggle('sidebar-hidden', sidebarClosed && isMobile);
            sidebarToggle.setAttribute('aria-expanded', String(!sidebarClosed));
            const label = sidebarClosed ? 'Buka navigasi' : 'Ciutkan navigasi';
            sidebarToggle.setAttribute('aria-label', label);
            sidebarToggle.title = label;
        };

        sidebarToggle.addEventListener('click', () => {
            sidebarClosed = !sidebarClosed;
            updateSidebarState();
        });

        window.addEventListener('resize', updateSidebarState);

        const showToast = (message) => {
            toast.textContent = message;
            toast.hidden = false;
            window.clearTimeout(toastTimeout);
            toastTimeout = window.setTimeout(() => {
                toast.hidden = true;
            }, 3200);
        };

        const showView = (viewName) => {
            const target = views.find((view) => view.dataset.dashboardView === viewName);

            if (!target) {
                return;
            }

            views.forEach((view) => {
                view.hidden = view !== target;
            });

            navLinks.forEach((link) => {
                const isActive = link.hash === `#${viewName}`;
                link.classList.toggle('is-active', isActive);
                if (isActive) {
                    link.setAttribute('aria-current', 'page');
                } else {
                    link.removeAttribute('aria-current');
                }
            });

            window.scrollTo({ top: 0, behavior: 'smooth' });
        };

        const requestedView = window.location.hash.slice(1);
        showView(views.some((view) => view.dataset.dashboardView === requestedView)
            ? requestedView
            : views[0]?.dataset.dashboardView);

        document.querySelectorAll('[data-view-link]').forEach((link) => {
            link.addEventListener('click', (event) => {
                const viewName = link.dataset.viewLink;
                if (!views.some((view) => view.dataset.dashboardView === viewName)) {
                    return;
                }

                event.preventDefault();
                window.history.pushState(null, '', `#${viewName}`);
                showView(viewName);
            });
        });

        window.addEventListener('popstate', () => {
            showView(window.location.hash.slice(1) || views[0]?.dataset.dashboardView);
        });

        navLinks.forEach((link) => {
            link.addEventListener('click', (event) => {
                const viewName = link.hash.slice(1);
                if (!views.some((view) => view.dataset.dashboardView === viewName)) {
                    return;
                }

                event.preventDefault();
                window.history.replaceState(null, '', `#${viewName}`);
                showView(viewName);
            });
        });

        document.querySelectorAll('[data-toast]').forEach((button) => {
            button.addEventListener('click', () => showToast(button.dataset.toast));
        });

        document.addEventListener('dashboard-toast', (event) => {
            showToast(event.detail);
        });

        document.addEventListener('click', (event) => {
            const button = event.target.closest('[data-open-details]');
            if (button) {
                detailTitle.textContent = button.dataset.title || 'Detail informasi';
                detailBody.replaceChildren();

                (button.dataset.details || '').split('|').filter(Boolean).forEach((detail) => {
                    const paragraph = document.createElement('p');
                    paragraph.className = 'cell-secondary';
                    paragraph.style.margin = '0 0 10px';
                    paragraph.textContent = detail;
                    detailBody.append(paragraph);
                });

                if (!detailBody.childElementCount) {
                    const paragraph = document.createElement('p');
                    paragraph.className = 'cell-secondary';
                    paragraph.textContent = 'Informasi lebih lanjut akan tersedia pada integrasi berikutnya.';
                    detailBody.append(paragraph);
                }

                detailDialog.showModal();
            }
        });

        document.querySelectorAll('[data-close-dialog]').forEach((button) => {
            button.addEventListener('click', () => detailDialog.close());
        });

        document.querySelectorAll('[data-filter-table]').forEach((form) => {
            const table = document.querySelector(form.dataset.filterTable);
            if (!table) {
                return;
            }

            const search = form.querySelector('[data-filter-search]');
            const status = form.querySelector('[data-filter-status]');
            const counter = document.querySelector(form.dataset.resultCount);

            const applyFilters = () => {
                const rows = [...table.querySelectorAll('tbody tr[data-search]')];
                const term = search?.value.trim().toLocaleLowerCase() || '';
                const statusValue = status?.value || '';
                let visible = 0;

                rows.forEach((row) => {
                    const matchesSearch = row.dataset.search.toLocaleLowerCase().includes(term);
                    const matchesStatus = !statusValue || row.dataset.status === statusValue;
                    row.hidden = !matchesSearch || !matchesStatus;
                    visible += Number(!row.hidden);
                });

                if (counter) {
                    counter.textContent = `Menampilkan ${visible} dari ${rows.length} pengajuan`;
                }

                const empty = table.querySelector('[data-filter-empty]');
                if (empty) {
                    empty.hidden = visible !== 0;
                }
            };

            form.addEventListener('submit', (event) => {
                event.preventDefault();
                applyFilters();
            });

            search?.addEventListener('input', applyFilters);
            status?.addEventListener('change', applyFilters);
        });

        document.querySelectorAll('[data-preview-form]:not([data-local-booking-form])').forEach((form) => {
            const startDate = form.querySelector('[name="start_date"]');
            const endDate = form.querySelector('[name="end_date"]');

            startDate?.addEventListener('change', () => {
                if (endDate) {
                    endDate.min = startDate.value;
                }
            });

            form.addEventListener('submit', (event) => {
                event.preventDefault();

                if (startDate && endDate) {
                    endDate.setCustomValidity(
                        endDate.value < startDate.value
                            ? 'Tanggal selesai tidak boleh sebelum tanggal mulai.'
                            : '',
                    );
                }

                if (!form.reportValidity()) {
                    return;
                }

                showToast(form.dataset.previewMessage || 'Formulir berhasil diperbarui.');
                form.reset();
            });
        });

        document.querySelectorAll('[data-file-input]').forEach((input) => {
            input.addEventListener('change', () => {
                const display = document.querySelector(input.dataset.fileInput);
                if (display) {
                    display.textContent = input.files[0]?.name || 'Belum ada dokumen dipilih';
                }
            });
        });

        const roomSearch = document.querySelector('[data-room-search]');
        roomSearch?.addEventListener('input', () => {
            const cards = [...document.querySelectorAll('[data-room-name]')];
            const term = roomSearch.value.trim().toLocaleLowerCase();
            let visible = 0;

            cards.forEach((card) => {
                card.hidden = !card.dataset.roomName.includes(term);
                visible += Number(!card.hidden);
            });

            const empty = document.getElementById('room-empty');
            if (empty) {
                empty.hidden = visible !== 0;
            }
        });

        document.querySelectorAll('[data-local-delete]').forEach((button) => {
            button.addEventListener('click', () => {
                const row = button.closest('[data-search]');
                row?.remove();
                showToast('Item berhasil dihapus.');
            });
        });
    })();
</script>
@endsection
@include('layouts.partials.dashboard.scripts')