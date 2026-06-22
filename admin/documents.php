<?php
session_start();
include("../includes/db.php");

// Admin/staff login check
if(!isset($_SESSION['user_id']) || !in_array($_SESSION['role'], ['admin','staff'])){
    header("Location: ../login.php");
    exit;
}

$user_id = $_SESSION['user_id'];
$user = $conn->query("SELECT name, phone FROM users WHERE id=$user_id")->fetch_assoc();

// ===== Safely handle undefined keys =====
$user_name = $user['name'] ?? 'User';
$user_phone = $user['phone'] ?? 'N/A';

// Enable error reporting
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

// --- AJAX HANDLER ---
if(isset($_POST['ajax_action'])){
    header('Content-Type: application/json');
    $response = [];

    try {
        if($_POST['ajax_action'] == 'add_document'){
            // Handle file upload
            $file_name = $_FILES['file']['name'];
            $stored_name = 'doc_' . time() . '_' . basename($file_name);
            move_uploaded_file($_FILES['file']['tmp_name'], "../uploads/$stored_name");

            $stmt = $conn->prepare("INSERT INTO documents (case_id, file_name, stored_name, uploaded_by) VALUES (?,?,?,?)");
            $stmt->bind_param("issi", $_POST['case_id'], $file_name, $stored_name, $user_id);
            $stmt->execute();
            $response['success'] = true;
        }
        elseif($_POST['ajax_action'] == 'delete_document'){
            $doc_id = $_POST['document_id'];
            $doc = $conn->query("SELECT stored_name FROM documents WHERE id=$doc_id")->fetch_assoc();
            if($doc && file_exists("../uploads/".$doc['stored_name'])){
                unlink("../uploads/".$doc['stored_name']);
            }
            $stmt = $conn->prepare("DELETE FROM documents WHERE id=?");
            $stmt->bind_param("i", $doc_id);
            $stmt->execute();
            $response['success'] = true;
        }
    } catch(Exception $e){
        $response['success'] = false;
        $response['error'] = $e->getMessage();
    }

    echo json_encode($response);
    exit;
}

// Fetch all documents
$documents = $conn->query("
    SELECT d.id, d.file_name, d.stored_name, d.uploaded_at, c.case_number, u.name AS uploaded_by
    FROM documents d
    LEFT JOIN cases c ON d.case_id=c.id
    LEFT JOIN users u ON d.uploaded_by=u.id
    ORDER BY d.id DESC
");

// Fetch cases for dropdown
$cases = $conn->query("SELECT id, case_number FROM cases ORDER BY case_number ASC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Documents - Kenya Judicial System</title>
<style>
body { margin:0; font-family:'Segoe UI',sans-serif; background:url('../assets/images/3.jpg') no-repeat center center fixed; background-size:cover; color:#333;}
.container{max-width:1200px; margin:30px auto; padding:20px; background:rgba(255,255,255,0.9); border-radius:12px; box-shadow:0 4px 15px rgba(0,0,0,0.2);}
.btn{padding:8px 15px; border:none; border-radius:5px; cursor:pointer; font-weight:bold;}
.btn-add{background:maroon; color:white;}
.btn-add:hover{background:#8b1c2d;}
.btn-delete{background:#ff4d4d; color:white;}
.btn-delete:hover{background:#e60000;}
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

<!-- ===== NAV ===== -->
<?php include("nav.php"); ?>

<div class="container">
    <h1>Manage Documents</h1>
    <p>Welcome, <strong><?php echo htmlspecialchars($user_name); ?></strong> | Phone: <?php echo htmlspecialchars($user_phone); ?></p>
    <button type="button" class="btn btn-add" onclick="openAddModal()">+ Add Document</button>

    <table>
        <thead>
            <tr>
                <th>#</th>
                <th>Case Number</th>
                <th>File Name</th>
                <th>Uploaded By</th>
                <th>Uploaded At</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            <?php $count=1; while($row=$documents->fetch_assoc()): ?>
            <tr data-id="<?php echo $row['id']; ?>">
                <td><?php echo $count++; ?></td>
                <td><?php echo $row['case_number']; ?></td>
                <td><?php echo $row['file_name']; ?></td>
                <td><?php echo $row['uploaded_by']; ?></td>
                <td><?php echo $row['uploaded_at']; ?></td>
                <td>
                    <a href="../uploads/<?php echo $row['stored_name']; ?>" target="_blank" class="btn btn-edit">View</a>
                    <button type="button" class="btn btn-delete" onclick="deleteDocument(this)">Delete</button>
                </td>
            </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
</div>

<!-- MODAL -->
<div id="documentModal" class="modal">
    <div class="modal-content">
        <span class="close" onclick="closeModal()">&times;</span>
        <h2>Add Document</h2>
        <form id="documentForm" enctype="multipart/form-data">
            <input type="hidden" name="ajax_action" value="add_document">
            <label>Case:</label>
            <select name="case_id" required>
                <option value="">Select Case</option>
                <?php while($c=$cases->fetch_assoc()): ?>
                    <option value="<?php echo $c['id']; ?>"><?php echo $c['case_number']; ?></option>
                <?php endwhile; ?>
            </select>
            <label>File:</label>
            <input type="file" name="file" required>
            <button type="submit" class="btn btn-add">Upload Document</button>
        </form>
    </div>
</div>

<div class="court-footer">
    <div class="footer-inner">&copy; <?php echo date("Y"); ?> Kenya Judicial System | Admin Panel</div>
</div>

<script>
function openAddModal(){
    document.getElementById('documentForm').reset();
    document.getElementById('documentModal').style.display='block';
}
function closeModal(){ document.getElementById('documentModal').style.display='none'; }

function deleteDocument(btn){
    if(confirm("Are you sure you want to delete this document?")){
        var tr = btn.closest('tr');
        var document_id = tr.dataset.id;
        var formData = new FormData();
        formData.append('ajax_action','delete_document');
        formData.append('document_id',document_id);

        fetch('documents.php', {method:'POST', body:formData})
        .then(res=>res.json())
        .then(data=>{
            if(data.success){ location.reload(); }
            else { alert('Error: ' + data.error); }
        });
    }
}

document.getElementById('documentForm').addEventListener('submit', function(e){
    e.preventDefault();
    var formData = new FormData(this);
    fetch('documents.php', {method:'POST', body:formData})
    .then(res=>res.json())
    .then(data=>{
        if(data.success){ location.reload(); }
        else { alert('Error: ' + data.error); }
    });
});

window.onclick = function(e){
    if(e.target == document.getElementById('documentModal')) closeModal();
}
</script>
</body>
</html>
