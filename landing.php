<?php
require 'insert.php';
require 'update.php';
require 'delete.php';
require 'select.php';
require 'join.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Simple PDO CRUD</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@300;400;500;600&family=DM+Mono:wght@400;500&display=swap" rel="stylesheet">

  <style>
    :root {
      --ink: #0f1117;
      --muted: #6b7280;
      --border: #e5e7eb;
      --surface: #ffffff;
      --bg: #f7f8fa;
      --accent: #2563eb;
      --accent-soft: #eff4ff;
      --danger: #dc2626;
      --success: #16a34a;
      --radius: 10px;
    }

    body {
      font-family: 'DM Sans', sans-serif;
      background: var(--bg);
      color: var(--ink);
      padding: 2rem;
    }

    h2 {
      font-size: 1.3rem;
      font-weight: 700;
      margin-bottom: 1.25rem;
      color: var(--ink);
    }

    .panel {
      background: var(--surface);
      border: 1px solid var(--border);
      border-radius: var(--radius);
      margin-bottom: 1.25rem;
    }

    .panel-head {
      padding: 0.85rem 1.25rem;
      border-bottom: 1px solid var(--border);
      display: flex;
      align-items: center;
      justify-content: space-between;
    }

    .panel-title {
      font-size: 0.78rem;
      font-weight: 600;
      letter-spacing: 0.07em;
      text-transform: uppercase;
      color: var(--muted);
      margin: 0;
      display: flex;
      align-items: center;
      gap: 0.45rem;
    }

    .panel-title i { color: var(--accent); }

    .count-badge {
      font-size: 0.7rem;
      font-family: 'DM Mono', monospace;
      background: var(--accent-soft);
      color: var(--accent);
      padding: 0.15rem 0.55rem;
      border-radius: 20px;
    }

    .panel-body { padding: 1.25rem; }

    label.field-label {
      font-size: 0.72rem;
      font-weight: 600;
      letter-spacing: 0.04em;
      text-transform: uppercase;
      color: var(--muted);
      margin-bottom: 0.3rem;
      display: block;
    }

    .form-control, .input-group-text {
      font-family: 'DM Sans', sans-serif;
      font-size: 0.875rem;
      border-radius: 8px !important;
      border: 1px solid var(--border);
      color: var(--ink);
    }

    .form-control:focus {
      border-color: var(--accent);
      box-shadow: 0 0 0 3px rgba(37,99,235,.08);
    }

    .input-group-text {
      background: var(--bg);
      color: var(--muted);
      border-right: none;
      font-family: 'DM Mono', monospace;
      font-size: 0.85rem;
    }

    .input-group .form-control { border-left: none; }

    .btn-submit {
      background: var(--accent);
      color: #fff;
      border: none;
      border-radius: 8px;
      font-size: 0.85rem;
      font-weight: 600;
      padding: 0.55rem 1.25rem;
      cursor: pointer;
      transition: background .15s;
      white-space: nowrap;
    }

    .btn-submit:hover { background: #1d4ed8; }

    .btn-cancel {
      font-size: 0.82rem;
      color: var(--muted);
      text-decoration: none;
      margin-left: 0.75rem;
      transition: color .15s;
    }
    .btn-cancel:hover { color: var(--ink); }

    /* TABLE */
    .data-table { width: 100%; border-collapse: collapse; }

    .data-table thead th {
      font-size: 0.7rem;
      font-weight: 600;
      text-transform: uppercase;
      letter-spacing: 0.07em;
      color: var(--muted);
      padding: 0.7rem 1rem;
      border-bottom: 1px solid var(--border);
      background: var(--bg);
      white-space: nowrap;
    }

    .data-table thead th:first-child { padding-left: 1.25rem; }
    .data-table thead th:last-child  { padding-right: 1.25rem; text-align: right; }

    .data-table tbody tr {
      border-bottom: 1px solid var(--border);
      transition: background .1s;
    }

    .data-table tbody tr:last-child { border-bottom: none; }
    .data-table tbody tr:hover { background: var(--bg); }

    .data-table td {
      padding: 0.85rem 1rem;
      font-size: 0.875rem;
      vertical-align: middle;
    }

    .data-table td:first-child { padding-left: 1.25rem; }
    .data-table td:last-child  { padding-right: 1.25rem; text-align: right; }

    .avatar {
      width: 32px; height: 32px;
      border-radius: 7px;
      background: var(--accent-soft);
      color: var(--accent);
      font-weight: 700;
      font-size: 0.78rem;
      display: inline-flex;
      align-items: center;
      justify-content: center;
      flex-shrink: 0;
      vertical-align: middle;
      margin-right: 0.5rem;
    }

    .ref-id {
      font-family: 'DM Mono', monospace;
      font-size: 0.75rem;
      color: var(--muted);
    }

    .amount-val {
      font-family: 'DM Mono', monospace;
      font-weight: 600;
      color: var(--success);
    }

    .btn-icon {
      width: 28px; height: 28px;
      border-radius: 6px;
      border: 1px solid var(--border);
      background: var(--surface);
      color: var(--muted);
      display: inline-flex;
      align-items: center;
      justify-content: center;
      font-size: 0.75rem;
      text-decoration: none;
      transition: all .15s;
    }

        input[type="number"]::-webkit-outer-spin-button,
        input[type="number"]::-webkit-inner-spin-button {
          -webkit-appearance: none;
          margin: 0;
        }

        input[type="number"] {
          -moz-appearance: textfield;
        }
    .btn-icon:hover { border-color: var(--accent); color: var(--accent); background: var(--accent-soft); }
    .btn-icon.danger:hover { border-color: var(--danger); color: var(--danger); background: #fef2f2; }
  </style>
</head>
<body>

<?php
// CHECK IF EDIT MODE
$editUser = null;

if (isset($_GET['edit'])) {
  $users_id = $_GET['edit'];
  $stmt = $pdo->prepare("SELECT users.*, orders.product, orders.amount FROM users 
    LEFT JOIN orders ON users.users_id = orders.users_id 
    WHERE users.users_id = ?");
  $stmt->execute([$users_id]);
  $editUser = $stmt->fetch(PDO::FETCH_ASSOC);
}
?>

<div style="max-width: 960px; margin: 0 auto;">

  <h2>Simple PDO CRUD</h2>

  <!-- ADD / UPDATE FORM -->
  <div class="panel">
    <div class="panel-head">
      <h6 class="panel-title">
        <i class="bi <?= $editUser ? 'bi-pencil-square' : 'bi-person-plus' ?>"></i>
        <?= $editUser ? 'Update User' : 'Add User' ?>
      </h6>
    </div>
    <div class="panel-body">
      <form method="POST">

        <?php if (!empty($editUser)): ?>
          <input type="hidden" name="users_id" value="<?= $editUser['users_id'] ?>">
        <?php endif; ?>

        <div class="row g-2 align-items-end">
          <div class="col">
            <label class="field-label">Name</label>
            <input type="text" name="name" class="form-control"
              value="<?= !empty($editUser) ? htmlspecialchars($editUser['name']) : '' ?>" required>
          </div>

          <div class="col">
            <label class="field-label">Email</label>
            <input type="email" name="email" class="form-control"
              value="<?= !empty($editUser) ? htmlspecialchars($editUser['email']) : '' ?>" required>
          </div>

          <div class="col">
            <label class="field-label">Product</label>
            <input type="text" name="product" class="form-control" placeholder=""
              value="<?= !empty($editUser) ? htmlspecialchars($editUser['product']) : '' ?>" required>
          </div>

          <div class="col-auto" style="min-width:140px;">
            <label class="field-label">Amount</label>
            <div class="input-group">
              <span class="input-group-text">₱</span>
              <input type="number" step="0.01" name="amount" class="form-control" placeholder=""
                value="<?= !empty($editUser) ? $editUser['amount'] : '' ?>" required>
            </div>
          </div>

          <div class="col-auto">
            <?php if (!empty($editUser)): ?>
              <button type="submit" name="update" class="btn-submit">Update</button>
              <a href="landing.php" class="btn-cancel">Cancel</a>
            <?php else: ?>
              <button type="submit" name="add" class="btn-submit">Add</button>
            <?php endif; ?>
          </div>
        </div>

      </form>
    </div>
  </div>

  <!-- USER TABLE -->
  <div class="panel">
    <div class="panel-head">
      <h6 class="panel-title">
        <i class="bi bi-table"></i>
        User &amp; Order List
      </h6>
      <span class="count-badge"><?= count($users) ?> Records</span>
    </div>
    <div style="overflow-x:auto;">
      <table class="data-table">
        <thead>
          <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Email</th>
            <th>Product</th>
            <th>Amount</th>
            <th>Action</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($users as $user): ?>
          <tr>
            <td class="ref-id">#<?= htmlspecialchars($user['users_id']) ?></td>
            <td>
              <span class="avatar"><?= strtoupper(substr($user['name'], 0, 1)) ?></span>
              <?= htmlspecialchars($user['name']) ?>
            </td>
            <td style="color:var(--muted);font-size:0.83rem;"><?= htmlspecialchars($user['email']) ?></td>
            <td><?= htmlspecialchars($user['product'] ?? 'No Product') ?></td>
            <td><span class="amount-val">₱<?= number_format($user['amount'] ?? 0, 0) ?></span></td>
            <td>
              <a href="?edit=<?= $user['users_id'] ?>" class="btn-icon"><i class="bi bi-pencil"></i></a>
              <a href="?delete=<?= $user['users_id'] ?>" class="btn-icon danger ms-1"
                 onclick="return confirm('Delete this record?')"><i class="bi bi-trash"></i></a>
            </td>
          </tr>
          <?php endforeach; ?>
        </tbody>
      </table>

      <?php if (empty($users)): ?>
        <div style="text-align:center;padding:3rem 1rem;color:var(--muted);font-size:0.875rem;">
          <i class="bi bi-inbox" style="font-size:2rem;display:block;margin-bottom:0.5rem;"></i>
          No records found.
        </div>
      <?php endif; ?>
    </div>
  </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>