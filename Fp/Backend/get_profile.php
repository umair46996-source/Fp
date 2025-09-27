<?php
session_start();
if (isset($_SESSION['admin_username'])) {
  echo json_encode(['loggedIn' => true, 'username' => $_SESSION['admin_username'], 'role' => 'admin']);
} elseif (isset($_SESSION['user_name'])) {
  echo json_encode(['loggedIn' => true, 'username' => $_SESSION['user_name'], 'role' => 'user']);
} else {
  echo json_encode(['loggedIn' => false]);
}
?>
