<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk - Sistem Informasi Kinerja PLN</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <script src="https://unpkg.com/lucide@latest"></script>
</head>
<body style="display: flex; align-items: center; justify-content: center; min-height: 100vh; background-color: var(--bg-primary);">

    <div class="login-card">
        <div class="login-logo">PLN</div>
        <div class="login-title">
            <h2>Sistem Informasi Kinerja</h2>
            <p>Silakan masuk untuk mengakses dasbor kinerja PLN</p>
        </div>

        <form action="{{ route('login') }}" method="POST" class="login-role-choice" id="loginForm">
            @csrf
            <input type="hidden" name="role" id="selectedRole" value="">
            
            <button type="button" class="login-role-btn admin-btn" onclick="submitLogin('admin')">
                <div class="login-role-btn-desc">
                    <span class="login-role-btn-title">Masuk Sebagai Admin</span>
                    <span class="login-role-btn-subtitle">Bisa menginput, memperbarui & melihat data</span>
                </div>
                <i data-lucide="unlock" style="color: var(--pln-yellow); width: 18px; height: 18px;"></i>
            </button>

            <button type="button" class="login-role-btn public-btn" onclick="submitLogin('masyarakat')">
                <div class="login-role-btn-desc">
                    <span class="login-role-btn-title">Masuk Sebagai Masyarakat</span>
                    <span class="login-role-btn-subtitle">Hanya dapat melihat data kinerja publik</span>
                </div>
                <i data-lucide="lock" style="color: var(--pln-blue); width: 18px; height: 18px;"></i>
            </button>
        </form>
    </div>

    <script>
        lucide.createIcons();
        function submitLogin(role) {
            document.getElementById('selectedRole').value = role;
            document.getElementById('loginForm').submit();
        }
    </script>
</body>
</html>
