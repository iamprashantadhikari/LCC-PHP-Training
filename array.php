<?php
$arr = ["ram", "shyam", "hari", "gita", "sita"];

$arr2 = [
    "name" => "ram",
    "age" => 20,
    "address" => "butwal"
];

$arr3 =[];

// echo $arr[0];
//loops
// foreach ($arr as $value) {
//     echo $value . "<br>";
// }

foreach($arr2 as $key => $value) {
    // echo $key . " : " . $value . "<br>";
    $arr3[$key] = $value;
}

foreach($arr3 as $key => $value) {
     echo $key . " : " . $value . "<br>";

}

$i = 0;
while($i < 10) {
    echo $i . "<br>";
    $i++;
}

?>