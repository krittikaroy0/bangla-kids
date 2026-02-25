<?php include 'db.php'; ?>
<!DOCTYPE html>
<html lang="bn">
<head>
    <meta charset="UTF-8">
    <title>অক্ষর শেখা</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5 text-center">
    <h2>অক্ষর শেখা</h2>
    <div class="row">
    <?php
    $result = $conn->query("SELECT * FROM letters");
    while ($row = $result->fetch_assoc()) {
        echo '<div class="col-md-3 my-2">
                <div class="card">
                    <img src="images/'.$row['image'].'" class="card-img-top" alt="'.$row['letter'].'">
                    <div class="card-body">
                        <h3 class="card-title">'.$row['letter'].'</h3>
                        <button class="btn btn-primary" onclick="playAudio(\''.$row['audio'].'\')">🔊 শুনুন</button>
                    </div>
                </div>
              </div>';
    }
    ?>
    </div>
</div>

<script>
function playAudio(file) {
    new Audio('audio/' + file).play();
}
</script>
</body>
</html>