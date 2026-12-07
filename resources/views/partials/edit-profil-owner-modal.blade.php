@php
    $ownerProfileInit = \App\Http\Controllers\OwnerProfileController::getOwnerProfileData();
@endphp

<style>
    /* Trigger klik pada profil owner di header semua halaman */
    .owner-profile-clickable {
        cursor: pointer !important;
        border-radius: 14px;
        padding: 4px 8px;
        margin: -4px -8px;
        transition: background 0.18s ease, transform 0.18s ease, box-shadow 0.18s ease;
    }

    .owner-profile-clickable:hover {
        background: rgba(8, 38, 83, 0.055);
    }

    .owner-profile-clickable:active {
        transform: scale(0.985);
    }

    .owner-avatar-img-sync {
        width: 100%;
        height: 100%;
        object-fit: cover;
        border-radius: 50%;
        display: block;
    }

    /* Overlay & Modal Edit Profil Owner (Sesuai EditProfil.dc.html) */
    .ep-modal-overlay {
        position: fixed;
        inset: 0;
        z-index: 10050;
        background: rgba(14, 29, 68, 0.62);
        backdrop-filter: blur(5px);
        -webkit-backdrop-filter: blur(5px);
        display: none;
        align-items: center;
        justify-content: center;
        padding: 18px;
        box-sizing: border-box;
        font-family: 'Inter', sans-serif;
    }

    .ep-modal-overlay.is-open {
        display: flex;
        animation: epFadeIn 0.2s ease-out;
    }

    @keyframes epFadeIn {
        from { opacity: 0; }
        to { opacity: 1; }
    }

    .ep-modal-card {
        position: relative;
        width: 100%;
        max-width: 880px;
        max-height: 92vh;
        display: flex;
        flex-direction: column;
        overflow: hidden;
        border-radius: 26px;
        background: #ffffff;
        box-shadow: 0 32px 90px rgba(8, 20, 48, 0.42);
        animation: epSlideUp 0.24s cubic-bezier(0.16, 1, 0.3, 1);
    }

    @keyframes epSlideUp {
        from { opacity: 0; transform: translateY(14px) scale(0.98); }
        to { opacity: 1; transform: translateY(0) scale(1); }
    }

    .ep-modal-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 16px;
        padding: 22px 30px;
        border-bottom: 1px solid #e8edf6;
        background: linear-gradient(90deg, #f3f6fc 0%, #ffffff 100%);
        flex-shrink: 0;
    }

    .ep-header-titles {
        display: flex;
        flex-direction: column;
        gap: 2px;
    }

    .ep-header-titles h2 {
        margin: 0;
        font-family: 'Poppins', sans-serif;
        font-size: 24px;
        font-weight: 800;
        color: #082653;
        line-height: 1.2;
    }

    .ep-header-titles span {
        font-size: 13.5px;
        color: #5b6b82;
    }

    .ep-btn-close {
        width: 42px;
        height: 42px;
        flex: none;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        border: 0;
        border-radius: 50%;
        background: #eef2f8;
        color: #4a5568;
        cursor: pointer;
        transition: background 0.18s ease, transform 0.18s ease;
    }

    .ep-btn-close:hover {
        background: #e2e8f2;
        transform: rotate(90deg);
    }

    .ep-modal-form {
        display: flex;
        flex-direction: column;
        min-height: 0;
        overflow: hidden;
    }

    .ep-modal-scroll {
        overflow-y: auto;
        scrollbar-width: none;
        -ms-overflow-style: none;
        padding: 26px 30px 10px;
    }

    .ep-modal-scroll::-webkit-scrollbar {
        display: none;
        width: 0;
        height: 0;
    }

    .ep-alert-box {
        display: none;
        align-items: flex-start;
        gap: 10px;
        padding: 12px 15px;
        margin-bottom: 18px;
        border-radius: 14px;
        font-size: 13px;
        font-weight: 600;
        line-height: 1.45;
    }

    .ep-alert-box.is-error {
        display: flex;
        background: #fff2f0;
        border: 1px solid #fecaca;
        color: #991B1B;
    }

    .ep-body-grid {
        display: flex;
        gap: 28px;
        align-items: flex-start;
    }

    /* Kolom Kiri: Avatar & Ganti Foto */
    .ep-avatar-card {
        width: 220px;
        flex: none;
        box-sizing: border-box;
        padding: 24px 18px;
        display: flex;
        flex-direction: column;
        align-items: center;
        gap: 12px;
        border: 1px solid #e3e8f4;
        border-radius: 22px;
        background: #f7f9fd;
    }

    .ep-avatar-circle {
        position: relative;
        width: 112px;
        height: 112px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 50%;
        background: linear-gradient(135deg, #082653 0%, #0F3469 100%);
        border: none;
        box-shadow: 0 12px 28px rgba(8, 38, 83, 0.25);
        font-family: 'Poppins', sans-serif;
        font-size: 38px;
        font-weight: 700;
        color: #ffffff;
        cursor: pointer;
    }

    .ep-avatar-circle img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        border-radius: 50%;
        display: block;
    }

    .ep-camera-badge {
        position: absolute;
        right: 2px;
        bottom: 2px;
        width: 36px;
        height: 36px;
        display: flex;
        align-items: center;
        justify-content: center;
        border: 3px solid #ffffff;
        border-radius: 50%;
        background: #991B1B;
        color: #ffffff;
        cursor: pointer;
        transition: transform 0.18s ease, background 0.18s ease;
    }

    .ep-avatar-circle:hover .ep-camera-badge {
        transform: scale(1.07);
        background: #b91c1c;
    }

    .ep-avatar-meta {
        display: flex;
        flex-direction: column;
        align-items: center;
        gap: 5px;
        text-align: center;
    }

    .ep-avatar-name {
        font-family: 'Poppins', sans-serif;
        font-size: 16.5px;
        font-weight: 700;
        color: #082653;
        line-height: 1.25;
        word-break: break-word;
    }

    .ep-avatar-role {
        padding: 2px 12px;
        border: 1px solid #f6b9c1;
        border-radius: 20px;
        background: #ffe9ec;
        font-size: 11px;
        font-weight: 800;
        letter-spacing: 1px;
        color: #b3122a;
    }

    .ep-btn-photo {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 100%;
        height: 40px;
        box-sizing: border-box;
        margin-top: 4px;
        border: 1px solid #c6cfe3;
        border-radius: 12px;
        background: #ffffff;
        font-size: 13px;
        font-weight: 700;
        color: #082653;
        cursor: pointer;
        transition: border-color 0.18s ease, background 0.18s ease;
    }

    .ep-btn-photo:hover {
        border-color: #082653;
        background: #f0f5ff;
    }

    .ep-btn-remove-photo {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 6px;
        width: 100%;
        height: 38px;
        box-sizing: border-box;
        border: 1px solid #fecaca;
        border-radius: 12px;
        background: #fff5f5;
        font-size: 12.5px;
        font-weight: 700;
        color: #b91c1c;
        cursor: pointer;
        transition: border-color 0.18s ease, background 0.18s ease;
    }

    .ep-btn-remove-photo:hover {
        border-color: #dc2626;
        background: #fee2e2;
    }

    .ep-photo-hint {
        text-align: center;
        font-size: 12px;
        line-height: 1.45;
        color: #5b6b82;
    }

    /* Kolom Kanan: Form Input */
    .ep-fields-col {
        flex: 1;
        min-width: 0;
        display: flex;
        flex-direction: column;
        gap: 14px;
    }

    .ep-section-head {
        display: flex;
        flex-direction: column;
        gap: 2px;
    }

    .ep-section-head strong {
        font-family: 'Poppins', sans-serif;
        font-size: 15.5px;
        font-weight: 700;
        color: #082653;
    }

    .ep-section-head small {
        font-size: 12px;
        color: #5b6b82;
    }

    .ep-row-2col {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 14px;
    }

    .ep-field {
        display: flex;
        flex-direction: column;
        gap: 6px;
        min-width: 0;
    }

    .ep-field label {
        font-size: 13px;
        font-weight: 700;
        color: #082653;
    }

    .ep-input-wrap {
        display: flex;
        align-items: center;
        gap: 10px;
        height: 48px;
        box-sizing: border-box;
        padding: 0 14px;
        border: 1px solid #c6cfe3;
        border-radius: 14px;
        background: #ffffff;
        transition: border-color 0.18s ease, box-shadow 0.18s ease;
    }

    .ep-input-wrap:focus-within {
        border-color: #082653;
        box-shadow: 0 0 0 3px rgba(31, 44, 97, 0.12);
    }

    .ep-input-wrap.is-readonly {
        border-color: #e0e5f1;
        background: #f5f7fc;
    }

    .ep-input-wrap input {
        flex: 1;
        min-width: 0;
        height: 100%;
        border: 0;
        outline: 0;
        background: transparent;
        font-family: 'Inter', sans-serif;
        font-size: 14px;
        color: #082653;
    }

    /* Sembunyikan ikon mata bawaan browser Edge/IE agar tidak dobel */
    .ep-input-wrap input::-ms-reveal,
    .ep-input-wrap input::-ms-clear {
        display: none;
    }

    .ep-eye-btn {
        border: 0;
        background: transparent;
        padding: 4px;
        margin-right: -4px;
        color: #6b7a99;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        border-radius: 8px;
        transition: color 0.15s ease, background 0.15s ease;
    }

    .ep-eye-btn:hover {
        color: #082653;
        background: #f1f5f9;
    }

    .ep-divider {
        height: 1px;
        margin: 4px 0;
        background: #e8edf6;
    }

    .ep-modal-footer {
        display: flex;
        align-items: center;
        justify-content: flex-end;
        gap: 14px;
        padding: 16px 30px 24px;
        border-top: 1px solid #f1f4fa;
        background: #ffffff;
        flex-shrink: 0;
    }

    .ep-btn-cancel {
        padding: 12px 22px;
        border: 1px solid #dce2eb;
        border-radius: 13px;
        background: #ffffff;
        font-size: 14px;
        font-weight: 700;
        color: #4a5568;
        cursor: pointer;
        transition: background 0.18s ease, color 0.18s ease;
    }

    .ep-btn-cancel:hover {
        background: #f8fafc;
        color: #082653;
    }

    .ep-btn-save {
        padding: 13px 30px;
        border: 0;
        border-radius: 14px;
        background: #991B1B;
        box-shadow: 0 10px 24px rgba(153, 27, 27, 0.32);
        font-size: 14.5px;
        font-weight: 700;
        color: #ffffff;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        transition: background 0.18s ease, transform 0.18s ease, box-shadow 0.18s ease;
    }

    .ep-btn-save:hover:not(:disabled) {
        background: #b91c1c;
        transform: translateY(-1px);
    }

    .ep-btn-save:disabled {
        opacity: 0.7;
        cursor: not-allowed;
    }

    /* Toast Sukses Simpan Profil Owner */
    .ep-toast-wrap {
        position: fixed;
        top: 24px;
        right: 24px;
        z-index: 10060;
        width: calc(100vw - 32px);
        max-width: 390px;
        opacity: 0;
        transform: translateY(-14px) scale(0.98);
        pointer-events: none;
        transition: opacity 0.25s ease, transform 0.25s cubic-bezier(0.16, 1, 0.3, 1);
    }

    .ep-toast-wrap.show {
        opacity: 1;
        transform: translateY(0) scale(1);
        pointer-events: auto;
    }

    .ep-toast-card {
        display: flex;
        align-items: flex-start;
        gap: 13px;
        padding: 16px 18px;
        border-radius: 16px;
        background: #FFFFFF;
        border: 1px solid #E2E8F0;
        box-shadow: 0 16px 38px rgba(15, 23, 42, 0.15);
    }

    .ep-toast-icon {
        width: 38px;
        height: 38px;
        border-radius: 50%;
        background: #166534;
        color: #ffffff;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }

    .ep-toast-title {
        margin: 0 0 3px;
        font-family: 'Poppins', sans-serif;
        font-size: 14.5px;
        font-weight: 800;
        color: #082653;
    }

    .ep-toast-desc {
        margin: 0;
        font-size: 13px;
        color: #334155;
        line-height: 1.45;
    }

    /* Responsif Tablet / iPad & Mobile */
    @media (min-width: 769px) and (max-width: 1024px) {
        .ep-modal-overlay {
            padding: 20px;
        }
        .ep-modal-card {
            max-width: min(760px, 94vw);
        }
        .ep-avatar-card {
            width: 220px;
            flex-shrink: 0;
        }
    }

    /* Responsif Mobile */
    @media (max-width: 768px) {
        .ep-modal-overlay {
            padding: 12px;
        }
        .ep-modal-card {
            max-height: 94vh;
            border-radius: 20px;
        }
        .ep-modal-header {
            padding: 16px 18px;
        }
        .ep-header-titles h2 {
            font-size: 20px;
        }
        .ep-header-titles span {
            font-size: 12.5px;
        }
        .ep-modal-scroll {
            padding: 18px 18px 8px;
        }
        .ep-body-grid {
            flex-direction: column;
            gap: 18px;
        }
        .ep-avatar-card {
            width: 100%;
            padding: 18px 16px;
        }
        .ep-row-2col {
            grid-template-columns: 1fr;
        }
        .ep-modal-footer {
            padding: 14px 18px 18px;
            flex-direction: column-reverse;
            align-items: stretch;
            gap: 10px;
        }
        .ep-btn-cancel,
        .ep-btn-save {
            width: 100%;
            justify-content: center;
        }
        .ep-toast-wrap {
            top: 72px;
            right: 12px;
            left: 12px;
            width: auto;
            max-width: none;
        }
    }
</style>

<!-- Toast Sukses Update Profil Owner -->
<div class="ep-toast-wrap" id="epSuccessToast" role="status" aria-live="polite">
    <div class="ep-toast-card">
        <div class="ep-toast-icon" aria-hidden="true">
            <svg width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="#ffffff" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round">
                <polyline points="20 6 9 17 4 12"></polyline>
            </svg>
        </div>
        <div>
            <h4 class="ep-toast-title">Profil Owner Diperbarui</h4>
            <p class="ep-toast-desc" id="epToastMsg">Data profil owner berhasil disimpan.</p>
        </div>
    </div>
</div>

<!-- Modal Edit Profil Owner -->
<div class="ep-modal-overlay" id="editProfilOwnerModal" role="dialog" aria-modal="true" aria-labelledby="epModalTitle">
    <div class="ep-modal-card">
        <div class="ep-modal-header">
            <div class="ep-header-titles">
                <h2 id="epModalTitle">Edit Profil</h2>
                <span>Perbarui Data Akun Owner Toko Listrik Sinar Sejahtera.</span>
            </div>
            <button type="button" class="ep-btn-close" id="epBtnCloseTop" aria-label="Tutup">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M6 6l12 12M18 6 6 18"></path>
                </svg>
            </button>
        </div>

        <form id="epOwnerProfileForm" class="ep-modal-form" method="POST" action="{{ route('owner.profile.update') }}" enctype="multipart/form-data">
            @csrf
            <div class="ep-modal-scroll">
                <div class="ep-alert-box" id="epFormAlert"></div>

                <div class="ep-body-grid">
                    <!-- Kolom Kiri: Foto & Identitas -->
                    <div class="ep-avatar-card">
                        <div class="ep-avatar-circle" id="epAvatarPreviewBox" title="Klik untuk ganti foto profil">
                            @if(!empty($ownerProfileInit['foto_url']))
                                <img src="{{ $ownerProfileInit['foto_url'] }}" alt="{{ $ownerProfileInit['nama'] }}" id="epAvatarPreviewImg">
                            @else
                                <span id="epAvatarInitials">{{ $ownerProfileInit['initials'] }}</span>
                            @endif
                            <span class="ep-camera-badge" aria-hidden="true">
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#ffffff" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M4 8h3l2-3h6l2 3h3v11H4z"></path>
                                    <circle cx="12" cy="13" r="3.5"></circle>
                                </svg>
                            </span>
                        </div>

                        <div class="ep-avatar-meta">
                            <span class="ep-avatar-name" id="epSidebarDisplayName">{{ $ownerProfileInit['nama'] }}</span>
                            <span class="ep-avatar-role">OWNER</span>
                        </div>

                        <input type="file" id="epInputFoto" name="foto_profil" accept="image/jpeg,image/png,image/webp" hidden>
                        <input type="hidden" id="epInputHapusFoto" name="hapus_foto" value="0">
                        <button type="button" class="ep-btn-photo" id="epBtnChangePhoto">Ganti foto</button>
                        <button type="button" class="ep-btn-remove-photo" id="epBtnRemovePhoto" style="{{ !empty($ownerProfileInit['foto_url']) ? '' : 'display: none;' }}">Hapus foto</button>
                        <span class="ep-photo-hint">Format JPG atau PNG (Maks. 5MB).</span>
                    </div>

                    <!-- Kolom Kanan: Data Diri & Ubah Kata Sandi -->
                    <div class="ep-fields-col">
                        <div class="ep-section-head">
                            <strong>Data Diri</strong>
                        </div>

                        <div class="ep-field">
                            <label for="ep_nama">Nama lengkap</label>
                            <div class="ep-input-wrap">
                                <svg width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="#6b7a99" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <circle cx="12" cy="8" r="4"></circle>
                                    <path d="M4 21a8 8 0 0 1 16 0"></path>
                                </svg>
                                <input id="ep_nama" name="nama_pengguna" type="text" value="{{ $ownerProfileInit['nama'] }}" required autocomplete="name">
                            </div>
                        </div>

                        <div class="ep-row-2col">
                            <div class="ep-field">
                                <label for="ep_email">Email</label>
                                <div class="ep-input-wrap">
                                    <svg width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="#6b7a99" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                        <rect x="3" y="5" width="18" height="14" rx="3"></rect>
                                        <path d="m3 8 9 6 9-6"></path>
                                    </svg>
                                    <input id="ep_email" name="email" type="email" value="" placeholder="Masukkan alamat email" autocomplete="off">
                                </div>
                            </div>

                            <div class="ep-field">
                                <label for="ep_hp">Nomor WhatsApp / HP</label>
                                <div class="ep-input-wrap">
                                    <svg width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="#6b7a99" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                        <path d="M5 4h4l2 5-2.5 1.5a11 11 0 0 0 5 5L15 13l5 2v4a2 2 0 0 1-2 2A16 16 0 0 1 3 6a2 2 0 0 1 2-2z"></path>
                                    </svg>
                                    <input id="ep_hp" name="no_hp" type="tel" value="{{ $ownerProfileInit['no_hp'] }}" placeholder="0851-4136-6673" autocomplete="tel">
                                </div>
                            </div>
                        </div>

                        <div class="ep-field">
                            <label for="ep_peran">Peran</label>
                            <div class="ep-input-wrap is-readonly">
                                <svg width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="#6b7a99" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <path d="M12 3 4 6v6c0 5 3.5 8 8 9 4.5-1 8-4 8-9V6z"></path>
                                    <path d="m9 12 2 2 4-4"></path>
                                </svg>
                                <input id="ep_peran" type="text" value="{{ $ownerProfileInit['role_label'] }}" readonly>
                            </div>
                        </div>

                        <div class="ep-divider"></div>

                        <div class="ep-section-head">
                            <strong>Ubah kata sandi</strong>
                            <small>Kosongkan bagian ini jika tidak ingin mengubah kata sandi.</small>
                        </div>

                        <div class="ep-field">
                            <label for="ep_current_password">Kata sandi saat ini</label>
                            <div class="ep-input-wrap">
                                <svg width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="#6b7a99" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <rect x="4" y="10" width="16" height="11" rx="3"></rect>
                                    <path d="M8 10V7a4 4 0 0 1 8 0v3"></path>
                                </svg>
                                <input id="ep_current_password" name="current_password" type="password" placeholder="Masukkan kata sandi saat ini" autocomplete="new-password">
                                <button type="button" class="ep-eye-btn" data-ep-toggle="ep_current_password" aria-label="Tampilkan kata sandi">
                                    <svg width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                        <path d="M2 12s4-7 10-7 10 7 10 7-4 7-10 7S2 12 2 12z"></path>
                                        <circle cx="12" cy="12" r="3"></circle>
                                    </svg>
                                </button>
                            </div>
                        </div>

                        <div class="ep-row-2col">
                            <div class="ep-field">
                                <label for="ep_new_password">Kata sandi baru</label>
                                <div class="ep-input-wrap">
                                    <svg width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="#6b7a99" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                        <rect x="4" y="10" width="16" height="11" rx="3"></rect>
                                        <path d="M8 10V7a4 4 0 0 1 8 0v3"></path>
                                    </svg>
                                    <input id="ep_new_password" name="new_password" type="password" placeholder="Minimal 8 karakter" autocomplete="new-password">
                                    <button type="button" class="ep-eye-btn" data-ep-toggle="ep_new_password" aria-label="Tampilkan kata sandi baru">
                                        <svg width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                            <path d="M2 12s4-7 10-7 10 7 10 7-4 7-10 7S2 12 2 12z"></path>
                                            <circle cx="12" cy="12" r="3"></circle>
                                        </svg>
                                    </button>
                                </div>
                            </div>

                            <div class="ep-field">
                                <label for="ep_confirm_password">Ulangi kata sandi baru</label>
                                <div class="ep-input-wrap">
                                    <svg width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="#6b7a99" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                        <rect x="4" y="10" width="16" height="11" rx="3"></rect>
                                        <path d="M8 10V7a4 4 0 0 1 8 0v3"></path>
                                    </svg>
                                    <input id="ep_confirm_password" name="new_password_confirmation" type="password" placeholder="Ketik ulang kata sandi baru" autocomplete="new-password">
                                    <button type="button" class="ep-eye-btn" data-ep-toggle="ep_confirm_password" aria-label="Tampilkan konfirmasi kata sandi">
                                        <svg width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                            <path d="M2 12s4-7 10-7 10 7 10 7-4 7-10 7S2 12 2 12z"></path>
                                            <circle cx="12" cy="12" r="3"></circle>
                                        </svg>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="ep-modal-footer">
                <button type="button" class="ep-btn-cancel" id="epBtnCancel">Batal</button>
                <button type="submit" class="ep-btn-save" id="epBtnSave">Simpan Perubahan</button>
            </div>
        </form>
    </div>
</div>

<script>
(function () {
    const initialOwnerProfile = @json($ownerProfileInit);
    const modal = document.getElementById('editProfilOwnerModal');
    const form = document.getElementById('epOwnerProfileForm');
    if (!modal || !form) return;

    const btnCloseTop = document.getElementById('epBtnCloseTop');
    const btnCancel = document.getElementById('epBtnCancel');
    const btnSave = document.getElementById('epBtnSave');
    const btnChangePhoto = document.getElementById('epBtnChangePhoto');
    const btnRemovePhoto = document.getElementById('epBtnRemovePhoto');
    const avatarPreviewBox = document.getElementById('epAvatarPreviewBox');
    const inputFoto = document.getElementById('epInputFoto');
    const inputHapusFoto = document.getElementById('epInputHapusFoto');
    const alertBox = document.getElementById('epFormAlert');
    const inputNama = document.getElementById('ep_nama');
    const inputEmail = document.getElementById('ep_email');
    const inputHp = document.getElementById('ep_hp');
    const inputCurrPass = document.getElementById('ep_current_password');
    const inputNewPass = document.getElementById('ep_new_password');
    const inputConfPass = document.getElementById('ep_confirm_password');
    const sidebarDisplayName = document.getElementById('epSidebarDisplayName');
    const toastWrap = document.getElementById('epSuccessToast');
    const toastMsg = document.getElementById('epToastMsg');

    let currentProfile = Object.assign({}, initialOwnerProfile);
    let toastTimer = null;

    function getCameraBadgeHtml() {
        return `<span class="ep-camera-badge" aria-hidden="true">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#ffffff" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M4 8h3l2-3h6l2 3h3v11H4z"></path>
                <circle cx="12" cy="13" r="3.5"></circle>
            </svg>
        </span>`;
    }

    function renderModalAvatar(fotoUrl, initials, nama) {
        if (!avatarPreviewBox) return;
        if (fotoUrl) {
            avatarPreviewBox.innerHTML = `<img src="${fotoUrl}" alt="${nama || 'Owner'}" id="epAvatarPreviewImg">` + getCameraBadgeHtml();
            if (btnRemovePhoto) btnRemovePhoto.style.display = 'flex';
        } else {
            avatarPreviewBox.innerHTML = `<span id="epAvatarInitials">${initials || 'HS'}</span>` + getCameraBadgeHtml();
            if (btnRemovePhoto) btnRemovePhoto.style.display = 'none';
        }
    }

    // Sinkronkan nama, inisial, & foto profil pada semua elemen header owner di halaman aktif
    function syncOwnerHeaderBadges(profile) {
        const nameSelectors = [
            '.owner-name',
            '.owner-user-name',
            '.profile-user-name',
            '.produk-owner-texts span:first-child',
            '.laporan-top-actions > div:last-child > div:first-child > span:first-child'
        ];
        nameSelectors.forEach(sel => {
            document.querySelectorAll(sel).forEach(el => {
                el.textContent = profile.nama;
            });
        });

        const heroName = document.querySelector('.hero-heading .hero-name');
        if (heroName) {
            heroName.textContent = profile.nama + '!';
        }

        const avatarSelectors = [
            '.owner-avatar',
            '.owner-avatar-circle',
            '.profile-avatar-circle',
            '.produk-owner-wrap > div:last-child',
            '.laporan-top-actions > div:last-child > div:last-child'
        ];
        avatarSelectors.forEach(sel => {
            document.querySelectorAll(sel).forEach(el => {
                el.style.overflow = 'hidden';
                if (profile.foto_url) {
                    el.innerHTML = `<img src="${profile.foto_url}" alt="${profile.nama}" class="owner-avatar-img-sync">`;
                } else {
                    el.textContent = profile.initials || 'HS';
                }
            });
        });
    }

    function showError(msg) {
        if (!alertBox) return;
        alertBox.textContent = msg;
        alertBox.className = 'ep-alert-box is-error';
    }

    function clearError() {
        if (!alertBox) return;
        alertBox.textContent = '';
        alertBox.className = 'ep-alert-box';
    }

    function showToast(message) {
        if (!toastWrap || !toastMsg) return;
        toastMsg.textContent = message || 'Data profil owner berhasil disimpan.';
        toastWrap.classList.add('show');
        clearTimeout(toastTimer);
        toastTimer = setTimeout(() => toastWrap.classList.remove('show'), 4500);
    }

    function openEditProfilModal() {
        clearError();
        if (inputNama) inputNama.value = currentProfile.nama || '';
        if (inputEmail) inputEmail.value = '';
        if (inputHp) inputHp.value = currentProfile.no_hp || '';
        if (inputCurrPass) inputCurrPass.value = '';
        if (inputNewPass) inputNewPass.value = '';
        if (inputConfPass) inputConfPass.value = '';
        if (inputFoto) inputFoto.value = '';
        if (inputHapusFoto) inputHapusFoto.value = '0';
        if (sidebarDisplayName) sidebarDisplayName.textContent = currentProfile.nama || 'Owner';
        renderModalAvatar(currentProfile.foto_url, currentProfile.initials, currentProfile.nama);

        modal.classList.add('is-open');
        document.body.style.overflow = 'hidden';
    }

    function closeEditProfilModal() {
        modal.classList.remove('is-open');
        document.body.style.overflow = '';
    }

    // Ekspos ke global agar bisa dipanggil dari mana saja
    window.openEditProfilOwnerModal = openEditProfilModal;

    // Hubungkan semua elemen profil owner di header tiap halaman agar langsung bisa diklik
    function bindOwnerProfileTriggers() {
        const triggerSelectors = [
            '.owner-pill',
            '.owner-profile-card',
            '.header-user-profile',
            '.produk-owner-wrap',
            '.laporan-top-actions > div:last-child'
        ];
        triggerSelectors.forEach(sel => {
            document.querySelectorAll(sel).forEach(el => {
                if (el.dataset.epBound === '1') return;
                el.dataset.epBound = '1';
                el.classList.add('owner-profile-clickable');
                el.setAttribute('role', 'button');
                el.setAttribute('tabindex', '0');
                el.setAttribute('title', 'Klik untuk Edit Profil Owner');
                el.addEventListener('click', function (e) {
                    e.preventDefault();
                    openEditProfilModal();
                });
                el.addEventListener('keydown', function (e) {
                    if (e.key === 'Enter' || e.key === ' ') {
                        e.preventDefault();
                        openEditProfilModal();
                    }
                });
            });
        });
    }

    // Live update nama di kartu kiri saat mengetik nama lengkap
    if (inputNama && sidebarDisplayName) {
        inputNama.addEventListener('input', function () {
            sidebarDisplayName.textContent = this.value.trim() || currentProfile.nama;
        });
    }

    // Trigger ganti & hapus foto
    if (btnChangePhoto && inputFoto) {
        btnChangePhoto.addEventListener('click', () => inputFoto.click());
    }
    if (avatarPreviewBox && inputFoto) {
        avatarPreviewBox.addEventListener('click', () => inputFoto.click());
    }
    if (btnRemovePhoto) {
        btnRemovePhoto.addEventListener('click', function () {
            if (inputFoto) inputFoto.value = '';
            if (inputHapusFoto) inputHapusFoto.value = '1';
            clearError();
            renderModalAvatar(null, currentProfile.initials, inputNama ? inputNama.value : currentProfile.nama);
        });
    }
    if (inputFoto) {
        inputFoto.addEventListener('change', function () {
            const file = this.files && this.files[0];
            if (!file) return;
            if (file.size > 5 * 1024 * 1024) {
                showError('Ukuran foto maksimal 5MB. Silakan pilih file yang lebih kecil.');
                this.value = '';
                return;
            }
            if (inputHapusFoto) inputHapusFoto.value = '0';
            clearError();
            const reader = new FileReader();
            reader.onload = function (ev) {
                renderModalAvatar(ev.target.result, currentProfile.initials, inputNama ? inputNama.value : currentProfile.nama);
            };
            reader.readAsDataURL(file);
        });
    }

    // Toggle tampilkan/sembunyikan kata sandi
    modal.querySelectorAll('[data-ep-toggle]').forEach(btn => {
        btn.addEventListener('click', function () {
            const target = document.getElementById(this.getAttribute('data-ep-toggle'));
            if (!target) return;
            const isPass = target.type === 'password';
            target.type = isPass ? 'text' : 'password';
            this.style.color = isPass ? '#082653' : '#6b7a99';
        });
    });

    // Tutup modal
    if (btnCloseTop) btnCloseTop.addEventListener('click', closeEditProfilModal);
    if (btnCancel) btnCancel.addEventListener('click', closeEditProfilModal);
    modal.addEventListener('click', function (e) {
        if (e.target === modal) closeEditProfilModal();
    });
    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape' && modal.classList.contains('is-open')) {
            closeEditProfilModal();
        }
    });

    // Submit AJAX ke /profil-owner
    form.addEventListener('submit', async function (e) {
        e.preventDefault();
        clearError();

        const origText = btnSave ? btnSave.textContent : 'Simpan Perubahan';
        if (btnSave) {
            btnSave.disabled = true;
            btnSave.textContent = 'Menyimpan...';
        }

        try {
            const formData = new FormData(form);
            const res = await fetch(form.action, {
                method: 'POST',
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'Accept': 'application/json'
                },
                body: formData
            });

            const data = await res.json().catch(() => ({}));

            if (!res.ok || !data.success) {
                let errMsg = data.message || 'Gagal menyimpan perubahan profil.';
                if (data.errors) {
                    const firstKey = Object.keys(data.errors)[0];
                    if (firstKey && Array.isArray(data.errors[firstKey]) && data.errors[firstKey][0]) {
                        errMsg = data.errors[firstKey][0];
                    }
                }
                showError(errMsg);
                return;
            }

            if (data.profile) {
                currentProfile = data.profile;
                syncOwnerHeaderBadges(currentProfile);
            }

            closeEditProfilModal();
            showToast(data.message || 'Data profil owner berhasil diperbarui.');
        } catch (err) {
            showError('Terjadi gangguan koneksi saat menyimpan profil. Silakan coba lagi.');
        } finally {
            if (btnSave) {
                btnSave.disabled = false;
                btnSave.textContent = origText;
            }
        }
    });

    // Jalankan sinkronisasi & binding klik saat DOM siap
    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', function () {
            syncOwnerHeaderBadges(currentProfile);
            bindOwnerProfileTriggers();
        });
    } else {
        syncOwnerHeaderBadges(currentProfile);
        bindOwnerProfileTriggers();
    }
})();
</script>
