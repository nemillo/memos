<?php
{
  if(file_exists($_POST["removeNoteID"]))
  {
   unlink($_POST["removeNoteID"]);
   echo 'File Deleted';
   return header("Location:index.php");
  }
 }

 ?>