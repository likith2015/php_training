<body>
    
    <?php
$se=array("likith","sai","koundinya");
$arr=[1,2,43,4,[34,4],"name"];

print_r($arr);

print_r($se);

$str="hello welcome to kakinada";
echo strlen($str);
echo "<br>";
echo str_word_count($str)."<br>";
echo strpos($str,"wel");
$n=explode(" ",$str);
print_r($n);
print_r(implode(" ",$n));
echo "<br>";
$jsonobj='{"peter":34,"likith":45}';
var_dump(json_decode($jsonobj,true));

$arr1=["likith"=>34,"welcome"=>"hyderabad"];
var_dump(json_encode($arr1));

?>

</body>