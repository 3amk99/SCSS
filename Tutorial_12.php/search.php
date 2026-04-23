<?php
require_once "config.php";

if(isset($_GET['search']))
{
    $search_term = trim($_GET['search']);

    $sql = "SELECT * FROM Article WHERE title LIKE :title";
    $stmt = (new Database())->connection()->prepare($sql);
    $stmt->execute(['title' => "%$search_term%"]);
    $results = $stmt->fetchAll(PDO::FETCH_ASSOC);

    if(count($results) > 0)
    {
        foreach($results as $a)
        {
            echo "<div class='article'>";
            echo "<h3>".$a['title']."</h3>";
            echo "<p>".$a['content']."</p>";
            echo "<p>".$a['date']."</p>";

            if(!empty($a['photo']))
            {
                echo "<img src='".$a['photo']."' width='100'>";
            }

            echo "</div><hr>";
        }
    }
    else
    {
        echo "<p>No articles found</p>";
    }
}
?>
