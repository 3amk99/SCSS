<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Article</title>
    <link rel="stylesheet" href="single.css">
</head>
<body>

<div class="container">

<?php
require_once "config.php";

if(!isset($_GET['id']))
{
    die("No article selected");
}

$id = $_GET['id'];


$sql = "SELECT * FROM Article WHERE id = :id";
$stmt = (new Database())->connection()->prepare($sql);
$stmt->execute(['id' => $id]);
$article = $stmt->fetch(PDO::FETCH_ASSOC);

if(!$article)
{
    die("Article not found");
}
?>


<h1><?= $article['title'] ?></h1>

<p><?= $article['content'] ?></p>

<p><small><?= $article['date'] ?></small></p>

<?php if(!empty($article['photo'])): ?>
    <img src="<?= $article['photo'] ?>" width="300">
<?php endif; ?>


<div class="actions">

    <button>
        <a href="delete.php?value=<?= $article['id'] ?>">delete</a>
    </button>

    <button>
        <a href="update.php?value_update=<?= $article['id'] ?>">update</a>
    </button>

</div>

<hr>

<h3>Likes</h3>

<button>👍 Like</button>

<h3>Comments</h3>

<form method="POST">
    <textarea name="comment" placeholder="Write a comment..."></textarea>
    <button type="submit">send</button>
</form>

</div>

</body>
</html>