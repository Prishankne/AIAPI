<!DOCTYPE html>
<html>
<head>
<title>AI Code Explainer</title>
<style>
body { font-family: Arial; padding: 20px; }
textarea { width: 100%; height: 150px; }
.box { border:1px solid #ccc; padding:10px; margin-top:15px; }
</style>
</head>
<body>


<h2>AI Code Explainer Tool</h2>


<form method="POST">

<textarea name="code" placeholder="Paste code here..."></textarea>
<br><br>
<button type="submit">Explain Code</button>
</form>


<hr>


<h3>History</h3>


<?php foreach ($_SESSION['history'] as $item): ?>
<div class="box">
<pre><?= htmlspecialchars($item['code']) ?></pre>
<b>Explanation:</b>
<p><?= htmlspecialchars($item['explained']) ?></p>


<b>Highlights:</b>
<ul>
<?php foreach ($item['highlightCode'] as $h): ?>
<li><?= htmlspecialchars($h) ?></li>
<?php endforeach; ?>
</ul>
</div>
<?php endforeach; ?>


</body>
</html>