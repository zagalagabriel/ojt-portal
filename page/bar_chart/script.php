    $mysqli = new mysqli("localhost", "root", "", "ojt");
    if($mysqli->connect_errno != 0){
        die($mysqli->connect_error);
    }
    $sql = "SELECT * FROM trainee";
    $res = $mysqli->query($sql);
    $data = [];
    
    while($row = $res->fetch_assoc()){
        array_push($data, $row);
    }
    echo json_encode($data);

    
    include __DIR__ . "/../../db.php";
    include __DIR__ . "/../../lib.php";

    $sql = "SELECT * FROM trainee";
    $res = mysqli_query($conn, $sql);
    $data = [];

    while($row = mysqli_fetch_assoc($res)){
        echo $data;
    }
    echo json_encode($data);
