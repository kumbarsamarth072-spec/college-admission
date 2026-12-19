<?php
require __DIR__.'/bootstrap.php';
$id=$_SESSION['application_id']??'';
$kind='photo';
require __DIR__.'/serve-document.php';
