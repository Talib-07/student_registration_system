<?php
include 'db.php';

$result = mysqli_query($conn, "SELECT * FROM students");

while($row = mysqli_fetch_assoc($result)) {
    echo "<tr>
            <td>{$row['name']}</td>
            <td>{$row['email']}</td>
            <td>{$row['course']}</td>
            <td>
              <button onclick='deleteStudent({$row['id']})'>Delete</button>
            </td>
          </tr>";
}
?>