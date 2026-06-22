<?php
session_start();
include("../includes/db.php");

// Admin/staff login check
if(!isset($_SESSION['user_id']) || !in_array($_SESSION['role'], ['admin','staff'])){
    header("Location: ../login.php");
    exit;
}

$user_id = $_SESSION['user_id'];
$user = $conn->query("SELECT name, phone, role FROM users WHERE id=$user_id")->fetch_assoc();

// Safe fallbacks
$user_name = $user['name'] ?? 'User';
$user_phone = $user['phone'] ?? 'N/A';
$user_role = $user['role'] ?? 'staff';

// Enable errors for development
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

// Fetch notifications
if($user_role == 'admin'){
    $notifications = $conn->query("
        SELECT n.*, u.name AS username
        FROM notifications n
        LEFT JOIN users u ON n.user_id = u.id
        ORDER BY n.created_at DESC
    ");
    $users = $conn->query("SELECT id, name FROM users ORDER BY name ASC");
} else {
    $notifications = $conn->query("SELECT * FROM notifications WHERE user_id=$user_id ORDER BY created_at DESC");
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Kenya Judicial Filing System - Notifications</title>
<style>
body { margin:0; font-family:'Segoe UI',sans-serif; background:#fff url('../assets/images/3.jpg') no-repeat center center fixed; background-size:cover; color:#333;}
.container{max-width:1200px;margin:30px auto;padding:20px;background:rgba(255,255,255,0.95);border-radius:12px;box-shadow:0 4px 15px rgba(0,0,0,0.2);}
h1{color:maroon;}
p{margin:5px 0;}
table{width:100%;border-collapse:collapse;margin-top:15px;}
th,td{border:1px solid #ccc;padding:10px;text-align:left;}
th{background:maroon;color:white;}
tr:nth-child(even){background:rgba(107,15,26,0.05);}
tr.unread{font-weight:bold;}
tr:hover{background:rgba(107,15,26,0.1);}
.btn{padding:8px 15px;border:none;border-radius:5px;cursor:pointer;font-weight:bold;margin-right:5px;}
.btn-add{background:maroon;color:white;}
.btn-add:hover{background:#8b1c2d;}
.btn-read{background:#ffd700;color:maroon;}
.btn-read:hover{background:#e6c200;}
.btn-delete{background:#ff4d4d;color:white;}
.btn-delete:hover{background:#e60000;}
.modal{display:none;position:fixed;z-index:1000;left:0;top:0;width:100%;height:100%;overflow:auto;background:rgba(0,0,0,0.5);}
.modal-content{background:white;margin:100px auto;padding:20px;border-radius:10px;max-width:500px;position:relative;}
.close{position:absolute;top:10px;right:15px;font-size:22px;cursor:pointer;font-weight:bold;color:maroon;}
.modal-content input,.modal-content select,.modal-content textarea{width:100%;padding:8px;margin:8px 0;border-radius:5px;border:1px solid #ccc;}
.court-footer{background:maroon;color:white;text-align:center;padding:12px 0;font-weight:bold;box-shadow:0 -3px 8px rgba(0,0,0,0.2);position:fixed;width:100%;bottom:0;left:0;z-index:999;}
.court-footer .footer-inner{max-width:1200px;margin:0 auto;}
@media(max-width:768px){.modal-content{margin:50px 10px;}}
</style>
</head>
<body>

<?php include("nav.php"); ?>

<div class="container">
<h1>Notifications</h1>
<p>Welcome, <strong><?php echo htmlspecialchars($user_name); ?></strong> | Phone: <?php echo htmlspecialchars($user_phone); ?></p>

<?php if($user_role=='admin'): ?>
<button type="button" class="btn btn-add" onclick="openAddModal()">+ Add Notification</button>
<?php endif; ?>

<table>
<thead>
<tr>
<th>#</th>
<?php if($user_role=='admin'): ?><th>Recipient</th><?php endif; ?>
<th>Message</th>
<th>Status</th>
<th>Created At</th>
<th>Action</th>
</tr>
</thead>
<tbody>
<?php $count=1; while($row=$notifications->fetch_assoc()): ?>
<tr data-id="<?php echo $row['id']; ?>" class="<?php echo isset($row['is_read']) && !$row['is_read'] ? 'unread' : ''; ?>">
<td><?php echo $count++; ?></td>
<?php if($user_role=='admin'): ?><td><?php echo $row['username'] ?? '-'; ?></td><?php endif; ?>
<td><?php echo $row['message']; ?></td>
<td><?php echo isset($row['is_read']) ? ($row['is_read']?'Read':'Unread') : '-'; ?></td>
<td><?php echo $row['created_at']; ?></td>
<td>
<?php if($user_role=='staff' && !$row['is_read']): ?>
<button class="btn btn-read" onclick="markRead(this)">Mark as Read</button>
<?php endif; ?>
<button class="btn btn-delete" onclick="deleteNotification(this)">Delete</button>
</td>
</tr>
<?php endwhile; ?>
</tbody>
</table>
</div>

<?php if($user_role=='admin'): ?>
<div id="notificationModal" class="modal">
<div class="modal-content">
<span class="close" onclick="closeModal()">&times;</span>
<h2>Add Notification</h2>
<form id="notificationForm">
<input type="hidden" name="ajax_action" value="add_notification">
<label>Recipient:</label>
<select name="user_id" required>
<option value="">Select User</option>
<?php while($u=$users->fetch_assoc()): ?>
<option value="<?php echo $u['id']; ?>"><?php echo $u['name']; ?></option>
<?php endwhile; ?>
</select>
<label>Message:</label>
<textarea name="message" placeholder="Notification message" required></textarea>
<button type="submit" class="btn btn-add">Send Notification</button>
</form>
</div>
</div>
<?php endif; ?>

<div class="court-footer">
<div class="footer-inner">&copy; <?php echo date("Y"); ?> Kenya Judicial System | <?php echo ucfirst($user_role); ?> Panel</div>
</div>

<script>
<?php if($user_role=='admin'): ?>
function openAddModal(){document.getElementById('notificationForm').reset();document.getElementById('notificationModal').style.display='block';}
function closeModal(){document.getElementById('notificationModal').style.display='none';}
document.getElementById('notificationForm').addEventListener('submit', function(e){
e.preventDefault();
var fd=new FormData(this);
fetch('notifications.php',{method:'POST',body:fd}).then(res=>res.json()).then(d=>{
if(d.success){location.reload();}else{alert('Error:'+d.error);}
});
});
<?php endif; ?>

function markRead(btn){
var tr=btn.closest('tr');
var id=tr.dataset.id;
var fd=new FormData();
fd.append('ajax_action','mark_read');
fd.append('notification_id',id);
fetch('notifications.php',{method:'POST',body:fd}).then(res=>res.json()).then(d=>{
if(d.success){location.reload();}else{alert('Error:'+d.error);}
});
}

function deleteNotification(btn){
if(!confirm('Are you sure?')) return;
var tr=btn.closest('tr');
var id=tr.dataset.id;
var fd=new FormData();
fd.append('ajax_action','delete_notification');
fd.append('notification_id',id);
fetch('notifications.php',{method:'POST',body:fd}).then(res=>res.json()).then(d=>{
if(d.success){location.reload();}else{alert('Error:'+d.error);}
});
}

window.onclick=function(e){if(e.target==document.getElementById('notificationModal')) closeModal();}
</script>
</body>
</html>
