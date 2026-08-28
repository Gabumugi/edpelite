<?php
require 'include/db_connect.php';

// Fetch course click summary grouped by course and month
$sql = "
    SELECT 
        c.course_name,
        DATE_FORMAT(cc.clicked_at, '%Y-%m') AS month,
        COUNT(*) AS clicks
    FROM course_clicks cc
    JOIN course c ON cc.course_id = c.course_id
    GROUP BY c.course_name, month
    ORDER BY month DESC, clicks DESC
";
$stmt = $pdo->query($sql);
$data = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Organize by month → course
$report = [];
foreach ($data as $row) {
    $month = $row['month'];
    $report[$month][] = [
        'course' => $row['course_name'],
        'clicks' => $row['clicks']
    ];
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <title>Course Click Report</title>
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />
</head>
<body>
<div class="container my-5">
  <h1 class="mb-4">📊 Course Click Report</h1>

  <?php if (empty($report)): ?>
    <div class="alert alert-info">No click data available.</div>
  <?php else: ?>
    <?php foreach ($report as $month => $courses): ?>
      <div class="card mb-4">
        <div class="card-header bg-primary text-white">
          <?= date("F Y", strtotime($month . "-01")) ?>
        </div>
        <div class="card-body p-0">
          <table class="table table-striped mb-0">
            <thead>
              <tr>
                <th>Course</th>
                <th>Clicks</th>
              </tr>
            </thead>
            <tbody>
              <?php foreach ($courses as $row): ?>
                <tr>
                  <td><?= htmlspecialchars($row['course']) ?></td>
                  <td><?= $row['clicks'] ?></td>
                </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        </div>
      </div>
    <?php endforeach; ?>
  <?php endif; ?>
</div>
</body>
</html>
