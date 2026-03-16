<?php
include 'db.php';

$result = $conn->query("SELECT * FROM courses");
?>

<h2>Register for Classes</h2>

<table border="1">
<tr>
<th>Course Code</th>
<th>Course Name</th>
<th>Credits</th>
<th>Action</th>
</tr>

<?php while($row=$result->fetch_assoc()){ ?>

<tr>
<td><?php echo $row['course_code']; ?></td>
<td><?php echo $row['course_name']; ?></td>
<td><?php echo $row['credits']; ?></td>
<td>
<form action="add_course.php" method="post">
<input type="hidden" name="course_id" value="<?php echo $row['id']; ?>">
<button type="submit">Register</button>
</form>
</td>
</tr>

<?php } ?>

</table>