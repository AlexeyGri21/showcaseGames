<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type, Authorization');

// Handle preflight requests
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    exit(0);
}

// Basic authentication check
$headers = getallheaders();
$authHeader = isset($headers['Authorization']) ? $headers['Authorization'] : '';

if (empty($authHeader) || !preg_match('/^Basic\s+(.*)$/i', $authHeader, $matches)) {
    http_response_code(401);
    echo json_encode(['error' => 'Unauthorized - Basic authentication required']);
    exit;
}

// For demo purposes, accept any Basic token
// In production, you would validate the token properly
$token = $matches[1];

// Database connection (using SQLite for simplicity)
$db = new SQLite3('games.db');

// Create tables if they don't exist
$db->exec('
    CREATE TABLE IF NOT EXISTS games (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        slug TEXT UNIQUE NOT NULL,
        name TEXT NOT NULL,
        description TEXT,
        released TEXT,
        poster TEXT,
        rating REAL DEFAULT 0
    )
');

// Insert sample data if table is empty
$result = $db->query('SELECT COUNT(*) as count FROM games');
$count = $result->fetchArray()['count'];

if ($count == 0) {
    $sampleGames = [
        ['slug' => 'cyberpunk-2077', 'name' => 'Cyberpunk 2077', 'description' => 'An open-world action-adventure story set in Night City, a megalopolis obsessed with power, glamour and body modification.', 'released' => '2020-12-10', 'poster' => '/images/cyberpunk-2077.jpg', 'rating' => 8.5],
        ['slug' => 'the-witcher-3', 'name' => 'The Witcher 3: Wild Hunt', 'description' => 'A story-driven open world RPG set in a visually stunning fantasy universe full of meaningful choices and impactful consequences.', 'released' => '2015-05-19', 'poster' => '/images/witcher-3.jpg', 'rating' => 9.3],
        ['slug' => 'red-dead-redemption-2', 'name' => 'Red Dead Redemption 2', 'description' => 'An epic tale of life in America at the dawn of the modern age.', 'released' => '2018-10-26', 'poster' => '/images/rdr2.jpg', 'rating' => 9.0],
        ['slug' => 'god-of-war', 'name' => 'God of War', 'description' => 'A new beginning for Kratos. Living as a man outside the shadow of the gods, he ventures into the brutal Norse wilds with his son Atreus.', 'released' => '2018-04-20', 'poster' => '/images/god-of-war.jpg', 'rating' => 9.4],
        ['slug' => 'spider-man', 'name' => 'Marvel\'s Spider-Man', 'description' => 'Experience the rise of Marvel\'s Spider-Man as an experienced master of crime fighting.', 'released' => '2018-09-07', 'poster' => '/images/spider-man.jpg', 'rating' => 8.7],
        ['slug' => 'assassins-creed-valhalla', 'name' => 'Assassin\'s Creed Valhalla', 'description' => 'Become Eivor, a legendary Viking warrior raised on tales of battle and glory.', 'released' => '2020-11-10', 'poster' => '/images/ac-valhalla.jpg', 'rating' => 8.2],
        ['slug' => 'ghost-of-tsushima', 'name' => 'Ghost of Tsushima', 'description' => 'In the late 13th century, the Mongol empire has laid waste to entire nations along their campaign to conquer the East.', 'released' => '2020-07-17', 'poster' => '/images/ghost-of-tsushima.jpg', 'rating' => 8.9],
        ['slug' => 'horizon-zero-dawn', 'name' => 'Horizon Zero Dawn', 'description' => 'Experience Aloy\'s legendary quest to unravel the mysteries of a world ruled by deadly Machines.', 'released' => '2017-02-28', 'poster' => '/images/horizon-zero-dawn.jpg', 'rating' => 8.8],
        ['slug' => 'last-of-us-2', 'name' => 'The Last of Us Part II', 'description' => 'Five years after their dangerous journey across the post-pandemic United States, Ellie and Joel have settled down in Jackson, Wyoming.', 'released' => '2020-06-19', 'poster' => '/images/last-of-us-2.jpg', 'rating' => 9.0],
        ['slug' => 'elden-ring', 'name' => 'Elden Ring', 'description' => 'A new action RPG from FromSoftware and George R.R. Martin. Rise, Tarnished, and be guided by grace to brandish the power of the Elden Ring.', 'released' => '2022-02-25', 'poster' => '/images/elden-ring.jpg', 'rating' => 9.5]
    ];

    $stmt = $db->prepare('INSERT INTO games (slug, name, description, released, poster, rating) VALUES (:slug, :name, :description, :released, :poster, :rating)');
    
    foreach ($sampleGames as $game) {
        $stmt->bindValue(':slug', $game['slug']);
        $stmt->bindValue(':name', $game['name']);
        $stmt->bindValue(':description', $game['description']);
        $stmt->bindValue(':released', $game['released']);
        $stmt->bindValue(':poster', $game['poster']);
        $stmt->bindValue(':rating', $game['rating']);
        $stmt->execute();
    }
}

$requestUri = $_SERVER['REQUEST_URI'];
$path = parse_url($requestUri, PHP_URL_PATH);

// Remove /backend from path if present
$path = str_replace('/backend', '', $path);

if ($path === '/games' && $_SERVER['REQUEST_METHOD'] === 'GET') {
    // Get all games
    $result = $db->query('SELECT id, slug, name, poster, rating FROM games ORDER BY rating DESC');
    $games = [];
    
    while ($row = $result->fetchArray(SQLITE3_ASSOC)) {
        $games[] = [
            'id' => (int)$row['id'],
            'slug' => $row['slug'],
            'name' => $row['name'],
            'poster' => $row['poster'],
            'rating' => (float)$row['rating']
        ];
    }
    
    echo json_encode($games);
} elseif (preg_match('/^\/game\/(.+)$/', $path, $matches) && $_SERVER['REQUEST_METHOD'] === 'GET') {
    // Get specific game by slug
    $slug = $matches[1];
    $stmt = $db->prepare('SELECT id, slug, name, description, released, poster, rating FROM games WHERE slug = :slug');
    $stmt->bindValue(':slug', $slug);
    $result = $stmt->execute();
    $game = $result->fetchArray(SQLITE3_ASSOC);
    
    if ($game) {
        echo json_encode([
            'id' => (int)$game['id'],
            'slug' => $game['slug'],
            'name' => $game['name'],
            'description' => $game['description'],
            'released' => $game['released'],
            'poster' => $game['poster'],
            'rating' => (float)$game['rating']
        ]);
    } else {
        http_response_code(404);
        echo json_encode(['error' => 'Game not found']);
    }
} else {
    http_response_code(404);
    echo json_encode(['error' => 'Endpoint not found']);
}
?> 