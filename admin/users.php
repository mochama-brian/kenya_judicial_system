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

// Safely handle undefined keys
$user_name = $user['name'] ?? 'Admin';
$user_phone = $user['phone'] ?? 'N/A';

// Enable error reporting
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

// --- AJAX HANDLER ---
if(isset($_POST['ajax_action'])){
    header('Content-Type: application/json');
    $response = [];

    try {
        if($_POST['ajax_action'] == 'add_user'){
            $stmt = $conn->prepare("INSERT INTO users (name, phone, username, password, role) VALUES (?,?,?,?,?)");
            $stmt->bind_param("sssss", $_POST['name'], $_POST['phone'], $_POST['username'], $_POST['password'], $_POST['role']);
            $stmt->execute();
            $response['success'] = true;
        }
        elseif($_POST['ajax_action'] == 'edit_user'){
            $stmt = $conn->prepare("UPDATE users SET name=?, phone=?, username=?, password=?, role=? WHERE id=?");
            $stmt->bind_param("sssssi", $_POST['name'], $_POST['phone'], $_POST['username'], $_POST['password'], $_POST['role'], $_POST['user_id']);
            $stmt->execute();
            $response['success'] = true;
        }
        elseif($_POST['ajax_action'] == 'delete_user'){
            $stmt = $conn->prepare("DELETE FROM users WHERE id=?");
            $stmt->bind_param("i", $_POST['user_id']);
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

// Fetch all users
$users = $conn->query("SELECT * FROM users ORDER BY id DESC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Admin Users - Kenya Judicial System</title>
<style>
/* Same CSS as before */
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
    <h1>Manage Users</h1>
    <p>Welcome, <strong><?php echo htmlspecialchars($user_name); ?></strong> | Phone: <?php echo htmlspecialchars($user_phone); ?></p>
    <button type="button" class="btn btn-add" onclick="openAddModal()">+ Add User</button>

    <table>
        <thead>
            <tr>
                <th>#</th>
                <th>Name</th>
                <th>Phone</th>
                <th>Username</th>
                <th>Role</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            <?php $count=1; while($row=$users->fetch_assoc()): ?>
            <tr data-id="<?php echo $row['id']; ?>"
                data-name="<?php echo htmlspecialchars($row['name']); ?>"
                data-phone="<?php echo $row['phone']; ?>"
                data-username="<?php echo htmlspecialchars($row['username']); ?>"
                data-role="<?php echo $row['role']; ?>"
                data-password="<?php echo $row['password']; ?>">
                <td><?php echo $count++; ?></td>
                <td><?php echo $row['name']; ?></td>
                <td><?php echo $row['phone']; ?></td>
                <td><?php echo $row['username']; ?></td>
                <td><?php echo ucfirst($row['role']); ?></td>
                <td>
                    <button type="button" class="btn btn-edit" onclick="openEditModal(this)">Edit</button>
                    <button type="button" class="btn btn-delete" onclick="deleteUser(this)">Delete</button>
                </td>
            </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
</div>

<!-- MODAL -->
<div id="userModal" class="modal">
    <div class="modal-content">
        <span class="close" onclick="closeModal()">&times;</span>
        <h2 id="modalTitle">Add User</h2>
        <form id="userForm">
            <input type="hidden" name="ajax_action" id="ajax_action" value="add_user">
            <input type="hidden" name="user_id" id="user_id">
            <label>Name:</label>
            <input type="text" name="name" id="name" placeholder="Full Name" required>
            <label>Phone:</label>
            <input type="text" name="phone" id="phone" placeholder="Phone Number" required>
            <label>Username:</label>
            <input type="text" name="username" id="username" placeholder="Username" required>
            <label>Password:</label>
            <input type="text" name="password" id="password" placeholder="Password" required>
            <label>Role:</label>
            <select name="role" id="role" required>
                <option value="admin">Admin</option>
                <option value="staff">Staff</option>
            </select>
            <button type="submit" class="btn btn-add">Save User</button>
        </form>
    </div>
</div>

<div class="court-footer">
    <div class="footer-inner">&copy; <?php echo date("Y"); ?> Kenya Judicial System | Admin Panel</div>
</div>

<script>
function openAddModal(){
    document.getElementById('modalTitle').innerText = 'Add User';
    document.getElementById('ajax_action').value = 'add_user';
    document.getElementById('userForm').reset();
    document.getElementById('userModal').style.display='block';
}
function openEditModal(btn){
    var tr = btn.closest('tr');
    document.getElementById('modalTitle').innerText = 'Edit User';
    document.getElementById('ajax_action').value = 'edit_user';
    document.getElementById('user_id').value = tr.dataset.id;
    document.getElementById('name').value = tr.dataset.name;
    document.getElementById('phone').value = tr.dataset.phone;
    document.getElementById('username').value = tr.dataset.username;
    document.getElementById('password').value = tr.dataset.password;
    document.getElementById('role').value = tr.dataset.role;
    document.getElementById('userModal').style.display='block';
}
function closeModal(){ document.getElementById('userModal').style.display='none'; }

function deleteUser(btn){
    if(confirm("Are you sure you want to delete this user?")){
        var tr = btn.closest('tr');
        var user_id = tr.dataset.id;
        var formData = new FormData();
        formData.append('ajax_action','delete_user');
        formData.append('user_id',user_id);

        fetch('users.php', {method:'POST', body:formData})
        .then(res=>res.json())
        .then(data=>{
            if(data.success){ location.reload(); }
            else { alert('Error: ' + data.error); }
        });
    }
}

document.getElementById('userForm').addEventListener('submit', function(e){
    e.preventDefault();
    var formData = new FormData(this);
    fetch('users.php', {method:'POST', body:formData})
    .then(res=>res.json())
    .then(data=>{
        if(data.success){ location.reload(); }
        else { alert('Error: ' + data.error); }
    });
});

window.onclick = function(e){
    if(e.target == document.getElementById('userModal')) closeModal();
}
</script>
</body>
</html>
