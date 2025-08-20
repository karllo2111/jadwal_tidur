    <?php
    header('Content-Type: application/json');

    include("helper.php");

    if ($_SERVER["REQUEST_METHOD"] == 'DELETE') {
        include("../../connect.php");


        if (isset($_GET['id'])) {
            if ($_GET['id'] !== "") {
                $id = $_GET['id'];

                $search_id = $connect->query("SELECT * FROM jadwal WHERE id = '$id'");
                $jadwal = $search_id->fetch_assoc();

                if ($jadwal == null) {
                    $api = response_json(404, "id not found");
                } else {
                    $delete = $connect->query("DELETE FROM jadwal WHERE id='$id'");

                    $api = response_json(200, "jadwal dihapus");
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