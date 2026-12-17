<?php
session_start();
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
$db = new mysqli('localhost', 'root', '', 'agrilink'); // XAMPP defaults
function e($s){ return htmlspecialchars((string)$s); }
function need($role = null){
  if (empty($_SESSION['u'])) { header('Location: login.php'); exit; }
  if ($role && $_SESSION['u']['role'] !== $role) die('Access denied.');
}
function head($title){
  $u = $_SESSION['u'] ?? null;
  echo '<!DOCTYPE html><html><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>'.e($title).' - AgriLink</title><link rel="stylesheet" href="style.css"></head><body><nav><b>AgriLink</b>';
  if ($u) {
    echo '<a href="dashboard.php">Marketplace</a>';
    if ($u['role'] === 'farmer') echo '<a href="my_listings.php">My Listings</a><a href="add_listing.php">Add Listing</a>';
    echo '<a href="orders.php">Orders</a><span>'.e($u['name']).' ('.e($u['role']).')</span><a href="logout.php">Logout</a>';
  }
  echo '</nav><main>';
}
function foot(){ echo '</main></body></html>'; }
