<?php
$monthNames = ['', 'Januari','Februari','Maret','April','Mei','Juni','Juli','Agustus','September','Oktober','November','Desember'];
$prevMonth = $month - 1; $prevYear = $year; if ($prevMonth < 1) { $prevMonth = 12; $prevYear--; }
$nextMonth = $month + 1; $nextYear = $year; if ($nextMonth > 12) { $nextMonth = 1; $nextYear++; }
?>
<div class="d-flex justify-content-between align-items-center mb-3">
  <h5 class="fw-bold mb-0">Kalender Transaksi</h5>
  <div class="btn-group">
    <a class="btn btn-sm btn-outline-secondary" href="?page=calendar&month=<?= $prevMonth ?>&year=<?= $prevYear ?>"><i class="bi bi-chevron-left"></i></a>
    <span class="btn btn-sm btn-light disabled"><?= $monthNames[$month] ?> <?= $year ?></span>
    <a class="btn btn-sm btn-outline-secondary" href="?page=calendar&month=<?= $nextMonth ?>&year=<?= $nextYear ?>"><i class="bi bi-chevron-right"></i></a>
  </div>
</div>

<div class="card">
  <div class="card-body">
    <div class="row row-cols-7 g-2 text-center small fw-semibold text-secondary mb-1">
      <?php foreach (['Sen','Sel','Rab','Kam','Jum','Sab','Min'] as $d): ?>
        <div class="col"><?= $d ?></div>
      <?php endforeach; ?>
    </div>
    <div class="row row-cols-7 g-2">
      <?php for ($i = 1; $i < $firstDayOfWeek; $i++): ?>
        <div class="col"><div class="border rounded p-2" style="min-height:90px;"></div></div>
      <?php endfor; ?>

      <?php for ($day = 1; $day <= $daysInMonth; $day++):
        $isToday = $day == date('j') && $month == date('n') && $year == date('Y');
        $inc = $dailyTotals[$day]['income'] ?? 0;
        $exp = $dailyTotals[$day]['expense'] ?? 0;
      ?>
        <div class="col">
          <div class="border rounded p-2 <?= $isToday ? 'border-primary border-2' : '' ?>" style="min-height:90px;">
            <div class="small fw-semibold"><?= $day ?></div>
            <?php if ($inc > 0): ?><div class="small text-success text-truncate">+<?= number_format($inc, 0, ',', '.') ?></div><?php endif; ?>
            <?php if ($exp > 0): ?><div class="small text-danger text-truncate">-<?= number_format($exp, 0, ',', '.') ?></div><?php endif; ?>
          </div>
        </div>
      <?php endfor; ?>
    </div>
  </div>
</div>
