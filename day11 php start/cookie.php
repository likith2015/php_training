<?php
$cookie_name = "likithcookie";
$cookie_value = "britania";
setcookie($cookie_name, $cookie_value,1000, '/');
?>
<html>
    <body>
        <?php
            if (!isset($_COOKIE[$cookie_name])) {
                echo "Cookie '$cookie_name' is not set yet. Refresh the page.";
            } else {
                echo "Cookie '$cookie_name' is set<br>";
                echo "Cookie value is: " . $_COOKIE[$cookie_name];
            }
        ?>
    </body>
</html>
