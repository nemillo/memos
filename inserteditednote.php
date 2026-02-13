<?php
$file = $_POST['filename'];

file_put_contents($file, $_POST['editcontent']);
return header("Location:index.php");
?>