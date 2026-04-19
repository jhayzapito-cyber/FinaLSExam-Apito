<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>CRUD Operations</title>
<link rel="stylesheet" href="Final.css">
</head>

<body>

<nav class="navbar">
    <img src="Logo.png" id="logo" onclick="showSection('home')">

    <button class="navbarbuttons" onclick="showSection('create')">Create</button>
    <button class="navbarbuttons" onclick="showSection('read')">Read</button>
    <button class="navbarbuttons" onclick="showSection('update')">Update</button>
    <button class="navbarbuttons" onclick="showSection('delete')">Delete</button>
</nav>

<!-- HOME -->
<section id="home" class="homecontent"> 
    <h1 class="splash">Welcome to Student Management System</h1>
    <h2 class="splash">A Project in Integrative Programming Technologies</h2>
</section>

<!-- CREATE -->
<section id="create" class="content">
<h1 class="contenttitle">Insert New Student</h1>

<form id="createForm">
    <label class="label">Student ID</label>
    <input type="text" id="id" class="field" required><br>

    <label class="label">Surname</label>
    <input type="text" id="surname" class="field"><br>

    <label class="label">Name</label>
    <input type="text" id="name" class="field"><br>

    <label class="label">Middle Name</label>
    <input type="text" id="middlename" class="field"><br>

    <label class="label">Address</label>
    <input type="text" id="address" class="field"><br>

    <label class="label">Contact</label>
    <input type="text" id="contact" class="field"><br>

    <div id="btncontainer">
        <button type="button" id="clrbtn" class="btns">Clear</button>
        <button type="button" class="btns" onclick="saveStudent()">Save</button>
    </div>
</form>
</section>

<!-- READ -->
<section id="read" class="content">
<h1 class="contenttitle">Student List</h1>
<div id="studentList"></div>
</section>

<!-- UPDATE -->
<section id="update" class="content">
<h1 class="contenttitle">Update Student</h1>

<input type="text" id="searchID" placeholder="Enter Student ID" class="field">
<button onclick="searchStudent()" class="btns">Search</button>

<form id="updateForm" style="display:none;">
    <label class="label">Student ID</label>
    <input type="text" id="u_id" class="field" readonly><br>

    <label class="label">Surname</label>
    <input type="text" id="u_surname" class="field"><br>

    <label class="label">Name</label>
    <input type="text" id="u_name" class="field"><br>

    <label class="label">Middle Name</label>
    <input type="text" id="u_middlename" class="field"><br>

    <label class="label">Address</label>
    <input type="text" id="u_address" class="field"><br>

    <label class="label">Contact</label>
    <input type="text" id="u_contact" class="field"><br>

    <button type="button" class="btns" onclick="updateStudent()">Update</button>
</form>
</section>

<!-- DELETE -->
<section id="delete" class="content">
<h1 class="contenttitle">Delete Student</h1>

<input type="text" id="deleteID" placeholder="Enter Student ID" class="field">
<button onclick="searchDelete()" class="btns">Search</button>

<div id="deleteInfo"></div>
<button id="deleteBtn" class="btns" style="display:none;" onclick="deleteStudent()">Delete</button>
</section>

<script src="Final.js"></script>
</body>
</html>