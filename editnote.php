<?php
$file = $_POST['editfilename'];

$response = file_get_contents($file);
echo $response;
?>