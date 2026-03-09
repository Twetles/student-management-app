<?php
require_once "../models/Student.php";

$student = new Student();
$students = $student->getStudents();
?>

<h2>Students</h2>

<a href="create_student.php">Add Student</a>

<table border="1">

<tr>
<th>ID</th>
<th>Name</th>
<th>Email</th>
<th>Delete</th>
</tr>

<?php while($row = $students->fetch_assoc()): ?>

<tr>

<td><?php echo $row['id']; ?></td>

<td><?php echo $row['student_name']; ?></td>

<td><?php echo $row['student_email']; ?></td>

<td>
<a href="../controllers/StudentController.php?delete=<?php echo $row['id']; ?>">
Delete
</a>
</td>

</tr>

<?php endwhile; ?>

</table>