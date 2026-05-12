<?php
session_start();
require_once '../../config/database.php';

// Hitung Statistik
$stmtTotal = $pdo->query("SELECT COUNT(*) as total FROM m_karyawan");
$total_karyawan = $stmtTotal->fetch()['total'];

$stmtDivisi = $pdo->query("SELECT COUNT(DISTINCT divisi) as total FROM m_karyawan WHERE divisi IS NOT NULL AND divisi != ''");
$total_divisi = $stmtDivisi->fetch()['total'];

include '../../includes/header.php';
?>

<!-- HEADER TITLE -->
<div class="page-header">
    <div class="page-titles">
        <h1>Smart-Meeting System</h1>
        <p>Data Karyawan</p>
    </div>
    <button class="btn-primary" onclick="bukaModalTambah()">Tambah Karyawan</button>
</div>

<!-- STATS BOXES -->
<div class="stats-container">
    <fieldset class="stat-box">
        <legend>Total Karyawan</legend>
        <div class="value"><?= $total_karyawan ?></div>
    </fieldset>
    <fieldset class="stat-box">
        <legend>Jumlah Devisi</legend>
        <div class="value"><?= $total_divisi ?></div>
    </fieldset>
    <div class="stat-box" style="border:none;"></div> <!-- Empty box for spacing to match 3 columns if needed -->
</div>

<!-- SEARCH -->
<div class="search-bar">
    <div class="search-label">Cari Karyawan</div>
    <input type="text" id="cariData" class="search-input" placeholder="" onkeyup="filterTable()">
</div>

<!-- TABLE -->
<table id="dataTable">
    <thead>
        <tr>
            <th>No</th>
            <th>NIK</th>
            <th>Nama Karyawan</th>
            <th>Devisi</th>
            <th style="text-align: center;">Action</th>
        </tr>
    </thead>
    <tbody id="tabelData">
        <?php
        $sql = "SELECT * FROM m_karyawan ORDER BY nama_karyawan ASC";
        $stmt = $pdo->query($sql);
        $no = 1;
        while($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            echo "<tr>";
            echo "<td>" . $no++ . "</td>";
            echo "<td>" . htmlspecialchars($row['nik']) . "</td>";
            echo "<td>" . htmlspecialchars($row['nama_karyawan']) . "</td>";
            echo "<td>" . htmlspecialchars($row['divisi']) . "</td>";
            echo "<td style='text-align: center;'>
                    <div class='action-btns'>
                        <button class='btn-edit' onclick='bukaEdit({$row['id_karyawan']})'>EDT</button>
                        <button class='btn-hapus' onclick='bukaHapus({$row['id_karyawan']})'>HPS</button>
                    </div>
                  </td>";
            echo "</tr>";
        }
        ?>
    </tbody>
</table>

<!-- MODAL TAMBAH -->
<div class="modal-overlay" id="modalTambah">
  <div class="modal-box">
    <div class="modal-hdr">
      <h2>Tambah Karyawan</h2>
      <button class="modal-close" onclick="tutupModalTambah()">&#10005;</button>
    </div>
    <form action="/modules/karyawan/proses_tambah.php" method="POST">
        <div class="modal-body">
          <div class="form-group">
            <label>NIK</label>
            <input type="text" name="nik" required>
          </div>
          <div class="form-group">
            <label>Nama Karyawan</label>
            <input type="text" name="nama_karyawan" required>
          </div>
          <div class="form-group">
            <label>Devisi</label>
            <input type="text" name="divisi" required>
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
      <h2>Edit Karyawan</h2>
      <button class="modal-close" onclick="tutupModalEdit()">&#10005;</button>
    </div>
    <form action="/modules/karyawan/edit.php" method="POST">
        <input type="hidden" name="id_karyawan" id="edit_id_karyawan">
        <div class="modal-body">
          <div class="form-group">
            <label>NIK</label>
            <input type="text" name="nik" id="edit_nik" required>
          </div>
          <div class="form-group">
            <label>Nama Karyawan</label>
            <input type="text" name="nama_karyawan" id="edit_nama_karyawan" required>
          </div>
          <div class="form-group">
            <label>Devisi</label>
            <input type="text" name="divisi" id="edit_divisi" required>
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
      <h2>Hapus Karyawan</h2>
      <button class="modal-close" onclick="tutupModalHapus()">&#10005;</button>
    </div>
    <form action="/modules/karyawan/hapus.php" method="POST" id="formHapus">
        <input type="hidden" name="id_karyawan" id="hapus_id_karyawan">
        <div class="modal-body">
            <p style="font-size:14px; margin-bottom:15px;">Anda yakin menghapus karyawan ini <strong id="hapus-id-display"></strong></p>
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
$allKaryawan = $pdo->query("SELECT * FROM m_karyawan")->fetchAll(PDO::FETCH_ASSOC);
$karyawanJson = json_encode(array_column($allKaryawan, null, 'id_karyawan'));
?>
<script>
var karyawanData = <?= $karyawanJson ?>;

function bukaEdit(id) {
    var d = karyawanData[id];
    if (!d) return;
    document.getElementById('edit_id_karyawan').value = d.id_karyawan;
    document.getElementById('edit_nik').value = d.nik;
    document.getElementById('edit_nama_karyawan').value = d.nama_karyawan;
    document.getElementById('edit_divisi').value = d.divisi;
    document.getElementById('modalEdit').style.display = 'flex';
}
function tutupModalEdit() { document.getElementById('modalEdit').style.display = 'none'; }

function bukaModalTambah() { document.getElementById('modalTambah').style.display = 'flex'; }
function tutupModalTambah() { document.getElementById('modalTambah').style.display = 'none'; }

function bukaHapus(id) {
    document.getElementById('hapus_id_karyawan').value = id;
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

function filterTable() {
    var val = document.getElementById('cariData').value.toLowerCase();
    var rows = document.querySelectorAll('#tabelData tr');
    rows.forEach(function(tr) {
        var text = tr.innerText.toLowerCase();
        tr.style.display = text.indexOf(val) > -1 ? '' : 'none';
    });
}
</script>

<?php include '../../includes/footer.php'; ?>
