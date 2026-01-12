<?php
require_once 'config.php';
session_start();
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Вход в систему</title>
    <link rel="stylesheet" href="style.css">
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;700&display=swap" rel="stylesheet">
</head>
<body style="background-image: url('<?php echo htmlspecialchars($bg_image_url); ?>');">

    <?php if (isset($_SESSION['user_id'])): ?>

        <div class="welcome-back">
            <h1>Вы уже вошли в систему</h1>
            <a href="cabinet.php" class="btn">Перейти в личный кабинет</a>
        </div>

    <?php else: ?>

        <div class="auth-container">
            <img src="<?php echo htmlspecialchars($logo_url); ?>" alt="Логотип" class="logo">
            
            <div class="tabs">
                <button class="tab-link active" onclick="openTab(event, 'login-tab')">Вход</button>
                <button class="tab-link" onclick="openTab(event, 'register-tab')">Регистрация</button>
            </div>

            <!-- ВКЛАДКА ВХОДА -->
            <div id="login-tab" class="tab-content active">
                <div class="form-group">
                    <input type="email" id="login-email" class="form-input" placeholder="Email" required>
                </div>
                <div class="form-group">
                    <input type="password" id="login-password" class="form-input" placeholder="Пароль" required>
                </div>
                <button id="login-btn" class="btn">Войти</button>
                
                <div class="or-divider">или</div>

                <button id="login-google" class="btn btn-google">
                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 48 48"><path fill="#EA4335" d="M24 9.5c3.54 0 6.71 1.22 9.21 3.6l6.85-6.85C35.9 2.38 30.47 0 24 0 14.62 0 6.51 5.38 2.56 13.22l7.98 6.19C12.43 13.72 17.74 9.5 24 9.5z"/><path fill="#4285F4" d="M46.98 24.55c0-1.57-.15-3.09-.38-4.55H24v9.02h12.94c-.58 2.96-2.26 5.48-4.78 7.18l7.73 6c4.51-4.18 7.09-10.36 7.09-17.65z"/><path fill="#FBBC05" d="M10.53 28.59c-.48-1.45-.76-2.99-.76-4.59s.27-3.14.76-4.59l-7.98-6.19C.92 16.46 0 20.12 0 24c0 3.88.92 7.54 2.56 10.78l7.97-6.19z"/><path fill="#34A853" d="M24 48c6.48 0 11.93-2.13 15.89-5.81l-7.73-6c-2.15 1.45-4.92 2.3-8.16 2.3-6.26 0-11.57-4.22-13.47-9.91l-7.98 6.19C6.51 42.62 14.62 48 24 48z"/><path fill="none" d="M0 0h48v48H0z"/></svg>
                    Войти с помощью Google
                </button>
            </div>

            <!-- ВКЛАДКА РЕГИСТРАЦИИ -->
            <div id="register-tab" class="tab-content">
                <div class="form-group">
                    <input type="email" id="register-email" class="form-input" placeholder="Email" required>
                </div>
                <div class="form-group">
                    <input type="password" id="register-password" class="form-input" placeholder="Пароль (минимум 6 символов)" required>
                </div>
                <button id="register-btn" class="btn">Создать аккаунт</button>
            </div>
        </div>

    <?php endif; ?>

    <script>
        function openTab(evt, tabName) {
            var i, tabcontent, tablinks;
            tabcontent = document.getElementsByClassName("tab-content");
            for (i = 0; i < tabcontent.length; i++) {
                tabcontent[i].classList.remove("active");
            }
            tablinks = document.getElementsByClassName("tab-link");
            for (i = 0; i < tablinks.length; i++) {
                tablinks[i].classList.remove("active");
            }
            document.getElementById(tabName).classList.add("active");
            evt.currentTarget.classList.add("active");
        }
    </script>

    <script type="module">
        // --- Конфигурация Firebase ---
        // Вставьте сюда настройки вашего веб-приложения из консоли Firebase
        // Project Settings > General > Your apps > Web app > SDK setup and configuration
        const firebaseConfig = {
            apiKey: "YOUR_API_KEY",
            authDomain: "YOUR_PROJECT_ID.firebaseapp.com",
            projectId: "YOUR_PROJECT_ID",
            storageBucket: "YOUR_PROJECT_ID.appspot.com",
            messagingSenderId: "YOUR_SENDER_ID",
            appId: "YOUR_APP_ID"
        };

        import { initializeApp } from 'https://www.gstatic.com/firebasejs/9.6.10/firebase-app.js';
        import { getAuth, signInWithPopup, GoogleAuthProvider, createUserWithEmailAndPassword, signInWithEmailAndPassword } from 'https://www.gstatic.com/firebasejs/9.6.10/firebase-auth.js';

        const app = initializeApp(firebaseConfig);
        const auth = getAuth(app);
        const googleProvider = new GoogleAuthProvider();

        document.getElementById('login-google').addEventListener('click', () => {
            signInWithPopup(auth, googleProvider).then(result => sendTokenToServer(result.user));
        });

        document.getElementById('login-btn').addEventListener('click', () => {
            const email = document.getElementById('login-email').value;
            const password = document.getElementById('login-password').value;
            signInWithEmailAndPassword(auth, email, password).then(cred => sendTokenToServer(cred.user));
        });

        document.getElementById('register-btn').addEventListener('click', () => {
            const email = document.getElementById('register-email').value;
            const password = document.getElementById('register-password').value;
            createUserWithEmailAndPassword(auth, email, password).then(cred => sendTokenToServer(cred.user));
        });

        async function sendTokenToServer(user) {
            const idToken = await user.getIdToken();
            fetch('auth.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ idToken })
            })
            .then(res => res.json())
            .then(data => {
                if (data.success) {
                    window.location.href = 'cabinet.php';
                }
            });
        }
    </script>
</body>
</html>
