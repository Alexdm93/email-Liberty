<?php

$client     = $_GET['c'];
$initiative = $_GET['i'];
$email      = $_GET['e'];


$file = 'https://email.templet.io/emails/'.$client."/".$initiative."/".$email;

$content = file_get_contents($file);

echo $content;

?>