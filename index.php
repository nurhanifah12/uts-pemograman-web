<?php
session_start();
require_once 'config/database.php';

// Hitung Statistik
$stmtTotal = $pdo->query("SELECT COUNT(*) as total FROM m_ruangan");
$total_ruangan = $stmtTotal->fetch()['total'];

$stmtTerpakai = $pdo->query("SELECT COUNT(DISTINCT id_ruang) as terpakai FROM t_booking WHERE Status = 'Pinjam'");
$ruangan_digunakan = $stmtTerpakai->fetch()['terpakai'];
$ruangan_tersedia = $total_ruangan - $ruangan_digunakan;

$bulanIndo = ['01'=>'Jan','02'=>'Feb','03'=>'Mar','04'=>'Apr','05'=>'Mei','06'=>'Jun','07'=>'Jul','08'=>'Agu','09'=>'Sep','10'=>'Okt','11'=>'Nov','12'=>'Des'];

// Data untuk edit modal
$editData = null;
if (isset($_GET['edit_id']) && is_numeric($_GET['edit_id'])) {
    $stmtEdit = $pdo->prepare("SELECT * FROM t_booking WHERE id_booking = ?");
    $stmtEdit->execute([$_GET['edit_id']]);
    $editData = $stmtEdit->fetch(PDO::FETCH_ASSOC);
}

include 'includes/header.php';
?>

<!-- HEADER TITLE -->
<div class="page-header">
    <div class="page-titles">
        <h1>Smart-Meeting System</h1>
        <p>Data Pinjaman</p>
    </div>
    <button class="btn-primary" onclick="bukaModalTambah()">Tambah Peminjaman</button>
</div>

<!-- STATS BOXES -->
<div class="stats-container">
    <fieldset class="stat-box">
        <legend>Total Ruangan</legend>
        <div class="value"><?= $total_ruangan ?></div>
    </fieldset>
    <fieldset class="stat-box">
        <legend>Ruangan Tersedia</legend>
        <div class="value"><?= $ruangan_tersedia ?></div>
    </fieldset>
    <fieldset class="stat-box">
        <legend>Ruangan Digunakan</legend>
        <div class="value"><?= $ruangan_digunakan ?></div>
    </fieldset>
</div>

<!-- SEARCH -->
<div class="search-bar">
    <div class="search-label">Cari Ruangan</div>
    <input type="text" id="cariData" class="search-input" placeholder="" onkeyup="filterTable()">
    <input type="date" id="filterTanggal" onchange="filterByDate()" style="margin-left:10px; border:2px solid #000; padding:8px 10px; font-family:inherit;">
    <button onclick="resetFilter()" style="margin-left:10px; border:2px solid #000; padding:8px 15px; background:#fff; font-weight:bold; cursor:pointer;">Reset</button>
</div>

<!-- TABLE -->
<table id="dataTable">
    <thead>
        <tr>
            <th>No</th>
            <th>Tanggal</th>
            <th>Waktu</th>
            <th>Nama Ruangan</th>
            <th>Nama Peminjam</th>
            <th>Devisi</th>
            <th>Agenda</th>
            <th style="text-align: center;">Action</th>
        </tr>
    </thead>
    <tbody id="tabelData">
        <?php
        $sql = "SELECT b.id_booking, b.tanggal_rapat, b.jam_mulai, b.jam_selesai, r.Nama_ruangan, k.nama_karyawan, k.divisi, b.Agenda
                FROM t_booking b
                JOIN m_karyawan k ON b.id_karyawan = k.id_karyawan
                JOIN m_ruangan r ON b.id_ruang = r.Id_ruangan
                ORDER BY b.tanggal_rapat DESC, b.jam_mulai ASC";
        $stmt = $pdo->query($sql);
        $no = 1;
        while($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            $tgl_parts = explode("-", $row['tanggal_rapat']);
            $tgl_indo = $tgl_parts[2] . " " . $bulanIndo[$tgl_parts[1]] . " " . $tgl_parts[0];
            $jm = substr($row['jam_mulai'], 0, 5);
            $js = substr($row['jam_selesai'], 0, 5);
            $tgl_data = $row['tanggal_rapat'];
            
            echo "<tr data-tanggal='{$tgl_data}'>";
            echo "<td>" . $no++ . "</td>";
            echo "<td>" . $tgl_indo . "</td>";
            echo "<td>" . $jm . " - " . $js . "</td>";
            echo "<td>" . htmlspecialchars($row['Nama_ruangan']) . "</td>";
            echo "<td>" . htmlspecialchars($row['nama_karyawan']) . "</td>";
            echo "<td>" . htmlspecialchars($row['divisi']) . "</td>";
            echo "<td>" . htmlspecialchars($row['Agenda']) . "</td>";
            echo "<td style='text-align: center;'>
                    <div class='action-btns'>
                        <button class='btn-edit' onclick='bukaEdit({$row['id_booking']})'>EDT</button>
                        <button class='btn-hapus' onclick='bukaHapus({$row['id_booking']})'>HPS</button>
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
      <h2>Tambah Peminjaman</h2>
      <button class="modal-close" onclick="tutupModalTambah()">&#10005;</button>
    </div>
    <form action="/modules/booking/proses_tambah.php" method="POST">
        <div class="modal-body">
          <div class="form-group">
            <label>Tanggal Rapat</label>
            <input type="date" name="tanggal_rapat" required>
          </div>
          <div class="form-row">
            <div class="form-group"><label>Jam Mulai</label><input type="time" name="jam_mulai" required></div>
            <div class="form-group"><label>Jam Selesai</label><input type="time" name="jam_selesai" required></div>
          </div>
          <div class="form-row">
            <div class="form-group">
              <label>Nama Ruangan</label>
              <select name="id_ruang" required>
                <option value="">Pilih Ruangan...</option>
                <?php
                $ruangan = $pdo->query("SELECT * FROM m_ruangan ORDER BY Nama_ruangan")->fetchAll();
                foreach($ruangan as $r) echo "<option value='{$r['Id_ruangan']}'>{$r['Nama_ruangan']}</option>";
                ?>
              </select>
            </div>
            <div class="form-group">
              <label>Nama Peminjam</label>
              <select name="id_karyawan" id="inp-karyawan" onchange="isiDivisi()" required>
                <option value="">Cari Peminjam...</option>
                <?php
                $karyawan = $pdo->query("SELECT * FROM m_karyawan ORDER BY nama_karyawan")->fetchAll();
                foreach($karyawan as $k) echo "<option value='{$k['id_karyawan']}' data-divisi='{$k['divisi']}'>{$k['nama_karyawan']}</option>";
                ?>
              </select>
            </div>
          </div>
          <div class="form-row" style="margin-top:-15px;">
              <div></div>
              <div class="form-group">
                  <input type="text" id="inp-divisi" disabled placeholder="Marketing">
              </div>
          </div>
          <div class="form-group">
            <label>Agenda</label>
            <input type="text" name="agenda" placeholder="Meeting Internal" required>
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
      <h2>Edit Peminjaman</h2>
      <button class="modal-close" onclick="tutupModalEdit()">&#10005;</button>
    </div>
    <form action="/modules/booking/edit.php" method="POST">
        <input type="hidden" name="id_booking" id="edit_id_booking">
        <div class="modal-body">
          <div class="form-group">
            <label>Tanggal Rapat</label>
            <input type="date" name="tanggal_rapat" id="edit_tanggal" required>
          </div>
          <div class="form-row">
            <div class="form-group"><label>Jam Mulai</label><input type="time" name="jam_mulai" id="edit_jam_mulai" required></div>
            <div class="form-group"><label>Jam Selesai</label><input type="time" name="jam_selesai" id="edit_jam_selesai" required></div>
          </div>
          <div class="form-row">
            <div class="form-group">
              <label>Nama Ruangan</label>
              <select name="id_ruang" id="edit_id_ruang" required>
                <?php foreach($ruangan as $r) echo "<option value='{$r['Id_ruangan']}'>{$r['Nama_ruangan']}</option>"; ?>
              </select>
            </div>
            <div class="form-group">
              <label>Nama Peminjam</label>
              <select name="id_karyawan" id="edit_id_karyawan" onchange="isiDivisiEdit()" required>
                <?php foreach($karyawan as $k) echo "<option value='{$k['id_karyawan']}' data-divisi='{$k['divisi']}'>{$k['nama_karyawan']}</option>"; ?>
              </select>
            </div>
          </div>
          <div class="form-row" style="margin-top:-15px;">
              <div></div>
              <div class="form-group">
                  <input type="text" id="edit_divisi" disabled placeholder="Devisi">
              </div>
          </div>
          <div class="form-group">
            <label>Agenda</label>
            <input type="text" name="agenda" id="edit_agenda" required>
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
      <h2>Hapus Peminjaman</h2>
      <button class="modal-close" onclick="tutupModalHapus()">&#10005;</button>
    </div>
    <form action="/modules/booking/hapus.php" method="POST" id="formHapus">
        <input type="hidden" name="id_booking" id="hapus_id_booking">
        <div class="modal-body">
            <p style="font-size:14px; margin-bottom:15px;">Anda yakin menghapus data peminjaman ini <strong id="hapus-id-display"></strong></p>
            <div class="form-group">
                <label style="font-weight:normal; font-size:12px;">Jika anda yakin menghapus data ini masukan kode berikut : HAPUS</label>
                <input type="text" id="inp-kode-hapus" style="text-align:center;" placeholder="">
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
// Booking data for JS
$allBookings = $pdo->query("SELECT b.*, k.divisi FROM t_booking b JOIN m_karyawan k ON b.id_karyawan=k.id_karyawan")->fetchAll(PDO::FETCH_ASSOC);
$bookingJson = json_encode(array_column($allBookings, null, 'id_booking'));
?>
<script>
var bookingData = <?= $bookingJson ?>;
function bukaEdit(id) {
    var d = bookingData[id];
    if (!d) return;
    document.getElementById('edit_id_booking').value = d.id_booking;
    document.getElementById('edit_tanggal').value = d.tanggal_rapat;
    document.getElementById('edit_jam_mulai').value = d.jam_mulai ? d.jam_mulai.substring(0,5) : '';
    document.getElementById('edit_jam_selesai').value = d.jam_selesai ? d.jam_selesai.substring(0,5) : '';
    document.getElementById('edit_id_ruang').value = d.id_ruang;
    document.getElementById('edit_id_karyawan').value = d.id_karyawan;
    document.getElementById('edit_divisi').value = d.divisi || '';
    document.getElementById('edit_agenda').value = d.Agenda || '';
    document.getElementById('modalEdit').style.display = 'flex';
}
function tutupModalEdit() { document.getElementById('modalEdit').style.display = 'none'; }
function isiDivisiEdit() {
    var sel = document.getElementById('edit_id_karyawan');
    var opt = sel.options[sel.selectedIndex];
    document.getElementById('edit_divisi').value = opt.dataset.divisi || '';
}
function filterByDate() {
    var val = document.getElementById('filterTanggal').value;
    var rows = document.querySelectorAll('#tabelData tr');
    rows.forEach(function(tr) {
        if (!val) { tr.style.display = ''; return; }
        tr.style.display = (tr.dataset.tanggal === val) ? '' : 'none';
    });
}
function filterTable() {
    var val = document.getElementById('cariData').value.toLowerCase();
    var rows = document.querySelectorAll('#tabelData tr');
    rows.forEach(function(tr) {
        var text = tr.innerText.toLowerCase();
        tr.style.display = text.indexOf(val) > -1 ? '' : 'none';
    });
}
function resetFilter() {
    document.getElementById('filterTanggal').value = '';
    filterByDate();
    document.getElementById('cariData').value = '';
    filterTable();
}
function bukaHapus(id) {
    document.getElementById('hapus_id_booking').value = id;
    document.getElementById('hapus-id-display').innerText = 'ID_' + id;
    document.getElementById('inp-kode-hapus').value = '';
    document.getElementById('modalHapus').style.display = 'flex';
}
function tutupModalHapus() {
    document.getElementById('modalHapus').style.display = 'none';
}
function konfirmasiHapus() {
    var inp = document.getElementById('inp-kode-hapus').value.toUpperCase();
    if (inp === 'HAPUS') {
        document.getElementById('formHapus').submit();
    } else {
        alert('Silakan ketik HAPUS dengan benar untuk mengonfirmasi.');
    }
}
function bukaModalTambah() {
    document.getElementById('modalTambah').style.display = 'flex';
}
function tutupModalTambah() {
    document.getElementById('modalTambah').style.display = 'none';
}
function isiDivisi() {
    var sel = document.getElementById('inp-karyawan');
    var opt = sel.options[sel.selectedIndex];
    document.getElementById('inp-divisi').value = opt.dataset.divisi || '';
}
</script>

<?php include 'includes/footer.php'; ?>
