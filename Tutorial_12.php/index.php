<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="index.css">
    <title>Document</title>
</head>
<body>
<?php
require_once "config.php";


if(isset($_POST['create_category']))
{
    $categories->name = $_POST['cetegory_name'];
    $categories->create() ;
}

if(isset($_POST['button_send']))
{
   $article->title = $_POST['title'];
   $article->content = $_POST['content']; 
   $article->date = date("Y-m-d H:i:s");
   $article->id_category = $_POST['id_categories'];
   if(isset($_FILES['photo']) && $_FILES['photo']['error'] === 0 )
   {
        $photo_name = time() . "_" . preg_replace("/[^a-zA-Z0-9.]/", "_", $_FILES['photo']['name']) ;
        $temporary_name = $_FILES['photo']['tmp_name'] ;

        $upload = "upload/" ; 

        $Normal_path = $upload . basename($photo_name);
        
        move_uploaded_file( $temporary_name , $Normal_path);

        $article->photo = $Normal_path ;
   }
   else
   {
     $article->photo = NULL ;
   }
   $article->create();

}







?>


<div id="conainer">
    <form method="POST">
            <div id="container_category">
                        <h1 id="title_category">add category</h1>
                        <div id="input_button">
                            <input type="text" name="cetegory_name" id="cetegory_name">
                            
                            <button type="submit" name="create_category" id="create_category">
                                Send 
                            </button> 
                            
                        </div>
            </div>
    </form>


    <form method="POST" enctype = "multipart/form-data">
         <div id="div_Title_input_title">
                <div id="Title">Title:</div>
                <input type="text" name="title" id="input_title">
         </div>

        <div id="id_Content_textarea_content">
                    <div id="Content">Content:</div>
                    <textarea rows ="5" col ="40" name="content" name ="content" id="textarea_content" ></textarea>
        </div>

        <div id="div_photo_input_photo">
                        <label for="input_photo" id="photo">Choose Photo</label>
                        <input type="file" name="photo" id="input_photo" hidden>
        </div>
        
        <div id="div_select_button-submit">
                <select name="id_categories" id="id_categories">
                        <?php
                            $list_categories = $categories->read() ;
                            foreach($list_categories as $piece)
                            {
                            echo "<option value='".$piece['id']."'>".$piece['name']."</option>";
                            }
                        ?>
                </select>
        </div>
         <button type="submit" name="button_send" id="button_Submit">
                        Submit
         </button>
    </form>






    <div id="div_show">           
        <a href="show.php">show.php</a>      
    </div> 

</div>
</body>
</html>