<?php
$students=[
["name"=>"Ananya","roll_no"=>"23CS001","marks"=>["Web Design and Development"=>95,"Data Structures"=>92,"Database Management Systems"=>94,"Operating Systems"=>91,"Computer Networks"=>93]],
["name"=>"Rahul","roll_no"=>"23CS002","marks"=>["Web Design and Development"=>88,"Data Structures"=>92,"Database Management Systems"=>82,"Operating Systems"=>79,"Computer Networks"=>69]],
["name"=>"Priya","roll_no"=>"23CS003","marks"=>["Web Design and Development"=>90,"Data Structures"=>85,"Database Management Systems"=>94,"Operating Systems"=>91,"Computer Networks"=>93]],
["name"=>"Kavin","roll_no"=>"23CS004","marks"=>["Web Design and Development"=>78,"Data Structures"=>80,"Database Management Systems"=>75,"Operating Systems"=>82,"Computer Networks"=>83]],
["name"=>"Meena","roll_no"=>"23CS005","marks"=>["Web Design and Development"=>75,"Data Structures"=>79,"Database Management Systems"=>76,"Operating Systems"=>78,"Computer Networks"=>79]]
];
$subjects=array_keys($students[0]["marks"]);
function getGrade($average){
if($average>=90)return "A+";
if($average>=80)return "A";
if($average>=70)return "B+";
if($average>=60)return "B";
if($average>=50)return "C";
return "F";
}
$subjectTotals=array_fill_keys($subjects,0);
$subjectToppers=[];
$overallTopper="";
$highestAverage=0;
foreach($students as $student){
$total=array_sum($student["marks"]);
$average=$total/count($student["marks"]);
foreach($student["marks"] as $subject=>$mark){
$subjectTotals[$subject]+=$mark;
if(!isset($subjectToppers[$subject])||$mark>$subjectToppers[$subject]["mark"]){
$subjectToppers[$subject]=["name"=>$student["name"],"mark"=>$mark];
}
}
if($average>$highestAverage){
$highestAverage=$average;
$overallTopper=$student["name"];
}
}
$classAverage=array_sum($subjectTotals)/(count($students)*count($subjects));
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width,initial-scale=1.0">
<link rel="stylesheet" href="style.css">
</head>
<body>
<header>
<h1>Student Performance Analysis</h1>
</header>
<main>
<section class="summary">
<div class="card"><h3>Total Students</h3><p><?=count($students)?></p></div>
<div class="card"><h3>Total Subjects</h3><p><?=count($subjects)?></p></div>
<div class="card"><h3>Class Average</h3><p><?=number_format($classAverage,2)?></p></div>
<div class="card"><h3>Overall Topper</h3><p><?=$overallTopper?></p></div>
</section>
<section>
<h2>Student Performance Report</h2>
<div class="table-container">
<table>
<tr><th>Roll No</th><th>Student Name</th><?php foreach($subjects as $subject): ?><th><?=htmlspecialchars($subject)?></th><?php endforeach; ?><th>Total</th><th>Average</th><th>Grade</th></tr>
<?php foreach($students as $student): $total=array_sum($student["marks"]);$average=$total/count($student["marks"]); ?>
<tr>
<td><?=htmlspecialchars($student["roll_no"])?></td>
<td><?=htmlspecialchars($student["name"])?></td>
<?php foreach($subjects as $subject): ?><td><?=$student["marks"][$subject]?></td><?php endforeach; ?>
<td><?=$total?></td>
<td><?=number_format($average,2)?></td>
<td><span class="grade"><?=getGrade($average)?></span></td>
</tr>
<?php endforeach; ?>
</table>
</div>
</section>
<section>
<h2>Subject-wise Class Average</h2>
<div class="table-container">
<table>
<tr><th>Subject</th><th>Class Average</th><th>Topper</th><th>Highest Mark</th></tr>
<?php foreach($subjects as $subject): ?>
<tr>
<td><?=htmlspecialchars($subject)?></td>
<td><?=number_format($subjectTotals[$subject]/count($students),2)?></td>
<td><?=$subjectToppers[$subject]["name"]?></td>
<td><?=$subjectToppers[$subject]["mark"]?></td>
</tr>
<?php endforeach; ?>
</table>
</div>
</section>
<section class="topper">
<h2>Overall Performance</h2>
<p><strong>Overall Topper:</strong> <?=$overallTopper?></p>
<p><strong>Average:</strong> <?=number_format($highestAverage,2)?></p>
<p><strong>Grade:</strong> <?=getGrade($highestAverage)?></p>
</section>
</main>
<footer>
<p>CS23C10 – Web Design and Development | Unit II Practical Assignment</p>
<p>Task 1: Student Performance Analysis Using Multidimensional Arrays</p>
</footer>
</body>
</html>