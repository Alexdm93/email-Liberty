<?php

$excludeString = $_POST['exclude'];

$fileDir = '../';
$excludeList = array();
$excludeFile = $fileDir.'clientExclude.json';
$data = file_get_contents($excludeFile);
$data = json_decode($data);

$update = false;

$clientsExclude = json_decode($excludeString);

foreach ($clientsExclude as $content) {
	$excludeList[] =  array(
		'client'  => $content->client,
	);
}


$excludeString = json_encode($excludeList);
file_put_contents($excludeFile, $excludeString);

?>
