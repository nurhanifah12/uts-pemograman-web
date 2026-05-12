<?php
session_start();
require_once '../../config/database.php';

// Hitung Statistik
$stmtTotal = $pdo->query("SELECT COUNT(*) as total FROM m_ruangan");
$total_ruangan = $stmtTotal->fetch()['total'];

include '../../includes/header.php';
?>

<!-- HEADER TITLE -->
<div class="page-header">
    <div class="page-titles">
        <h1>Smart-Meeting System</h1>
        <p>Data Ruangan</p>
    </div>
    <button class="btn-primary" onclick="bukaModalTambah()">Tambah Ruangan</button>
</div>

<!-- STATS BOXES -->
<div class="stats-container">
    <fieldset class="stat-box" style="max-width: 250px;">
        <legend>Total Ruangan</legend>
        <div class="value"><?= $total_ruangan ?></div>
    </fieldset>
</div>

<!-- SEARCH -->
<div class="search-bar">
    <div class="search-label">Cari Ruangan</div>
    <input type="text" id="cariData" class="search-input" placeholder="" onkeyup="filterCard()">
</div>

<!-- CARD VIEW CSS GRID (WIREFRAME STYLE) -->
<div class="room-grid" id="dataContainer">
    <?php
    $sql = "SELECT * FROM m_ruangan ORDER BY Nama_ruangan ASC";
    $stmt = $pdo->query($sql);
    while($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
        echo "<div class='room-card' data-name='".strtolower(htmlspecialchars($row['Nama_ruangan']))."'>";
        echo "  <div class='room-card-header'>";
        echo "    <h3>" . htmlspecialchars($row['Nama_ruangan']) . "</h3>";
        echo "    <span style='font-size:12px; border:2px solid #000; padding:2px 5px;'>Kapasitas: " . $row['Kapasitas'] . "</span>";
        echo "  </div>";
        echo "  <div class='room-card-body'>";
        echo "    <p style='font-size:12px; font-weight:bold; margin-bottom:5px;'>Fasilitas:</p>";
        echo "    <p style='font-size:14px;'>" . htmlspecialchars($row['Fasilitas']) . "</p>";
        echo "  </div>";
        echo "  <div class='room-card-footer'>";
        echo "    <div class='action-btns'>";
        echo "      <button class='btn-edit' onclick='bukaEdit({$row['Id_ruangan']})'>EDT</button>";
        echo "      <button class='btn-hapus' onclick='bukaHapus({$row['Id_ruangan']})'>HPS</button>";
        echo "    </div>";
        echo "  </div>";
        echo "</div>";
    }
    ?>
</div>

<!-- MODAL TAMBAH -->
<div class="modal-overlay" id="modalTambah">
  <div class="modal-box">
    <div class="modal-hdr">
      <h2>Tambah Ruangan</h2>
      <button class="modal-close" onclick="tutupModalTambah()">&#10005;</button>
    </div>
    <form action="/modules/ruangan/proses_tambah.php" method="POST">
        <div class="modal-body">
          <div class="form-group">
            <label>Nama Ruangan</label>
            <input type="text" name="nama_ruangan" required>
          </div>
          <div class="form-group">
            <label>Kapasitas (Orang)</label>
            <input type="number" name="kapasitas" required min="1">
          </div>
          <div class="form-group">
            <label>Fasilitas</label>
            <textarea name="fasilitas" rows="3" required></textarea>
          </div>
        </div>
        <div class="modal-ftr">
          <button type="submit" class="btn-save">Simpan</button>
          <button type="button" class="btn-secondary" onclick="tutupModalTambah()">Batal</button>
        </div>
    </form>
  </div>
</div>

<!-- MODAL EDIT -->
<div class="modal-overlay" id="modalEdit">
  <div class="modal-box">
    <div class="modal-hdr">
      <h2>Edit Ruangan</h2>
      <button class="modal-close" onclick="tutupModalEdit()">&#10005;</button>
    </div>
    <form action="/modules/ruangan/edit.php" method="POST">
        <input type="hidden" name="id_ruangan" id="edit_id_ruangan">
        <div class="modal-body">
          <div class="form-group">
            <label>Nama Ruangan</label>
            <input type="text" name="nama_ruangan" id="edit_nama_ruangan" required>
          </div>
          <div class="form-group">
            <label>Kapasitas (Orang)</label>
            <input type="number" name="kapasitas" id="edit_kapasitas" required min="1">
          </div>
          <div class="form-group">
            <label>Fasilitas</label>
            <textarea name="fasilitas" id="edit_fasilitas" rows="3" required></textarea>
          </div>
        </div>
        <div class="modal-ftr">
          <button type="submit" class="btn-save">Simpan</button>
          <button type="button" class="btn-secondary" onclick="tutupModalEdit()">Batal</button>
        </div>
    </form>
  </div>
</div>

<!-- MODAL HAPUS -->
<div class="modal-overlay" id="modalHapus">
  <div class="modal-box" style="max-width:420px">
    <div class="modal-hdr">
      <h2>Hapus Ruangan</h2>
      <button class="modal-close" onclick="tutupModalHapus()">&#10005;</button>
    </div>
    <form action="/modules/ruangan/hapus.php" method="POST" id="formHapus">
        <input type="hidden" name="id_ruangan" id="hapus_id_ruangan">
        <div class="modal-body">
            <p style="font-size:14px; margin-bottom:15px;">Anda yakin menghapus ruangan ini <strong id="hapus-id-display"></strong></p>
            <div class="form-group">
                <label style="font-weight:normal; font-size:12px;">Ketik kata "HAPUS" untuk konfirmasi</label>
                <input type="text" id="inp-kode-hapus" style="text-align:center;">
            </div>
        </div>
        <div class="modal-ftr">
          <button type="button" class="btn-save" onclick="konfirmasiHapus()">Hapus</button>
          <button type="button" class="btn-secondary" onclick="tutupModalHapus()">Batal</button>
        </div>
    </form>
  </div>
</div>

<?php
$allRuangan = $pdo->query("SELECT * FROM m_ruangan")->fetchAll(PDO::FETCH_ASSOC);
$ruanganJson = json_encode(array_column($allRuangan, null, 'Id_ruangan'));
?>
<script>
var ruanganData = <?= $ruanganJson ?>;

function bukaEdit(id) {
    var d = ruanganData[id];
    if (!d) return;
    document.getElementById('edit_id_ruangan').value = d.Id_ruangan;
    document.getElementById('edit_nama_ruangan').value = d.Nama_ruangan;
    document.getElementById('edit_kapasitas').value = d.Kapasitas;
    document.getElementById('edit_fasilitas').value = d.Fasilitas;
    document.getElementById('modalEdit').style.display = 'flex';
}
function tutupModalEdit() { document.getElementById('modalEdit').style.display = 'none'; }

function bukaModalTambah() { document.getElementById('modalTambah').style.display = 'flex'; }
function tutupModalTambah() { document.getElementById('modalTambah').style.display = 'none'; }

function bukaHapus(id) {
    document.getElementById('hapus_id_ruangan').value = id;
    document.getElementById('hapus-id-display').innerText = 'ID_' + id;
    document.getElementById('inp-kode-hapus').value = '';
    document.getElementById('modalHapus').style.display = 'flex';
}
function tutupModalHapus() { document.getElementById('modalHapus').style.display = 'none'; }
function konfirmasiHapus() {
    var inp = document.getElementById('inp-kode-hapus').value.toUpperCase();
    if (inp === 'HAPUS') {
        document.getElementById('formHapus').submit();
    } else {
        alert('Silakan ketik HAPUS dengan benar untuk mengonfirmasi.');
    }
}

function filterCard() {
    var val = document.getElementById('cariData').value.toLowerCase();
    var cards = document.querySelectorAll('.room-card');
    cards.forEach(function(card) {
        var name = card.dataset.name;
        card.style.display = name.indexOf(val) > -1 ? 'flex' : 'none';
    });
}
</script>

<?php include '../../includes/footer.php'; ?>
