<?php
session_start();
session_unset(); 
session_destroy();
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Logout</title>
  <script>
    alert("Terima kasih telah mengunjungi web kami!");
    window.location.href = "index.php";
  </script>
</head>
<body>
</body>
</html>