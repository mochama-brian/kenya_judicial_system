<?php
session_start();
include("../includes/db.php");

// Admin login check
if(!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin'){
    header("Location: ../login.php");
    exit;
}

$user_id = $_SESSION['user_id'];
$user = $conn->query("SELECT name, phone FROM users WHERE id=$user_id")->fetch_assoc();

// ===== Safely handle undefined keys =====
$user_name = $user['name'] ?? 'Admin';
$user_phone = $user['phone'] ?? 'N/A';

// Enable error reporting
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

// --- AJAX HANDLER ---
if(isset($_POST['ajax_action'])){
    header('Content-Type: application/json');
    $response = [];

    try {
        if($_POST['ajax_action'] == 'add_case'){
            $stmt = $conn->prepare("INSERT INTO cases (case_number, title, description, status, filed_by) VALUES (?,?,?,?,?)");
            $stmt->bind_param("ssssi", $_POST['case_number'], $_POST['title'], $_POST['description'], $_POST['status'], $_POST['filed_by']);
            $stmt->execute();
            $response['success'] = true;
        }
        elseif($_POST['ajax_action'] == 'edit_case'){
            $stmt = $conn->prepare("UPDATE cases SET case_number=?, title=?, description=?, status=?, filed_by=? WHERE id=?");
            $stmt->bind_param("ssssii", $_POST['case_number'], $_POST['title'], $_POST['description'], $_POST['status'], $_POST['filed_by'], $_POST['case_id']);
            $stmt->execute();
            $response['success'] = true;
        }
        elseif($_POST['ajax_action'] == 'delete_case'){
            $stmt = $conn->prepare("DELETE FROM cases WHERE id=?");
            $stmt->bind_param("i", $_POST['case_id']);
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

// Fetch all cases
$cases = $conn->query("SELECT c.*, u.name as filed_by_name FROM cases c LEFT JOIN users u ON c.filed_by=u.id ORDER BY c.id DESC");

// Fetch users for dropdown (staff/admin)
$users = $conn->query("SELECT id, name FROM users ORDER BY name ASC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Admin Cases - Kenya Judicial System</title>
<style>
/* Same CSS as users.php */
body { margin:0; font-family:'Segoe UI',sans-serif; background:url('../assets/images/3.jpg') no-repeat center center fixed; background-size:cover; color:#333;}
.container{max-width:1200px; margin:30px auto; padding:20px; background:rgba(255,255,255,0.9); border-radius:12px; box-shadow:0 4px 15px rgba(0,0,0,0.2);}
.btn{padding:8px 15px; border:none; border-radius:5px; cursor:pointer; font-weight:bold;}
.btn-add{background:maroon; color:white;}
.btn-add:hover{background:#8b1c2d;}
.btn-edit{background:#ffd700; color:maroon;}
.btn-edit:hover{background:#e6c200;}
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
.modal-content input, .modal-content select, .modal-content textarea{width:100%; padding:8px; margin:8px 0; border-radius:5px; border:1px solid #ccc;}
.court-footer {background: maroon; color:white; text-align:center; padding:12px 0; font-weight:bold; box-shadow:0 -3px 8px rgba(0,0,0,0.2); position:fixed; width:100%; bottom:0; left:0; z-index:999;}
.court-footer .footer-inner { max-width:1200px; margin:0 auto; }
@media(max-width:768px){.modal-content{margin:50px 10px;}}
</style>
</head>
<body>

<!-- ===== NAV ===== -->
<?php include("nav.php"); ?>

<div class="container">
    <h1>Manage Cases</h1>
    <p>Welcome, <strong><?php echo htmlspecialchars($user_name); ?></strong> | Phone: <?php echo htmlspecialchars($user_phone); ?></p>
    <button type="button" class="btn btn-add" onclick="openAddModal()">+ Add Case</button>

    <table>
        <thead>
            <tr>
                <th>#</th>
                <th>Case Number</th>
                <th>Title</th>
                <th>Description</th>
                <th>Status</th>
                <th>Filed By</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            <?php $count=1; while($row=$cases->fetch_assoc()): ?>
            <tr data-id="<?php echo $row['id']; ?>"
                data-case_number="<?php echo htmlspecialchars($row['case_number']); ?>"
                data-title="<?php echo htmlspecialchars($row['title']); ?>"
                data-description="<?php echo htmlspecialchars($row['description']); ?>"
                data-status="<?php echo $row['status']; ?>"
                data-filed_by="<?php echo $row['filed_by']; ?>">
                <td><?php echo $count++; ?></td>
                <td><?php echo $row['case_number']; ?></td>
                <td><?php echo $row['title']; ?></td>
                <td><?php echo $row['description']; ?></td>
                <td><?php echo $row['status']; ?></td>
                <td><?php echo $row['filed_by_name']; ?></td>
                <td>
                    <button type="button" class="btn btn-edit" onclick="openEditModal(this)">Edit</button>
                    <button type="button" class="btn btn-delete" onclick="deleteCase(this)">Delete</button>
                </td>
            </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
</div>

<!-- MODAL -->
<div id="caseModal" class="modal">
    <div class="modal-content">
        <span class="close" onclick="closeModal()">&times;</span>
        <h2 id="modalTitle">Add Case</h2>
        <form id="caseForm">
            <input type="hidden" name="ajax_action" id="ajax_action" value="add_case">
            <input type="hidden" name="case_id" id="case_id">
            <label>Case Number:</label>
            <input type="text" name="case_number" id="case_number" placeholder="KJS-XXX-YYYY" required>
            <label>Title:</label>
            <input type="text" name="title" id="title" placeholder="Case Title" required>
            <label>Description:</label>
            <textarea name="description" id="description" placeholder="Case Description" required></textarea>
            <label>Status:</label>
            <select name="status" id="status" required>
                <option value="Filed">Filed</option>
                <option value="Under Review">Under Review</option>
                <option value="In Court">In Court</option>
                <option value="Judgment">Judgment</option>
                <option value="Closed">Closed</option>
            </select>
            <label>Filed By:</label>
            <select name="filed_by" id="filed_by" required>
                <?php while($u = $users->fetch_assoc()): ?>
                    <option value="<?php echo $u['id']; ?>"><?php echo htmlspecialchars($u['name']); ?></option>
                <?php endwhile; ?>
            </select>
            <button type="submit" class="btn btn-add">Save Case</button>
        </form>
    </div>
</div>

<div class="court-footer">
    <div class="footer-inner">&copy; <?php echo date("Y"); ?> Kenya Judicial System | Admin Panel</div>
</div>

<script>
function openAddModal(){
    document.getElementById('modalTitle').innerText = 'Add Case';
    document.getElementById('ajax_action').value = 'add_case';
    document.getElementById('caseForm').reset();
    document.getElementById('caseModal').style.display='block';
}
function openEditModal(btn){
    var tr = btn.closest('tr');
    document.getElementById('modalTitle').innerText = 'Edit Case';
    document.getElementById('ajax_action').value = 'edit_case';
    document.getElementById('case_id').value = tr.dataset.id;
    document.getElementById('case_number').value = tr.dataset.case_number;
    document.getElementById('title').value = tr.dataset.title;
    document.getElementById('description').value = tr.dataset.description;
    document.getElementById('status').value = tr.dataset.status;
    document.getElementById('filed_by').value = tr.dataset.filed_by;
    document.getElementById('caseModal').style.display='block';
}
function closeModal(){ document.getElementById('caseModal').style.display='none'; }

function deleteCase(btn){
    if(confirm("Are you sure you want to delete this case?")){
        var tr = btn.closest('tr');
        var case_id = tr.dataset.id;
        var formData = new FormData();
        formData.append('ajax_action','delete_case');
        formData.append('case_id',case_id);

        fetch('cases.php', {method:'POST', body:formData})
        .then(res=>res.json())
        .then(data=>{
            if(data.success){ location.reload(); }
            else { alert('Error: ' + data.error); }
        });
    }
}

document.getElementById('caseForm').addEventListener('submit', function(e){
    e.preventDefault();
    var formData = new FormData(this);
    fetch('cases.php', {method:'POST', body:formData})
    .then(res=>res.json())
    .then(data=>{
        if(data.success){ location.reload(); }
        else { alert('Error: ' + data.error); }
    });
});

window.onclick = function(e){
    if(e.target == document.getElementById('caseModal')) closeModal();
}
</script>

</body>
</html>
