<?php
session_start();
require_once 'config.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: index.php');
    exit();
}

require_once 'db.php';

$stmt = $pdo->prepare("SELECT name, email FROM users WHERE id = ?");
$stmt->execute([$_SESSION['user_id']]);
$user = $stmt->fetch();

$displayName = $user ? ($user['name'] ?: $user['email']) : 'Игрок';
$displayEmail = $user ? $user['email'] : 'N/A';

?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Личный кабинет</title>
    <link rel="stylesheet" href="style.css">
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;700&display=swap" rel="stylesheet">
</head>
<body style="background-image: url('<?php echo htmlspecialchars($bg_image_url); ?>');">

    <div class="cabinet-container">
        <div class="profile-sidebar">
            <img src="<?php echo htmlspecialchars($default_avatar); ?>" alt="Аватар" class="profile-avatar">
            <h2 class="profile-name"><?php echo htmlspecialchars($displayName); ?></h2>
            <p class="profile-email"><?php echo htmlspecialchars($displayEmail); ?></p>
        </div>

        <div class="profile-main">
            <h1>Профиль игрока</h1>
            
            <div class="stats-grid">
                <div class="stat-card">
                    <div class="stat-value">15</div>
                    <div class="stat-label">Уровень</div>
                </div>
                <div class="stat-card">
                    <div class="stat-value">2,540</div>
                    <div class="stat-label">Очки опыта</div>
                </div>
                <div class="stat-card">
                    <div class="stat-value">128</div>
                    <div class="stat-label">Побед</div>
                </div>
            </div>

            <a href="logout.php" class="btn btn-logout">Выйти из аккаунта</a>
        </div>
    </div>

</body>
</html>
