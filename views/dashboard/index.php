<?php
$hour = (int) date('H');
$greeting = $hour < 11 ? 'Selamat Pagi' : ($hour < 15 ? 'Selamat Siang' : ($hour < 18 ? 'Selamat Sore' : 'Selamat Malam'));

function trend_badge(?float $trend, bool $higherIsGood = true): string
{
    if ($trend === null) {
        return '';
    }
    $isUp = $trend >= 0;
    $isGood = $higherIsGood ? $isUp : !$isUp;
    $icon = $isUp ? 'bi-arrow-up-right' : 'bi-arrow-down-right';
    return '<span class="stat-trend"><i class="bi ' . $icon . '"></i> ' . abs($trend) . '% vs bulan lalu</span>';
}
?>
<div class="welcome-banner mb-4">
  <div class="row align-items-center">
    <div class="col-md-7">
      <div class="small opacity-75 mb-1"><?= e($greeting) ?>, <?= e($_SESSION['user_name'] ?? '') ?> <i class="bi bi-stars"></i></div>
      <div class="fs-6 opacity-75 mb-2">Total Saldo Anda Saat Ini</div>
      <div class="balance-figure"><?= format_rupiah($balance) ?></div>
    </div>
    <div class="col-md-5 text-md-end mt-3 mt-md-0">
      <a href="<?= BASE_URL ?>/index.php?page=income&action=create" class="btn btn-light btn-sm fw-semibold me-2">
        <i class="bi bi-plus-lg me-1"></i>Uang Masuk
      </a>
      <a href="<?= BASE_URL ?>/index.php?page=expense&action=create" class="btn btn-outline-light btn-sm fw-semibold">
        <i class="bi bi-plus-lg me-1"></i>Uang Keluar
      </a>
    </div>
  </div>
</div>

<div class="row g-3 mb-4">
  <div class="col-6 col-md-3">
    <div class="stat-card bg-balance">
      <div class="d-flex justify-content-between align-items-start mb-3">
        <div class="stat-icon"><i class="bi bi-wallet2"></i></div>
      </div>
      <div class="small stat-label">Total Saldo</div>
      <div class="stat-value"><?= format_rupiah($balance) ?></div>
      <?= trend_badge($balanceTrend, true) ?>
    </div>
  </div>
  <div class="col-6 col-md-3">
    <div class="stat-card bg-income">
      <div class="d-flex justify-content-between align-items-start mb-3">
        <div class="stat-icon"><i class="bi bi-arrow-down-circle"></i></div>
      </div>
      <div class="small stat-label">Total Uang Masuk</div>
      <div class="stat-value"><?= format_rupiah($totalIncome) ?></div>
      <?= trend_badge($incomeTrend, true) ?>
    </div>
  </div>
  <div class="col-6 col-md-3">
    <div class="stat-card bg-expense">
      <div class="d-flex justify-content-between align-items-start mb-3">
        <div class="stat-icon"><i class="bi bi-arrow-up-circle"></i></div>
      </div>
      <div class="small stat-label">Total Uang Keluar</div>
      <div class="stat-value"><?= format_rupiah($totalExpense) ?></div>
      <?= trend_badge($expenseTrend, false) ?>
    </div>
  </div>
  <div class="col-6 col-md-3">
    <div class="stat-card bg-count">
      <div class="d-flex justify-content-between align-items-start mb-3">
        <div class="stat-icon"><i class="bi bi-receipt"></i></div>
      </div>
      <div class="small stat-label">Jumlah Transaksi</div>
      <div class="stat-value"><?= number_format($totalTransactions) ?></div>
      <span class="stat-trend"><i class="bi bi-calendar3"></i> <?= $monthCount ?> bulan ini</span>
    </div>
  </div>
</div>

<div class="row g-3 mb-4">
  <div class="col-md-6">
    <div class="card h-100 shadow-hover">
      <div class="card-body">
        <div class="section-title mb-3">
          <span class="icon-badge bg-primary bg-opacity-10 text-primary"><i class="bi bi-calendar-day"></i></span>
          Ringkasan Hari Ini
        </div>
        <div class="d-flex justify-content-between border-bottom py-2">
          <span class="text-secondary small"><i class="bi bi-arrow-down-circle text-success me-1"></i>Uang Masuk</span>
          <span class="fw-semibold text-success"><?= format_rupiah($todayIncome) ?></span>
        </div>
        <div class="d-flex justify-content-between border-bottom py-2">
          <span class="text-secondary small"><i class="bi bi-arrow-up-circle text-danger me-1"></i>Uang Keluar</span>
          <span class="fw-semibold text-danger"><?= format_rupiah($todayExpense) ?></span>
        </div>
        <div class="d-flex justify-content-between py-2">
          <span class="text-secondary small"><i class="bi bi-receipt me-1"></i>Jumlah Transaksi</span>
          <span class="fw-semibold"><?= $todayCount ?></span>
        </div>
      </div>
    </div>
  </div>
  <div class="col-md-6">
    <div class="card h-100 shadow-hover">
      <div class="card-body">
        <div class="section-title mb-3">
          <span class="icon-badge bg-primary bg-opacity-10 text-primary"><i class="bi bi-calendar-month"></i></span>
          Ringkasan Bulan Ini
        </div>
        <div class="d-flex justify-content-between border-bottom py-2">
          <span class="text-secondary small"><i class="bi bi-arrow-down-circle text-success me-1"></i>Uang Masuk</span>
          <span class="fw-semibold text-success"><?= format_rupiah($monthIncome) ?></span>
        </div>
        <div class="d-flex justify-content-between border-bottom py-2">
          <span class="text-secondary small"><i class="bi bi-arrow-up-circle text-danger me-1"></i>Uang Keluar</span>
          <span class="fw-semibold text-danger"><?= format_rupiah($monthExpense) ?></span>
        </div>
        <div class="d-flex justify-content-between py-2">
          <span class="text-secondary small"><i class="bi bi-receipt me-1"></i>Jumlah Transaksi</span>
          <span class="fw-semibold"><?= $monthCount ?></span>
        </div>
      </div>
    </div>
  </div>
</div>

<div class="row g-3 mb-4">
  <div class="col-lg-8">
    <div class="card h-100 shadow-hover">
      <div class="card-body">
        <div class="section-title mb-3">
          <span class="icon-badge bg-primary bg-opacity-10 text-primary"><i class="bi bi-graph-up"></i></span>
          Grafik Cash Flow (<?= date('Y') ?>)
        </div>
        <canvas id="cashflowChart" height="110"></canvas>
      </div>
    </div>
  </div>
  <div class="col-lg-4">
    <div class="card h-100 shadow-hover">
      <div class="card-body">
        <div class="section-title mb-3">
          <span class="icon-badge bg-primary bg-opacity-10 text-primary"><i class="bi bi-pie-chart"></i></span>
          Persentase Transaksi
        </div>
        <div class="position-relative">
          <canvas id="percentageChart" height="190"></canvas>
          <div class="position-absolute top-50 start-50 translate-middle text-center">
            <div class="fs-5 fw-bold"><?= $incomePercentage ?>%</div>
            <div class="text-secondary" style="font-size:0.7rem;">Masuk</div>
          </div>
        </div>
        <div class="d-flex justify-content-around mt-3 small">
          <span><i class="bi bi-square-fill text-success me-1"></i>Masuk <?= $incomePercentage ?>%</span>
          <span><i class="bi bi-square-fill text-danger me-1"></i>Keluar <?= $expensePercentage ?>%</span>
        </div>
      </div>
    </div>
  </div>
</div>

<div class="row g-3 mb-4">
  <div class="col-md-3 col-6">
    <div class="mini-metric h-100">
      <div class="text-secondary small mb-1"><i class="bi bi-graph-up-arrow me-1"></i>Rata-rata Pemasukan</div>
      <div class="fw-bold text-success"><?= format_rupiah($avgIncome) ?></div>
    </div>
  </div>
  <div class="col-md-3 col-6">
    <div class="mini-metric h-100">
      <div class="text-secondary small mb-1"><i class="bi bi-graph-down-arrow me-1"></i>Rata-rata Pengeluaran</div>
      <div class="fw-bold text-danger"><?= format_rupiah($avgExpense) ?></div>
    </div>
  </div>
  <div class="col-md-3 col-6">
    <div class="mini-metric h-100">
      <div class="text-secondary small mb-1"><i class="bi bi-trophy me-1"></i>Pemasukan Terbesar</div>
      <div class="fw-bold text-success"><?= $largestIncome ? format_rupiah($largestIncome['amount']) : '-' ?></div>
      <div class="small text-secondary text-truncate"><?= e($largestIncome['category_name'] ?? '') ?></div>
    </div>
  </div>
  <div class="col-md-3 col-6">
    <div class="mini-metric h-100">
      <div class="text-secondary small mb-1"><i class="bi bi-exclamation-diamond me-1"></i>Pengeluaran Terbesar</div>
      <div class="fw-bold text-danger"><?= $largestExpense ? format_rupiah($largestExpense['amount']) : '-' ?></div>
      <div class="small text-secondary text-truncate"><?= e($largestExpense['category_name'] ?? '') ?></div>
    </div>
  </div>
</div>

<div class="card shadow-hover">
  <div class="card-body">
    <div class="d-flex justify-content-between align-items-center mb-3">
      <div class="section-title mb-0">
        <span class="icon-badge bg-primary bg-opacity-10 text-primary"><i class="bi bi-clock-history"></i></span>
        Transaksi Terbaru
      </div>
      <a href="<?= BASE_URL ?>/index.php?page=history" class="small fw-semibold text-decoration-none">Lihat semua <i class="bi bi-arrow-right"></i></a>
    </div>
    <div class="table-responsive">
      <table class="table table-hover align-middle mb-0">
        <thead>
          <tr class="small text-secondary">
            <th>Kategori</th><th>Keterangan</th><th>Tanggal</th><th class="text-end">Nominal</th><th>Status</th>
          </tr>
        </thead>
        <tbody>
        <?php if (empty($recentTransactions)): ?>
          <tr><td colspan="5" class="text-center text-secondary py-5"><i class="bi bi-inbox fs-2 d-block mb-2"></i>Belum ada transaksi.</td></tr>
        <?php endif; ?>
        <?php foreach ($recentTransactions as $trx): ?>
          <tr>
            <td>
              <div class="d-flex align-items-center gap-2">
                <span class="category-avatar" style="background-color:<?= e($trx['category_color']) ?>">
                  <i class="bi <?= e($trx['category_icon'] ?: 'bi-tag') ?>"></i>
                </span>
                <span class="small fw-semibold"><?= e($trx['category_name']) ?></span>
              </div>
            </td>
            <td class="small text-truncate text-secondary" style="max-width:220px;"><?= e($trx['description'] ?: ($trx['flow'] === 'income' ? $trx['source'] : $trx['destination'])) ?></td>
            <td class="small text-secondary"><?= format_tanggal($trx['transaction_date']) ?></td>
            <td class="text-end fw-semibold <?= $trx['flow'] === 'income' ? 'text-success' : 'text-danger' ?>">
              <?= $trx['flow'] === 'income' ? '+' : '-' ?> <?= format_rupiah($trx['amount']) ?>
            </td>
            <td><span class="badge badge-status-<?= e($trx['status']) ?>"><?= e(ucfirst($trx['status'])) ?></span></td>
          </tr>
        <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.4/dist/chart.umd.min.js"></script>
<script>
const bulanLabels = ['Jan','Feb','Mar','Apr','Mei','Jun','Jul','Agu','Sep','Okt','Nov','Des'];
const rupiahTick = (v) => 'Rp ' + new Intl.NumberFormat('id-ID').format(v);

const cfCtx = document.getElementById('cashflowChart').getContext('2d');
const incomeGradient = cfCtx.createLinearGradient(0, 0, 0, 260);
incomeGradient.addColorStop(0, 'rgba(22,163,74,0.28)');
incomeGradient.addColorStop(1, 'rgba(22,163,74,0.02)');
const expenseGradient = cfCtx.createLinearGradient(0, 0, 0, 260);
expenseGradient.addColorStop(0, 'rgba(220,38,38,0.28)');
expenseGradient.addColorStop(1, 'rgba(220,38,38,0.02)');

new Chart(cfCtx, {
  type: 'line',
  data: {
    labels: bulanLabels,
    datasets: [
      {
        label: 'Uang Masuk',
        data: <?= json_encode(array_values($incomeMonthly)) ?>,
        borderColor: '#16a34a',
        backgroundColor: incomeGradient,
        pointBackgroundColor: '#16a34a',
        pointRadius: 3,
        pointHoverRadius: 5,
        borderWidth: 2.5,
        tension: 0.4,
        fill: true,
      },
      {
        label: 'Uang Keluar',
        data: <?= json_encode(array_values($expenseMonthly)) ?>,
        borderColor: '#dc2626',
        backgroundColor: expenseGradient,
        pointBackgroundColor: '#dc2626',
        pointRadius: 3,
        pointHoverRadius: 5,
        borderWidth: 2.5,
        tension: 0.4,
        fill: true,
      },
    ],
  },
  options: {
    responsive: true,
    interaction: { mode: 'index', intersect: false },
    plugins: {
      legend: { position: 'bottom', labels: { usePointStyle: true, boxWidth: 8 } },
      tooltip: {
        callbacks: { label: (ctx) => ctx.dataset.label + ': ' + rupiahTick(ctx.parsed.y) },
      },
    },
    scales: {
      y: { ticks: { callback: rupiahTick }, grid: { color: 'rgba(128,128,128,0.1)' } },
      x: { grid: { display: false } },
    },
  },
});

new Chart(document.getElementById('percentageChart'), {
  type: 'doughnut',
  data: {
    labels: ['Uang Masuk', 'Uang Keluar'],
    datasets: [{
      data: [<?= $incomePercentage ?>, <?= $expensePercentage ?>],
      backgroundColor: ['#16a34a', '#dc2626'],
      borderWidth: 0,
      hoverOffset: 6,
    }],
  },
  options: {
    responsive: true,
    cutout: '72%',
    plugins: { legend: { display: false } },
  },
});
</script>
