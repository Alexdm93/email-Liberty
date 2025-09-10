<?php

//Exclude Clients
$fileClients = '../clientExclude.json';

$data = @file_get_contents($fileClients);
$data = json_decode($data);

$excludeClients = array();

if($data){
    foreach($data as $exclude){
        $excludeClients[] = array(
            'client'  => $exclude->client,
        );
    }
}

$curl = curl_init();

curl_setopt_array($curl, array(
    CURLOPT_URL => 'https://email.templet.io/admin/include/getClients.php',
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
$clients = json_decode($response, true);

foreach ($clients as $key => $row) {
    $aux[$key] = $row['client'];
}

array_multisort($aux, SORT_ASC, $clients);

// print_r(array_values($excludeClients));
// echo "<br>";
// echo "<br>";

$clientList = array();

//Check all clients for know if this is exclude
foreach($clients as $client){    
    if(in_array($client['client'], array_column($excludeClients, 'client'))){
        $clientList[] = array(
            'client'  => $client['client'],
            'status'  => '0'
        );
    } else {
        $clientList[] = array(
            'client'  => $client['client'],
            'status'  => '1'
        );
    }
}

echo json_encode($clientList);

?>