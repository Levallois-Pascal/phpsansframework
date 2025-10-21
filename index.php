<!DOCTYPE html>
<html>
<head>
   <title>Demo</title>
   <style>
      body {
         display: grid; 
         place-items:center; 
         height: 100vh; 
         margin:0; 
         font-family:sans-serif;
      }
   </style>
</head>
<body>
<?php
$bookName = "Dark Matter";
$isRead = true;

if ($isRead) {
   $message = "You have read $bookName.";
} else {
   $message = "You have NOT read $bookName.";
}    
?>
   <h1>
   <?= $message; ?>
   </h1>
</body>
</html>

