<?php

declare(strict_types=1);

require_once __DIR__ . '/../lib/Database.php';

// Simple router
$page = $_GET['page'] ?? 'dashboard';
$action = $_GET['action'] ?? 'list';

function render(string $view, array $data = []): void {
    extract($data);
    include __DIR__ . '/../views/partials/header.php';
    include __DIR__ . '/../views/partials/sidebar.php';
    include $view;
    include __DIR__ . '/../views/partials/footer.php';
}

switch ($page) {
    case 'categories':
        if ($action === 'new') {
            render(__DIR__ . '/../views/categories/form.php');
        } elseif ($action === 'create') {
            $pdo = Database::getConnection();
            $stmt = $pdo->prepare('INSERT INTO categories (group_id, name, slug) VALUES (?, ?, ?)');
            $stmt->execute([(int)$_POST['group_id'], trim($_POST['name']), trim($_POST['slug'])]);
            header('Location: /index.php?page=categories');
            exit;
        } elseif ($action === 'delete') {
            $pdo = Database::getConnection();
            $stmt = $pdo->prepare('DELETE FROM categories WHERE id = ?');
            $stmt->execute([(int)$_GET['id']]);
            header('Location: /index.php?page=categories');
            exit;
        } else {
            $pdo = Database::getConnection();
            $rows = $pdo->query('SELECT c.id, c.name, c.slug, g.name as group_name FROM categories c JOIN groups g ON c.group_id = g.id ORDER BY g.name, c.name')->fetchAll();
            render(__DIR__ . '/../views/categories/list.php', ['categories' => $rows]);
        }
        break;
    case 'items':
        if ($action === 'new') {
            $pdo = Database::getConnection();
            $categories = $pdo->query('SELECT id, name FROM categories ORDER BY name')->fetchAll();
            render(__DIR__ . '/../views/items/form.php', ['categories' => $categories]);
        } elseif ($action === 'create') {
            $pdo = Database::getConnection();
            $stmt = $pdo->prepare('INSERT INTO items (category_id, name, brand, model, serial_number, quantity, location, notes) VALUES (?, ?, ?, ?, ?, ?, ?, ?)');
            $stmt->execute([
                (int)$_POST['category_id'],
                trim($_POST['name']),
                $_POST['brand'] ?: null,
                $_POST['model'] ?: null,
                $_POST['serial_number'] ?: null,
                (int)($_POST['quantity'] ?? 1),
                $_POST['location'] ?: null,
                $_POST['notes'] ?: null,
            ]);
            header('Location: /index.php?page=items');
            exit;
        } elseif ($action === 'delete') {
            $pdo = Database::getConnection();
            $stmt = $pdo->prepare('DELETE FROM items WHERE id = ?');
            $stmt->execute([(int)$_GET['id']]);
            header('Location: /index.php?page=items');
            exit;
        } else {
            $pdo = Database::getConnection();
            $rows = $pdo->query('SELECT i.id, i.name, i.brand, i.model, i.quantity, c.name as category_name FROM items i JOIN categories c ON i.category_id = c.id ORDER BY i.created_at DESC')->fetchAll();
            render(__DIR__ . '/../views/items/list.php', ['items' => $rows]);
        }
        break;
    case 'dashboard':
    default:
        render(__DIR__ . '/../views/partials/dashboard.php');
}

?>
