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
    if($_POST['ajax_action'] == 'add_case'){
        $stmt = $conn->prepare("INSERT INTO cases (case_number, title, description, status, filed_by) VALUES (?,?,?,?,?)");
        $stmt->bind_param("ssssi", $_POST['case_number'], $_POST['title'], $_POST['description'], $_POST['status'], $user_id);
        $stmt->execute();
        $response['success'] = true;
    } elseif($_POST['ajax_action'] == 'edit_case'){
        $stmt = $conn->prepare("UPDATE cases SET case_number=?, title=?, description=?, status=? WHERE id=?");
        $stmt->bind_param("ssssi", $_POST['case_number'], $_POST['title'], $_POST['description'], $_POST['status'], $_POST['case_id']);
        $stmt->execute();
        $response['success'] = true;
    }
    echo json_encode($response);
    exit;
}

// Fetch all cases
$cases = $conn->query("SELECT c.*, u.name AS filed_by_name 
                       FROM cases c 
                       LEFT JOIN users u ON c.filed_by = u.id 
                       ORDER BY c.created_at DESC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Staff Cases - Kenya Judicial System</title>
<style>
/* BODY & BACKGROUND */
body {
    margin:0; 
    font-family:'Segoe UI',sans-serif; 
    background: url('../assets/images/2.jpg') no-repeat center center fixed;
    background-size: cover;
    color: #333;
}

/* NAVBAR */
nav {background:maroon; color:white; padding:12px 20px; display:flex; justify-content:space-between; align-items:center;}
nav a{color:white; margin-right:15px; text-decoration:none; font-weight:bold;}
nav a:hover{color:#ffd700;}

/* CONTAINER */
.container{
    max-width:1200px; 
    margin:30px auto; 
    padding:20px;
    background: rgba(255,255,255,0.9);
    border-radius:12px;
    box-shadow: 0 4px 15px rgba(0,0,0,0.2);
}

/* BUTTONS */
.btn{padding:8px 15px; border:none; border-radius:5px; cursor:pointer; font-weight:bold;}
.btn-add{background:maroon; color:white;}
.btn-add:hover{background:#8b1c2d;}
.btn-edit{background:#ffd700; color:maroon;}
.btn-edit:hover{background:#e6c200;}

/* TABLE */
table{width:100%; border-collapse:collapse; margin-top:15px;}
th,td{border:1px solid #ccc; padding:10px; text-align:left;}
th{background:maroon; color:white;}
tr:nth-child(even){background: rgba(107,15,26,0.05);}
tr:hover{background: rgba(107,15,26,0.1);}

/* MODAL */
.modal{display:none; position:fixed; z-index:1000; left:0; top:0; width:100%; height:100%; overflow:auto; background:rgba(0,0,0,0.5);}
.modal-content{background:white; margin:100px auto; padding:20px; border-radius:10px; max-width:500px; position:relative;}
.close{position:absolute; top:10px; right:15px; font-size:22px; cursor:pointer; font-weight:bold; color:maroon;}
.modal-content input, .modal-content textarea, .modal-content select{width:100%; padding:8px; margin:8px 0; border-radius:5px; border:1px solid #ccc;}

/* FOOTER */
.court-footer {background: maroon; color:white; text-align:center; padding:12px 0; font-weight:bold; box-shadow:0 -3px 8px rgba(0,0,0,0.2); position:fixed; width:100%; bottom:0; left:0; z-index:999;}
.court-footer .footer-inner { max-width:1200px; margin:0 auto; }

@media(max-width:768px){.modal-content{margin:50px 10px;}}
</style>
</head>
<body>

<?php include('nav.php'); ?>

<div class="container">
    <h1>Manage Judicial Cases</h1>
    <p>Welcome, <strong><?php echo $user['name']; ?></strong> | Phone: <?php echo $user['phone']; ?></p>

    <button class="btn btn-add" onclick="openAddModal()">+ Add Case</button>

    <!-- CASES TABLE -->
    <table>
        <thead>
            <tr>
                <th>#</th>
                <th>Case Number</th>
                <th>Title</th>
                <th>Description</th>
                <th>Status</th>
                <th>Filed By</th>
                <th>Date Filed</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody id="casesBody">
        <?php $count=1; while($row=$cases->fetch_assoc()): ?>
            <tr data-id="<?php echo $row['id']; ?>" 
                data-case_number="<?php echo htmlspecialchars($row['case_number']); ?>" 
                data-title="<?php echo htmlspecialchars($row['title']); ?>" 
                data-description="<?php echo htmlspecialchars($row['description']); ?>" 
                data-status="<?php echo $row['status']; ?>">
                <td><?php echo $count++; ?></td>
                <td><?php echo $row['case_number']; ?></td>
                <td><?php echo $row['title']; ?></td>
                <td><?php echo $row['description']; ?></td>
                <td><?php echo $row['status']; ?></td>
                <td><?php echo $row['filed_by_name']; ?></td>
                <td><?php echo $row['created_at']; ?></td>
                <td><button class="btn btn-edit" onclick="openEditModal(this)">Edit</button></td>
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
            <input type="text" name="case_number" id="case_number" placeholder="Case Number" required>
            <input type="text" name="title" id="title" placeholder="Case Title" required>
            <textarea name="description" id="description" placeholder="Description" required></textarea>
            <select name="status" id="status">
                <option value="Filed">Filed</option>
                <option value="Under Review">Under Review</option>
                <option value="In Court">In Court</option>
                <option value="Judgment">Judgment</option>
                <option value="Closed">Closed</option>
            </select>
            <button type="submit" class="btn btn-add">Save Case</button>
        </form>
    </div>
</div>

<?php include('footer.php'); ?>

<script>
// OPEN/CLOSE MODAL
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
    document.getElementById('caseModal').style.display='block';
}
function closeModal(){
    document.getElementById('caseModal').style.display='none';
}

// SUBMIT FORM VIA AJAX
document.getElementById('caseForm').addEventListener('submit', function(e){
    e.preventDefault();
    var formData = new FormData(this);
    fetch('cases.php', { method:'POST', body:formData })
    .then(res=>res.json())
    .then(data=>{
        if(data.success){ location.reload(); }
    });
});

// CLOSE MODAL WHEN CLICKING OUTSIDE
window.onclick = function(e){
    if(e.target == document.getElementById('caseModal')){ closeModal(); }
}
</script>
</body>
</html>
