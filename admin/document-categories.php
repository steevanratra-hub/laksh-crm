<?php

require_once "../config/config.php";
require_once "../config/auth.php";

include "../includes/header.php";

/*
--------------------------------------------------------
CREATE TABLE (Run once)

CREATE TABLE document_categories(

id INT AUTO_INCREMENT PRIMARY KEY,

category_name VARCHAR(100) NOT NULL UNIQUE,

description TEXT,

status ENUM('Active','Inactive') DEFAULT 'Active',

created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP

);

--------------------------------------------------------
*/

if(isset($_POST['save_category'])){

    $category_name = trim($_POST['category_name']);
    $description   = trim($_POST['description']);
    $status        = $_POST['status'];

    $check = $conn->prepare("SELECT id FROM document_categories WHERE category_name=?");
    $check->bind_param("s",$category_name);
    $check->execute();
    $check->store_result();

    if($check->num_rows>0){

        $error="Category already exists.";

    }else{

        $stmt=$conn->prepare("INSERT INTO document_categories(category_name,description,status) VALUES(?,?,?)");
        $stmt->bind_param("sss",$category_name,$description,$status);

        if($stmt->execute()){

            header("Location: document-categories.php?success=1");
            exit;

        }else{

            $error="Unable to save category.";

        }

    }

}

$result=$conn->query("SELECT * FROM document_categories ORDER BY id DESC");

?>

<div class="wrapper">

<?php include "../includes/sidebar.php"; ?>

<div class="main">

<?php include "../includes/topbar.php"; ?>

<div class="content">

<h2>Document Categories</h2>

<?php

if(isset($_GET['success'])){

?>

<div
style="
background:#d1fae5;
padding:15px;
border-radius:10px;
margin-bottom:20px;
color:#065f46;
font-weight:600;
">

✅ Category Saved Successfully.

</div>

<?php } ?>

<?php

if(isset($error)){

?>

<div
style="
background:#fee2e2;
padding:15px;
border-radius:10px;
margin-bottom:20px;
color:#991b1b;
font-weight:600;
">

<?= $error; ?>

</div>

<?php } ?>

<div class="card">

<h3>Add New Category</h3>

<form method="POST">

<div class="form-group">

<label>Category Name</label>

<input
type="text"
name="category_name"
class="form-control"
placeholder="Enter Category Name"
required>

</div>

<div class="form-group">

<label>Description</label>

<textarea
name="description"
class="form-control"
rows="4"
placeholder="Description"></textarea>

</div>

<div class="form-group">

<label>Status</label>

<select
name="status"
class="form-control">

<option value="Active">

Active

</option>

<option value="Inactive">

Inactive

</option>

</select>

</div>

<button
type="submit"
name="save_category"
class="btn">

Save Category

</button>

</form>

</div>

<br><br>

<div class="card">

<h3>All Categories</h3>

<input
type="text"
id="searchBox"
class="form-control"
placeholder="Search Category..."
style="margin-bottom:20px;">

<table
class="table"
id="categoryTable">

<thead>

<tr>

<th>ID</th>

<th>Category</th>

<th>Description</th>

<th>Status</th>

<th>Created</th>

<th>Action</th>

</tr>

</thead>

<tbody>
    <?php while($row = $result->fetch_assoc()){ ?>

<tr>

<td><?= $row['id']; ?></td>

<td><?= htmlspecialchars($row['category_name']); ?></td>

<td><?= htmlspecialchars($row['description']); ?></td>

<td>

<?php

if($row['status']=="Active"){

    echo '<span class="badge bg-success">Active</span>';

}else{

    echo '<span class="badge bg-danger">Inactive</span>';

}

?>

</td>

<td><?= date("d M Y",strtotime($row['created_at'])); ?></td>

<td>

<a
href="edit-document-category.php?id=<?= $row['id']; ?>"
class="btn btn-primary btn-sm">

Edit

</a>

<a
href="delete-document-category.php?id=<?= $row['id']; ?>"
class="btn btn-danger btn-sm"
onclick="return confirm('Delete this category?')">

Delete

</a>

</td>

</tr>

<?php } ?>

</tbody>

</table>

</div>

</div>

</div>

</div>

<?php include "../includes/footer.php"; ?>

<style>

.card{

background:#fff;

padding:25px;

border-radius:12px;

box-shadow:0 3px 10px rgba(0,0,0,.08);

margin-bottom:20px;

}

.form-group{

margin-bottom:18px;

}

.form-control{

width:100%;

padding:12px;

border:1px solid #ddd;

border-radius:8px;

font-size:14px;

}

.btn{

background:#2563eb;

color:#fff;

padding:10px 18px;

border:none;

border-radius:8px;

cursor:pointer;

text-decoration:none;

display:inline-block;

}

.btn:hover{

opacity:.9;

}

.table{

width:100%;

border-collapse:collapse;

}

.table th{

background:#2563eb;

color:#fff;

padding:12px;

}

.table td{

padding:12px;

border-bottom:1px solid #eee;

}

.bg-success{

background:#22c55e;

color:#fff;

padding:5px 10px;

border-radius:20px;

font-size:12px;

}

.bg-danger{

background:#ef4444;

color:#fff;

padding:5px 10px;

border-radius:20px;

font-size:12px;

}

.btn-primary{

background:#2563eb;

padding:7px 12px;

border-radius:6px;

color:#fff;

text-decoration:none;

}

.btn-danger{

background:#dc2626;

padding:7px 12px;

border-radius:6px;

color:#fff;

text-decoration:none;

margin-left:5px;

}

</style>

<script>

document.getElementById("searchBox").addEventListener("keyup",function(){

let value=this.value.toLowerCase();

let rows=document.querySelectorAll("#categoryTable tbody tr");

rows.forEach(function(row){

row.style.display=row.innerText.toLowerCase().indexOf(value)>-1 ? "" : "none";

});

});

</script>

</body>

</html>