<?php include 'db.php'; ?>
<!DOCTYPE html>
<html lang="bn">
<head>
    <meta charset="UTF-8">
    <title>গল্প শোনা</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5 text-center">
    <h2>গল্প শোনা</h2>
    <?php
    $result = $conn->query("SELECT * FROM stories");
    while ($row = $result->fetch_assoc()) {
        echo '<div class="card my-3 mx-auto" style="width: 28rem;">
                <div class="card-body">
                    <h4 class="card-title">'.$row['title'].'</h4>
                    <p class="card-text" style="white-space: pre-line;">'.$row['content'].'</p>
                    <button class="btn btn-primary" onclick="playAudio(\''.$row['audio'].'\')">🔊 শুনুন</button>
                </div>
              </div>';
    }
    ?>
</div>

<script>
function playAudio(file) {
    new Audio('audio/' + file).play();
}
</script>
</body>
</html>