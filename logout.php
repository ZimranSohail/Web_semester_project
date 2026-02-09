<?php
session_start();

// Destroy session completely
session_unset();
session_destroy();

// Prevent cached login page reappearing
header("Cache-Control: no-cache, no-store, must-revalidate");
header("Pragma: no-cache");
header("Expires: 0");

// Force browser to reload page fresh
echo "<script>
        window.location.href = 'index.php';
      </script>";
exit;
