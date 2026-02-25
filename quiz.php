<!DOCTYPE html>
<html lang="bn">
<head>
<meta charset="UTF-8">
<title>কুইজ</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5 text-center">
<h2>কুইজ</h2>
<p>“বাঘ কোথায়?”</p>

<img src="images/tiger.jpg" class="img-thumbnail m-2" style="width:120px;" onclick="checkAnswer(true)">
<img src="images/cow.jpg" class="img-thumbnail m-2" style="width:120px;" onclick="checkAnswer(false)">
<img src="images/cat.jpg" class="img-thumbnail m-2" style="width:120px;" onclick="checkAnswer(false)">

<p id="result" class="mt-3"></p>
</div>

<script>
function checkAnswer(correct) {
    document.getElementById('result').innerHTML = correct ? '✔️ ঠিক হয়েছে!' : '❌ ভুল হয়েছে। আবার চেষ্টা করো।';
}
</script>
</body>
</html>