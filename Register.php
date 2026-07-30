<html>
<head>
<title>Registration</title>
<style>
body{background:lavender;font-family:Arial}
.box{width:450px;margin:30px auto;background:white;padding:20px;border-radius:10px}
h2{text-align:center;color:plum}
input,select{width:100%;padding:8px;margin:5px 0 10px}
input[type=submit]{background:violet;color:white;border:none;padding:10px}
table{width:100%}
</style>
</head>
<body>
<div class="box">
<h2>Event Registration Form</h2>
<form method="post">
<label>Name</label>
<input type="text" name="name" required>
<label>Register Number</label>
<input type="text" name="regno" required>
<label>Department</label>
<select name="department">
<option>B.Sc Computer Science</option>
<option>B.Sc Information Technology</option>
<option>BCA</option>
<option>B.Com</option>
</select>
<label>Year</label>
<select name="year">
<option>I Year</option>
<option>II Year</option>
<option>III Year</option>
</select>
<label>College Name</label>
<input type="text" name="college" required>
<label>Event</label>
<select name="event">
<option>Paper Presentation</option>
<option>Project Presentation</option>
<option>Web Designing</option>
<option>Debugging</option>
<option>Technical Quiz</option>
</select>
<label>Age</label>
<input type="number" name="age"
       min="18"
       max="30"
       required>
<label>Phone</label>
<input type="text" name="phone" required>
<label>Email</label>
<input type="email" name="mail" required>
<input type="submit" name="submit" value="Submit Registration">
</form>
<?php
if(isset($_POST["submit"]))
{
echo "<h2>Registration Completed</h2>";
echo "Name: ".$_POST["name"]."<br>";
echo "Register Number: ".$_POST["regno"]."<br>";
echo "Department: ".$_POST["department"]."<br>";
echo "Year: ".$_POST["year"]."<br>";
echo "College: ".$_POST["college"]."<br>";
echo "Event: ".$_POST["event"]."<br>";
echo "Phone: ".$_POST["phone"]."<br>";
echo "Email: ".$_POST["mail"];
}
?>
</div>
</body>
</html>