

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h2>IMAGE UPLOAD</h2>
    <form action="fileupload.php" method="post" enctype="multipart/form-data">
        <input type="file" name="upfile" id="upfile">
        <input type="submit" value="fileupload">
    </form>
</body>
</html>
<?php
$uploaddir='C:\xampp\htdocs/';
$uploadfile=$uploaddir.$_FILES['upfile']['name'];

if(move_uploaded_file($_FILES['upfile']['tmp_name'],$uploadfile)){
    echo "file uploaded to the location <br> ". realpath($uploadfile) ;
    echo $uploadfile;
}
else{
    echo "unsuccessfull upload";
}
print_r($_FILES);


?>