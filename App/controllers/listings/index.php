<?php
use Framework\Database;

// FETCH LISTINGS
$config = require basePath('config/db.php');
$db = new Database($config);

// Get city from URL
$city = trim($_GET['city'] ?? '');

// Check if a city was provided
if ($city !== '') {

    // Fetch listings matching the selected city
    $listings = $db->query('SELECT * FROM listings WHERE LOWER(city) = LOWER(:city)',['city' => $city])->fetchAll();

} else {
    // No filter: fetch all listings
    $listings = $db->query('SELECT * FROM listings')->fetchAll();
}

// Send data to the view
loadView('listings/index', ['listings' => $listings,'city' => $city]);