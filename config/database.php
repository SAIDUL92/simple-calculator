<?php
$server_name = 'localhost';
$user_name = 'root';
$password = '';
$db_name = 'school';

$connect = new mysqli($server_name, $user_name, $password, $db_name);

if ($connect->connect_errno) {
    die('connection failed: ' . $connect->connect_error);
}


if ($_SERVER["REQUEST_METHOD"] === 'POST') {
    if (isset($_POST['expression'])) {

        $expression = $_POST['expression'];
        $result = eval ('return ' . $expression . ';');
        $sql = "insert into calculator_history (expression,result) values('$expression',$result);";

        if ($connect->query($sql) === true) {
            echo "✅ Student added successfully!";
        } else {
            echo "❌ Error: " . $sql . "<br>" . $connect->error;
        }
    }
}





$connect->close();
?>