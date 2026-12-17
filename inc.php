<?php
session_start();
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
$db = new mysqli('localhost', 'root', '', 'agrilink');

function e($value)
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

function need($role = null)
{
    if (empty($_SESSION['u'])) {
        header('Location: login.php');
        exit;
    }

    if ($role && $_SESSION['u']['role'] !== $role) {
        die('Access denied.');
    }
}

function head($title)
{
    $user = $_SESSION['u'] ?? null;

    echo '<!DOCTYPE html>';
    echo '<html lang="en">';
    echo '<head>';
    echo '<meta charset="utf-8">';
    echo '<meta name="viewport" content="width=device-width,initial-scale=1">';
    echo '<title>' . e($title) . ' - AgriLink</title>';
    echo '<link rel="stylesheet" href="style.css">';
    echo '</head>';
    echo '<body>';
    echo '<nav>';
    echo '<b>AgriLink</b>';

    if ($user) {
        echo '<a href="dashboard.php">Marketplace</a>';

        if ($user['role'] === 'farmer') {
            echo '<a href="my_listings.php">My Listings</a>';
            echo '<a href="add_listing.php">Add Listing</a>';
        }

        echo '<a href="orders.php">Orders</a>';
        echo '<span>' . e($user['name']) . ' (' . e($user['role']) . ')</span>';
        echo '<a href="logout.php">Logout</a>';
    }

    echo '</nav>';
    echo '<main>';
}

function foot()
{
    echo '</main>';
    echo '</body>';
    echo '</html>';
}
