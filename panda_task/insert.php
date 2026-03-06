<?php
include "conn.php";

if(isset($_POST['student_name'], $_POST['term'], $_POST['class'])) {

    // Sanitize inputs
    $student_name = mysqli_real_escape_string($conn, $_POST['student_name']);
    $class = mysqli_real_escape_string($conn, $_POST['class']);
    $term = mysqli_real_escape_string($conn, $_POST['term']);

    $kinyT = (int)$_POST['kinyT'];
    $kinyE = (int)$_POST['kinyE'];
    $engT = (int)$_POST['engT'];
    $engE = (int)$_POST['engE'];
    $phpT = (int)$_POST['phpT'];
    $phpE = (int)$_POST['phpE'];
    $nodeT = (int)$_POST['nodeT'];
    $nodeE = (int)$_POST['nodeE'];
    $jsT = (int)$_POST['jsT'];
    $jsE = (int)$_POST['jsE'];
    $conduct = (int)$_POST['conduct'];

    // Calculate totals
    $total_test = $kinyT + $engT + $phpT + $nodeT + $jsT;
    $total_exam = $kinyE + $engE + $phpE + $nodeE + $jsE;
    $total_marks = $total_test + $total_exam;
    $percentage = ($total_marks * 100) / 500; // Assuming max total 500
    $position = 0; // Set default, can be updated later

    // Prepare SQL query with all fields matching your table
    $sql = "INSERT INTO report
        (student_name, class, term, kinyT, kinyE, engT, engE, phpT, phpE, nodeT, nodeE, jsT, jsE, total_test, total_exam, total_marks, percentage, position)
        VALUES
        ('$student_name', '$class', '$term', $kinyT, $kinyE, $engT, $engE, $phpT, $phpE, $nodeT, $nodeE, $jsT, $jsE, $total_test, $total_exam, $total_marks, $percentage, $position)";

    if(mysqli_query($conn, $sql)) {
        echo "✅";
    } else {
        echo "❌ Error: " . mysqli_error($conn);
    }

} else {
    echo "❌ Missing required form data!";
}
?>


<!DOCTYPE html>
<html>
<head>
<title>Styled Button</title>

<style>
button{
    background-color:#007bff;
    color:white;
    padding:12px 25px;
    font-size:16px;
    border:none;
    border-radius:8px;
    cursor:pointer;
    transition:0.3s;
}

button:hover{
    background-color:#0056b3;
    transform:scale(1.05);
}
</style>

</head>
<body>

<button type="button" onclick="window.location.href='table.php'">
View Report
</button>

</body>
</html>