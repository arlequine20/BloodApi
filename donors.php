<?php
header("Content-Type: application/json");
include "db.php";

// 🔴 DELETE DONOR (using GET for reliability)
if(isset($_GET['delete'])){

$id = $_GET['delete'];

$conn->query("DELETE FROM donors WHERE id='$id'");

echo json_encode(["status"=>"deleted"]);
exit;
}

$method = $_SERVER['REQUEST_METHOD'];

// ➕ ADD DONOR
if ($method == "POST") {

$data = json_decode(file_get_contents("php://input"), true);

$name = $data['name'];
$blood_type = $data['blood_type'];
$city = $data['city'];
$phone = $data['phone'];
$date = $data['last_donation_date'];

$sql = "INSERT INTO donors(name,blood_type,city,phone,last_donation_date)
VALUES('$name','$blood_type','$city','$phone','$date')";

if($conn->query($sql)){
echo json_encode(["status"=>"success","message"=>"Donor added"]);
}

}

// 📥 GET DONORS
elseif ($method == "GET") {

if(isset($_GET['blood_type'])){

$blood = $_GET['blood_type'];
$sql = "SELECT * FROM donors WHERE blood_type='$blood'";

}
elseif(isset($_GET['city'])){

$city = $_GET['city'];
$sql = "SELECT * FROM donors WHERE city='$city'";

}
else{

$sql = "SELECT * FROM donors";

}

$result = $conn->query($sql);

$data = [];

while($row = $result->fetch_assoc()){
$data[] = $row;
}

echo json_encode(["status"=>"success","data"=>$data]);

}
?>
