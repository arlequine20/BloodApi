<?php

header("Content-Type: application/json");

include "db.php";

$sql = "SELECT * FROM donors 
WHERE last_donation_date < DATE_SUB(NOW(), INTERVAL 3 MONTH)";

$result = $conn->query($sql);

$data = [];

while($row = $result->fetch_assoc()){
    $data[] = $row;
}

echo json_encode([
    "status"=>"success",
    "data"=>$data
]);

?>