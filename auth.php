<?php
// ВАЖНО: Вставьте сюда ваш Web API Key из настроек проекта Firebase
$firebase_api_key = "YOUR_WEB_API_KEY";

require_once 'db.php';

header('Content-Type: application/json');

/**
 * Проверяет Firebase ID токен с помощью Google Identity Toolkit API.
 *
 * @param string $idToken Firebase ID токен.
 * @param string $apiKey API ключ вашего Firebase проекта.
 * @return array|null Декодированный ответ от API или null в случае ошибки.
 */
function verifyFirebaseToken(string $idToken, string $apiKey): ?array
{
    $url = 'https://identitytoolkit.googleapis.com/v1/accounts:lookup?key=' . $apiKey;

    $data = ['idToken' => $idToken];

    $ch = curl_init($url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_HTTPHEADER, ['Content-Type: application/json']);
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
    
    $response = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);

    if ($httpCode !== 200) {
        $errorData = json_decode($response, true);
        error_log("Google API Error: " . ($errorData['error']['message'] ?? $response));
        return null;
    }

    return json_decode($response, true);
}

// --- Основной обработчик ---

$response = ['success' => false, 'error' => 'Неизвестная ошибка'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $input = json_decode(file_get_contents('php://input'), true);
    $idToken = $input['idToken'] ?? null;

    if (!$idToken) {
        $response['error'] = 'Токен не предоставлен';
    } else {
        $decodedToken = verifyFirebaseToken($idToken, $firebase_api_key); // Используем новую переменную

        if ($decodedToken && isset($decodedToken['users'][0])) {
            $firebaseUser = $decodedToken['users'][0];
            $firebase_uid = $firebaseUser['localId'];
            $email = $firebaseUser['email'] ?? 'N/A';
            $name = $firebaseUser['displayName'] ?? null;

            try {
                $stmt = $pdo->prepare("SELECT id FROM users WHERE firebase_uid = ?");
                $stmt->execute([$firebase_uid]);
                $user = $stmt->fetch();

                if ($user) {
                    $userId = $user['id'];
                } else {
                    $stmt = $pdo->prepare("INSERT INTO users (firebase_uid, email, name) VALUES (?, ?, ?)");
                    $stmt->execute([$firebase_uid, $email, $name]);
                    $userId = $pdo->lastInsertId();
                }

                session_start();
                $_SESSION['user_id'] = $userId;

                $response['success'] = true;
                unset($response['error']);

            } catch (PDOException $e) {
                $response['error'] = 'Ошибка базы данных: ' . $e->getMessage();
                error_log($response['error']);
            }
        } else {
            $response['error'] = 'Неверный или просроченный токен';
        }
    }
} else {
    $response['error'] = 'Неверный метод запроса';
}

echo json_encode($response);
?>
