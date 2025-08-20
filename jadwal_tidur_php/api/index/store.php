<?php
header('Content-Type: application/json');

include('helper.php');

if ($_SERVER["REQUEST_METHOD"] == 'POST') {
    include("../../connect.php");

    $input = json_decode(file_get_contents("php://input"));
    
    $hari = $input->hari;
    $alasan_tidur = $input->alasan_tidur;
    $waktu_tidur = $input->waktu_tidur;

    if ($nama == "" || $guru == "" || $jam == "") {
        $array_api = response_json(400, "content not null");
    } else {
        $store = $connect->query("INSERT INTO jadwal (hari, alasan_tidur, waktu_tidur) VALUES ('$hari', '$alasan_tidur', '$waktu_tidur')");
        $fetch = $store->fetch_assoc();
        $array_api = response_json(200, "Berhasil");
    }
} else {
    $array_api = response_json(405, 'Method not allowed');
}

echo json_encode($array_api);