<?php
session_start();
include '../db/db.php';

// Optional admin check
// if (!isset($_SESSION["admin"])) { header("Location: login.php"); exit(); }

// Handle delete
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    $conn->query("DELETE FROM subscriptions WHERE id = $id");
    header("Location: manage_subscribers.php");
    exit();
}

// Handle export CSV
if (isset($_GET['export'])) {
    header('Content-Type: text/csv');
    header('Content-Disposition: attachment;filename="subscribers.csv"');
    $out = fopen('php://output', 'w');
    fputcsv($out, ['ID','Name','Email','Plan','Date']);
    $q = $conn->query("SELECT * FROM subscriptions ORDER BY created_at DESC");
    while ($r = $q->fetch_assoc()) {
        fputcsv($out, $r);
    }
    fclose($out);
    exit();
}

// Stats per plan
$stats = $conn->query("
    SELECT plan, COUNT(*) as total 
    FROM subscriptions 
    GROUP BY plan
")->fetch_all(MYSQLI_ASSOC);

// Prepare arrays for chart
$labels = [];
$data = [];
foreach ($stats as $s) {
    $labels[] = $s['plan'];
    $data[] = $s['total'];
}

// Fetch subscribers grouped by plan
$plans = ['Premium','Standard','Free'];
$subscribers = [];
foreach ($plans as $p) {
    $q = $conn->query("SELECT * FROM subscriptions WHERE plan='$p' ORDER BY created_at DESC");
    $subscribers[$p] = $q ? $q->fetch_all(MYSQLI_ASSOC) : [];
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>World-Class Subscribers Dashboard</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body class="bg-gray-100 flex min-h-screen">

  <!-- Sidebar -->
  <aside class="w-64 bg-indigo-700 text-white flex flex-col">
    <div class="p-6 text-center border-b border-indigo-500">
      <h1 class="text-2xl font-bold">Admin Panel</h1>
    </div>
    <nav class="flex-1 p-4 space-y-2">
      <a href="manage_subscribers.php" class="block px-4 py-2 rounded bg-indigo-600">📋 Subscribers</a>
      <a href="dashboard.php" class="block px-4 py-2 rounded hover:bg-indigo-600">📊 Dashboard</a>
      <a href="logout.php" class="block px-4 py-2 rounded hover:bg-red-600">🚪 Logout</a>
    </nav>
  </aside>

  <!-- Main Content -->
  <main class="flex-1 p-8">
    <!-- Header -->
    <div class="flex items-center justify-between mb-6">
      <h2 class="text-3xl font-bold text-gray-800">Subscribers Management</h2>
      <a href="?export=1" class="bg-green-600 text-white px-4 py-2 rounded hover:bg-green-500 shadow">⬇️ Export CSV</a>
    </div>

    <!-- Stats -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
      <div class="bg-white p-6 rounded-xl shadow hover:shadow-lg">
        <h3 class="text-gray-500">Total Subscribers</h3>
        <p class="text-3xl font-bold text-indigo-600">
          <?= array_sum($data) ?>
        </p>
      </div>
      <div class="bg-white p-6 rounded-xl shadow hover:shadow-lg">
        <h3 class="text-gray-500">Premium</h3>
        <p class="text-3xl font-bold text-green-600">
          <?= $subscribers['Premium'] ? count($subscribers['Premium']) : 0 ?>
        </p>
      </div>
      <div class="bg-white p-6 rounded-xl shadow hover:shadow-lg">
        <h3 class="text-gray-500">Standard</h3>
        <p class="text-3xl font-bold text-yellow-500">
          <?= $subscribers['Standard'] ? count($subscribers['Standard']) : 0 ?>
        </p>
      </div>
    </div>

    <!-- Chart -->
    <div class="bg-white rounded-xl shadow p-6 mb-8">
      <h3 class="text-lg font-semibold mb-4">Plan Distribution</h3>
      <canvas id="planChart" height="120"></canvas>
    </div>

    <!-- Accordion -->
    <div class="bg-white rounded-xl shadow p-6">
      <h3 class="text-lg font-semibold mb-4">Subscribers List</h3>
      <?php foreach ($plans as $plan): ?>
        <div class="mb-4 border rounded-lg overflow-hidden">
          <button class="w-full flex justify-between items-center bg-gradient-to-r from-indigo-600 to-indigo-500 text-white px-4 py-3 focus:outline-none"
                  onclick="toggleSection('<?= strtolower($plan) ?>')">
            <span class="font-semibold"><?= $plan ?> Plan (<?= count($subscribers[$plan]) ?>)</span>
            <span id="icon-<?= strtolower($plan) ?>">+</span>
          </button>
          <div id="section-<?= strtolower($plan) ?>" class="hidden bg-gray-50 p-4">
            <?php if (!empty($subscribers[$plan])): ?>
              <div class="overflow-x-auto">
                <table class="min-w-full border border-gray-200 text-sm">
                  <thead class="bg-gray-200">
                    <tr>
                      <th class="p-2 border">ID</th>
                      <th class="p-2 border">Name</th>
                      <th class="p-2 border">Email</th>
                      <th class="p-2 border">Subscribed At</th>
                      <th class="p-2 border">Actions</th>
                    </tr>
                  </thead>
                  <tbody>
                  <?php foreach ($subscribers[$plan] as $row): ?>
                    <tr class="hover:bg-gray-100">
                      <td class="p-2 border"><?= $row['id'] ?></td>
                      <td class="p-2 border"><?= htmlspecialchars($row['name']) ?></td>
                      <td class="p-2 border"><?= htmlspecialchars($row['email']) ?></td>
                      <td class="p-2 border"><?= $row['created_at'] ?></td>
                      <td class="p-2 border text-center">
                        <a href="?delete=<?= $row['id'] ?>" 
                           onclick="return confirm('Delete this subscriber?')"
                           class="bg-red-600 text-white px-3 py-1 rounded hover:bg-red-500">
                           Delete
                        </a>
                      </td>
                    </tr>
                  <?php endforeach; ?>
                  </tbody>
                </table>
              </div>
            <?php else: ?>
              <p class="text-gray-600">No <?= $plan ?> subscribers yet.</p>
            <?php endif; ?>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
  </main>

<script>
// Toggle accordion
function toggleSection(plan) {
  const section = document.getElementById("section-" + plan);
  const icon = document.getElementById("icon-" + plan);
  if (section.classList.contains("hidden")) {
    section.classList.remove("hidden");
    icon.textContent = "-";
  } else {
    section.classList.add("hidden");
    icon.textContent = "+";
  }
}

// Chart.js - Pie Chart
const ctx = document.getElementById('planChart').getContext('2d');
new Chart(ctx, {
    type: 'pie',
    data: {
        labels: <?= json_encode($labels) ?>,
        datasets: [{
            data: <?= json_encode($data) ?>,
            backgroundColor: ['#6366f1','#facc15','#22c55e']
        }]
    },
    options: { plugins: { legend: { position: 'bottom' } } }
});
</script>

</body>
</html>
