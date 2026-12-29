<!DOCTYPE html>
<html lang="id" data-bs-theme="light">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#2563eb">
    <title>Register - InventorySys</title>

    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <!-- Google Font: Inter -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">

    <!-- Anti-Flicker Theme Script -->
    <script>
        (function() {
            const savedTheme = localStorage.getItem('theme') || 'auto';
            const systemDark = window.matchMedia('(prefers-color-scheme: dark)').matches;
            const resolvedTheme = savedTheme === 'auto' ? (systemDark ? 'dark' : 'light') : savedTheme;
            document.documentElement.setAttribute('data-bs-theme', resolvedTheme);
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
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            transition: background-color 0.2s ease, color 0.2s ease;
        }

        .app-surface {
            background-color: var(--surface-bg) !important;
            border: 1px solid var(--surface-border) !important;
            color: var(--text-primary) !important;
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

        .app-input {
            background-color: var(--input-bg) !important;
            border-color: var(--input-border) !important;
            color: var(--text-primary) !important;
            border-radius: 8px;
            padding: 0.6rem 0.9rem;
        }

        .app-input::placeholder {
            color: var(--text-muted) !important;
            opacity: 0.8;
        }

        .app-input:focus {
            border-color: #3b82f6 !important;
            box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.2) !important;
        }

        .form-control.is-valid,
        .form-control.is-invalid {
            background-image: none !important;
        }

        .btn-primary-custom {
            background-color: #2563eb;
            border: none;
            color: #fff;
            font-weight: 500;
            padding: 0.65rem 1.25rem;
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

        .btn-primary-custom:disabled {
            background-color: #2563eb;
            opacity: 0.6;
            cursor: not-allowed;
        }

        /* Theme dropdown dark mode */
        html[data-bs-theme="dark"] .btn-outline-secondary {
            color: #e2e8f0;
            border-color: #334155;
        }

        html[data-bs-theme="dark"] .btn-outline-secondary:hover {
            background-color: #1e293b;
            border-color: #475569;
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

        /* Input dengan 2 icon */
        .confirm-input {
            padding-right: 85px;
        }

        .password-toggle,
        .validation-icon {
            position: absolute;
            top: 0;
            height: 100%;
            width: 42px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .password-toggle {
            right: 0;
            cursor: pointer;
            color: var(--text-muted);
        }

        .password-toggle i {
            transition: 0.2s ease;
        }

        .password-toggle:hover i {
            color: #2563eb;
        }

        .validation-icon {
            right: 42px;
            transition: 0.2s ease;
        }
    </style>
</head>

<body>
    <!-- Top Theme Switcher -->
    <div class="container py-3 d-flex justify-content-end">
        <div class="dropdown">
            <button
                class="btn btn-outline-secondary btn-sm dropdown-toggle d-flex align-items-center gap-2 px-3 py-2 rounded-3"
                type="button" id="themeDropdown" data-bs-toggle="dropdown" aria-expanded="false" title="Ubah Tema">
                <i class="bi bi-circle-half" id="themeIconActive"></i>
                <span class="d-none d-sm-inline" id="themeLabelActive">Sistem</span>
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
    </div>

    <!-- Main Card -->
    <main class="container d-flex justify-content-center align-items-center flex-grow-1 pb-5">
        <div class="col-12 col-sm-10 col-md-8 col-lg-5">
            <div class="card app-surface shadow-sm rounded-4">
                <div class="card-body p-4 p-sm-5">

                    <!-- Brand Header -->
                    <div class="text-center mb-4">
                        <span
                            class="d-inline-flex align-items-center justify-content-center bg-primary text-white rounded-3 shadow-sm mb-3"
                            style="width: 48px; height: 48px;">
                            <i class="bi bi-boxes fs-4"></i>
                        </span>
                        <h4 class="fw-bold app-text-primary mb-1">Buat Akun Baru</h4>
                        <p class="app-text-muted small mb-0">Daftar untuk mengakses InventorySys Panel</p>
                    </div>

                    <form id="registerForm" action="{{ url('/register') }}" method="POST">
                        @csrf

                        <div class="mb-3">
                            <label class="form-label fw-semibold app-text-secondary small">Nama</label>
                            <input type="text" name="name" class="form-control app-input"
                                placeholder="Masukkan nama lengkap" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold app-text-secondary small">Email</label>
                            <input type="email" name="email" class="form-control app-input"
                                placeholder="nama@perusahaan.com" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold app-text-secondary small">Password</label>
                            <div class="position-relative">
                                <input type="password" id="password" name="password"
                                    class="form-control app-input pe-5" placeholder="Buat password" required>

                                <span class="password-toggle" data-target="password">
                                    <i class="bi bi-eye"></i>
                                </span>
                            </div>
                        </div>

                        <div class="mb-4">
                            <label class="form-label fw-semibold app-text-secondary small">Konfirmasi Password</label>
                            <div class="position-relative">
                                <input type="password" id="password_confirmation" name="password_confirmation"
                                    class="form-control app-input confirm-input" placeholder="Ulangi password" required>

                                <!-- Icon Validasi -->
                                <span id="validationIcon" class="validation-icon">
                                    <i class="bi"></i>
                                </span>

                                <!-- Icon Show Password -->
                                <span class="password-toggle" data-target="password_confirmation">
                                    <i class="bi bi-eye"></i>
                                </span>
                            </div>
                        </div>

                        <button type="submit" id="submitBtn" class="btn btn-primary-custom w-100 shadow-sm">
                            Register
                        </button>
                    </form>

                    <p class="text-center mt-4 mb-0 small app-text-muted">
                        Sudah punya akun?
                        <a href="{{ route('login') }}" class="text-primary fw-semibold text-decoration-none">Login</a>
                    </p>

                </div>
            </div>

            <p class="text-center mt-3 small app-text-muted mb-0">
                &copy; {{ date('Y') }} InventorySys. All rights reserved.
            </p>
        </div>
    </main>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        /* ================= THEME MANAGER ================= */
        const getStoredTheme = () => localStorage.getItem('theme') || 'auto';
        const setStoredTheme = (theme) => localStorage.setItem('theme', theme);

        const applyTheme = (theme) => {
            const resolvedTheme = theme === 'auto' ?
                (window.matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'light') :
                theme;

            document.documentElement.setAttribute('data-bs-theme', resolvedTheme);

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
            if (getStoredTheme() === 'auto') applyTheme('auto');
        });

        /* ================= FORM VALIDATION & TOGGLE ================= */
        document.addEventListener("DOMContentLoaded", function() {
            const form = document.getElementById("registerForm");
            const password = document.getElementById("password");
            const confirmPassword = document.getElementById("password_confirmation");
            const submitBtn = document.getElementById("submitBtn");
            const validationIcon = document.querySelector("#validationIcon i");

            submitBtn.disabled = true;

            function validatePassword() {
                if (!password.value || !confirmPassword.value) {
                    confirmPassword.classList.remove("is-invalid", "is-valid");
                    validationIcon.className = "bi";
                    submitBtn.disabled = true;
                    return false;
                }

                if (password.value !== confirmPassword.value) {
                    confirmPassword.classList.add("is-invalid");
                    confirmPassword.classList.remove("is-valid");

                    validationIcon.className = "bi bi-x-lg text-danger";
                    submitBtn.disabled = true;
                    return false;
                }

                confirmPassword.classList.remove("is-invalid");
                confirmPassword.classList.add("is-valid");

                validationIcon.className = "bi bi-check-lg text-success";
                submitBtn.disabled = false;
                return true;
            }

            password.addEventListener("input", validatePassword);
            confirmPassword.addEventListener("input", validatePassword);

            form.addEventListener("submit", function(e) {
                if (!validatePassword()) {
                    e.preventDefault();
                }
            });

            document.querySelectorAll(".password-toggle").forEach(toggle => {
                toggle.addEventListener("click", function() {
                    const input = document.getElementById(this.dataset.target);
                    const icon = this.querySelector("i");

                    input.type = input.type === "password" ? "text" : "password";

                    icon.classList.toggle("bi-eye");
                    icon.classList.toggle("bi-eye-slash");
                });
            });
        });
    </script>
</body>

</html>
