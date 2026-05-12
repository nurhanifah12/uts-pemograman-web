<?php
session_start();
require_once 'config/database.php';

$stmtLogs = $pdo->query("SELECT * FROM t_log_aktivitas ORDER BY id_log DESC");
$logs = $stmtLogs->fetchAll(PDO::FETCH_ASSOC);
$total_log = count($logs);

include 'includes/header.php';
?>
<div class="content">
    <div class="stats-grid" style="grid-template-columns: repeat(1, 280px); margin-bottom:24px;">
        <div class="stat-card">
            <div class="stat-icon blue"><i class="ti ti-file-text"></i></div>
            <div class="stat-body">
                <div class="stat-label">Total Log</div>
                <div class="stat-value"><?= $total_log ?></div>
            </div>
        </div>
    </div>

    <div class="toolbar">
        <div class="search-wrap">
            <i class="ti ti-search"></i>
            <input type="text" id="cariData" class="search-input" placeholder="Cari log aktivitas..." onkeyup="filterTable()">
        </div>
    </div>

    <div class="table-card">
        <div class="table-header">
            <div class="table-title"><i class="ti ti-file-description"></i> Riwayat Log Aktivitas Sistem</div>
        </div>
        <div style="overflow-x:auto">
            <table style="width:100%">
                <thead>
                    <tr>
                        <th style="width:50px">No</th>
                        <th style="width:80px">ID Log</th>
                        <th>Keterangan Aktivitas</th>
                    </tr>
                </thead>
                <tbody id="tabelData">
                <?php if (empty($logs)): ?>
                    <tr><td colspan="3" style="text-align:center;padding:40px;color:var(--gray-400)"><i class="ti ti-database-off" style="font-size:24px;display:block;margin-bottom:8px"></i>Belum ada log aktivitas</td></tr>
                <?php else: $no = 1; foreach($logs as $log): ?>
                    <tr>
                        <td><span class="no-badge"><?= $no++ ?></span></td>
                        <td><span style="font-family:'DM Mono',monospace;font-size:12px;color:var(--gray-500)">#<?= str_pad($log['id_log'], 4, '0', STR_PAD_LEFT) ?></span></td>
                        <td style="color:var(--gray-700);font-size:13.5px"><?= htmlspecialchars($log['Keterangan']) ?></td>
                    </tr>
                <?php endforeach; endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<script>
function filterTable() {
    var input = document.getElementById("cariData").value.toLowerCase();
    document.querySelectorAll('#tabelData tr').forEach(function(tr) {
        tr.style.display = tr.textContent.toLowerCase().includes(input) ? '' : 'none';
    });
}
</script>

<?php include 'includes/footer.php'; ?>
