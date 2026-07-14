<?php
require "../api/auth_check.php";
?>
<!DOCTYPE html>
<html>
<head>
  <title>Voice Library</title>
  <link rel="stylesheet" href="voices.css">
   <link rel="icon" href="favicon.png" type="image/x-icon">

</head>
<body>

<div class="page">

  <div class="header">
    <div>
      <h1>🎙 Voice Library</h1>
      <p>Manage your cloned and default AI voices.</p>
    </div>
    <button id="openModal">+ Create New Voice Clone</button>
  </div>

  <div id="voiceGrid" class="grid"></div>
</div>

<!-- MODAL -->
<div id="modal" class="modal">
  <div class="modal-box">
    <h3>Create Voice Clone</h3>

    <input type="text" id="voiceName" placeholder="Voice name">
    <select id="gender">
      <option value="Male">Male</option>
      <option value="Female">Female</option>
    </select>

    <input type="file" id="audioFile" accept="audio/*">

    <button id="uploadBtn">Upload Voice</button>
    <button class="close">Cancel</button>
  </div>
</div>

<script src="voices.js"></script>
</body>
</html>
