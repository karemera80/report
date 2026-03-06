<!DOCTYPE html>
<html>
<head>
<title>Student Report Form</title>

<style>
body{
font-family:Arial;
background:#f2f2f2;
display:flex;
justify-content:center;
align-items:center;
min-height:100vh;
margin:0;
}

form{
background:#fff;
padding:15px 20px;
border-radius:8px;
box-shadow:0 3px 10px rgba(0,0,0,0.1);
width:280px;
}

h2{
text-align:center;
margin-bottom:10px;
font-size:18px;
}

label{
font-size:13px;
font-weight:bold;
margin-top:5px;
display:block;
}

input{
width:100%;
padding:5px;
margin-top:3px;
margin-bottom:6px;
border:1px solid #ccc;
border-radius:4px;
font-size:13px;
}

.subject{
display:flex;
gap:5px;
margin-bottom:5px;
}

.subject input{
width:50%;
}

button, input[type="submit"]{
width:100%;
padding:7px;
margin-top:8px;
border:none;
border-radius:5px;
background:#4CAF50;
color:white;
font-size:13px;
cursor:pointer;
}

button{
background:#2196F3;
}

</style>
</head>

<body>

<form method="POST" action="insert.php">

<h2>Student Report</h2>

<label>Student Name</label>
<input type="text" name="student_name" required>

<label>Class</label>
<input type="text" name="class" required>

<label>Term</label>
<input type="text" name="term" required>

<label>Kinyarwanda</label>
<div class="subject">
<input type="number" name="kinyT" placeholder="Test" min="0" max="50" required>
<input type="number" name="kinyE" placeholder="Exam" min="0" max="50" required>
</div>

<label>English</label>
<div class="subject">
<input type="number" name="engT" placeholder="Test" min="0" max="50" required>
<input type="number" name="engE" placeholder="Exam" min="0" max="50" required>
</div>

<label>PHP</label>
<div class="subject">
<input type="number" name="phpT" placeholder="Test" min="0" max="50" required>
<input type="number" name="phpE" placeholder="Exam" min="0" max="50" required>
</div>

<label>Node</label>
<div class="subject">
<input type="number" name="nodeT" placeholder="Test" min="0" max="50" required>
<input type="number" name="nodeE" placeholder="Exam" min="0" max="50" required>
</div>

<label>JavaScript</label>
<div class="subject">
<input type="number" name="jsT" placeholder="Test" min="0" max="50" required>
<input type="number" name="jsE" placeholder="Exam" min="0" max="50" required>
</div>

<label>Conduct</label>
<input type="number" name="conduct" min="0" max="40" required>

<input type="submit" value="Save Report">



</form>

</body>
</html>