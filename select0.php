<?php
include "connect.php";

$sql = "SELECT 
course.courseID,
course.course_name,
course.course_credite,
register_detail.grade
FROM register
JOIN register_detail ON register.RegisID = register_detail.RegisID
JOIN course ON register_detail.courseID = course.courseID";

$result = $conn->query($sql);
?>

<h4>ภาคการศึกษาที่ 1/2564</h4>

<table border="1">


<th>รหัสวิชา</th>
<th>ชื่อวิชา</th>
<th>หน่วยกิต</th>
<th>เกรด</th>


<?php
while($row = $result->fetch_assoc()){
echo "<tr>";
echo "<td>".$row['courseID']."</td>";
echo "<td>".$row['course_name']."</td>";
echo "<td>".$row['course_credite']."</td>";
echo "<td>".$row['grade']."</td>";
echo "</tr>";
}
?>

</table>