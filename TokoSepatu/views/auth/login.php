<?php
//Dapat diakses oleh Publik / Tamu.
//Tampilan form login.
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login — Toko Sepatu Rehan</title>
    <meta name="description" content="Masuk ke sistem informasi penjualan harian Toko Sepatu Rehan.">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
        
        body {
            font-family: 'Inter', sans-serif;
            background-color: #f7f8fa;
            /* Repeating shoe watermark background pattern (highly-detailed woodcut sneaker line-art) */
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='140' height='90' viewBox='0 0 140 90'%3E%3Cg fill='none' stroke='rgba%280%2C0%2C0%2C0.045%29' stroke-width='1' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpath d='M 22 68 C 40 68%2C 80 55%2C 108 40 C 111 38%2C 108 35%2C 105 35 C 75 48%2C 40 61%2C 20 62 C 18 62%2C 18 66%2C 22 68 Z' stroke-width='1.5'/%3E%3Cpath d='M 23 65 C 40 65%2C 80 52%2C 106 38'/%3E%3Cpath d='M 25 62 C 40 62%2C 80 49%2C 103 36'/%3E%3Cpath d='M 28 59 C 45 59%2C 80 47%2C 98 35'/%3E%3Cpath d='M 20 62 C 26 50%2C 42 42%2C 54 36 L 68 22 C 70 20%2C 72 20%2C 74 22 C 76 24%2C 80 25%2C 84 20 C 86 18%2C 88 18%2C 90 22 C 92 27%2C 98 34%2C 105 35' stroke-width='1.5'/%3E%3Cpath d='M 22 60 C 26 54%2C 34 50%2C 42 48'/%3E%3Cpath d='M 25 58 C 29 53%2C 36 49%2C 43 47'/%3E%3Cpath d='M 28 56 C 32 52%2C 38 48%2C 44 46'/%3E%3Cpath d='M 31 54 C 35 50%2C 40 47%2C 45 45'/%3E%3Cpath d='M 52 38 L 68 24 M 55 41 L 71 27 M 58 44 L 74 30' stroke-width='1.5'/%3E%3Cpath d='M 51 34 C 53 36%2C 56 36%2C 54 38 C 52 40%2C 55 42%2C 57 40'/%3E%3Cpath d='M 56 30 C 58 32%2C 61 32%2C 59 34 C 57 36%2C 60 38%2C 62 36'/%3E%3Cpath d='M 61 26 C 63 28%2C 66 28%2C 64 30 C 62 32%2C 65 34%2C 67 32'/%3E%3Cpath d='M 52 46 C 62 44%2C 75 36%2C 82 32' stroke-width='2'/%3E%3Cpath d='M 56 49 C 66 47%2C 78 39%2C 85 35' stroke-width='2'/%3E%3Cpath d='M 60 52 C 70 50%2C 81 42%2C 88 38' stroke-width='2'/%3E%3Cpath d='M 85 24 C 88 28%2C 93 33%2C 100 34'/%3E%3Cpath d='M 86 27 C 89 31%2C 94 35%2C 99 36'/%3E%3Cpath d='M 87 30 C 90 34%2C 95 37%2C 98 38'/%3E%3Cpath d='M 88 33 C 91 36%2C 95 39%2C 97 40'/%3E%3Cpath d='M 75 25 C 80 28%2C 85 28%2C 90 25'/%3E%3Cpath d='M 76 28 C 80 30%2C 84 30%2C 88 28'/%3E%3C/g%3E%3C/svg%3E");
            background-repeat: repeat;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            min-height: 100vh;
            padding: 24px;
        }

        /* ── Centered Login Card ── */
        .login-card {
            background: #ffffff;
            width: 100%;
            max-width: 440px;
            padding: 56px 48px 48px;
            border-radius: 4px;
            box-shadow: 0 4px 24px rgba(0, 0, 0, 0.015), 0 1px 2px rgba(0, 0, 0, 0.01);
            border: 1px solid #eaeaea;
        }

        /* ── Shopping Bag Icon Box ── */
        .icon-box {
            width: 48px;
            height: 48px;
            background: #000000;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 24px;
            border-radius: 2px;
        }
        .icon-box svg {
            width: 20px;
            height: 20px;
            color: #ffffff;
        }

        /* ── Header Titles ── */
        .title {
            font-size: 1.35rem;
            font-weight: 700;
            color: #000000;
            text-align: center;
            margin-bottom: 6px;
            letter-spacing: -0.5px;
        }
        .subtitle {
            font-size: 0.68rem;
            font-weight: 600;
            color: #9ca3af;
            text-align: center;
            margin-bottom: 44px;
            letter-spacing: 1.5px;
            text-transform: uppercase;
        }

        /* ── Error Alert ── */
        .alert {
            background: #fef2f2;
            color: #dc2626;
            border: 1px solid rgba(220,38,38,0.2);
            border-radius: 4px;
            padding: 12px 14px;
            font-size: 0.82rem;
            margin-bottom: 24px;
            font-weight: 500;
            text-align: center;
        }

        /* ── Form Inputs ── */
        .form-group {
            margin-bottom: 28px;
            position: relative;
        }
        .form-label-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 12px;
        }
        .form-label {
            font-size: 0.72rem;
            font-weight: 700;
            color: #000000;
            letter-spacing: 1px;
            text-transform: uppercase;
        }
        .form-link {
            font-size: 0.72rem;
            font-weight: 700;
            color: #9ca3af;
            text-decoration: none;
            letter-spacing: 0.5px;
            text-transform: uppercase;
            transition: color 0.2s;
        }
        .form-link:hover {
            color: #000000;
        }

        .input-wrapper {
            position: relative;
            display: flex;
            align-items: center;
        }
        .input-icon {
            position: absolute;
            left: 0;
            color: #000000;
            display: flex;
            align-items: center;
            justify-content: center;
            pointer-events: none;
        }
        .input-icon svg {
            width: 16px;
            height: 16px;
        }
        .form-input {
            width: 100%;
            border: none;
            border-bottom: 1.5px solid #e5e7eb;
            padding: 8px 24px 8px 28px;
            font-size: 0.88rem;
            font-family: inherit;
            color: #000000;
            outline: none;
            background: transparent;
            transition: border-color 0.2s;
        }
        .form-input:focus {
            border-color: #000000;
        }
        .form-input::placeholder {
            color: #d1d5db;
        }

        .toggle-password {
            position: absolute;
            right: 0;
            cursor: pointer;
            color: #9ca3af;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 4px;
            transition: color 0.2s;
        }
        .toggle-password:hover {
            color: #000000;
        }
        .toggle-password svg {
            width: 16px;
            height: 16px;
        }

        /* ── Action Button ── */
        .btn-submit {
            width: 100%;
            padding: 16px;
            background: #000000;
            color: #ffffff;
            font-family: inherit;
            font-size: 0.85rem;
            font-weight: 700;
            letter-spacing: 1.5px;
            text-transform: uppercase;
            border: none;
            border-radius: 2px;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            margin-top: 36px;
            transition: background 0.2s, transform 0.1s;
        }
        .btn-submit:hover {
            background: #1f1f1f;
        }
        .btn-submit:active {
            transform: scale(0.995);
        }
        .btn-submit svg {
            width: 14px;
            height: 14px;
            transition: transform 0.2s;
        }
        .btn-submit:hover svg {
            transform: translateX(3px);
        }

        /* ── Divider & Footer ── */
        .divider {
            border: none;
            border-top: 1px solid #f3f4f6;
            margin: 32px 0 24px;
        }
        .footer-text {
            font-size: 0.65rem;
            color: #9ca3af;
            text-align: center;
            line-height: 1.6;
            letter-spacing: 0.8px;
            font-weight: 500;
        }

        /* ── Outside Status Bar ── */
        .status-bar {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
            font-size: 0.68rem;
            color: #9ca3af;
            font-weight: 600;
            letter-spacing: 1px;
            margin-top: 28px;
            text-transform: uppercase;
        }
        .status-dot {
            width: 6px;
            height: 6px;
            background-color: #d1d5db;
            border-radius: 50%;
        }

        /* Responsive adjustments */
        @media (max-width: 480px) {
            .login-card {
                padding: 40px 24px 32px;
            }
        }
    </style>
</head>
<body>

    <div class="login-card">
        <!-- Center Icon Box -->
        <div class="icon-box">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M6 2L3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4z"/>
                <line x1="3" y1="6" x2="21" y2="6"/>
                <path d="M16 10a4 4 0 0 1-8 0"/>
            </svg>
        </div>

        <h1 class="title">Toko Sepatu Rehan</h1>
        <p class="subtitle">Sistem Informasi Penjualan Harian</p>

        <?php if (!empty($errorMessage)): ?>
            <div class="alert">
                <?= htmlspecialchars($errorMessage) ?>
            </div>
        <?php endif; ?>

        <form method="POST" action="index.php?page=login" id="form-login">
            <!-- Username field -->
            <div class="form-group">
                <div class="form-label-row">
                    <label class="form-label" for="username">Username</label>
                </div>
                <div class="input-wrapper">
                    <span class="input-icon">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/>
                            <circle cx="12" cy="7" r="4"/>
                        </svg>
                    </span>
                    <input
                        type="text"
                        id="username"
                        name="username"
                        class="form-input"
                        placeholder="Masukkan username"
                        value="<?= htmlspecialchars($_POST['username'] ?? '') ?>"
                        required
                        autofocus
                    >
                </div>
            </div>

            <!-- Password field -->
            <div class="form-group">
                <div class="form-label-row">
                    <label class="form-label" for="password">Password</label>
                    <a href="#" class="form-link" onclick="alert('Hubungi Owner/Admin untuk mereset password Anda.'); return false;">Lupa Password?</a>
                </div>
                <div class="input-wrapper">
                    <span class="input-icon">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <rect x="3" y="11" width="18" height="11" rx="2" ry="2"/>
                            <path d="M7 11V7a5 5 0 0 1 10 0v4"/>
                        </svg>
                    </span>
                    <input
                        type="password"
                        id="password"
                        name="password"
                        class="form-input"
                        placeholder="••••••••"
                        required
                    >
                    <span class="toggle-password" id="toggle-password-btn">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/>
                            <circle cx="12" cy="12" r="3"/>
                        </svg>
                    </span>
                </div>
            </div>

            <button type="submit" class="btn-submit" id="btn-login">
                Masuk ke Sistem
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                    <line x1="5" y1="12" x2="19" y2="12"/>
                    <polyline points="12 5 19 12 12 19"/>
                </svg>
            </button>
        </form>

        <hr class="divider">

        <p class="footer-text">
            TOKO SEPATU REHAN
        </p>
    </div>

    <script>
        // Password toggle visibility script
        const passwordInput = document.getElementById('password');
        const toggleBtn = document.getElementById('toggle-password-btn');

        toggleBtn.addEventListener('click', () => {
            const isPassword = passwordInput.getAttribute('type') === 'password';
            passwordInput.setAttribute('type', isPassword ? 'text' : 'password');
            
            // Toggle icon visual opacity / look
            toggleBtn.style.color = isPassword ? '#000000' : '#9ca3af';
        });
    </script>
</body>
</html>