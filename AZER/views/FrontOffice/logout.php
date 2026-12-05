<?php
require_once __DIR__ . '/../helpers.php';
if ($_SERVER['REQUEST_METHOD'] !== 'POST') go('index.php');
verify();
logoutUser();
session_start();
setFlash('Vous êtes déconnecté.');
go('index.php');
