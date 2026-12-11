@extends('layouts.admin', ['title' => 'Kelola Pengguna'])

@section('breadcrumb', 'Data Pengguna')

@section('styles')
<style>
/* ── Toast notifikasi ───────────────────────────────────────────── */
.user-toast {
    position: fixed; top: 1.25rem; right: 1.25rem; z-index: 2000;
    min-width: 300px; max-width: 400px;
    border-radius: 12px; padding: .85rem 1rem;
    display: flex; align-items: flex-start; gap: .65rem;
    box-shadow: 0 8px 28px rgba(0,0,0,.14);
    animation: slideInRight .3s ease;
}
.user-toast.success { background: #ECFDF5; border: 1px solid #A7F3D0; color: #065F46; }
.user-toast.error   { background: #FEF2F2; border: 1px solid #FCA5A5; color: #991B1B; }
.user-toast i { font-size: 1rem; margin-top: .05rem; flex-shrink: 0; }
.user-toast-close { background: none; border: none; padding: 0; margin-left: auto; cursor: pointer; opacity: .6; color: inherit; }
.user-toast-close:hover { opacity: 1; }
@keyframes slideInRight { from { transform: translateX(100%); opacity: 0; } to { transform: translateX(0); opacity: 1; } }
/* ── Badge aksi edit (amber) ────────────────────────────────────── */
.btn-edit-user { background: #FFFBEB; color: #D97706; border-color: #F59E0B; }
.btn-edit-user:hover { background: #FEF3C7; color: #D97706; border-color: #F59E0B; }
/* ── Tombol aksi hapus (merah lembut) ───────────────────────────── */
.btn-hapus-user { background: #FEF2F2; color: #DC2626; border: 1px solid #FCA5A5; }
.btn-hapus-user:hover { background: #FEE2E2; color: #DC2626; border-color: #FCA5A5; }
/* ── Tombol Tambah Pengguna Baru (hijau tema) ───────────────────── */
.btn-tambah-pengguna { background: #0D6B65; border-color: #0D6B65; color: #FFFFFF; }
.btn-tambah-pengguna:hover { background: #09524D; border-color: #09524D; color: #FFFFFF; }

/* ── Custom Delete Confirmation Modal ───────────────────────────── */
.delete-modal-overlay {
    position: fixed;
    inset: 0;
    z-index: 2050;
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 1rem;
    background-color: rgba(15, 23, 42, 0.55);
    backdrop-filter: blur(4px);
    -webkit-backdrop-filter: blur(4px);
    opacity: 0;
    visibility: hidden;
    transition: opacity 0.2s ease, visibility 0.2s ease;
}
.delete-modal-overlay.is-open {
    opacity: 1;
    visibility: visible;
}
.delete-modal-card {
    width: 100%;
    max-width: 420px;
    background: #FFFFFF;
    border-radius: 1rem;
    box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.25);
    padding: 1.75rem 1.5rem 1.5rem;
    text-align: center;
    transform: scale(0.92);
    opacity: 0;
    transition: transform 0.22s cubic-bezier(0.16, 1, 0.3, 1), opacity 0.2s ease;
}
.delete-modal-overlay.is-open .delete-modal-card {
    transform: scale(1);
    opacity: 1;
}
.delete-modal-icon {
    width: 3.5rem;
    height: 3.5rem;
    margin: 0 auto 1rem;
    border-radius: 9999px;
    background-color: #FEE2E2;
    color: #DC2626;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.5rem;
}
.delete-modal-text {
    color: #334155;
    font-size: 0.9375rem;
    line-height: 1.55;
    margin-bottom: 1.5rem;
}
.delete-modal-actions {
    display: flex;
    gap: 0.75rem;
}
.delete-modal-btn {
    flex: 1;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 0.45rem;
    padding: 0.625rem 1rem;
    border-radius: 0.625rem;
    font-size: 0.875rem;
    font-weight: 600;
    cursor: pointer;
    transition: background-color 0.15s ease, border-color 0.15s ease, transform 0.1s ease, box-shadow 0.15s ease;
}
.delete-modal-btn:active {
    transform: scale(0.95);
}
.delete-modal-btn-cancel {
    background-color: #FFFFFF;
    border: 1px solid #E2E8F0;
    color: #1E293B;
}
.delete-modal-btn-cancel:hover {
    background-color: #F8FAFC;
    border-color: #CBD5E1;
}
.delete-modal-btn-confirm {
    background-color: #DC2626;
    border: 1px solid #DC2626;
    color: #FFFFFF;
}
.delete-modal-btn-confirm:hover {
    background-color: #B91C1C;
    border-color: #B91C1C;
}
</style>
@endsection

@section('content')

{{-- ── Toast Notifikasi ─────────────────────────────────────────────── --}}
@if(session('success'))
<div class="user-toast success" id="userToast" role="alert">
    <i class="bi bi-check-circle-fill"></i>
    <span class="small fw-semibold">{{ session('success') }}</span>
    <button type="button" class="user-toast-close" onclick="document.getElementById('userToast').remove()" aria-label="Tutup">
        <i class="bi bi-x-lg"></i>
    </button>
</div>
<script>setTimeout(function(){ var t=document.getElementById('userToast'); if(t) t.remove(); }, 4500);</script>
@endif

@if(session('error'))
<div class="user-toast error" id="userToastErr" role="alert">
    <i class="bi bi-exclamation-triangle-fill"></i>
    <span class="small fw-semibold">{{ session('error') }}</span>
    <button type="button" class="user-toast-close" onclick="document.getElementById('userToastErr').remove()" aria-label="Tutup">
        <i class="bi bi-x-lg"></i>
    </button>
</div>
<script>setTimeout(function(){ var t=document.getElementById('userToastErr'); if(t) t.remove(); }, 5500);</script>
@endif

{{-- ── Header halaman ───────────────────────────────────────────────── --}}
<div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-4">
    <div>
        <h2 class="fw-bold mb-0 h4" style="color:#1F4172;">
            <i class="bi bi-people me-2"></i>Data Pengguna
        </h2>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-0 small">
                <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}" class="text-decoration-none">Dashboard</a></li>
                <li class="breadcrumb-item active">Pengguna</li>
            </ol>
        </nav>
    </div>
    <a href="{{ route('admin.users.create') }}"
       class="btn btn-sm fw-semibold rounded-pill px-3 btn-tambah-pengguna">
        <i class="bi bi-person-plus me-1"></i>Tambah Pengguna Baru
    </a>
</div>

{{-- ── Tabel Pengguna ──────────────────────────────────────────────── --}}
<div class="card border-0 shadow-sm rounded-4 overflow-hidden">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead style="background:#F0F9F8;">
                <tr>
                    <th class="px-4 py-3 small fw-semibold text-uppercase" style="color:#000000; letter-spacing:.04em;">No</th>
                    <th class="px-3 py-3 small fw-semibold text-uppercase" style="color:#000000; letter-spacing:.04em;">NIP / NIS</th>
                    <th class="px-3 py-3 small fw-semibold text-uppercase" style="color:#000000; letter-spacing:.04em;">Nama Lengkap</th>
                    <th class="px-3 py-3 small fw-semibold text-uppercase d-none d-md-table-cell" style="color:#000000; letter-spacing:.04em;">No. HP</th>
                    <th class="px-3 py-3 small fw-semibold text-uppercase" style="color:#000000; letter-spacing:.04em;">Peran</th>
                    <th class="px-3 py-3 small fw-semibold text-uppercase d-none d-lg-table-cell" style="color:#000000; letter-spacing:.04em;">Halaqah</th>
                    <th class="px-4 py-3 small fw-semibold text-uppercase text-center" style="color:#000000; letter-spacing:.04em;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($users as $u)
                <tr>
                    <td class="px-4 py-3 text-muted small">{{ $users->firstItem() + $loop->index }}</td>
                    <td class="px-3 py-3 fw-semibold small" style="color:#111827;">{{ $u->nip_nis }}</td>
                    <td class="px-3 py-3">
                        <div class="fw-semibold small">{{ $u->nama_lengkap }}</div>
                    </td>
                    <td class="px-3 py-3 text-muted small d-none d-md-table-cell">{{ $u->no_hp ?? '–' }}</td>
                    <td class="px-3 py-3">
                        @php
                            $badgeStyle = match($u->role->value) {
                                'admin'  => 'background:#FEF2F2; color:#991B1B; border:1px solid #FECACA;',
                                'ustadz' => 'background:#EFF6FF; color:#1D4ED8; border:1px solid #BFDBFE;',
                                'siswa'  => 'background:#ECFDF5; color:#065F46; border:1px solid #A7F3D0;',
                                default  => 'background:#F1F5F9; color:#475569; border:1px solid #CBD5E1;',
                            };
                        @endphp
                        <span class="badge rounded-pill fw-semibold small px-3 py-1" style="{{ $badgeStyle }}">
                            {{ $u->role->label() }}
                        </span>
                    </td>
                    <td class="px-3 py-3 text-muted small d-none d-lg-table-cell">
                        {{ $u->halaqah?->nama_halaqah ?? '–' }}
                    </td>
                    <td class="px-4 py-3 text-center">
                        <div class="d-flex justify-content-center gap-1">
                            {{-- Tombol edit → menuju halaman edit (modal) --}}
                            <a href="{{ route('admin.users.edit', $u) }}"
                               class="btn btn-sm btn-edit-user py-1 px-2" title="Edit">
                                <i class="bi bi-pencil-fill"></i>
                            </a>
                            {{-- Tombol hapus --}}
                            @if(Auth::id() !== $u->id)
                            <button type="button"
                                    class="btn btn-sm btn-hapus-user py-1 px-2 js-delete-user-btn"
                                    title="Hapus"
                                    data-delete-url="{{ route('admin.users.destroy', $u) }}"
                                    data-user-name="{{ $u->nama_lengkap }}">
                                <i class="bi bi-trash-fill"></i>
                            </button>
                            @else
                            <button class="btn btn-sm btn-outline-secondary py-1 px-2" disabled
                                    title="Tidak dapat menghapus akun aktif Anda">
                                <i class="bi bi-trash"></i>
                            </button>
                            @endif
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="px-4 py-5 text-center text-muted small">
                        <i class="bi bi-people display-6 d-block mb-2 opacity-25"></i>
                        Belum ada pengguna terdaftar.
                        <a href="{{ route('admin.users.create') }}" style="color:#047857;" class="d-block mt-1">
                            Tambahkan pengguna pertama
                        </a>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

{{-- Paginasi --}}
@if($users->hasPages())
<div class="mt-3 d-flex justify-content-end">
    {{ $users->links() }}
</div>
@endif

{{-- ── Custom Delete Confirmation Modal ──────────────────────────────── --}}
<div id="deleteUserModal"
     class="delete-modal-overlay"
     role="dialog"
     aria-modal="true"
     aria-labelledby="deleteModalDesc"
     aria-hidden="true">
    <div class="delete-modal-card">
        <div class="delete-modal-icon" aria-hidden="true">
            <i class="bi bi-exclamation-triangle-fill"></i>
        </div>

        <p id="deleteModalDesc" class="delete-modal-text">
            Anda yakin menghapus pengguna <strong id="deleteUserName" class="text-dark"></strong>? Semua setoran dan data terkait akan dihapus.
        </p>

        <form id="deleteUserForm" method="POST" action="">
            @csrf
            @method('DELETE')
            <div class="delete-modal-actions">
                <button type="button"
                        id="deleteModalCancelBtn"
                        class="delete-modal-btn delete-modal-btn-cancel">
                    Batal
                </button>
                <button type="submit"
                        class="delete-modal-btn delete-modal-btn-confirm">
                    <i class="bi bi-trash-fill" aria-hidden="true"></i>
                    <span>Ya</span>
                </button>
            </div>
        </form>
    </div>
</div>

@endsection

@section('scripts')
<script>
(function () {
    const modal = document.getElementById('deleteUserModal');
    const form = document.getElementById('deleteUserForm');
    const nameEl = document.getElementById('deleteUserName');
    const cancelBtn = document.getElementById('deleteModalCancelBtn');
    let lastTrigger = null;

    if (!modal || !form || !nameEl || !cancelBtn) {
        return;
    }

    function openDeleteModal(trigger) {
        const deleteUrl = trigger.getAttribute('data-delete-url');
        const userName = trigger.getAttribute('data-user-name') || '';

        if (!deleteUrl) {
            return;
        }

        lastTrigger = trigger;
        form.setAttribute('action', deleteUrl);
        nameEl.textContent = userName;

        modal.classList.add('is-open');
        modal.setAttribute('aria-hidden', 'false');
        document.body.style.overflow = 'hidden';
        cancelBtn.focus();
    }

    function closeDeleteModal() {
        if (!modal.classList.contains('is-open')) {
            return;
        }

        modal.classList.remove('is-open');
        modal.setAttribute('aria-hidden', 'true');
        document.body.style.overflow = '';

        if (lastTrigger) {
            lastTrigger.focus();
            lastTrigger = null;
        }
    }

    document.querySelectorAll('.js-delete-user-btn').forEach(function (button) {
        button.addEventListener('click', function () {
            openDeleteModal(button);
        });
    });

    cancelBtn.addEventListener('click', closeDeleteModal);

    modal.addEventListener('click', function (event) {
        if (event.target === modal) {
            closeDeleteModal();
        }
    });

    document.addEventListener('keydown', function (event) {
        if (event.key === 'Escape' && modal.classList.contains('is-open')) {
            closeDeleteModal();
        }
    });
})();
</script>
@endsection
