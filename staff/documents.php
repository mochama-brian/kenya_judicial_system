<?php
session_start();
include("../includes/db.php");

// Staff login check
if(!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'staff'){
    header("Location: ../login.php");
    exit;
}

$user_id = $_SESSION['user_id'];
$user = $conn->query("SELECT name, phone FROM users WHERE id=$user_id")->fetch_assoc();

// Handle AJAX requests
if(isset($_POST['ajax_action'])){
    $response = [];
    if($_POST['ajax_action'] == 'add_document'){
        $file = $_FILES['file'];
        $stored_name = time() . "_" . basename($file['name']);
        move_uploaded_file($file['tmp_name'], "../uploads/$stored_name");

        $stmt = $conn->prepare("INSERT INTO documents (case_id, file_name, stored_name, uploaded_by) VALUES (?,?,?,?)");
        $stmt->bind_param("issi", $_POST['case_id'], $_POST['file_name'], $stored_name, $user_id);
        $stmt->execute();
        $response['success'] = true;
    } elseif($_POST['ajax_action'] == 'edit_document'){
        $doc_id = $_POST['doc_id'];
        $file_name = $_POST['file_name'];

        if(isset($_FILES['file']) && $_FILES['file']['name'] != ""){
            $file = $_FILES['file'];
            $stored_name = time() . "_" . basename($file['name']);
            move_uploaded_file($file['tmp_name'], "../uploads/$stored_name");
            $stmt = $conn->prepare("UPDATE documents SET case_id=?, file_name=?, stored_name=? WHERE id=?");
            $stmt->bind_param("issi", $_POST['case_id'], $file_name, $stored_name, $doc_id);
        } else {
            $stmt = $conn->prepare("UPDATE documents SET case_id=?, file_name=? WHERE id=?");
            $stmt->bind_param("isi", $_POST['case_id'], $file_name, $doc_id);
        }
        $stmt->execute();
        $response['success'] = true;
    }
    echo json_encode($response);
    exit;
}

// Fetch all documents
$docs = $conn->query("SELECT d.*, c.case_number, u.name AS uploaded_by_name 
                      FROM documents d
                      LEFT JOIN cases c ON d.case_id=c.id
                      LEFT JOIN users u ON d.uploaded_by=u.id
                      ORDER BY d.uploaded_at DESC");

// Fetch all cases for dropdown
$cases_dropdown = $conn->query("SELECT id, case_number FROM cases ORDER BY created_at DESC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Staff Documents - Kenya Judicial System</title>
<style>
body {
    margin:0; font-family:'Segoe UI',sans-serif; 
    background: url('../assets/images/2.jpg') no-repeat center center fixed;
    background-size: cover;
    color:#333;
}
nav {background:maroon; color:white; padding:12px 20px; display:flex; justify-content:space-between; align-items:center;}
nav a{color:white; margin-right:15px; text-decoration:none; font-weight:bold;}
nav a:hover{color:#ffd700;}

.container{
    max-width:1200px; margin:30px auto; padding:20px;
    background: rgba(255,255,255,0.9); border-radius:12px;
    box-shadow: 0 4px 15px rgba(0,0,0,0.2);
}

.btn{padding:8px 15px; border:none; border-radius:5px; cursor:pointer; font-weight:bold;}
.btn-add{background:maroon; color:white;}
.btn-add:hover{background:#8b1c2d;}
.btn-edit{background:#ffd700; color:maroon;}
.btn-edit:hover{background:#e6c200;}
.btn-download{background:maroon; color:white; font-size:14px;}
.btn-download:hover{background:#8b1c2d;}

table{width:100%; border-collapse:collapse; margin-top:15px;}
th,td{border:1px solid #ccc; padding:10px; text-align:left;}
th{background:maroon; color:white;}
tr:nth-child(even){background: rgba(107,15,26,0.05);}
tr:hover{background: rgba(107,15,26,0.1);}

.modal{display:none; position:fixed; z-index:1000; left:0; top:0; width:100%; height:100%; overflow:auto; background:rgba(0,0,0,0.5);}
.modal-content{background:white; margin:100px auto; padding:20px; border-radius:10px; max-width:500px; position:relative;}
.close{position:absolute; top:10px; right:15px; font-size:22px; cursor:pointer; font-weight:bold; color:maroon;}
.modal-content input, .modal-content select{width:100%; padding:8px; margin:8px 0; border-radius:5px; border:1px solid #ccc;}

.court-footer {background: maroon; color:white; text-align:center; padding:12px 0; font-weight:bold; box-shadow:0 -3px 8px rgba(0,0,0,0.2); position:fixed; width:100%; bottom:0; left:0; z-index:999;}
.court-footer .footer-inner { max-width:1200px; margin:0 auto; }
@media(max-width:768px){.modal-content{margin:50px 10px;}}
</style>
</head>
<body>

<?php include('nav.php'); ?>

<div class="container">
    <h1>Manage Case Documents</h1>
    <p>Welcome, <strong><?php echo $user['name']; ?></strong> | Phone: <?php echo $user['phone']; ?></p>

    <button class="btn btn-add" onclick="openAddModal()">+ Add Document</button>

    <table>
        <thead>
            <tr>
                <th>#</th>
                <th>Case Number</th>
                <th>File Name</th>
                <th>Uploaded By</th>
                <th>Date Uploaded</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
        <?php $count=1; while($row=$docs->fetch_assoc()): ?>
            <tr data-id="<?php echo $row['id']; ?>"
                data-case_id="<?php echo $row['case_id']; ?>"
                data-file_name="<?php echo htmlspecialchars($row['file_name']); ?>">
                <td><?php echo $count++; ?></td>
                <td><?php echo $row['case_number']; ?></td>
                <td><?php echo $row['file_name']; ?></td>
                <td><?php echo $row['uploaded_by_name']; ?></td>
                <td><?php echo $row['uploaded_at']; ?></td>
                <td>
                    <button class="btn btn-edit" onclick="openEditModal(this)">Edit</button>
                    <a href="../uploads/<?php echo $row['stored_name']; ?>" class="btn btn-download" download>Download</a>
                </td>
            </tr>
        <?php endwhile; ?>
        </tbody>
    </table>
</div>

<!-- MODAL -->
<div id="docModal" class="modal">
    <div class="modal-content">
        <span class="close" onclick="closeModal()">&times;</span>
        <h2 id="modalTitle">Add Document</h2>
        <form id="docForm" enctype="multipart/form-data">
            <input type="hidden" name="ajax_action" id="ajax_action" value="add_document">
            <input type="hidden" name="doc_id" id="doc_id">
            <label>Case:</label>
            <select name="case_id" id="case_id" required>
                <option value="">--Select Case--</option>
                <?php while($c=$cases_dropdown->fetch_assoc()): ?>
                    <option value="<?php echo $c['id']; ?>"><?php echo $c['case_number']; ?></option>
                <?php endwhile; ?>
            </select>
            <label>File Name:</label>
            <input type="text" name="file_name" id="file_name" placeholder="Document Name" required>
            <label>Upload File:</label>
            <input type="file" name="file" id="file" <?php echo isset($_POST['ajax_action']) && $_POST['ajax_action']=='edit_document'?'':'required'; ?>>
            <button type="submit" class="btn btn-add">Save Document</button>
        </form>
    </div>
</div>

<?php include('footer.php'); ?>

<script>
function openAddModal(){
    document.getElementById('modalTitle').innerText = 'Add Document';
    document.getElementById('ajax_action').value = 'add_document';
    document.getElementById('docForm').reset();
    document.getElementById('docModal').style.display='block';
}
function openEditModal(btn){
    var tr = btn.closest('tr');
    document.getElementById('modalTitle').innerText = 'Edit Document';
    document.getElementById('ajax_action').value = 'edit_document';
    document.getElementById('doc_id').value = tr.dataset.id;
    document.getElementById('case_id').value = tr.dataset.case_id;
    document.getElementById('file_name').value = tr.dataset.file_name;
    document.getElementById('docModal').style.display='block';
}
function closeModal(){ document.getElementById('docModal').style.display='none'; }

document.getElementById('docForm').addEventListener('submit', function(e){
    e.preventDefault();
    var formData = new FormData(this);
    fetch('documents.php', {method:'POST', body:formData})
    .then(res=>res.json())
    .then(data=>{ if(data.success){ location.reload(); } });
});

window.onclick = function(e){
    if(e.target == document.getElementById('docModal')){ closeModal(); }
}
</script>
</body>
</html>
