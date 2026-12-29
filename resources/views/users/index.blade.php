<!DOCTYPE html>
<html lang="id" data-bs-theme="light">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#2563eb">
    <meta name="mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-status-bar-style" content="default">
    <title>Kelola User - Enterprise Panel</title>

    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- DataTables Bootstrap 5 CSS -->
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.8/css/dataTables.bootstrap5.min.css">
    <!-- DataTables Responsive Bootstrap 5 CSS -->
    <link rel="stylesheet" href="https://cdn.datatables.net/responsive/2.5.0/css/responsive.bootstrap5.min.css">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <!-- Google Font: Inter -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">

    <!-- Tailwind CSS (Preflight dimatikan & darkMode menggunakan class) -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            darkMode: 'class',
            corePlugins: {
                preflight: false,
            }
        }
    </script>

    <!-- Anti-Flicker Theme Script -->
    <script>
        (function() {
            const savedTheme = localStorage.getItem('theme') || 'auto';
            const systemDark = window.matchMedia('(prefers-color-scheme: dark)').matches;
            const resolvedTheme = savedTheme === 'auto' ? (systemDark ? 'dark' : 'light') : savedTheme;

            document.documentElement.setAttribute('data-bs-theme', resolvedTheme);
            if (resolvedTheme === 'dark') {
                document.documentElement.classList.add('dark');
            } else {
                document.documentElement.classList.remove('dark');
            }
        })();
    </script>

    <style>
        :root {
            --app-bg: #f8fafc;
            --surface-bg: #ffffff;
            --surface-subtle: #f1f5f9;
            --surface-border: #e2e8f0;
            --text-primary: #0f172a;
            --text-secondary: #475569;
            --text-muted: #64748b;
            --input-bg: #ffffff;
            --input-border: #cbd5e1;
        }

        html[data-bs-theme="dark"] {
            --app-bg: #0b1120;
            --surface-bg: #111827;
            --surface-subtle: #1f2937;
            --surface-border: #2e3b4e;
            --text-primary: #f8fafc;
            --text-secondary: #cbd5e1;
            --text-muted: #94a3b8;
            --input-bg: #0f172a;
            --input-border: #334155;
        }

        body {
            font-family: 'Inter', sans-serif;
            background-color: var(--app-bg);
            color: var(--text-primary);
            transition: background-color 0.2s ease, color 0.2s ease;
        }

        /* ================= SURFACE & TYPOGRAPHY ================= */
        .app-surface {
            background-color: var(--surface-bg) !important;
            border-color: var(--surface-border) !important;
            color: var(--text-primary) !important;
        }

        .app-surface-subtle {
            background-color: var(--surface-subtle) !important;
            border-color: var(--surface-border) !important;
        }

        .app-text-primary {
            color: var(--text-primary) !important;
        }

        .app-text-secondary {
            color: var(--text-secondary) !important;
        }

        .app-text-muted {
            color: var(--text-muted) !important;
        }

        .app-border {
            border-color: var(--surface-border) !important;
        }

        .app-input {
            background-color: var(--input-bg) !important;
            border-color: var(--input-border) !important;
            color: var(--text-primary) !important;
        }

        .app-input::placeholder {
            color: var(--text-muted) !important;
            opacity: 0.8;
        }

        .app-input:focus {
            border-color: #3b82f6 !important;
            box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.2) !important;
        }

        /* Navbar button contrast di Dark Mode */
        html[data-bs-theme="dark"] .btn-outline-secondary {
            color: #e2e8f0;
            border-color: #334155;
        }

        html[data-bs-theme="dark"] .btn-outline-secondary:hover {
            background-color: #1e293b;
            border-color: #475569;
            color: #ffffff;
        }

        html[data-bs-theme="dark"] .btn-outline-danger {
            color: #f87171;
            border-color: #7f1d1d;
        }

        html[data-bs-theme="dark"] .btn-outline-danger:hover {
            background-color: #dc2626;
            border-color: #dc2626;
            color: #ffffff;
        }

        html[data-bs-theme="dark"] .dropdown-menu {
            background-color: #1e293b;
            border-color: #334155;
        }

        html[data-bs-theme="dark"] .dropdown-item {
            color: #e2e8f0;
        }

        html[data-bs-theme="dark"] .dropdown-item:hover,
        html[data-bs-theme="dark"] .dropdown-item.active {
            background-color: #2563eb;
            color: #ffffff;
        }

        /* ================= DATATABLES CUSTOM ================= */
        .table {
            --bs-table-bg: transparent;
            --bs-table-color: var(--text-primary);
            margin-bottom: 0;
        }

        .table thead th {
            background-color: var(--surface-subtle) !important;
            color: var(--text-secondary) !important;
            font-size: 0.75rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            border-bottom: 1px solid var(--surface-border) !important;
            padding: 14px 16px !important;
            vertical-align: middle;
        }

        .table tbody td {
            padding: 14px 16px !important;
            vertical-align: middle;
            border-color: var(--surface-border) !important;
            color: var(--text-primary) !important;
            background-color: transparent !important;
            font-size: 0.9rem;
        }

        .table-hover tbody tr:hover td {
            background-color: rgba(59, 130, 246, 0.06) !important;
        }

        html[data-bs-theme="dark"] .table-hover tbody tr:hover td {
            background-color: rgba(59, 130, 246, 0.12) !important;
        }

        .dataTables_wrapper .row:first-child {
            margin-bottom: 1.25rem;
            align-items: center;
            row-gap: 0.75rem;
        }

        .dataTables_wrapper .dataTables_length,
        .dataTables_wrapper .dataTables_filter,
        .dataTables_wrapper .dataTables_info,
        .dataTables_wrapper .dataTables_processing {
            color: var(--text-secondary) !important;
        }

        .dataTables_wrapper .dataTables_length label,
        .dataTables_wrapper .dataTables_filter label {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            margin-bottom: 0;
            font-size: 0.875rem;
            color: var(--text-secondary) !important;
            white-space: nowrap;
        }

        .dataTables_wrapper .dataTables_length select {
            display: inline-block;
            width: auto;
            min-width: 72px;
            border-radius: 0.5rem;
            border: 1px solid var(--input-border);
            background-color: var(--input-bg);
            color: var(--text-primary);
            padding: 0.375rem 2rem 0.375rem 0.75rem;
            font-size: 0.875rem;
            line-height: 1.4;
            cursor: pointer;
            margin: 0 0.25rem;
        }

        .dataTables_wrapper .dataTables_filter input {
            width: 220px;
            border-radius: 0.5rem;
            border: 1px solid var(--input-border);
            background-color: var(--input-bg);
            color: var(--text-primary);
            padding: 0.375rem 0.75rem;
            font-size: 0.875rem;
            line-height: 1.4;
            margin-left: 0 !important;
        }

        .dataTables_wrapper .dataTables_filter input:focus,
        .dataTables_wrapper .dataTables_length select:focus {
            border-color: #3b82f6;
            box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.2);
            outline: none;
        }

        .dataTables_wrapper .row:last-child {
            margin-top: 1.25rem;
            align-items: center;
            row-gap: 0.75rem;
        }

        .dataTables_wrapper .dataTables_info {
            padding-top: 0 !important;
            font-size: 0.875rem;
            color: var(--text-muted) !important;
        }

        .dataTables_wrapper .dataTables_paginate .pagination {
            margin-bottom: 0;
        }

        html[data-bs-theme="dark"] .page-link {
            background-color: #1e293b;
            border-color: #334155;
            color: #e2e8f0;
        }

        html[data-bs-theme="dark"] .page-link:hover {
            background-color: #334155;
            color: #ffffff;
        }

        html[data-bs-theme="dark"] .page-item.active .page-link {
            background-color: #2563eb;
            border-color: #2563eb;
            color: #ffffff;
        }

        html[data-bs-theme="dark"] .page-item.disabled .page-link {
            background-color: #0f172a;
            border-color: #1e293b;
            color: #64748b;
        }

        /* ================= RESPONSIVE MOBILE & PC ================= */
        html,
        body {
            overflow-x: hidden;
            -webkit-tap-highlight-color: transparent;
        }

        table.dataTable.dtr-inline.collapsed>tbody>tr>td.dtr-control:before {
            background-color: #2563eb !important;
            border: none !important;
            box-shadow: none !important;
        }

        table.dataTable>tbody>tr.child ul.dtr-details {
            width: 100%;
            padding: 0.5rem 0;
        }

        table.dataTable>tbody>tr.child ul.dtr-details>li {
            border-bottom: 1px solid var(--surface-border) !important;
            padding: 0.6rem 0;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 1rem;
        }

        table.dataTable>tbody>tr.child ul.dtr-details>li:last-child {
            border-bottom: none !important;
        }

        @media (max-width: 767.98px) {
            main.container {
                padding-top: 1.5rem !important;
                padding-bottom: 2rem !important;
                padding-left: 1rem !important;
                padding-right: 1rem !important;
            }

            .card-body {
                padding: 1rem !important;
            }

            .card-header {
                padding: 0.875rem 1rem !important;
            }

            .btn-add-mobile-full {
                width: 100%;
                justify-content: center;
            }

            .modal-dialog {
                margin: 0.75rem;
            }

            .modal-body {
                padding: 1rem !important;
                max-height: 70vh;
                overflow-y: auto;
            }

            .modal-footer {
                padding: 0.75rem 1rem !important;
                flex-wrap: nowrap;
            }

            .modal-footer .btn {
                flex: 1;
                justify-content: center;
            }

            .dataTables_wrapper .dataTables_info {
                text-align: center !important;
                margin-bottom: 0.5rem;
            }

            .dataTables_wrapper .dataTables_paginate .pagination {
                justify-content: center !important;
                flex-wrap: wrap;
                gap: 2px;
            }
        }

        @media (max-width: 575.98px) {
            .navbar .container {
                padding-left: 0.75rem;
                padding-right: 0.75rem;
            }

            .navbar-brand small {
                display: none;
            }

            .dataTables_wrapper .dataTables_length,
            .dataTables_wrapper .dataTables_filter {
                text-align: left !important;
            }

            .dataTables_wrapper .dataTables_length label,
            .dataTables_wrapper .dataTables_filter label {
                width: 100%;
                justify-content: space-between;
            }

            .dataTables_wrapper .dataTables_filter input {
                width: 100% !important;
                max-width: none;
            }
        }

        /* ================= TOMBOL UTAMA ================= */
        .btn-primary-custom {
            background-color: #2563eb;
            border: none;
            color: #fff;
            font-weight: 500;
            padding: 8px 20px;
            border-radius: 8px;
            transition: all 0.2s ease;
        }

        .btn-primary-custom:hover {
            background-color: #1d4ed8;
            color: #fff;
        }

        .btn-primary-custom:focus {
            background-color: #1d4ed8;
            color: #fff;
            box-shadow: 0 0 0 0.2rem rgba(37, 99, 235, 0.3);
        }

        .btn-primary-custom:active {
            background-color: #1e40af !important;
        }

        .btn-primary-custom:disabled,
        .btn-primary-custom.disabled {
            background-color: #2563eb !important;
            color: #fff !important;
            opacity: 0.6 !important;
            cursor: not-allowed;
        }

        .btn-cancel-custom {
            background-color: var(--surface-subtle);
            color: var(--text-primary);
            border: 1px solid var(--surface-border);
        }

        .btn-cancel-custom:hover {
            filter: brightness(0.95);
            color: var(--text-primary);
        }

        .validation-icon {
            font-size: 1.05rem;
        }

        /* ================= TOMBOL AKSI EDIT & HAPUS (SERAGAM) ================= */
        #users-table td:last-child,
        table.dataTable>tbody>tr.child ul.dtr-details li:last-child span.dtr-data {
            white-space: nowrap;
        }

        #users-table td:last-child form {
            display: inline-block;
            margin: 0;
        }

        /* Ukuran seragam untuk kedua tombol */
        #users-table .btn-edit,
        #users-table .btn-delete,
        #users-table td:last-child form button {
            display: inline-flex !important;
            align-items: center !important;
            justify-content: center !important;
            gap: 5px;
            min-width: 82px;
            height: 34px;
            padding: 0 12px !important;
            font-size: 0.8rem !important;
            font-weight: 500 !important;
            border-radius: 8px !important;
            border: none !important;
            color: #ffffff !important;
            line-height: 1 !important;
            vertical-align: middle !important;
            transition: all 0.2s ease !important;
            margin: 2px !important;
        }

        /* Warna Tombol Edit: Biru */
        #users-table .btn-edit {
            background-color: #2563eb !important;
        }

        #users-table .btn-edit:hover {
            background-color: #1d4ed8 !important;
            color: #ffffff !important;
            transform: translateY(-1px);
            box-shadow: 0 4px 10px rgba(37, 99, 235, 0.25);
        }

        /* Warna Tombol Hapus: Merah */
        #users-table .btn-delete,
        #users-table td:last-child form button:not(.btn-edit) {
            background-color: #dc2626 !important;
        }

        #users-table .btn-delete:hover,
        #users-table td:last-child form button:not(.btn-edit):hover {
            background-color: #b91c1c !important;
            color: #ffffff !important;
            transform: translateY(-1px);
            box-shadow: 0 4px 10px rgba(220, 38, 38, 0.25);
        }

        /* ================= MODAL CREATE & EDIT ================= */
        .modal-content.app-surface {
            background-color: var(--surface-bg) !important;
            border: 1px solid var(--surface-border) !important;
            color: var(--text-primary) !important;
        }

        .modal-header-custom {
            background-color: var(--surface-subtle) !important;
            border-bottom: 1px solid var(--surface-border) !important;
            color: var(--text-primary) !important;
        }

        html[data-bs-theme="dark"] .modal-header-custom {
            background-color: #0f172a !important;
            border-bottom: 1px solid #2e3b4e !important;
        }

        html[data-bs-theme="dark"] .modal-header-custom .btn-close {
            filter: invert(1) grayscale(100%) brightness(200%);
        }

        html[data-bs-theme="light"] .modal-header-custom .btn-close {
            filter: none;
        }

        .modal-footer.app-surface-subtle {
            background-color: var(--surface-subtle) !important;
            border-top: 1px solid var(--surface-border) !important;
        }

        html[data-bs-theme="dark"] .modal-footer.app-surface-subtle {
            background-color: #0f172a !important;
            border-top: 1px solid #2e3b4e !important;
        }

        html[data-bs-theme="dark"] .modal-backdrop.show {
            opacity: 0.72;
        }

        /* Animasi Modal */
        .modal.fade .modal-dialog {
            transform: translateY(20px) scale(0.95);
            opacity: 0;
            transition: transform 0.28s cubic-bezier(0.34, 1.56, 0.64, 1),
                opacity 0.22s ease-out;
        }

        .modal.show .modal-dialog {
            transform: translateY(0) scale(1);
            opacity: 1;
        }

        .modal-backdrop.fade {
            opacity: 0;
            transition: opacity 0.25s ease, backdrop-filter 0.25s ease;
        }

        .modal-backdrop.show {
            backdrop-filter: blur(4px);
            -webkit-backdrop-filter: blur(4px);
        }

        .modal.show .modal-body>* {
            animation: modalContentIn 0.3s ease forwards;
        }

        @keyframes modalContentIn {
            from {
                opacity: 0;
                transform: translateY(8px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* ================= SWEETALERT DARK MODE ================= */
        html[data-bs-theme="dark"] .swal2-popup {
            background-color: #1e293b !important;
            color: #f8fafc !important;
            border: 1px solid #334155;
        }

        html[data-bs-theme="dark"] .swal2-title,
        html[data-bs-theme="dark"] .swal2-html-container {
            color: #f1f5f9 !important;
        }
    </style>
</head>

<body class="tw-antialiased min-h-screen flex flex-col">

    <!-- ================= NAVBAR PERUSAHAAN ================= -->
    <nav class="navbar navbar-expand-lg app-surface border-b sticky-top shadow-sm">
        <div class="container py-1">
            <!-- Brand -->
            <a class="navbar-brand d-flex align-items-center gap-2 fw-bold app-text-primary" href="#">
                <span class="d-inline-flex align-items-center justify-content-center bg-blue-600 text-white rounded-lg"
                    style="width: 36px; height: 36px;">
                    <i class="bi bi-boxes fs-5"></i>
                </span>
                <div class="d-flex flex-column lh-1">
                    <span class="fs-6 fw-bold app-text-primary">InventorySys</span>
                    <small class="app-text-muted fw-normal" style="font-size: 0.7rem;">Corporate Panel</small>
                </div>
            </a>

            <!-- Right Menu -->
            <div class="d-flex align-items-center gap-2 gap-sm-3 ms-auto">
                <!-- Dropdown Tema (Light / Dark / System) -->
                <div class="dropdown">
                    <button
                        class="btn btn-outline-secondary btn-sm dropdown-toggle d-flex align-items-center gap-2 px-2 px-sm-3 py-2 rounded-3"
                        type="button" id="themeDropdown" data-bs-toggle="dropdown" aria-expanded="false"
                        title="Ubah Tema">
                        <i class="bi bi-circle-half" id="themeIconActive"></i>
                        <span class="d-none d-md-inline" id="themeLabelActive">Sistem</span>
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end shadow-sm" aria-labelledby="themeDropdown">
                        <li>
                            <button class="dropdown-item d-flex align-items-center gap-2" type="button"
                                data-bs-theme-value="light">
                                <i class="bi bi-sun-fill text-warning"></i> Terang
                                <i class="bi bi-check2 ms-auto d-none theme-check"></i>
                            </button>
                        </li>
                        <li>
                            <button class="dropdown-item d-flex align-items-center gap-2" type="button"
                                data-bs-theme-value="dark">
                                <i class="bi bi-moon-stars-fill text-primary"></i> Gelap
                                <i class="bi bi-check2 ms-auto d-none theme-check"></i>
                            </button>
                        </li>
                        <li>
                            <button class="dropdown-item d-flex align-items-center gap-2" type="button"
                                data-bs-theme-value="auto">
                                <i class="bi bi-display"></i> Sistem
                                <i class="bi bi-check2 ms-auto d-none theme-check"></i>
                            </button>
                        </li>
                    </ul>
                </div>

                <a href="{{ route('products.index') }}"
                    class="btn btn-outline-secondary btn-sm d-flex align-items-center gap-2 px-2 px-sm-3 py-2 rounded-3 fw-medium">
                    <i class="bi bi-box-seam"></i>
                    <span class="d-none d-sm-inline">Kelola Produk</span>
                </a>

                <div class="vr d-none d-sm-block app-text-muted opacity-25" style="height: 24px;"></div>

                <!-- User Info -->
                <div class="d-flex align-items-center gap-2">
                    <img src="https://ui-avatars.com/api/?name={{ urlencode(auth()->user()->name) }}&background=2563eb&color=fff&bold=true"
                        width="36" height="36" class="rounded-circle border app-border shadow-sm" alt="Avatar">
                    <div class="d-none d-md-flex flex-column lh-1 text-start">
                        <span class="fw-semibold app-text-primary"
                            style="font-size: 0.85rem;">{{ auth()->user()->name }}</span>
                        <small class="app-text-muted" style="font-size: 0.72rem;">Administrator</small>
                    </div>
                </div>

                <!-- Logout Form -->
                <form action="{{ route('logout') }}" method="POST" class="m-0">
                    @csrf
                    <button type="button" onclick="confirmLogout(this)"
                        class="btn btn-outline-danger btn-sm d-flex align-items-center gap-1 px-2 px-sm-3 py-2 rounded-3 fw-medium">
                        <i class="bi bi-box-arrow-right"></i>
                        <span class="d-none d-sm-inline">Logout</span>
                    </button>
                </form>
            </div>
        </div>
    </nav>

    <!-- ================= MAIN CONTENT ================= -->
    <main class="container py-5 flex-grow-1">

        <!-- Page Header -->
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
            <div>
                <h2 class="fw-bold app-text-primary mb-1 fs-4">List User</h2>
                <p class="app-text-muted mb-0 small">Kelola akun pengguna, email, dan akses panel perusahaan Anda.</p>
            </div>

            <button class="btn btn-primary-custom btn-add-mobile-full d-inline-flex align-items-center gap-2 shadow-sm"
                data-bs-toggle="modal" data-bs-target="#createUserModal">
                <i class="bi bi-person-plus"></i>
                <span>Add User</span>
            </button>
        </div>

        <!-- Data Table Card -->
        <div class="card border app-surface shadow-sm rounded-4 overflow-hidden">
            <div
                class="card-header app-surface border-b app-border px-4 py-3 d-flex justify-content-between align-items-center">
                <div class="d-flex align-items-center gap-2">
                    <span
                        class="bg-blue-50 dark:bg-blue-900/40 text-blue-600 dark:text-blue-400 p-2 rounded-3 d-inline-flex">
                        <i class="bi bi-people"></i>
                    </span>
                    <span class="fw-semibold app-text-primary">Data Users</span>
                </div>
                <span
                    class="badge app-surface-subtle app-text-secondary border app-border fw-medium px-2 py-1">Server-Side
                    Data</span>
            </div>

            <div class="card-body p-4 app-surface">
                <div class="table-responsive">
                    <table class="table table-hover align-middle w-100 dt-responsive nowrap" id="users-table">
                        <thead>
                            <tr>
                                <th>AVATAR</th>
                                <th>NAME</th>
                                <th>EMAIL</th>
                                <th width="20%" class="text-center">ACTIONS</th>
                            </tr>
                        </thead>
                    </table>
                </div>
            </div>
        </div>
    </main>

    <!-- Footer -->
    <footer class="app-surface border-t app-border py-3 mt-auto">
        <div
            class="container text-center text-md-start d-flex flex-column flex-md-row justify-content-between align-items-center small app-text-muted">
            <span>&copy; {{ date('Y') }} InventorySys. All rights reserved.</span>
            <span>User Management Module</span>
        </div>
    </footer>

    <!-- ================= MODAL CREATE ================= -->
    <div class="modal fade" id="createUserModal" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content rounded-4 border app-border shadow-lg overflow-hidden app-surface">

                <div class="modal-header modal-header-custom px-4 py-3">
                    <h5 class="modal-title fw-semibold d-flex align-items-center gap-2 app-text-primary">
                        <i class="bi bi-person-plus text-primary"></i>
                        Tambah User
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>

                <form action="/users" method="POST" id="formCreate">
                    @csrf
                    <div class="modal-body p-4 app-surface">

                        <div class="mb-3">
                            <label class="form-label fw-semibold app-text-secondary small">Nama</label>
                            <input type="text" name="name" class="form-control rounded-3 app-input"
                                placeholder="Masukkan nama lengkap" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold app-text-secondary small">Email</label>
                            <input type="email" name="email" class="form-control rounded-3 app-input"
                                placeholder="nama@perusahaan.com" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold app-text-secondary small">Password</label>
                            <div class="input-group">
                                <input type="password" name="password" id="createPassword"
                                    class="form-control app-input" placeholder="Masukkan password" required>
                                <button type="button" class="btn btn-outline-secondary app-border toggle-password"
                                    data-target="createPassword">
                                    <i class="bi bi-eye"></i>
                                </button>
                            </div>
                        </div>

                        <div class="mb-2">
                            <label class="form-label fw-semibold app-text-secondary small">Konfirmasi Password</label>
                            <div class="input-group">
                                <input type="password" name="password_confirmation" id="createPasswordConfirm"
                                    class="form-control app-input" placeholder="Ulangi password" required>
                                <button type="button" class="btn btn-outline-secondary app-border toggle-password"
                                    data-target="createPasswordConfirm">
                                    <i class="bi bi-eye"></i>
                                </button>
                                <span class="input-group-text app-surface-subtle border app-border">
                                    <i id="createPasswordIcon" class="bi validation-icon"></i>
                                </span>
                            </div>
                            <small id="createPasswordText" class="d-block mt-1"></small>
                        </div>

                    </div>

                    <div class="modal-footer app-surface-subtle border-t app-border px-4 py-3">
                        <button type="button" class="btn btn-cancel-custom px-4 rounded-3 fw-medium"
                            data-bs-dismiss="modal">Batal</button>
                        <button type="submit"
                            class="btn btn-primary-custom btn-submit-create px-4 d-inline-flex align-items-center gap-2">
                            <span class="text">Simpan</span>
                            <span class="spinner-border spinner-border-sm d-none loading"></span>
                        </button>
                    </div>
                </form>

            </div>
        </div>
    </div>

    <!-- ================= MODAL EDIT ================= -->
    <div class="modal fade" id="editUserModal" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content rounded-4 border app-border shadow-lg overflow-hidden app-surface">

                <div class="modal-header modal-header-custom px-4 py-3">
                    <h5 class="modal-title fw-semibold d-flex align-items-center gap-2 app-text-primary">
                        <i class="bi bi-pencil-square text-primary"></i>
                        Edit User
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>

                <form id="editUserForm" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="modal-body p-4 app-surface">

                        <div class="mb-3">
                            <label class="form-label fw-semibold app-text-secondary small">Nama</label>
                            <input type="text" name="name" id="editName"
                                class="form-control rounded-3 app-input" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold app-text-secondary small">Email</label>
                            <input type="email" name="email" id="editEmail"
                                class="form-control rounded-3 app-input" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold app-text-secondary small">Password (opsional)</label>
                            <div class="input-group">
                                <input type="password" name="password" id="editPassword"
                                    class="form-control app-input" placeholder="Kosongkan jika tidak diganti">
                                <button type="button" class="btn btn-outline-secondary app-border toggle-password"
                                    data-target="editPassword">
                                    <i class="bi bi-eye"></i>
                                </button>
                            </div>
                        </div>

                        <div class="mb-2">
                            <label class="form-label fw-semibold app-text-secondary small">Konfirmasi Password</label>
                            <div class="input-group">
                                <input type="password" name="password_confirmation" id="editPasswordConfirm"
                                    class="form-control app-input" placeholder="Ulangi password baru">
                                <button type="button" class="btn btn-outline-secondary app-border toggle-password"
                                    data-target="editPasswordConfirm">
                                    <i class="bi bi-eye"></i>
                                </button>
                                <span class="input-group-text app-surface-subtle border app-border">
                                    <i id="editPasswordIcon" class="bi validation-icon"></i>
                                </span>
                            </div>
                            <small id="editPasswordText" class="d-block mt-1"></small>
                        </div>

                    </div>

                    <div class="modal-footer app-surface-subtle border-t app-border px-4 py-3">
                        <button type="button" class="btn btn-cancel-custom px-4 rounded-3 fw-medium"
                            data-bs-dismiss="modal">Batal</button>
                        <button type="submit"
                            class="btn btn-primary-custom btn-submit-edit px-4 d-inline-flex align-items-center gap-2">
                            <span class="text">Update</span>
                            <span class="spinner-border spinner-border-sm d-none loading"></span>
                        </button>
                    </div>
                </form>

            </div>
        </div>
    </div>

    <!-- ================= SCRIPTS ================= -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.8/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.8/js/dataTables.bootstrap5.min.js"></script>
    <script src="https://cdn.datatables.net/responsive/2.5.0/js/dataTables.responsive.min.js"></script>
    <script src="https://cdn.datatables.net/responsive/2.5.0/js/responsive.bootstrap5.min.js"></script>

    <script>
        /* ================= THEME MANAGER (LIGHT / DARK / SYSTEM) ================= */
        const getStoredTheme = () => localStorage.getItem('theme') || 'auto';
        const setStoredTheme = (theme) => localStorage.setItem('theme', theme);

        const applyTheme = (theme) => {
            const resolvedTheme = theme === 'auto' ?
                (window.matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'light') :
                theme;

            document.documentElement.setAttribute('data-bs-theme', resolvedTheme);
            if (resolvedTheme === 'dark') {
                document.documentElement.classList.add('dark');
            } else {
                document.documentElement.classList.remove('dark');
            }

            const iconMap = {
                light: 'bi-sun-fill text-warning',
                dark: 'bi-moon-stars-fill text-primary',
                auto: 'bi-circle-half'
            };
            const labelMap = {
                light: 'Terang',
                dark: 'Gelap',
                auto: 'Sistem'
            };

            const activeIcon = document.getElementById('themeIconActive');
            const activeLabel = document.getElementById('themeLabelActive');
            if (activeIcon) activeIcon.className = 'bi ' + (iconMap[theme] || iconMap.auto);
            if (activeLabel) activeLabel.textContent = labelMap[theme] || labelMap.auto;

            document.querySelectorAll('[data-bs-theme-value]').forEach(btn => {
                const isSelected = btn.getAttribute('data-bs-theme-value') === theme;
                btn.classList.toggle('active', isSelected);
                const check = btn.querySelector('.theme-check');
                if (check) check.classList.toggle('d-none', !isSelected);
            });
        };

        applyTheme(getStoredTheme());

        document.querySelectorAll('[data-bs-theme-value]').forEach(toggle => {
            toggle.addEventListener('click', () => {
                const theme = toggle.getAttribute('data-bs-theme-value');
                setStoredTheme(theme);
                applyTheme(theme);
            });
        });

        window.matchMedia('(prefers-color-scheme: dark)').addEventListener('change', () => {
            if (getStoredTheme() === 'auto') {
                applyTheme('auto');
            }
        });

        /* ================= DATATABLE ================= */
        let table;

        $(document).ready(function() {
            table = $('#users-table').DataTable({
                processing: true,
                serverSide: true,
                responsive: true,
                ajax: "/users/datatable",
                language: {
                    lengthMenu: "Tampilkan _MENU_ data",
                    search: "Cari:",
                    zeroRecords: "Data tidak ditemukan",
                    info: "Menampilkan _START_ - _END_ dari _TOTAL_ data",
                    infoEmpty: "Tidak ada data tersedia",
                    infoFiltered: "(disaring dari _MAX_ total data)",
                    paginate: {
                        first: "Awal",
                        last: "Akhir",
                        next: "Lanjut",
                        previous: "Kembali"
                    }
                },
                columns: [{
                        data: 'avatar',
                        orderable: false,
                        searchable: false,
                        responsivePriority: 1
                    },
                    {
                        data: 'name',
                        responsivePriority: 2
                    },
                    {
                        data: 'email',
                        responsivePriority: 4
                    },
                    {
                        data: 'actions',
                        orderable: false,
                        searchable: false,
                        responsivePriority: 3
                    }
                ],
                drawCallback: function() {
                    // Tambah icon Edit jika belum ada
                    $('#users-table .btn-edit').each(function() {
                        if ($(this).find('i').length === 0) {
                            $(this).prepend('<i class="bi bi-pencil-square"></i> ');
                        }
                    });

                    // Tambah icon Hapus jika belum ada
                    $('#users-table .btn-delete, #users-table td:last-child form button:not(.btn-edit)')
                        .each(function() {
                            if ($(this).find('i').length === 0) {
                                $(this).prepend('<i class="bi bi-trash"></i> ');
                            }
                        });
                }
            });
        });

        /* ================= EDIT USER ================= */
        $(document).on('click', '.btn-edit', function() {
            let id = $(this).data('id');

            $('#editUserForm').attr('action', '/users/' + id);
            $('#editName').val($(this).data('name'));
            $('#editEmail').val($(this).data('email'));

            new bootstrap.Modal(document.getElementById('editUserModal')).show();
        });

        /* ================= SHOW PASSWORD ================= */
        $(document).on('click', '.toggle-password', function() {
            let inputId = $(this).data('target');
            let input = $('#' + inputId);
            let icon = $(this).find('i');

            if (input.attr('type') === 'password') {
                input.attr('type', 'text');
                icon.removeClass('bi-eye').addClass('bi-eye-slash');
            } else {
                input.attr('type', 'password');
                icon.removeClass('bi-eye-slash').addClass('bi-eye');
            }
        });

        /* ================= VALIDASI PASSWORD ================= */
        function validatePassword(pass, confirm, icon, text, button) {
            let p = $(pass).val();
            let c = $(confirm).val();
            let i = $(icon);
            let t = $(text);
            let b = $(button);

            if (c.length === 0) {
                i.removeClass().addClass('bi validation-icon');
                t.text('');
                b.prop('disabled', false);
                return;
            }

            if (p === c) {
                i.removeClass().addClass('bi bi-check-circle text-success validation-icon');
                t.text('Password cocok').removeClass('text-danger').addClass('text-success');
                b.prop('disabled', false);
            } else {
                i.removeClass().addClass('bi bi-x-circle text-danger validation-icon');
                t.text('Password tidak cocok').removeClass('text-success').addClass('text-danger');
                b.prop('disabled', true);
            }
        }

        $('#createPassword,#createPasswordConfirm').on('keyup', function() {
            validatePassword(
                '#createPassword',
                '#createPasswordConfirm',
                '#createPasswordIcon',
                '#createPasswordText',
                '.btn-submit-create'
            );
        });

        $('#editPassword,#editPasswordConfirm').on('keyup', function() {
            validatePassword(
                '#editPassword',
                '#editPasswordConfirm',
                '#editPasswordIcon',
                '#editPasswordText',
                '.btn-submit-edit'
            );
        });

        /* ================= LOADING SUBMIT CREATE ================= */
        $('#formCreate').on('submit', function() {
            let btn = $('.btn-submit-create');

            btn.prop('disabled', true);
            btn.find('.text').text('Menyimpan...');
            btn.find('.loading').removeClass('d-none');
        });

        /* ================= LOADING SUBMIT EDIT ================= */
        $('#editUserForm').on('submit', function() {
            let btn = $('.btn-submit-edit');

            btn.prop('disabled', true);
            btn.find('.text').text('Mengupdate...');
            btn.find('.loading').removeClass('d-none');
        });

        /* ================= DELETE USER ================= */
        $(document).on('click', '.btn-delete', function() {
            let id = $(this).data('id');
            let name = $(this).data('name');

            Swal.fire({
                title: 'Hapus User?',
                text: "User " + name + " akan dihapus!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#6c757d',
                confirmButtonText: 'Ya, hapus!',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) {
                    $.ajax({
                        url: '/users/' + id,
                        type: 'DELETE',
                        data: {
                            _token: '{{ csrf_token() }}'
                        },
                        beforeSend: function() {
                            Swal.fire({
                                title: 'Menghapus...',
                                text: 'Harap tunggu',
                                allowOutsideClick: false,
                                didOpen: () => {
                                    Swal.showLoading();
                                }
                            });
                        },
                        success: function(res) {
                            Swal.close();

                            if (res.status == 'success') {
                                Swal.fire({
                                    icon: 'success',
                                    title: 'Berhasil',
                                    text: res.message,
                                    timer: 1500,
                                    showConfirmButton: false
                                });

                                table.ajax.reload(null, false);
                            } else {
                                Swal.fire({
                                    icon: 'error',
                                    title: 'Gagal',
                                    text: res.message
                                });
                            }
                        },
                        error: function() {
                            Swal.fire({
                                icon: 'error',
                                title: 'Error',
                                text: 'Terjadi kesalahan server'
                            });
                        }
                    });
                }
            });
        });

        /* ================= LOGOUT CONFIRM ================= */
        function confirmLogout(button) {
            Swal.fire({
                title: 'Yakin ingin logout?',
                text: 'Sesi Anda akan berakhir dan Anda perlu login kembali.',
                icon: 'question',
                showCancelButton: true,
                confirmButtonColor: '#dc2626',
                cancelButtonColor: '#6c757d',
                confirmButtonText: 'Ya, logout',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) {
                    Swal.fire({
                        title: 'Logging out...',
                        text: 'Mohon tunggu',
                        allowOutsideClick: false,
                        didOpen: () => {
                            Swal.showLoading();
                        }
                    });

                    button.closest('form').submit();
                }
            });
        }

        /* ================= SWEETALERT SESSION ================= */
        @if (session('success'))
            document.addEventListener("DOMContentLoaded", function() {
                Swal.fire({
                    icon: 'success',
                    title: 'Berhasil',
                    text: '{{ session('success') }}',
                    timer: 2000,
                    showConfirmButton: false
                });
            });
        @endif

        @if (session('error'))
            document.addEventListener("DOMContentLoaded", function() {
                Swal.fire({
                    icon: 'error',
                    title: 'Gagal',
                    text: '{{ session('error') }}'
                });
            });
        @endif
    </script>

</body>

</html>
