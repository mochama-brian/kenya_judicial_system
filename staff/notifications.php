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
    if($_POST['ajax_action'] == 'add_notification'){
        $stmt = $conn->prepare("INSERT INTO notifications (user_id, message) VALUES (?,?)");
        $stmt->bind_param("is", $user_id, $_POST['message']);
        $stmt->execute();
        $response['success'] = true;
    } elseif($_POST['ajax_action'] == 'edit_notification'){
        $stmt = $conn->prepare("UPDATE notifications SET message=? WHERE id=?");
        $stmt->bind_param("si", $_POST['message'], $_POST['notif_id']);
        $stmt->execute();
        $response['success'] = true;
    } elseif($_POST['ajax_action'] == 'mark_read'){
        $stmt = $conn->prepare("UPDATE notifications SET is_read=1 WHERE id=?");
        $stmt->bind_param("i", $_POST['notif_id']);
        $stmt->execute();
        $response['success'] = true;
    }
    echo json_encode($response);
    exit;
}

// Fetch notifications
$notifications = $conn->query("SELECT n.*, u.name AS sender_name 
                               FROM notifications n 
                               LEFT JOIN users u ON n.user_id=u.id
                               ORDER BY n.created_at DESC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Staff Notifications - Kenya Judicial System</title>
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
.btn-read{background:green; color:white; font-size:14px;}
.btn-read:hover{background:#006400;}

table{width:100%; border-collapse:collapse; margin-top:15px;}
th,td{border:1px solid #ccc; padding:10px; text-align:left;}
th{background:maroon; color:white;}
tr:nth-child(even){background: rgba(107,15,26,0.05);}
tr:hover{background: rgba(107,15,26,0.1);}

.modal{display:none; position:fixed; z-index:1000; left:0; top:0; width:100%; height:100%; overflow:auto; background:rgba(0,0,0,0.5);}
.modal-content{background:white; margin:100px auto; padding:20px; border-radius:10px; max-width:500px; position:relative;}
.close{position:absolute; top:10px; right:15px; font-size:22px; cursor:pointer; font-weight:bold; color:maroon;}
.modal-content input, .modal-content textarea{width:100%; padding:8px; margin:8px 0; border-radius:5px; border:1px solid #ccc;}

.court-footer {background: maroon; color:white; text-align:center; padding:12px 0; font-weight:bold; box-shadow:0 -3px 8px rgba(0,0,0,0.2); position:fixed; width:100%; bottom:0; left:0; z-index:999;}
.court-footer .footer-inner { max-width:1200px; margin:0 auto; }
@media(max-width:768px){.modal-content{margin:50px 10px;}}
</style>
</head>
<body>

<nav>
    <div>Kenya Judicial Filing System</div>
    <div>
        Welcome, <?php echo $user['name']; ?> | <a href="../logout.php">Logout</a>
    </div>
</nav>

<div class="container">
    <h1>Notifications</h1>
    <button class="btn btn-add" onclick="openAddModal()">+ Add Notification</button>
    <table>
        <thead>
            <tr>
                <th>#</th>
                <th>Message</th>
                <th>Sent By</th>
                <th>Date</th>
                <th>Status</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
        <?php $count=1; while($n=$notifications->fetch_assoc()): ?>
            <tr data-id="<?php echo $n['id']; ?>">
                <td><?php echo $count++; ?></td>
                <td><?php echo htmlspecialchars($n['message']); ?></td>
                <td><?php echo $n['sender_name']; ?></td>
                <td><?php echo $n['created_at']; ?></td>
                <td><?php echo $n['is_read']?'Read':'Unread'; ?></td>
                <td>
                    <button class="btn btn-edit" onclick="openEditModal(this)">Edit</button>
                    <?php if(!$n['is_read']): ?>
                        <button class="btn btn-read" onclick="markRead(this)">Mark Read</button>
                    <?php endif; ?>
                </td>
            </tr>
        <?php endwhile; ?>
        </tbody>
    </table>
</div>

<!-- MODAL -->
<div id="notifModal" class="modal">
    <div class="modal-content">
        <span class="close" onclick="closeModal()">&times;</span>
        <h2 id="modalTitle">Add Notification</h2>
        <form id="notifForm">
            <input type="hidden" name="ajax_action" id="ajax_action" value="add_notification">
            <input type="hidden" name="notif_id" id="notif_id">
            <label>Message:</label>
            <textarea name="message" id="message" placeholder="Notification content" required></textarea>
            <button type="submit" class="btn btn-add">Save Notification</button>
        </form>
    </div>
</div>

<div class="court-footer">
    <div class="footer-inner">
        &copy; <?php echo date("Y"); ?> Kenya Judicial Filing System | Admin: Brian Mochama | 📞 0741934436
    </div>
</div>

<script>
function openAddModal(){
    document.getElementById('modalTitle').innerText = 'Add Notification';
    document.getElementById('ajax_action').value = 'add_notification';
    document.getElementById('notifForm').reset();
    document.getElementById('notifModal').style.display='block';
}
function openEditModal(btn){
    var tr = btn.closest('tr');
    document.getElementById('modalTitle').innerText = 'Edit Notification';
    document.getElementById('ajax_action').value = 'edit_notification';
    document.getElementById('notif_id').value = tr.dataset.id;
    document.getElementById('message').value = tr.cells[1].innerText;
    document.getElementById('notifModal').style.display='block';
}
function closeModal(){ document.getElementById('notifModal').style.display='none'; }

document.getElementById('notifForm').addEventListener('submit', function(e){
    e.preventDefault();
    var formData = new FormData(this);
    fetch('notifications.php', {method:'POST', body:formData})
    .then(res=>res.json())
    .then(data=>{ if(data.success){ location.reload(); } });
});

function markRead(btn){
    var tr = btn.closest('tr');
    var notif_id = tr.dataset.id;
    var fd = new FormData();
    fd.append('ajax_action','mark_read');
    fd.append('notif_id',notif_id);
    fetch('notifications.php',{method:'POST',body:fd})
    .then(res=>res.json())
    .then(data=>{ if(data.success){ location.reload(); } });
}

window.onclick = function(e){
    if(e.target == document.getElementById('notifModal')){ closeModal(); }
}
</script>

</body>
</html>
