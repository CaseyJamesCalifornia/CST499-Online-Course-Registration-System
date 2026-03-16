<?php
include 'db.php';

$user_id = 1;

$sql = "SELECT courses.course_code,
courses.course_name,
courses.credits,
registrations.id

FROM registrations

JOIN courses
ON registrations.course_id = courses.id

WHERE registrations.user_id = '$user_id'";

$result = $conn->query($sql);
?>

<h2>My Classes</h2>

<table border="1">
<tr>
<th>Course</th>
<th>Name</th>
<th>Credits</th>
<th>Action</th>
</tr>

<?php while($row=$result->fetch_assoc()){ ?>

<tr>
<td><?php echo $row['course_code']; ?></td>
<td><?php echo $row['course_name']; ?></td>
<td><?php echo $row['credits']; ?></td>

<td>
<a href="delete_course.php?id=<?php echo $row['id']; ?>">Delete</a>
</td>

</tr>

<?php } ?>

</table>