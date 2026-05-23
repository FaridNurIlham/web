<?php
require_once __DIR__ . '/database.php';

function escape($value)
{
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}

function redirect($url)
{
    header('Location: ' . $url);
    exit;
}

function fetchAll($sql, $params = [])
{
    $stmt = db()->prepare($sql);
    if ($stmt === false) {
        return [];
    }
    if (!empty($params)) {
        $types = '';
        foreach ($params as $param) {
            $types .= is_int($param) ? 'i' : 's';
        }
        $stmt->bind_param($types, ...$params);
    }
    $stmt->execute();
    $result = $stmt->get_result();
    return $result ? $result->fetch_all(MYSQLI_ASSOC) : [];
}

function fetchOne($sql, $params = [])
{
    $rows = fetchAll($sql, $params);
    return $rows[0] ?? null;
}

function execute($sql, $params = [])
{
    $stmt = db()->prepare($sql);
    if ($stmt === false) {
        return false;
    }
    if (!empty($params)) {
        $types = '';
        foreach ($params as $param) {
            $types .= is_int($param) ? 'i' : 's';
        }
        $stmt->bind_param($types, ...$params);
    }
    $stmt->execute();
    return $stmt;
}

function user()
{
    return $_SESSION['user'] ?? null;
}

function admin()
{
    return $_SESSION['admin'] ?? null;
}

function isUser()
{
    return !empty($_SESSION['user']);
}

function isAdmin()
{
    return !empty($_SESSION['admin']);
}

function authGuard()
{
    if (!isUser()) {
        redirect(BASE_URL . '/auth/login.php');
    }
}

function adminGuard()
{
    if (!isAdmin()) {
        redirect(BASE_URL . '/admin/login.php');
    }
}

function formatDate($datetime)
{
    if (empty($datetime)) {
        return '-';
    }
    return date('d M Y H:i', strtotime($datetime));
}

function getCategories()
{
    return fetchAll('SELECT * FROM categories ORDER BY nama_kategori ASC');
}

function getRecentForums($limit = 6)
{
    return fetchAll('SELECT f.*, u.username, c.nama_kategori, COALESCE(likes.count, 0) AS likes FROM forums f LEFT JOIN users u ON f.user_id = u.id LEFT JOIN categories c ON f.category_id = c.id LEFT JOIN (SELECT forum_id, COUNT(*) count FROM forum_likes GROUP BY forum_id) likes ON likes.forum_id = f.id WHERE f.status = ? ORDER BY f.created_at DESC LIMIT ?', ['approved', $limit]);
}

function getPopularForums($limit = 6)
{
    return fetchAll('SELECT f.*, u.username, c.nama_kategori, COALESCE(likes.count, 0) AS likes FROM forums f LEFT JOIN users u ON f.user_id = u.id LEFT JOIN categories c ON f.category_id = c.id LEFT JOIN (SELECT forum_id, COUNT(*) count FROM forum_likes GROUP BY forum_id) likes ON likes.forum_id = f.id WHERE f.status = ? ORDER BY likes DESC, f.created_at DESC LIMIT ?', ['approved', $limit]);
}

function countLikes($forumId)
{
    $row = fetchOne('SELECT COUNT(*) AS total FROM forum_likes WHERE forum_id = ?', [$forumId]);
    return $row['total'] ?? 0;
}

function hasLiked($forumId, $userId)
{
    $row = fetchOne('SELECT id FROM forum_likes WHERE forum_id = ? AND user_id = ?', [$forumId, $userId]);
    return !empty($row);
}

function hasSaved($forumId, $userId)
{
    $row = fetchOne('SELECT id FROM saved_forums WHERE forum_id = ? AND user_id = ?', [$forumId, $userId]);
    return !empty($row);
}

function getForumImages($forumId)
{
    return fetchAll('SELECT * FROM forum_images WHERE forum_id = ? ORDER BY created_at ASC', [$forumId]);
}

function getComments($forumId)
{
    return fetchAll('SELECT c.*, u.username AS user_name, a.username AS admin_name FROM comments c LEFT JOIN users u ON c.user_id = u.id LEFT JOIN admins a ON c.admin_id = a.id WHERE c.forum_id = ? ORDER BY c.created_at DESC', [$forumId]);
}

function saveUploadedFile($file, $folder)
{
    if (empty($file['name'])) {
        return ['status' => true, 'name' => null];
    }
    if ($file['error'] !== UPLOAD_ERR_OK) {
        return ['status' => false, 'error' => 'Terjadi kesalahan saat mengunggah file.'];
    }
    $maxSize = 2 * 1024 * 1024;
    if ($file['size'] > $maxSize) {
        return ['status' => false, 'error' => 'Ukuran file maksimal 2MB.'];
    }
    $info = pathinfo($file['name']);
    $ext = strtolower($info['extension'] ?? '');
    $allowed = ['jpg', 'jpeg', 'png', 'webp'];
    if (!in_array($ext, $allowed)) {
        return ['status' => false, 'error' => 'Format file tidak valid.'];
    }
    $filename = uniqid() . '.' . $ext;
    $path = __DIR__ . '/../gambar/' . $folder . '/' . $filename;
    if (!move_uploaded_file($file['tmp_name'], $path)) {
        return ['status' => false, 'error' => 'Gagal menyimpan file.'];
    }
    return ['status' => true, 'name' => $filename];
}

function uploadMultipleImages($files, $folder)
{
    $uploaded = [];
    foreach ($files['name'] as $index => $name) {
        if (empty($name)) {
            continue;
        }
        $file = [
            'name' => $name,
            'type' => $files['type'][$index],
            'tmp_name' => $files['tmp_name'][$index],
            'error' => $files['error'][$index],
            'size' => $files['size'][$index],
        ];
        $result = saveUploadedFile($file, $folder);
        if (!$result['status']) {
            return ['status' => false, 'error' => $result['error']];
        }
        if ($result['name']) {
            $uploaded[] = $result['name'];
        }
    }
    return ['status' => true, 'files' => $uploaded];
}

function getAuthorName($forum)
{
    if (!empty($forum['user_id'])) {
        return $forum['username'] ?: 'User';
    }
    return $forum['admin_id'] ? ($forum['admin_name'] ?? 'Admin') : 'Guest';
}
