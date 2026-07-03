<?php
header('Content-Type: application/json; charset=utf-8');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type, Authorization');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit();
}

require_once 'db.php';

$request = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$request = str_replace('/api/', '', $request);
$parts = explode('/', trim($request, '/'));
actual
$method = $_SERVER['REQUEST_METHOD'];

// Helper: Get Authorization Token
function getAuthToken() {
    $headers = getallheaders();
    if (isset($headers['Authorization'])) {
        $parts = explode(' ', $headers['Authorization']);
        return $parts[1] ?? null;
    }
    return null;
}

// Helper: Verify Admin Token
function verifyAdmin() {
    global $conn;
    $token = getAuthToken();
    if (!$token || $token !== 'admin_token_afilms_2024') {
        http_response_code(401);
        die(json_encode(['error' => 'Unauthorized']));
    }
}

// Helper: Get JSON body
function getJsonBody() {
    return json_decode(file_get_contents('php://input'), true);
}

// ROUTES

// Login
if ($parts[0] === 'login' && $method === 'POST') {
    $data = getJsonBody();
    $username = $data['username'] ?? '';
    $password = $data['password'] ?? '';
    
    if ($username === 'admin' && $password === 'admin123') {
        echo json_encode(['success' => true, 'token' => 'admin_token_afilms_2024']);
    } else {
        http_response_code(401);
        echo json_encode(['success' => false, 'error' => 'Invalid credentials']);
    }
    exit();
}

// Get all movies
if ($parts[0] === 'movies' && $method === 'GET' && !isset($parts[1])) {
    $result = $conn->query('SELECT * FROM films ORDER BY created_at DESC');
    $films = [];
    while ($row = $result->fetch_assoc()) {
        $episodes = $conn->query('SELECT * FROM episodes WHERE film_id = ' . $row['id'] . ' ORDER BY episode_num');
        $row['episodes'] = [];
        while ($ep = $episodes->fetch_assoc()) {
            $row['episodes'][] = $ep;
        }
        $films[] = $row;
    }
    echo json_encode($films);
    exit();
}

// Get single movie
if ($parts[0] === 'movies' && isset($parts[1]) && $method === 'GET') {
    $id = intval($parts[1]);
    $result = $conn->query('SELECT * FROM films WHERE id = ' . $id);
    $film = $result->fetch_assoc();
    if ($film) {
        $episodes = $conn->query('SELECT * FROM episodes WHERE film_id = ' . $id . ' ORDER BY episode_num');
        $film['episodes'] = [];
        while ($ep = $episodes->fetch_assoc()) {
            $film['episodes'][] = $ep;
        }
        echo json_encode($film);
    } else {
        http_response_code(404);
        echo json_encode(['error' => 'Film not found']);
    }
    exit();
}

// Add movie
if ($parts[0] === 'movies' && $method === 'POST') {
    verifyAdmin();
    $title = $_POST['title'] ?? '';
    $desc = $_POST['description'] ?? '';
    $genre = $_POST['genre'] ?? '';
    $year = $_POST['year'] ?? '';
    $quality = $_POST['quality'] ?? 'Full HD';
    $dood_url = $_POST['dood_url'] ?? '';
    $video_type = $_POST['video_type'] ?? 'mover';
    $poster_url = $_POST['poster_url'] ?? '';
    $poster = '';
    
    if (isset($_FILES['poster']) && $_FILES['poster']['error'] === UPLOAD_ERR_OK) {
        $poster = handleFileUpload($_FILES['poster']);
    } elseif (isset($_POST['existing_poster'])) {
        $poster = $_POST['existing_poster'];
    }
    
    $title_esc = $conn->real_escape_string($title);
    $desc_esc = $conn->real_escape_string($desc);
    $genre_esc = $conn->real_escape_string($genre);
    $dood_esc = $conn->real_escape_string($dood_url);
    $poster_esc = $conn->real_escape_string($poster);
    $poster_url_esc = $conn->real_escape_string($poster_url);
    
    $sql = "INSERT INTO films (title, description, genre, year, quality, dood_url, video_type, poster, poster_url) 
            VALUES ('$title_esc', '$desc_esc', '$genre_esc', $year, '$quality', '$dood_esc', '$video_type', '$poster_esc', '$poster_url_esc')";
    
    if ($conn->query($sql)) {
        echo json_encode(['success' => true, 'id' => $conn->insert_id]);
    } else {
        http_response_code(500);
        echo json_encode(['error' => $conn->error]);
    }
    exit();
}

// Edit movie
if ($parts[0] === 'movies' && isset($parts[1]) && $method === 'PUT') {
    verifyAdmin();
    $id = intval($parts[1]);
    $data = getJsonBody();
    $title = $data['title'] ?? '';
    $desc = $data['description'] ?? '';
    $genre = $data['genre'] ?? '';
    $year = $data['year'] ?? '';
    $quality = $data['quality'] ?? 'Full HD';
    $dood_url = $data['dood_url'] ?? '';
    $video_type = $data['video_type'] ?? 'mover';
    $poster_url = $data['poster_url'] ?? '';
    
    $title_esc = $conn->real_escape_string($title);
    $desc_esc = $conn->real_escape_string($desc);
    $genre_esc = $conn->real_escape_string($genre);
    $dood_esc = $conn->real_escape_string($dood_url);
    $poster_url_esc = $conn->real_escape_string($poster_url);
    
    $sql = "UPDATE films SET title='$title_esc', description='$desc_esc', genre='$genre_esc', year=$year, quality='$quality', dood_url='$dood_esc', video_type='$video_type'";
    if ($poster_url) $sql .= ", poster_url='$poster_url_esc'";
    $sql .= " WHERE id=$id";
    
    if ($conn->query($sql)) {
        echo json_encode(['success' => true]);
    } else {
        http_response_code(500);
        echo json_encode(['error' => $conn->error]);
    }
    exit();
}

// Delete movie
if ($parts[0] === 'movies' && isset($parts[1]) && $method === 'DELETE') {
    verifyAdmin();
    $id = intval($parts[1]);
    if ($conn->query("DELETE FROM films WHERE id=$id")) {
        echo json_encode(['success' => true]);
    } else {
        http_response_code(500);
        echo json_encode(['error' => $conn->error]);
    }
    exit();
}

// Add episode
if ($parts[0] === 'movies' && isset($parts[1]) && $parts[2] === 'episodes' && $method === 'POST') {
    verifyAdmin();
    $film_id = intval($parts[1]);
    $data = getJsonBody();
    $episode_num = $data['episode_num'] ?? 1;
    $title = $data['title'] ?? 'Episode ' . $episode_num;
    $video_url = $data['video_url'] ?? '';
    $video_type = $data['video_type'] ?? 'mover';
    
    $title_esc = $conn->real_escape_string($title);
    $url_esc = $conn->real_escape_string($video_url);
    
    $sql = "INSERT INTO episodes (film_id, episode_num, title, video_url, video_type) 
            VALUES ($film_id, $episode_num, '$title_esc', '$url_esc', '$video_type')";
    
    if ($conn->query($sql)) {
        $ep_id = $conn->insert_id;
        echo json_encode(['success' => true, 'episode' => [
            'epId' => $ep_id,
            'film_id' => $film_id,
            'episode_num' => $episode_num,
            'title' => $title,
            'video_url' => $video_url,
            'video_type' => $video_type
        ]]);
    } else {
        http_response_code(500);
        echo json_encode(['error' => $conn->error]);
    }
    exit();
}

// Edit episode
if ($parts[0] === 'movies' && isset($parts[1]) && $parts[2] === 'episodes' && isset($parts[3]) && $method === 'PUT') {
    verifyAdmin();
    $ep_id = intval($parts[3]);
    $data = getJsonBody();
    
    $episode_num = $data['episode_num'] ?? 1;
    $title = $data['title'] ?? '';
    $video_url = $data['video_url'] ?? '';
    $video_type = $data['video_type'] ?? 'mover';
    
    $title_esc = $conn->real_escape_string($title);
    $url_esc = $conn->real_escape_string($video_url);
    
    $sql = "UPDATE episodes SET episode_num=$episode_num, title='$title_esc', video_url='$url_esc', video_type='$video_type' WHERE epId=$ep_id";
    
    if ($conn->query($sql)) {
        echo json_encode(['success' => true]);
    } else {
        http_response_code(500);
        echo json_encode(['error' => $conn->error]);
    }
    exit();
}

// Delete episode
if ($parts[0] === 'movies' && isset($parts[1]) && $parts[2] === 'episodes' && isset($parts[3]) && $method === 'DELETE') {
    verifyAdmin();
    $ep_id = intval($parts[3]);
    if ($conn->query("DELETE FROM episodes WHERE epId=$ep_id")) {
        echo json_encode(['success' => true]);
    } else {
        http_response_code(500);
        echo json_encode(['error' => $conn->error]);
    }
    exit();
}

// Get all ads
if ($parts[0] === 'ads' && $method === 'GET' && !isset($parts[1])) {
    $result = $conn->query('SELECT * FROM ads WHERE active=1 ORDER BY created_at DESC');
    $ads = [];
    while ($row = $result->fetch_assoc()) {
        $ads[] = $row;
    }
    echo json_encode($ads);
    exit();
}

// Add ad
if ($parts[0] === 'ads' && $method === 'POST') {
    verifyAdmin();
    $title = $_POST['title'] ?? '';
    $url = $_POST['url'] ?? '';
    $placement = $_POST['placement'] ?? 'sidebar';
    $duration = intval($_POST['duration'] ?? 5);
    $skip_enabled = ($_POST['skip_enabled'] ?? 'true') === 'true' ? 1 : 0;
    $image = '';
    $image_url = $_POST['image_url'] ?? '';
    
    if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
        $image = handleFileUpload($_FILES['image']);
    } elseif (isset($_POST['existing_image'])) {
        $image = $_POST['existing_image'];
    }
    
    $title_esc = $conn->real_escape_string($title);
    $url_esc = $conn->real_escape_string($url);
    $image_esc = $conn->real_escape_string($image);
    $image_url_esc = $conn->real_escape_string($image_url);
    
    $sql = "INSERT INTO ads (title, image, image_url, url, placement, duration, skip_enabled, active) 
            VALUES ('$title_esc', '$image_esc', '$image_url_esc', '$url_esc', '$placement', $duration, $skip_enabled, 1)";
    
    if ($conn->query($sql)) {
        echo json_encode(['success' => true, 'id' => $conn->insert_id]);
    } else {
        http_response_code(500);
        echo json_encode(['error' => $conn->error]);
    }
    exit();
}

// Edit ad
if ($parts[0] === 'ads' && isset($parts[1]) && $method === 'PUT') {
    verifyAdmin();
    $id = intval($parts[1]);
    $data = getJsonBody();
    
    $title = $data['title'] ?? '';
    $url = $data['url'] ?? '';
    $placement = $data['placement'] ?? 'sidebar';
    $duration = intval($data['duration'] ?? 5);
    $skip_enabled = ($data['skip_enabled'] ?? true) ? 1 : 0;
    $image_url = $data['image_url'] ?? '';
    
    $title_esc = $conn->real_escape_string($title);
    $url_esc = $conn->real_escape_string($url);
    $image_url_esc = $conn->real_escape_string($image_url);
    
    $sql = "UPDATE ads SET title='$title_esc', url='$url_esc', placement='$placement', duration=$duration, skip_enabled=$skip_enabled";
    if ($image_url) $sql .= ", image_url='$image_url_esc'";
    $sql .= " WHERE id=$id";
    
    if ($conn->query($sql)) {
        echo json_encode(['success' => true]);
    } else {
        http_response_code(500);
        echo json_encode(['error' => $conn->error]);
    }
    exit();
}

// Delete ad
if ($parts[0] === 'ads' && isset($parts[1]) && $method === 'DELETE') {
    verifyAdmin();
    $id = intval($parts[1]);
    if ($conn->query("DELETE FROM ads WHERE id=$id")) {
        echo json_encode(['success' => true]);
    } else {
        http_response_code(500);
        echo json_encode(['error' => $conn->error]);
    }
    exit();
}

// Upload photo
if ($parts[0] === 'photos' && isset($parts[1]) === false && $method === 'POST') {
    verifyAdmin();
    if (isset($_FILES['file']) && $_FILES['file']['error'] === UPLOAD_ERR_OK) {
        $filename = handleFileUpload($_FILES['file']);
        echo json_encode(['success' => true, 'filename' => $filename]);
    } else {
        http_response_code(400);
        echo json_encode(['error' => 'Upload failed']);
    }
    exit();
}

// List photos
if ($parts[0] === 'photos' && $parts[1] === 'list' && $method === 'GET') {
    $uploadDir = __DIR__ . '/../uploads/';
    if (!is_dir($uploadDir)) mkdir($uploadDir, 0755, true);
    
    $files = array_diff(scandir($uploadDir), ['.', '..']);
    $photos = [];
    foreach ($files as $file) {
        if (is_file($uploadDir . $file)) {
            $photos[] = ['name' => $file, 'url' => '/uploads/' . $file];
        }
    }
    echo json_encode($photos);
    exit();
}

// Serve photo
if ($parts[0] === 'photos' && isset($parts[1])) {
    $filename = $parts[1];
    $filepath = __DIR__ . '/../uploads/' . basename($filename);
    if (file_exists($filepath)) {
        header('Content-Type: image/jpeg');
        readfile($filepath);
    } else {
        http_response_code(404);
    }
    exit();
}

// Get video token
if ($parts[0] === 'token' && isset($parts[1]) && $method === 'POST') {
    $movieId = intval($parts[1]);
    $epId = $_GET['epId'] ?? null;
    // Generate a simple token
    $token = base64_encode(json_encode(['movieId' => $movieId, 'epId' => $epId, 'time' => time()]));
    echo json_encode(['token' => $token]);
    exit();
}

// Get stream
if ($parts[0] === 'stream' && isset($parts[1]) && $method === 'GET') {
    $token = $parts[1];
    $data = json_decode(base64_decode($token), true);
    if ($data && isset($data['movieId'])) {
        $movieId = $data['movieId'];
        $epId = $data['epId'] ?? null;
        
        if ($epId) {
            $result = $conn->query('SELECT video_url, video_type FROM episodes WHERE epId=' . intval($epId));
        } else {
            $result = $conn->query('SELECT dood_url as video_url, video_type FROM films WHERE id=' . intval($movieId));
        }
        
        if ($row = $result->fetch_assoc()) {
            echo json_encode(['url' => $row['video_url'], 'video_type' => $row['video_type']]);
        } else {
            http_response_code(404);
            echo json_encode(['error' => 'Video not found']);
        }
    } else {
        http_response_code(400);
        echo json_encode(['error' => 'Invalid token']);
    }
    exit();
}

// Get settings
if ($parts[0] === 'settings' && $method === 'GET') {
    $result = $conn->query('SELECT * FROM settings LIMIT 1');
    $settings = $result->fetch_assoc() ?: [];
    echo json_encode($settings);
    exit();
}

// Save settings
if ($parts[0] === 'settings' && $method === 'POST') {
    verifyAdmin();
    $data = getJsonBody();
    
    $telegram = $conn->real_escape_string($data['telegram_url'] ?? '');
    $youtube = $conn->real_escape_string($data['youtube_url'] ?? '');
    $instagram = $conn->real_escape_string($data['instagram_url'] ?? '');
    
    $exists = $conn->query('SELECT id FROM settings LIMIT 1')->num_rows > 0;
    if ($exists) {
        $sql = "UPDATE settings SET telegram_url='$telegram', youtube_url='$youtube', instagram_url='$instagram'";
    } else {
        $sql = "INSERT INTO settings (telegram_url, youtube_url, instagram_url) VALUES ('$telegram', '$youtube', '$instagram')";
    }
    
    if ($conn->query($sql)) {
        echo json_encode(['success' => true]);
    } else {
        http_response_code(500);
        echo json_encode(['error' => $conn->error]);
    }
    exit();
}

// File upload handler
function handleFileUpload($file) {
    $uploadDir = __DIR__ . '/../uploads/';
    if (!is_dir($uploadDir)) mkdir($uploadDir, 0755, true);
    
    $filename = time() . '_' . bin2hex(random_bytes(8)) . '.' . pathinfo($file['name'], PATHINFO_EXTENSION);
    $filepath = $uploadDir . $filename;
    
    if (move_uploaded_file($file['tmp_name'], $filepath)) {
        return $filename;
    }
    return '';
}

// 404
http_response_code(404);
echo json_encode(['error' => 'Endpoint not found']);
?>