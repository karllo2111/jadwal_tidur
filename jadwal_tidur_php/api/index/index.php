<?php
header('Content-Type: application/json');

include("helper.php");

if ($_SERVER["REQUEST_METHOD"] == 'GET') {
    include("../../connect.php");

    $read = $connect->query("SELECT * FROM jadwal");
    $result = $read->fetch_all(MYSQLI_ASSOC);

   $api = response_json(200,"data diambil", $result);

} else {
   $api = response_json(405, "method tidak diizinkan");
}

echo json_encode($api);