<?php
session_start();

# If user is not logged in then redirect him to login page
if (!isset($_SESSION["loggedin"]) || $_SESSION["loggedin"] !== TRUE) {
  echo "<script>window.location.href='./login.php';</script>";
  exit;
}

# Initialize message array if not set
if (!isset($_SESSION["messages"])) {
  $_SESSION["messages"] = [];
}

# Handle new message submission
if ($_SERVER["REQUEST_METHOD"] === "POST" && !empty($_POST["message"])) {
  $msg = trim($_POST["message"]);
  
  if ($msg !== "") {
    $_SESSION["messages"][] = [
      "user" => $_SESSION["username"],
      "text" => htmlspecialchars($msg),
      "time" => date("H:i")
    ];
  }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Messaging Page</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.0-beta1/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="./css/main.css">
</head>

<body>
  <div class="container my-5">

    <h3 class="text-center mb-4">Welcome, <?= htmlspecialchars($_SESSION["username"]); ?> 👋</h3>

    <div class="text-center mb-3">
      <a href="./logout.php" class="btn btn-danger btn-sm">Log Out</a>
    </div>

    <!-- Messaging Box -->
    <div class="card shadow">
      <div class="card-header bg-primary text-white">
        Simple Messaging Page
      </div>

      <div class="card-body" style="height: 350px; overflow-y: auto; background: #f5f5f5;">
        <?php if (empty($_SESSION["messages"])): ?>
          <p class="text-muted text-center">No messages yet. Start the conversation!</p>
        <?php else: ?>
          <?php foreach ($_SESSION["messages"] as $msg): ?>
            <div class="alert alert-secondary p-2 mb-2">
              <strong><?= $msg["user"]; ?></strong> <span class="text-muted">(<?= $msg["time"]; ?>)</span><br>
              <?= $msg["text"]; ?>
            </div>
          <?php endforeach; ?>
        <?php endif; ?>
      </div>

      <div class="card-footer">
        <form method="POST">
          <div class="input-group">
            <input type="text" name="message" class="form-control" placeholder="Type your message..." required>
            <button class="btn btn-primary" type="submit">Send</button>
          </div>
        </form>
      </div>

    </div>
  </div>
</body>
</html>
