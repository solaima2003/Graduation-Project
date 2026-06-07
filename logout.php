
<?php
  session_start();
  if (isset($_SESSION['id'])) {
    // اذا كان المستخدم مسجل دخوله احذف كل متغيرات الجسة
    $_SESSION = array();
    // Destroy the session
    session_destroy();
  }
  // Redirect to the home page
  $home_url = 'http://' . $_SERVER['HTTP_HOST'] . dirname($_SERVER['PHP_SELF']) . '/signup.php';
  header('Location: ' . $home_url);
?>