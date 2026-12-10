<?php
require_once 'db.php';
session_start();

if ($_SERVER['REQUEST_METHOD'] !== 'POST' && $_SERVER['REQUEST_METHOD'] !== 'PUT') {
    http_response_code(405);
    echo json_encode(['error' => 'Method not allowed.']);
    exit();
}

if (!isset($_SESSION['user_id'])) {
    http_response_code(401);
    echo json_encode(['error' => 'You must be logged in.']);
    exit();
}
$student_id = $_SESSION['user_id'];

$data = json_decode(file_get_contents('php://input'), true);

$project_id  = isset($data['project_id']) ? (int)$data['project_id'] : 0;
$category_name = trim((string)($data['category'] ?? ''));
$title       = trim((string)($data['title'] ?? ''));
$description = trim((string)($data['description'] ?? ''));
$image_url   = trim((string)($data['imageUrl'] ?? ''));
$github_url  = trim((string)($data['githubUrl'] ?? ''));
$demo_url    = trim((string)($data['demoUrl'] ?? ''));

if ($project_id <= 0 || $category_name === '' || $title === '' || $description === '') {
    http_response_code(400);
    echo json_encode(['error' => 'Please fill all required fields.']);
    exit();
}

$image_url = $image_url === '' ? null : $image_url;
$github_url = $github_url === '' ? null : $github_url;
$demo_url = $demo_url === '' ? null : $demo_url;

try {
    $check_stmt = $pdo->prepare('SELECT student_id FROM projects WHERE id = ?');
    $check_stmt->execute([$project_id]);
    $project = $check_stmt->fetch(PDO::FETCH_ASSOC);

    if (!$project) {
        http_response_code(404);
        echo json_encode(['error' => 'Project not found.']);
        exit();
    }

    if ($project['student_id'] != $student_id) {
        http_response_code(403);
        echo json_encode(['error' => 'You can only edit your own projects.']);
        exit();
    }

    $cat_stmt = $pdo->prepare('SELECT id FROM categories WHERE name = ?');
    $cat_stmt->execute([$category_name]);
    $category = $cat_stmt->fetch(PDO::FETCH_ASSOC);

    if (!$category) {
        http_response_code(400);
        echo json_encode(['error' => 'Invalid category.']);
        exit();
    }
    $category_id = $category['id'];

    $stmt = $pdo->prepare('
        UPDATE projects 
        SET category_id = ?, title = ?, description = ?, image_url = ?, github_url = ?, demo_url = ?
        WHERE id = ? AND student_id = ?
    ');
    $stmt->execute([$category_id, $title, $description, $image_url, $github_url, $demo_url, $project_id, $student_id]);

    http_response_code(200);
    echo json_encode(['message' => 'Project updated successfully!']);
} catch (PDOException $e) {
    error_log($e->getMessage());
    http_response_code(500);
    echo json_encode(['error' => 'Server error.']);
}
