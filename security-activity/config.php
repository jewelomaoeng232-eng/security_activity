<?php
session_start();
$users = [
    'customer1' => password_hash('Shop123!', PASSWORD_DEFAULT),
    'admin' => password_hash('Admin2024!', PASSWORD_DEFAULT)
];
?>