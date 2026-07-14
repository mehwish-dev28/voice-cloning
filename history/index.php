<?php require "../api/auth_check.php"; ?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Voice History</title>
<link rel="stylesheet" href="history.css">
 <link rel="icon" href="favicon.png" type="image/x-icon">

</head>
<body>

<div class="history-page">

  <div class="header">
    <h1>🕒 Voice History</h1>
    <p>Audio loads only when you press play — just like magic.</p>
  </div>

  <div id="historyList" class="history-list">
    <p class="empty">No voice history yet.</p>
  </div>

</div>

<script src="history.js"></script>
</body>
</html>
