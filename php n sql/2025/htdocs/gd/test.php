<?php
session_start();
$msg = '';

// If user submitted form
if (isset($_POST['input']) && !empty($_POST['input'])) {
    if ($_POST['input'] == $_SESSION['captcha']) {
        $msg = '<span style="color:green">SUCCESSFUL!!!</span>';
    } else {
        $msg = '<span style="color:red">CAPTCHA FAILED!!!</span>';
    }
}
?>
<!DOCTYPE html>
<html>
<head>
<style>
    body {
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
    }
</style>
</head>
<body>
    <h2>PROVE THAT YOU ARE NOT A ROBOT!!</h2>
    
    <strong>Type the text in the image to prove you are not a robot</strong>
    
    <div style="margin:15px">
        <img src="captcha.php">
    </div>
    
    <form method="POST" action="test.php">
        <input type="text" name="input" required/>
        <input type="submit" value="Submit" name="submit"/>
    </form>
    
    <div style="margin-bottom:5px">
        <?php echo $msg; ?>
    </div>
    <div>
        Can't read the image? Click
        <a href='test.php'>
            here
        </a>
        to refresh!
    </div>
</body>
</html>
