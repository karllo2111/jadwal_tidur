<?php
header('Content-Type: application/json');

include("helper.php");

if ($_SERVER["REQUEST_METHOD"] == 'PUT') {
    include("../../connect.php");


    if (isset($_GET['id'])) {
        if ($_GET['id'] != "") {
            $id = $_GET['id'];

            $search_id = $connect->query("SELECT * FROM jadwal WHERE id = '$id'");
            $jadwal = $search_id->fetch_assoc();

            if ($jadwal == null) {
                $api = response_json(404, "id not found");
            } else {
                $input = json_decode(file_get_contents("php://input"));

                $hari = $input->hari;
                $alasan_tidur = $input->alasan_tidur;
                $waktu_tidur = $input->waktu_tidur;

                if ($hari == "" || $waktu_tidur == "" || $alasan_tidur == "") {
                    $api = response_json(400, "content not null");
                } else {
                    $update = $connect->query("UPDATE jadwal SET hari = '$hari', waktu_tidur = '$waktu_tidur', alasan_tidur = '$alasan_tidur' WHERE id  = '$id'");
                    $api = response_json(200, " update Berhasil");
                }
            }
        } else {
            $api = response_json(400, "id not null");
        }
    } else {
        $api = response_json(400, "id not inputted yet");
    }
} else {
    $api = response_json(405, "method not allowed");
}

echo json_encode($api);