<?php
require_once "../config/config.php";
require_once "../config/auth.php";
include "../includes/header.php";

$search = "";

if(isset($_GET['search'])){
    $search = trim($_GET['search']);
}

if($search!=""){

    $stmt = $conn->prepare("
        SELECT *
        FROM documents_master
        WHERE
            document_name LIKE ?
            OR document_code LIKE ?
        ORDER BY sort_order ASC,id ASC
    ");

    $keyword="%".$search."%";

    $stmt->bind_param(
        "ss",
        $keyword,
        $keyword
    );

    $stmt->execute();

    $result=$stmt->get_result();

}else{

    $result=$conn->query("
        SELECT *
        FROM documents_master
        ORDER BY sort_order ASC,id ASC
    ");

}

?>

<div class="wrapper">

<?php include("../includes/sidebar.php"); ?>

<div class="main">

<?php include("../includes/topbar.php"); ?>

<div class="content">

<h2>Document Master</h2>

<?php

if(isset($_GET['success'])){

echo "<div style='background:#d1fae5;
color:#065f46;
padding:15px;
border-radius:8px;
margin-bottom:20px;'>

✅ Document Added Successfully.

</div>";

}

if(isset($_GET['updated'])){

echo "<div style='background:#dbeafe;
color:#1e40af;
padding:15px;
border-radius:8px;
margin-bottom:20px;'>

✏️ Document Updated Successfully.

</div>";

}

if(isset($_GET['deleted'])){

echo "<div style='background:#fee2e2;
color:#991b1b;
padding:15px;
border-radius:8px;
margin-bottom:20px;'>

🗑 Document Deleted Successfully.

</div>";

}

?>

<form
method="GET"
style="display:flex;
gap:10px;
margin-bottom:20px;">

<input
type="text"
name="search"
class="form-control"
placeholder="Search Document"
value="<?= htmlspecialchars($search); ?>">

<button class="btn">

Search

</button>

<a
href="document-master.php"
class="btn-sm view">

Reset

</a>

</form>

<div
style="
background:#fff;
padding:25px;
border-radius:12px;
box-shadow:0 5px 18px rgba(0,0,0,.08);
margin-bottom:25px;
">

<h3
style="
margin-bottom:20px;
">

<?= isset($_GET['edit']) ? "Edit Document" : "Add New Document"; ?>

</h3>

<?php

$edit=array(
"id"=>"",
"document_code"=>"",
"document_name"=>"",
"is_required"=>1,
"status"=>"Active",
"sort_order"=>0
);

if(isset($_GET['edit'])){

$id=(int)$_GET['edit'];

$stmt=$conn->prepare("
SELECT *
FROM documents_master
WHERE id=?
LIMIT 1
");

$stmt->bind_param(
"i",
$id
);

$stmt->execute();

$data=$stmt->get_result();

if($data->num_rows){

$edit=$data->fetch_assoc();

}

}

?>

<form
method="POST"
action="save-document-master.php">

<input
type="hidden"
name="id"
value="<?= $edit['id']; ?>">

<div
style="
display:grid;
grid-template-columns:repeat(2,1fr);
gap:20px;
">

<div class="form-group">

<label>

Document Code

</label>

<input
type="text"
name="document_code"
class="form-control"
required
value="<?= htmlspecialchars($edit['document_code']); ?>">

</div>

<div class="form-group">

<label>

Document Name

</label>

<input
type="text"
name="document_name"
class="form-control"
required
value="<?= htmlspecialchars($edit['document_name']); ?>">

</div>

<div class="form-group">

<label>

Required

</label>

<select
name="is_required"
class="form-control">

<option
value="1"
<?= $edit['is_required']==1 ? "selected" : ""; ?>>

Required

</option>

<option
value="0"
<?= $edit['is_required']==0 ? "selected" : ""; ?>>

Optional

</option>

</select>

</div>

<div class="form-group">

<label>

Status

</label>

<select
name="status"
class="form-control">

<option
value="Active"
<?= $edit['status']=="Active" ? "selected" : ""; ?>>

Active

</option>

<option
value="Inactive"
<?= $edit['status']=="Inactive" ? "selected" : ""; ?>>

Inactive

</option>

</select>

</div>
<div class="form-group">

<label>

Sort Order

</label>

<input
type="number"
name="sort_order"
class="form-control"
required
value="<?= htmlspecialchars($edit['sort_order']); ?>">

</div>

</div>

<div
style="
margin-top:15px;
display:flex;
gap:10px;
">

<button
type="submit"
class="btn">

<?= isset($_GET['edit']) ? "Update Document" : "Save Document"; ?>

</button>

<?php if(isset($_GET['edit'])){ ?>

<a
href="document-master.php"
class="btn-sm view">

Cancel

</a>

<?php } ?>

</div>

</form>

</div>

<table class="table">

<tr>

<th width="70">

ID

</th>

<th>

Code

</th>

<th>

Document Name

</th>

<th>

Required

</th>

<th>

Status

</th>

<th>

Sort

</th>

<th width="180">

Action

</th>

</tr>

<?php

if($result->num_rows==0){

?>

<tr>

<td
colspan="7"
style="
text-align:center;
padding:40px;
">

No Documents Found.

</td>

</tr>

<?php

}else{

while($row=$result->fetch_assoc()){

?>

<tr>

<td>

<?= $row['id']; ?>

</td>

<td>

<strong>

<?= htmlspecialchars($row['document_code']); ?>

</strong>

</td>

<td>

<?= htmlspecialchars($row['document_name']); ?>

</td>

<td>

<?php

if($row['is_required']){

?>

<span class="badge approved">

Required

</span>

<?php

}else{

?>

<span
class="badge pending">

Optional

</span>

<?php

}

?>

</td>

<td>

<?php

if($row['status']=="Active"){

?>

<span class="badge approved">

Active

</span>

<?php

}else{

?>

<span class="badge rejected">

Inactive

</span>

<?php

}

?>

</td>

<td>

<?= $row['sort_order']; ?>

</td>

<td>

<a

class="btn-sm edit"

href="document-master.php?edit=<?= $row['id']; ?>">

✏️

</a>

<a

class="btn-sm delete"

href="delete-document-master.php?id=<?= $row['id']; ?>"

onclick="return confirm('Delete this document?');">

🗑

</a>

</td>

</tr>

<?php

}

}

?>

</table>

</div>

</div>

</div>

<?php include("../includes/footer.php"); ?>

<style>

select.form-control{

height:46px;

background:#fff;

}

.table td{

vertical-align:middle;

}

.table td strong{

color:#2563eb;

}

</style>