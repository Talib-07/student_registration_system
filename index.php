<?php
include 'db.php';

// Error show (debugging ke liye)
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Check if data आया है
if(isset($_POST['name'], $_POST['email'], $_POST['course'])) {

    // Secure input
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $course = mysqli_real_escape_string($conn, $_POST['course']);

    // Insert query
    $query = "INSERT INTO students (name, email, course) 
              VALUES ('$name', '$email', '$course')";

    if(mysqli_query($conn, $query)) {
        echo "success";
    } else {
        echo "DB Error: " . mysqli_error($conn);
    }

} else {
    echo "No Data Received";
}
?>
<title>Student Registration System</title>

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;500;700&display=swap" rel="stylesheet">

<style>
    body {
  margin: 0;
  font-family: 'Poppins', sans-serif;
  background: linear-gradient(135deg, #0f2027, #203a43, #2c5364);
  height: 100vh;
}

/* Container */
.container {
  max-width: 650px;
  margin: 20px auto;   /* pehle 40–50 tha → kam kar diya */
  padding: 18px;       /* pehle 25–30 tha → compact */
  border-radius: 18px;
  background: rgba(255,255,255,0.1);
  backdrop-filter: blur(20px);
  box-shadow: 0 8px 25px rgba(0,0,0,0.25);
  color: white;
}

/* Title */
h1 {
  text-align: center;
  font-size: 32px;
}

/* Description */
.desc {
  text-align: center;
  opacity: 0.9;
}

/* Tech */
.tech {
  text-align: center;
  margin: 15px 0;
  font-weight: 500;
}

/* Features */
.features ul {
  list-style: none;
  padding: 0;
}

.features li {
  padding: 10px;
  margin: 8px 0;
  background: rgba(255,255,255,0.1);
  border-radius: 10px;
  transition: 0.3s;
}

.features li:hover {
  transform: translateX(5px);
  background: rgba(255,255,255,0.2);
}

/* Demo Box */
.demo-box {
  margin-top: 25px;
  padding: 20px;
  border-radius: 15px;
  background: rgba(255,255,255,0.1);
}

/* Inputs */
input {
  padding: 10px;
  margin: 5px;
  border-radius: 8px;
  border: none;
  outline: none;
}

/* Buttons */
button {
  padding: 10px 15px;
  border-radius: 8px;
  border: none;
  background: #00c6ff;
  color: white;
  cursor: pointer;
  transition: 0.3s;
}

button:hover {
  background: #0072ff;
  transform: scale(1.05);
}

/* Table */
table {
  width: 100%;
  margin-top: 15px;
  border-collapse: collapse;
  border-radius: 10px;
  overflow: hidden;
}

th {
  background: rgba(0,0,0,0.5);
  color: white;
  padding: 10px;
}

td {
  background: rgba(255,255,255,0.1);
  padding: 10px;
  text-align: center;
}

/* Action button */
td button {
  background: #ff4b5c;
}

td button:hover {
  background: #ff0000;
}

/* Bottom buttons */
.buttons {
  text-align: center;
  margin-top: 20px;
}

.btn {
  padding: 12px 20px;
  margin: 10px;
  border-radius: 8px;
  text-decoration: none;
  font-weight: bold;
}

/* Primary */
.btn-primary {
  background: #00c6ff;
  color: white;
}

/* Outline */
.btn-outline {
  border: 2px solid white;
  color: white;
}

.btn-outline:hover {
  background: white;
  color: black;
}
</style>
</head>

<body>

<div class="container">

<h1>🎓 Student Registration System</h1>

<p class="desc">
A full-stack CRUD application with authentication and secure database management.
Users can add, update, and delete student records.
</p>

<div class="tech">
Tech Stack: PHP, MySQL, Bootstrap, HTML, CSS
</div>

<div class="features">
<h3>Key Features:</h3>
<ul>
<li>User Authentication (Login/Register)</li>
<li>Add, Edit, Delete Student Records</li>
<li>Secure Session Handling</li>
<li>Database Integration</li>
<li>Responsive UI</li>
</ul>
</div>

<!-- DEMO SECTION -->
<div class="demo-box">
<h3>Live Demo (Frontend Preview)</h3>

<input type="text" id="name" placeholder="Name">
<input type="email" id="email" placeholder="Email">
<input type="text" id="course" placeholder="Course">

<button onclick="addStudent()">Add</button>
<table>
<thead>
<tr>
<th>Name</th>
<th>Email</th>
<th>Course</th>
<th>Action</th>
</tr>
</thead>
<tbody id="tableBody"></tbody>
</table>
</div>

<div class="buttons">
<a href="#" class="btn btn-primary">Live Demo</a>
<a href="#" class="btn btn-outline">Source Code</a>
</div>

</div>

<script>

// ADD FUNCTION (already hai)
function addStudent() {
  let name = document.getElementById("name").value;
  let email = document.getElementById("email").value;
  let course = document.getElementById("course").value;

  if(name === "" || email === "" || course === "") {
    alert("Fill all fields");
    return;
  }

  let xhr = new XMLHttpRequest();
  xhr.open("POST", "insert.php", true);
  xhr.setRequestHeader("Content-type", "application/x-www-form-urlencoded");

  xhr.onload = function() {
    if(this.responseText === "success") {
      loadData();
    } else {
      alert("Error: " + this.responseText);
    }
  };

  xhr.send("name=" + encodeURIComponent(name) + 
         "&email=" + encodeURIComponent(email) + 
         "&course=" + encodeURIComponent(course));
}

// LOAD DATA
function loadData() {
  let xhr = new XMLHttpRequest();
  xhr.open("GET", "fetch.php", true);

  xhr.onload = function() {
    document.getElementById("tableBody").innerHTML = this.responseText;
  };

  xhr.send();
}

// ✅ DELETE FUNCTION (YAHI ADD KARNA HAI)
function deleteStudent(id) {
  let xhr = new XMLHttpRequest();
  xhr.open("GET", "delete.php?id=" + id, true);

  xhr.onload = function() {
    loadData(); // refresh table
  };

  xhr.send();
}

// Page load pe data show
window.onload = loadData;

</script>

</body>
</html>