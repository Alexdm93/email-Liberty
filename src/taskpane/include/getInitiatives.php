<?php

$client = $_GET['c'];

$curl = curl_init();

curl_setopt_array($curl, array(
  CURLOPT_URL => 'https://email.templet.io/admin/include/getInitiatives.php?client='.$client,
  CURLOPT_RETURNTRANSFER => true,
  CURLOPT_ENCODING => '',
  CURLOPT_MAXREDIRS => 10,
  CURLOPT_TIMEOUT => 0,
  CURLOPT_FOLLOWLOCATION => true,
  CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
  CURLOPT_CUSTOMREQUEST => 'GET',
));

$response = curl_exec($curl);

curl_close($curl);

$response = json_decode($response, true);

foreach ($response as $key => $row) {
    $aux[$key] = $row['initiative'];
}

array_multisort($aux, SORT_ASC, $response);

echo json_encode($response);

?>