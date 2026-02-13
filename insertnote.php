<?php
$file = $_POST['filename'];

file_put_contents($file, $_POST['content']);
return header("Location:index.php");
?>