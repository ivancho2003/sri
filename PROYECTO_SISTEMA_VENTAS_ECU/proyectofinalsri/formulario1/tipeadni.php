<?php



if (!empty($_POST['dni'])) {$dni=$_POST['dni'];}


$ch = curl_init();
curl_setopt($ch, CURLOPT_URL, 'https://api.apis.net.pe/v1/dni?numero='.$dni); 
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true); 
curl_setopt($ch, CURLOPT_HEADER, 0); 
$data2 = curl_exec($ch); 
curl_close($ch); 

echo json_encode($data2);


?>