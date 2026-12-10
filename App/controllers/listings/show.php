<?php
use Framework\Database;

// FETCH LISTINGS
$config = require basePath('config/db.php');
$db = new Database($config);

// get ID from DB
$id = $_GET['id'] ?? '';

$params = ['id'=>$id];

// Get data from DB where that listing equals that ID
$listing = $db->query('SELECT * FROM listings WHERE id = :id', $params)->fetch();


loadView('listings/show',['listing'=>$listing]);