<?php
$esc = static function ($value) {
  return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
};

$task_payload = [];
foreach ($tasks as $t) {
  $name_parts = preg_split('/\s+/', trim((string) ($t['assignee_name'] ?? '')));
  $initials   = '';
  if (!empty($name_parts[0])) {
    $initials .= strtoupper(substr($name_parts[0], 0, 1));
  }
  if (!empty($name_parts[1])) {
    $initials .= strtoupper(substr($name_parts[1], 0, 1));
  }
  if ($initials === '') {
    $initials = '?';
  }

  $task_payload[] = [
    'id'                 => (int) $t['id'],
    'title'              => (string) $t['title'],
    'status'             => (string) $t['status'],
    'start_at'           => $t['start_at'],
    'due_date'           => $t['due_date'],
    'depends_on_task_id' => $t['depends_on_task_id'] ? (int) $t['depends_on_task_id'] : NULL,
    'assignee_name'      => (string) ($t['assignee_name'] ?: 'Belum Ditunjuk'),
    'initials'           => $initials
  ];
}
?>

<style>
  .gantt-scroll {
    overflow-x: auto;
    padding-bottom: 4px;
  }
  .gantt-canvas {
    position: relative;
    background: #fafafa;
    border: 1px solid #e5e7eb;
    border-radius: 0.75rem;
    overflow: hidden;
  }
  .gantt-grid {
    position: absolute;
    inset: 0 0 34px 0;
    display: flex;
    pointer-events: none;
  }
  .gantt-grid-col {
    flex: 1 0 0;
    border-right: 1px dashed #e5e7eb;
  }
  .gantt-grid-col:last-child {
    border-right: 0;
  }
  .gantt-svg {
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    pointer-events: none;
    z-index: 1;
  }
  .gantt-bars {
    position: relative;
    z-index: 2;
  }
  .gantt-bar {
    position: absolute;
    height: 36px;
    border-radius: 0.6rem;
    background: #ffffff;
    border: 1px solid #d4d4d8;
    box-shadow: 0 2px 6px rgba(17, 17, 17, 0.05);
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 8px;
    padding: 0 10px 0 13px;
    text-decoration: none;
    color: #111111;
    transition: border-color 0.15s ease, transform 0.15s ease;
  }
  .gantt-bar:hover {
    border-color: #111111;
    transform: translateY(-1px);
    color: #111111;
  }
  .gantt-stripe {
    position: absolute;
    left: 0;
    top: 0;
    bottom: 0;
    width: 4px;
    border-radius: 0.6rem 0 0 0.6rem;
  }
  .gantt-bar-title {
    font-size: 0.75rem;
    font-weight: 700;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
  }
  .gantt-avatar {
    width: 22px;
    height: 22px;
    border-radius: 50%;
    background: #111111;
    color: #ffffff;
    font-size: 0.625rem;
    font-weight: 700;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
  }
  .gantt-axis {
    position: absolute;
    left: 0;
    right: 0;
    bottom: 0;
    height: 34px;
    display: flex;
    background: #ffffff;
    border-top: 1px solid #e5e7eb;
  }
  .gantt-tick {
    flex: 1 0 0;
    display: flex;
    align-items: center;
    padding-left: 8px;
    font-size: 0.6875rem;
    font-weight: 600;
    color: #71717a;
    border-right: 1px solid #f4f4f5;
    white-space: nowrap;
    overflow: hidden;
  }
  .gantt-tick:last-child {
    border-right: 0;
  }
</style>

<div class="row g-4 mb-4">
  <div class="col-xl-3 col-sm-6">
    <div class="card shadow-sm h-100">
      <div class="card-body p-3 d-flex align-items-center justify-content-between">
        <div>
          <p class="text-xs mb-1 text-uppercase font-weight-bold text-secondary">Total Proyek</p>
          <h4 class="font-weight-bolder mb-0 text-dark"><?= $stats['total_projects']; ?></h4>
        </div>
        <div class="stat-icon-mono">
          <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M20 20a2 2 0 0 0 2-2V8a2 2 0 0 0-2-2h-7.9a2 2 0 0 1-1.69-.9L9.6 3.9A2 2 0 0 0 7.93 3H4a2 2 0 0 0-2 2v13a2 2 0 0 0 2 2Z"/></svg>
        </div>
      </div>
    </div>
  </div>
  <div class="col-xl-3 col-sm-6">
    <div class="card shadow-sm h-100">
      <div class="card-body p-3 d-flex align-items-center justify-content-between">
        <div>
          <p class="text-xs mb-1 text-uppercase font-weight-bold text-secondary">Tugas Aktif</p>
          <h4 class="font-weight-bolder mb-0 text-dark"><?= $stats['active_tasks']; ?></h4>
        </div>
        <div class="stat-icon-mono">
          <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="9"/><polyline points="12 7 12 12 15 14"/></svg>
        </div>
      </div>
    </div>
  </div>
  <div class="col-xl-3 col-sm-6">
    <div class="card shadow-sm h-100">
      <div class="card-body p-3 d-flex align-items-center justify-content-between">
        <div>
          <p class="text-xs mb-1 text-uppercase font-weight-bold text-secondary">Tugas Selesai</p>
          <h4 class="font-weight-bolder mb-0 text-dark"><?= $stats['completed_tasks']; ?></h4>
        </div>
        <div class="stat-icon-mono">
          <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="9"/><path d="m9 12 2 2 4-4"/></svg>
        </div>
      </div>
    </div>
  </div>
  <div class="col-xl-3 col-sm-6">
    <div class="card shadow-sm h-100">
      <div class="card-body p-3 d-flex align-items-center justify-content-between">
        <div>
          <p class="text-xs mb-1 text-uppercase font-weight-bold text-secondary">Ketepatan Deadline</p>
          <h4 class="font-weight-bolder mb-0 text-dark"><?= $stats['deadline_accuracy']; ?>%</h4>
        </div>
        <div class="stat-icon-mono">
          <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="9"/><circle cx="12" cy="12" r="5"/><circle cx="12" cy="12" r="1"/></svg>
        </div>
      </div>
    </div>
  </div>
</div>

<div class="card shadow-sm mb-4">
  <div class="card-header pb-0 d-flex flex-wrap justify-content-between align-items-center gap-3">
    <div>
      <h6 class="font-weight-bolder mb-0">Peta Timeline &amp; Urutan Tugas</h6>
      <p class="text-xs text-secondary mb-0">
        <?php if ($selected_project): ?>
          <?= $esc($selected_project['name']); ?> &middot; Garis lengkung menunjukkan ketergantungan antar tugas &middot; Klik bar untuk membuka Kanban
        <?php else: ?>
          Garis lengkung menunjukkan ketergantungan antar tugas &middot; Klik bar untuk membuka Kanban
        <?php endif; ?>
      </p>
    </div>

    <div class="d-flex flex-wrap align-items-center gap-2">
      <?php if (!empty($all_projects)): ?>
      <select class="form-select form-select-sm w-auto" aria-label="Pilih Proyek" onchange="if (this.value) window.location.href = this.value;">
        <?php foreach ($all_projects as $ap): ?>
        <option value="<?= base_url('dashboard?project_id=' . (int) $ap['id']); ?>" <?= ($selected_project && (int) $ap['id'] === (int) $selected_project['id']) ? 'selected' : ''; ?>>
          <?= $esc($ap['name']); ?>
        </option>
        <?php endforeach; ?>
      </select>
      <?php endif; ?>

      <div class="btn-group btn-group-sm" role="group" aria-label="Skala Timeline" id="scaleSwitcher">
        <button type="button" class="btn btn-outline-dark mb-0" data-scale="Hours">Hours</button>
        <button type="button" class="btn btn-outline-dark mb-0" data-scale="Day">Day</button>
        <button type="button" class="btn btn-dark mb-0 active" data-scale="Week">Week</button>
        <button type="button" class="btn btn-outline-dark mb-0" data-scale="Month">Month</button>
      </div>
    </div>
  </div>

  <div class="card-body">
    <?php if (!$selected_project): ?>
      <div class="text-center py-5 border border-dashed rounded">
        <h6 class="mb-1">Belum ada proyek</h6>
        <p class="text-xs text-secondary mb-0">Tambahkan proyek terlebih dahulu untuk melihat peta timeline tugas.</p>
      </div>
    <?php elseif (empty($tasks)): ?>
      <div class="text-center py-5 border border-dashed rounded">
        <h6 class="mb-1">Belum ada tugas pada proyek ini</h6>
        <p class="text-xs text-secondary mb-3">Tambahkan tugas di Kanban Board untuk melihat peta timeline dan dependensi.</p>
        <a href="<?= base_url('projects/board/' . (int) $selected_project['id']); ?>" class="btn btn-sm btn-dark mb-0">Buka Kanban Board</a>
      </div>
    <?php else: ?>
      <div class="gantt-scroll" id="ganttScroll">
        <div class="gantt-canvas" id="ganttCanvas">
          <div class="gantt-grid" id="ganttGrid"></div>
          <svg class="gantt-svg" id="ganttSvg"></svg>
          <div class="gantt-bars" id="ganttBars"></div>
          <div class="gantt-axis" id="ganttAxis"></div>
        </div>
      </div>
    <?php endif; ?>
  </div>
</div>

<div class="row g-4">
  <?php foreach ($division_cards as $div):
    $not_done    = (int) $div['not_done_count'];
    $in_progress = (int) $div['in_progress_count'];
    $done        = (int) $div['done_count'];
    $total       = (int) $div['total_count'];
    $members     = (int) $div['member_count'];

    $max_val = max($not_done, $in_progress, $done, 1);
    $pts     = [
      ['x' => 6,   'v' => $not_done],
      ['x' => 42,  'v' => (int) round(($not_done + $in_progress) / 2)],
      ['x' => 78,  'v' => $in_progress],
      ['x' => 114, 'v' => $done]
    ];
    $coords = [];
    foreach ($pts as $pt) {
      $y        = 32 - round(($pt['v'] / $max_val) * 24);
      $coords[] = $pt['x'] . ',' . $y;
    }
    $poly_points = implode(' ', $coords);
    $spark_color = ($done >= $not_done) ? '#111111' : '#71717a';
    $pct         = $total > 0 ? round(($done / $total) * 100) : 0;
  ?>
  <div class="col-xl-4 col-md-6">
    <div class="card shadow-sm h-100">
      <div class="card-body d-flex flex-column">
        <div class="d-flex justify-content-between align-items-center mb-3">
          <h6 class="font-weight-bolder mb-0 text-dark"><?= $esc($div['name']); ?></h6>
          <span class="badge bg-dark text-white"><?= $members; ?> Anggota</span>
        </div>

        <div class="d-flex justify-content-between align-items-center gap-3 mb-3">
          <div class="d-flex flex-column gap-2">
            <div class="d-flex align-items-center gap-2">
              <span class="badge bg-light text-dark border" style="min-width: 34px;"><?= $not_done; ?></span>
              <span class="text-xs text-dark font-weight-bold">Belum Mulai</span>
            </div>
            <div class="d-flex align-items-center gap-2">
              <span class="badge bg-light text-dark border" style="min-width: 34px;"><?= $in_progress; ?></span>
              <span class="text-xs text-dark font-weight-bold">Dikerjakan</span>
            </div>
            <div class="d-flex align-items-center gap-2">
              <span class="badge bg-dark text-white" style="min-width: 34px;"><?= $done; ?></span>
              <span class="text-xs text-dark font-weight-bold">Selesai</span>
            </div>
          </div>

          <svg width="120" height="38" viewBox="0 0 120 38" aria-label="Sparkline <?= $esc($div['name']); ?>">
            <polyline fill="none" stroke="<?= $spark_color; ?>" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" points="<?= $poly_points; ?>" />
            <?php
              $last_coord = explode(',', end($coords));
            ?>
            <circle cx="<?= $last_coord[0]; ?>" cy="<?= $last_coord[1]; ?>" r="3" fill="<?= $spark_color; ?>" />
          </svg>
        </div>

        <div class="mt-auto pt-3 border-top">
          <div class="d-flex justify-content-between align-items-center text-xs mb-1">
            <span class="text-secondary"><?= $done; ?>/<?= $total; ?> tugas selesai</span>
            <span class="font-weight-bold text-dark"><?= $pct; ?>%</span>
          </div>
          <div class="progress" style="height: 6px;">
            <div class="progress-bar" role="progressbar" style="width: <?= $pct; ?>%;" aria-valuenow="<?= $pct; ?>" aria-valuemin="0" aria-valuemax="100"></div>
          </div>
        </div>
      </div>
    </div>
  </div>
  <?php endforeach; ?>
</div>

<?php if ($selected_project): ?>
<script>
document.addEventListener('DOMContentLoaded', function () {
  var tasks = <?= json_encode($task_payload); ?>;
  if (!tasks || tasks.length === 0) return;

  var boardUrl     = <?= json_encode(base_url('projects/board/' . (int) $selected_project['id'])); ?>;
  var projStartRaw = <?= json_encode($selected_project['start_date'] ?: date('Y-m-d')); ?>;
  var projEndRaw   = <?= json_encode($selected_project['end_date'] ?: date('Y-m-d', strtotime('+7 days'))); ?>;

  var canvasEl = document.getElementById('ganttCanvas');
  var gridEl   = document.getElementById('ganttGrid');
  var svgEl    = document.getElementById('ganttSvg');
  var barsEl   = document.getElementById('ganttBars');
  var axisEl   = document.getElementById('ganttAxis');
  var scrollEl = document.getElementById('ganttScroll');

  var currentScale = 'Week';
  var monthNames   = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];
  var statusColors = {
    done: '#111111',
    in_progress: '#3f3f46',
    todo: '#71717a',
    backlog: '#d4d4d8'
  };

  function parseDateMs(str, fallbackMs) {
    if (!str) return fallbackMs;
    var iso = String(str).replace(' ', 'T');
    var ms  = Date.parse(iso);
    return isNaN(ms) ? fallbackMs : ms;
  }

  var defaultStartMs = parseDateMs(projStartRaw + 'T09:00:00', Date.now());
  var defaultEndMs   = parseDateMs(projEndRaw + 'T17:00:00', defaultStartMs + 7 * 86400000);

  var normalized = tasks.map(function (t, idx) {
    var sMs = parseDateMs(t.start_at, defaultStartMs + idx * 86400000);
    var eMs = parseDateMs(t.due_date, sMs + 2 * 86400000);
    if (eMs <= sMs) eMs = sMs + 3600000 * 8;
    return {
      id: t.id,
      title: t.title,
      status: t.status,
      startMs: sMs,
      endMs: eMs,
      dependsOn: t.depends_on_task_id,
      assigneeName: t.assignee_name,
      initials: t.initials,
      row: idx
    };
  });

  var minTaskMs = Math.min.apply(null, normalized.map(function (t) { return t.startMs; }));
  var maxTaskMs = Math.max.apply(null, normalized.map(function (t) { return t.endMs; }));

  function buildTimelineSpec(scale) {
    var ticks = [];
    var winStart, winEnd, canvasWidth;
    var baseWidth = scrollEl ? Math.max(scrollEl.clientWidth - 4, 760) : 880;

    if (scale === 'Month') {
      var sDate = new Date(minTaskMs);
      var eDate = new Date(maxTaskMs);
      var startMon = new Date(sDate.getFullYear(), sDate.getMonth(), 1);
      var endMon   = new Date(eDate.getFullYear(), eDate.getMonth() + 1, 1);
      var cur = new Date(startMon.getTime());
      while (cur < endMon) {
        ticks.push(monthNames[cur.getMonth()] + ' ' + String(cur.getFullYear()).slice(2));
        cur = new Date(cur.getFullYear(), cur.getMonth() + 1, 1);
      }
      while (ticks.length < 3) {
        ticks.push(monthNames[cur.getMonth()] + ' ' + String(cur.getFullYear()).slice(2));
        cur = new Date(cur.getFullYear(), cur.getMonth() + 1, 1);
      }
      winStart = startMon.getTime();
      winEnd   = cur.getTime();
      canvasWidth = Math.max(baseWidth, ticks.length * 180);
    } else if (scale === 'Week') {
      var d0 = new Date(minTaskMs);
      d0.setHours(0, 0, 0, 0);
      winStart = d0.getTime();
      var weekMs   = 7 * 86400000;
      var numWeeks = Math.max(4, Math.ceil((maxTaskMs - winStart) / weekMs));
      winEnd = winStart + numWeeks * weekMs;
      for (var w = 0; w < numWeeks; w++) {
        var wd = new Date(winStart + w * weekMs);
        ticks.push('Mg ' + (w + 1) + ' (' + wd.getDate() + ' ' + monthNames[wd.getMonth()] + ')');
      }
      canvasWidth = Math.max(baseWidth, numWeeks * 150);
    } else if (scale === 'Day') {
      var ds = new Date(minTaskMs);
      ds.setHours(0, 0, 0, 0);
      winStart = ds.getTime();
      var dayMs   = 86400000;
      var numDays = Math.max(7, Math.ceil((maxTaskMs - winStart) / dayMs) + 1);
      winEnd = winStart + numDays * dayMs;
      for (var d = 0; d < numDays; d++) {
        var dd = new Date(winStart + d * dayMs);
        ticks.push(dd.getDate() + ' ' + monthNames[dd.getMonth()]);
      }
      canvasWidth = Math.max(baseWidth, numDays * 56);
    } else {
      var hs = new Date(minTaskMs);
      hs.setMinutes(0, 0, 0);
      winStart = hs.getTime();
      var spanHours = Math.max(12, Math.ceil((maxTaskMs - winStart) / 3600000));
      var stepHours = spanHours <= 48 ? 2 : (spanHours <= 144 ? 6 : 12);
      var numSlots  = Math.max(8, Math.ceil(spanHours / stepHours));
      winEnd = winStart + numSlots * stepHours * 3600000;
      for (var h = 0; h < numSlots; h++) {
        var hd = new Date(winStart + h * stepHours * 3600000);
        var hh = String(hd.getHours()).padStart(2, '0') + ':00';
        ticks.push(hd.getDate() + ' ' + monthNames[hd.getMonth()] + ' ' + hh);
      }
      canvasWidth = Math.max(baseWidth, numSlots * 92);
    }

    return {
      ticks: ticks,
      winStart: winStart,
      winEnd: winEnd,
      canvasWidth: canvasWidth
    };
  }

  function escapeHtml(str) {
    return String(str)
      .replace(/&/g, '&amp;')
      .replace(/</g, '&lt;')
      .replace(/>/g, '&gt;')
      .replace(/"/g, '&quot;');
  }

  function renderGantt() {
    var spec       = buildTimelineSpec(currentScale);
    var rowHeight  = 48;
    var topPad     = 18;
    var bodyHeight = Math.max(220, topPad + normalized.length * rowHeight + 14);
    var totalSpan  = Math.max(1, spec.winEnd - spec.winStart);

    canvasEl.style.width  = spec.canvasWidth + 'px';
    canvasEl.style.height = (bodyHeight + 34) + 'px';

    gridEl.innerHTML = spec.ticks.map(function () {
      return '<div class="gantt-grid-col"></div>';
    }).join('');

    axisEl.innerHTML = spec.ticks.map(function (label) {
      return '<div class="gantt-tick">' + escapeHtml(label) + '</div>';
    }).join('');

    barsEl.style.height = bodyHeight + 'px';

    var coordsById = {};
    var barsHtml   = '';

    normalized.forEach(function (t) {
      var x1Px = ((t.startMs - spec.winStart) / totalSpan) * spec.canvasWidth;
      var x2Px = ((t.endMs - spec.winStart) / totalSpan) * spec.canvasWidth;
      var wPx  = Math.max(x2Px - x1Px, 90);
      if (x1Px + wPx > spec.canvasWidth - 8) {
        x1Px = Math.max(4, spec.canvasWidth - wPx - 8);
      }
      x1Px = Math.max(4, x1Px);

      var yTop    = topPad + t.row * rowHeight;
      var yCenter = yTop + 18;
      var color   = statusColors[t.status] || '#3f3f46';

      coordsById[t.id] = {
        left: x1Px,
        right: x1Px + wPx,
        y: yCenter
      };

      barsHtml += ''
        + '<a href="' + boardUrl + '" class="gantt-bar" '
        + 'style="left:' + x1Px.toFixed(1) + 'px;width:' + wPx.toFixed(1) + 'px;top:' + yTop + 'px;" '
        + 'title="' + escapeHtml(t.title + ' (' + t.assigneeName + ')') + '">'
        + '<span class="gantt-stripe" style="background:' + color + ';"></span>'
        + '<span class="gantt-bar-title">' + escapeHtml(t.title) + '</span>'
        + '<span class="gantt-avatar">' + escapeHtml(t.initials) + '</span>'
        + '</a>';
    });

    barsEl.innerHTML = barsHtml;

    svgEl.setAttribute('viewBox', '0 0 ' + spec.canvasWidth + ' ' + bodyHeight);
    svgEl.style.height = bodyHeight + 'px';

    var pathsHtml = '';
    normalized.forEach(function (t) {
      if (!t.dependsOn || !coordsById[t.dependsOn] || !coordsById[t.id]) return;
      var src = coordsById[t.dependsOn];
      var dst = coordsById[t.id];
      var x1  = src.right;
      var y1  = src.y;
      var x2  = dst.left;
      var y2  = dst.y;
      var dx  = Math.max(28, Math.abs(x2 - x1) * 0.5);
      var c1x = x1 + dx;
      var c2x = x2 - dx;

      pathsHtml += '<path d="M ' + x1.toFixed(1) + ' ' + y1.toFixed(1)
        + ' C ' + c1x.toFixed(1) + ' ' + y1.toFixed(1)
        + ', ' + c2x.toFixed(1) + ' ' + y2.toFixed(1)
        + ', ' + x2.toFixed(1) + ' ' + y2.toFixed(1) + '" '
        + 'fill="none" stroke="#71717a" stroke-width="1.8" stroke-dasharray="0" />';
      pathsHtml += '<circle cx="' + x2.toFixed(1) + '" cy="' + y2.toFixed(1) + '" r="3.5" fill="#111111" />';
    });

    svgEl.innerHTML = pathsHtml;
  }

  document.querySelectorAll('#scaleSwitcher button').forEach(function (btn) {
    btn.addEventListener('click', function () {
      currentScale = btn.getAttribute('data-scale');
      document.querySelectorAll('#scaleSwitcher button').forEach(function (b) {
        var active = (b === btn);
        b.classList.toggle('active', active);
        b.classList.toggle('btn-dark', active);
        b.classList.toggle('btn-outline-dark', !active);
      });
      renderGantt();
    });
  });

  window.addEventListener('resize', renderGantt);
  renderGantt();
});
</script>
<?php endif; ?>
