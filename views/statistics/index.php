<div class="d-flex justify-content-between align-items-center mb-3">
  <h5 class="fw-bold mb-0">Statistik Keuangan</h5>
  <form method="GET" class="d-flex gap-2">
    <input type="hidden" name="page" value="statistics">
    <select name="year" class="form-select form-select-sm" onchange="this.form.submit()">
      <?php for ($y = date('Y'); $y >= date('Y') - 5; $y--): ?>
        <option value="<?= $y ?>" <?= $y == $year ? 'selected' : '' ?>><?= $y ?></option>
      <?php endfor; ?>
    </select>
  </form>
</div>

<div class="row g-3 mb-3">
  <div class="col-lg-6">
    <div class="card h-100"><div class="card-body">
      <h6 class="fw-semibold mb-3"><i class="bi bi-graph-up me-2"></i>Trend Bulanan (Line Chart) - <?= $year ?></h6>
      <canvas id="lineChart" height="150"></canvas>
    </div></div>
  </div>
  <div class="col-lg-6">
    <div class="card h-100"><div class="card-body">
      <h6 class="fw-semibold mb-3"><i class="bi bi-bar-chart me-2"></i>Perbandingan Bulanan (Bar Chart)</h6>
      <canvas id="barChart" height="150"></canvas>
    </div></div>
  </div>
</div>

<div class="row g-3 mb-3">
  <div class="col-lg-4">
    <div class="card h-100"><div class="card-body">
      <h6 class="fw-semibold mb-3"><i class="bi bi-pie-chart me-2"></i>Pengeluaran per Kategori</h6>
      <canvas id="pieExpenseChart"></canvas>
    </div></div>
  </div>
  <div class="col-lg-4">
    <div class="card h-100"><div class="card-body">
      <h6 class="fw-semibold mb-3"><i class="bi bi-pie-chart-fill me-2"></i>Pemasukan per Kategori</h6>
      <canvas id="pieIncomeChart"></canvas>
    </div></div>
  </div>
  <div class="col-lg-4">
    <div class="card h-100"><div class="card-body">
      <h6 class="fw-semibold mb-3"><i class="bi bi-layers me-2"></i>Cash Flow Tahunan (Area Chart)</h6>
      <canvas id="areaChart"></canvas>
    </div></div>
  </div>
</div>

<div class="row g-3">
  <div class="col-md-3 col-6">
    <div class="card"><div class="card-body">
      <div class="text-secondary small">Pengeluaran Terbesar (Bulan Ini)</div>
      <div class="fw-bold text-danger"><?= $largestExpense ? format_rupiah($largestExpense['amount']) : '-' ?></div>
      <div class="small text-secondary"><?= e($largestExpense['category_name'] ?? '-') ?></div>
    </div></div>
  </div>
  <div class="col-md-3 col-6">
    <div class="card"><div class="card-body">
      <div class="text-secondary small">Pemasukan Terbesar (Bulan Ini)</div>
      <div class="fw-bold text-success"><?= $largestIncome ? format_rupiah($largestIncome['amount']) : '-' ?></div>
      <div class="small text-secondary"><?= e($largestIncome['category_name'] ?? '-') ?></div>
    </div></div>
  </div>
  <div class="col-md-3 col-6">
    <div class="card"><div class="card-body">
      <div class="text-secondary small">Total Pemasukan (5 Tahun)</div>
      <div class="fw-bold text-success"><?= format_rupiah($totalIncomeAll) ?></div>
    </div></div>
  </div>
  <div class="col-md-3 col-6">
    <div class="card"><div class="card-body">
      <div class="text-secondary small">Total Pengeluaran (5 Tahun)</div>
      <div class="fw-bold text-danger"><?= format_rupiah($totalExpenseAll) ?></div>
    </div></div>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.4/dist/chart.umd.min.js"></script>
<script>
const bulanLabels = ['Jan','Feb','Mar','Apr','Mei','Jun','Jul','Agu','Sep','Okt','Nov','Des'];
const incomeMonthly = <?= json_encode(array_values($incomeMonthly)) ?>;
const expenseMonthly = <?= json_encode(array_values($expenseMonthly)) ?>;

new Chart(document.getElementById('lineChart'), {
  type: 'line',
  data: { labels: bulanLabels, datasets: [
    { label: 'Masuk', data: incomeMonthly, borderColor: '#16a34a', tension: 0.35 },
    { label: 'Keluar', data: expenseMonthly, borderColor: '#dc2626', tension: 0.35 },
  ]},
  options: { plugins: { legend: { position: 'bottom' } } },
});

new Chart(document.getElementById('barChart'), {
  type: 'bar',
  data: { labels: bulanLabels, datasets: [
    { label: 'Masuk', data: incomeMonthly, backgroundColor: '#16a34a' },
    { label: 'Keluar', data: expenseMonthly, backgroundColor: '#dc2626' },
  ]},
  options: { plugins: { legend: { position: 'bottom' } } },
});

new Chart(document.getElementById('pieExpenseChart'), {
  type: 'pie',
  data: {
    labels: <?= json_encode(array_column($expenseByCategory, 'name')) ?>,
    datasets: [{ data: <?= json_encode(array_map('floatval', array_column($expenseByCategory, 'total'))) ?>,
                 backgroundColor: <?= json_encode(array_column($expenseByCategory, 'color')) ?> }],
  },
});

new Chart(document.getElementById('pieIncomeChart'), {
  type: 'pie',
  data: {
    labels: <?= json_encode(array_column($incomeByCategory, 'name')) ?>,
    datasets: [{ data: <?= json_encode(array_map('floatval', array_column($incomeByCategory, 'total'))) ?>,
                 backgroundColor: <?= json_encode(array_column($incomeByCategory, 'color')) ?> }],
  },
});

new Chart(document.getElementById('areaChart'), {
  type: 'line',
  data: {
    labels: <?= json_encode(array_keys($incomeYearly)) ?>,
    datasets: [
      { label: 'Masuk', data: <?= json_encode(array_values($incomeYearly)) ?>, borderColor: '#16a34a', backgroundColor: 'rgba(22,163,74,0.25)', fill: true, tension: 0.3 },
      { label: 'Keluar', data: <?= json_encode(array_values($expenseYearly)) ?>, borderColor: '#dc2626', backgroundColor: 'rgba(220,38,38,0.25)', fill: true, tension: 0.3 },
    ],
  },
  options: { plugins: { legend: { position: 'bottom' } } },
});
</script>
