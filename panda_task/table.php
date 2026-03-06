<?php
include 'conn.php';

$select = "SELECT * FROM report ORDER BY total_marks DESC";
$query = mysqli_query($conn,$select);

$row = mysqli_fetch_assoc($query);

// Determine decision
$decision = "";
if($row['conduct'] < 20){
    $decision = "Elsewhere";
} elseif($row['percentage'] >= 70){
    $decision = "Promoted";
} else {
    $decision = "Repeat";
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Student Report</title>

<style>
body{
    font-family: Arial, sans-serif;
    background: #f4f4f9;
    padding: 30px;
    display: flex;
    justify-content: center;
}

.report-container{
    background: white;
    padding: 30px;
    border-radius: 10px;
    box-shadow: 0 4px 15px rgba(0,0,0,0.1);
    width: 90%;
    max-width: 900px;
}

h1{
    text-align: center;
    color: #4CAF50;
}

.student-info{
    display: flex;
    justify-content: space-between;
    margin-bottom: 20px;
    font-weight: bold;
    flex-wrap: wrap;
}

table{
    width: 100%;
    border-collapse: collapse;
    margin-bottom: 20px;
}

th, td{
    border: 1px solid #ccc;
    padding: 12px;
    text-align: center;
}

th{
    background: #4CAF50;
    color: white;
}

tr:nth-child(even){
    background: #f2f2f2;
}

tfoot td{
    font-weight: bold;
    background: #e8f5e9;
}

.decision-section{
    margin-top: 20px;
    font-weight: bold;
}

.signature{
    margin-top: 50px;
    text-align: right;
}

.signature span{
    display: inline-block;
    border-top: 1px solid #000;
    padding-top: 5px;
    font-weight: normal;
}
</style>
</head>

<body>

<div class="report-container">

<h1>Student Report</h1>

<div class="student-info">
    <span>Student Name: <?php echo $row['student_name']; ?></span>
    <span>Class: <?php echo $row['class']; ?></span>
    <span>Term: <?php echo $row['term']; ?></span>
    <span>Conduct: <?php echo $row['conduct']; ?></span>
</div>

<table>
<thead>
<tr>
<th>Subject</th>
<th>Max Test</th>
<th>Max Exam</th>
<th>Test</th>
<th>Exam</th>
<th>Decision</th>
</tr>
</thead>

<tbody>
<tr>
<td>Kinyarwanda</td>
<td>50</td>
<td>50</td>
<td><?php echo $row['kinyT']; ?></td>
<td><?php echo $row['kinyE']; ?></td>
<td><?php echo $decision; ?></td>
</tr>

<tr>
<td>English</td>
<td>50</td>
<td>50</td>
<td><?php echo $row['engT']; ?></td>
<td><?php echo $row['engE']; ?></td>
<td><?php echo $decision; ?></td>
</tr>

<tr>
<td>PHP</td>
<td>50</td>
<td>50</td>
<td><?php echo $row['phpT']; ?></td>
<td><?php echo $row['phpE']; ?></td>
<td><?php echo $decision; ?></td>
</tr>

<tr>
<td>Node</td>
<td>50</td>
<td>50</td>
<td><?php echo $row['nodeT']; ?></td>
<td><?php echo $row['nodeE']; ?></td>
<td><?php echo $decision; ?></td>
</tr>

<tr>
<td>JavaScript</td>
<td>50</td>
<td>50</td>
<td><?php echo $row['jsT']; ?></td>
<td><?php echo $row['jsE']; ?></td>
<td><?php echo $decision; ?></td>
</tr>
</tbody>

<tfoot>
<tr>
<td>Total</td>
<td>250</td>
<td>250</td>
<td><?php echo $row['total_test']; ?>/250</td>
<td><?php echo $row['total_exam']; ?>/250</td>
<td><?php echo $decision; ?></td>
</tr>

<tr>
<td colspan="3">Percentage</td>
<td colspan="2"><?php echo $row['percentage']; ?>%</td>
<td><?php echo $decision; ?></td>
</tr>

<tr>
<td colspan="3">Position</td>
<td colspan="2">1</td>
<td><?php echo $decision; ?></td>
</tr>
</tfoot>
</table>

<!-- Head Teacher Signature -->
<div class="signature">
    <span>Head Teacher Signature</span>
</div>

</div>

</body>
</html>