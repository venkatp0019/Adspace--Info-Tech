<?php
session_start();
if (!isset($_SESSION['admin_logged_in'])) {
    header('Location: admin_login.php');
    exit;
}

include 'db_connect.php';

// Handle delete request
if(isset($_GET['delete_id'])){
    $id = $_GET['delete_id'];
    $stmt = $conn->prepare("DELETE FROM users WHERE id=?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $stmt->close();
    header("Location: admin_dashboard.php"); // Refresh table
    exit;
}

// Determine filter
$filter = $_GET['filter'] ?? 'all';
$where = '';
$order = 'ORDER BY created_at DESC';

if ($filter === 'duplicate') {
    $where = "WHERE mobile IN (SELECT mobile FROM users GROUP BY mobile HAVING COUNT(*)>1)";
    $order = "ORDER BY mobile, created_at DESC";
} elseif ($filter === 'date') {
    $order = "ORDER BY created_at DESC";
}

// Fetch users
$result = $conn->query("SELECT * FROM users $where $order");
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8"/>
<meta name="viewport" content="width=device-width, initial-scale=1"/>
<title>Admin Dashboard</title>
<style>
/* Body & Header */
body {
    font-family: 'Poppins', sans-serif;
    background: linear-gradient(135deg, #fdfbfb, #ebedee);
    padding: 20px;
    margin: 0;
}
.header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 20px;
}
.header h2 {
    color: #1e3a8a;
    text-shadow: 1px 1px 2px rgba(0,0,0,0.1);
}
.controls { display: flex; gap: 10px; }
.btn {
    padding: 10px 16px;
    border-radius: 10px;
    text-decoration: none;
    font-weight: 600;
    color: #fff;
    transition: all 0.3s;
    background: linear-gradient(90deg,#3b82f6,#2563eb);
    box-shadow:0 4px 15px rgba(59,130,246,0.3);
}
.btn:hover {
    transform: translateY(-3px);
    box-shadow:0 8px 20px rgba(59,130,246,0.4);
}
.btn.red { background: linear-gradient(90deg,#ef4444,#dc2626); }

/* Table */
.table-wrap {
    background: #fff;
    border-radius: 12px;
    padding: 15px;
    box-shadow: 0 10px 40px rgba(0,0,0,0.08);
    overflow-x:auto;
}
table { width:100%; border-collapse:collapse; }
thead th {
    position: sticky;
    top: 0;
    z-index: 2;
}
th, td {
    padding: 12px;
    text-align: left;
    border-bottom: 1px solid #e2e8f0;
    vertical-align: middle;
}
th {
    background: linear-gradient(90deg,#3b82f6,#2563eb);
    color: #fff;
    letter-spacing: 1px;
}
tr:nth-child(even){ background: #f9fafb; }
tr {
    transition: all 0.3s ease;
    opacity: 0;
    animation: fadeIn 0.5s forwards;
}
tr:hover {
    background: #f0f9ff;
    transform: translateY(-2px);
}

/* Inputs & Textareas */
input[type=text], textarea {
    width: 95%;
    padding: 6px;
    border-radius: 6px;
    background: #f9fafb;
    transition: all 0.3s;
    border: 1px solid transparent;
}
input:disabled, textarea:disabled {
    background: transparent;
    border: none;
    color: #111827;
    font-weight: 500;
    cursor: default;
}
input[type=text]:not(:disabled):hover, textarea:not(:disabled):hover {
    border:1px solid #3b82f6;
    background: #f0f9ff;
}
input[type=text]:not(:disabled):focus, textarea:not(:disabled):focus {
    border:1px solid #2563eb;
    background: #ebf8ff;
    outline: none;
}

/* Buttons */
.save-btn, .edit-btn, .delete-btn {
    padding: 6px 12px;
    border: none;
    border-radius: 6px;
    cursor: pointer;
    font-weight: 600;
    transition: all 0.3s;
    margin-right: 5px;
}
.save-btn {background: linear-gradient(90deg,#10b981,#059669); color: #fff; display:none;}
.edit-btn {background: linear-gradient(90deg,#f59e0b,#d97706); color:#fff;}
.delete-btn {background: linear-gradient(90deg,#ef4444,#b91c1c); color:#fff;}
.save-btn:hover, .edit-btn:hover, .delete-btn:hover {
    transform: translateY(-2px);
    box-shadow: 0 5px 15px rgba(0,0,0,0.2);
}

/* Status */
.status-checkbox {
    cursor: pointer;
    font-size: 20px;
    user-select: none;
    transition: all 0.3s;
}
.status-checkbox:hover { transform: scale(1.3) rotate(-10deg); }

/* Row Animation */
@keyframes fadeIn {
    to { opacity:1; }
}

/* Responsive */
@media(max-width:768px){
    table, th, td { font-size: 14px; }
    .edit-btn, .save-btn, .delete-btn { padding: 4px 8px; }
}
</style>
</head>
<body>

<div class="header">
  <h2>Admin Dashboard — Submissions</h2>
  <div class="controls">
    <a class="btn" href="?filter=duplicate">Sort by Duplicate Mobile</a>
    <a class="btn" href="?filter=date">Sort by Date</a>
    <a class="btn" href="?filter=all">Show All</a>
    <a class="btn red" href="admin_login.php?logout=1">Logout</a>
  </div>
</div>

<div class="table-wrap">
<table>
<thead>
<tr>
  <th>ID</th>
  <th>Name</th>
  <th>Mobile</th>
  <th>Purpose</th>
  <th>Submitted At</th>
  <th>Actions</th>
  <th>Status</th>
</tr>
</thead>
<tbody>
<?php while($row = $result->fetch_assoc()) { ?>
<tr data-id="<?=htmlspecialchars($row['id'])?>">
  <td><?=htmlspecialchars($row['id'])?></td>
  <td><input type="text" name="name" value="<?=htmlspecialchars($row['name'])?>" disabled></td>
  <td><input type="text" name="mobile" value="<?=htmlspecialchars($row['mobile'])?>" disabled></td>
  <td><textarea name="purpose" disabled><?=htmlspecialchars($row['purpose'])?></textarea></td>
  <td><?=htmlspecialchars($row['created_at'])?></td>
  <td>
    <button class="edit-btn">Edit</button>
    <button class="save-btn">Save</button>
    <button class="delete-btn">Delete</button>
  </td>
  <td><span class="status-checkbox" data-status="<?= $row['status'] ? 1 : 0 ?>"><?= $row['status'] ? '✅' : '❌' ?></span></td>
</tr>
<?php } ?>
</tbody>
</table>
</div>

<script>
// Edit button click
document.querySelectorAll('.edit-btn').forEach(btn => {
    btn.addEventListener('click', function() {
        const tr = this.closest('tr');
        tr.querySelectorAll('input[type=text], textarea').forEach(input => input.disabled=false);
        tr.querySelector('.save-btn').style.display='inline-block';
        this.style.display='none';
    });
});

// Save button click
document.querySelectorAll('.save-btn').forEach(btn => {
    btn.addEventListener('click', function() {
        const tr = this.closest('tr');
        const id = tr.dataset.id;
        const name = tr.querySelector('input[name=name]').value;
        const mobile = tr.querySelector('input[name=mobile]').value;
        const purpose = tr.querySelector('textarea[name=purpose]').value;

        fetch('update_user.php', {
            method: 'POST',
            headers: {'Content-Type':'application/x-www-form-urlencoded'},
            body: `id=${encodeURIComponent(id)}&name=${encodeURIComponent(name)}&mobile=${encodeURIComponent(mobile)}&purpose=${encodeURIComponent(purpose)}`
        }).then(r=>r.text()).then(res=>{
            alert('Saved successfully!');
            tr.querySelectorAll('input[type=text], textarea').forEach(input => input.disabled=true);
            tr.querySelector('.edit-btn').style.display='inline-block';
            btn.style.display='none';
        }).catch(err=>alert('Error saving!'));
    });
});

// Delete button click
document.querySelectorAll('.delete-btn').forEach(btn => {
    btn.addEventListener('click', function() {
        if(!confirm('Are you sure you want to delete this user?')) return;
        const tr = this.closest('tr');
        const id = tr.dataset.id;
        fetch(`admin_dashboard.php?delete_id=${id}`)
        .then(r=>r.text())
        .then(res=>{
            tr.remove();
            alert('User deleted!');
        }).catch(err=>alert('Error deleting!'));
    });
});

// Status checkbox click / double click
document.querySelectorAll('.status-checkbox').forEach(el => {
    el.addEventListener('click', function() {
        const id = this.closest('tr').dataset.id;
        fetch(`toggle_status.php?id=${id}&status=1`)
            .then(r=>r.json())
            .then(res=>{
                if(res.success) this.textContent='✅';
                else alert('Error: '+res.error);
            });
    });
    el.addEventListener('dblclick', function() {
        const id = this.closest('tr').dataset.id;
        fetch(`toggle_status.php?id=${id}&status=0`)
            .then(r=>r.json())
            .then(res=>{
                if(res.success) this.textContent='❌';
                else alert('Error: '+res.error);
            });
    });
});
</script>

</body>
</html>
