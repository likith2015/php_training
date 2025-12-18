
<?php
$con = mysqli_connect("localhost", "root", "", "training");
$sql = "SELECT * FROM users";
$result = mysqli_query($con, $sql);
$handle = fopen('data.csv', 'w');

$headersWritten = false;
while ($row = mysqli_fetch_assoc($result)) {
    if (!$headersWritten) {
         unset($row['id']);
        fputcsv($handle, array_keys($row)); // write headers from keys
        $headersWritten = true;
    }
    unset($row['id']);
    fputcsv($handle, $row); // write data
}

fclose($handle);
mysqli_close($con);
 
header('Content-Type: text/csv');
header('Content-Disposition: attachment; filename="data.csv"');
readfile("data.csv");
exit;

?>