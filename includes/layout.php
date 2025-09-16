<?php
require_once __DIR__ . '/db.php';

function renderLayout(string $title, string $content, string $activeCategory = '', string $activeSub = ''): void {
    $pdo = Database::getConnection();
    $categories = $pdo->query('SELECT id, name, slug FROM categories ORDER BY id')->fetchAll();

    $subMap = [];
    $stmt = $pdo->query('SELECT s.id, s.name, s.slug, s.category_id FROM subcategories s ORDER BY s.id');
    foreach ($stmt as $row) {
        $subMap[$row['category_id']][] = $row;
    }

    $baseUrl = '';
    echo '<!DOCTYPE html><html lang="id"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">';
    echo '<title>' . htmlspecialchars($title) . '</title>';
    echo '<link rel="stylesheet" href="' . $baseUrl . 'assets/styles.css">';
    echo '</head><body>';
    echo '<div class="layout">';
    echo '<aside class="sidebar">';
    echo '<div class="brand">Inventory Pelabuhan</div>';
    echo '<ul class="nav">';

    foreach ($categories as $cat) {
        $isActiveCat = ($activeCategory === $cat['slug']) ? ' active' : '';
        echo '<li>';
        echo '<button class="' . $isActiveCat . '">' . htmlspecialchars($cat['name']) . '</button>';
        if (!empty($subMap[$cat['id']])) {
            echo '<ul class="submenu">';
            foreach ($subMap[$cat['id']] as $sub) {
                $isActiveSub = ($activeSub === $sub['slug']) ? ' active' : '';
                $href = $baseUrl . 'index.php?category=' . urlencode($cat['slug']) . '&sub=' . urlencode($sub['slug']);
                echo '<li><a class="' . $isActiveSub . '" href="' . $href . '">' . htmlspecialchars(ucfirst($sub['name'])) . '</a></li>';
            }
            echo '</ul>';
        }
        echo '</li>';
    }

    echo '</ul>';
    echo '</aside>';
    echo '<main class="content">' . $content . '</main>';
    echo '</div>';
    echo '</body></html>';
}

