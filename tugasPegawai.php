
<?php
session_start();

// ===============================
// PARENT CLASS PEGAWAI
// ===============================
class Pegawai {
    private $nip;
    private $nama;

    public function __construct($nip, $nama) {
        $this->nip = $nip;
        $this->nama = $nama;
    }

    public function setNip($nip) {
        $this->nip = $nip;
    }

    final public function getNip() {
        return $this->nip;
    }

    public function setNama($nama) {
        $this->nama = $nama;
    }

    public function getNama() {
        return $this->nama;
    }

    public function hitungGaji() {
        return 0;
    }

    public function getJenis() {
        return "Pegawai";
    }
}

// ===============================
// PEGAWAI TETAP
// ===============================
class PegawaiTetap extends Pegawai {

    public function hitungGaji() {
        return 6000000;
    }

    public function getJenis() {
        return "Tetap";
    }
}

// ===============================
// PEGAWAI KONTRAK
// ===============================
class PegawaiKontrak extends Pegawai {

    public function hitungGaji() {
        return 4000000;
    }

    public function getJenis() {
        return "Kontrak";
    }
}

// ===============================
// FINAL CLASS LAPORAN PEGAWAI
// ===============================
final class LaporanPegawai {

    public function tampilkan(Pegawai $pegawai) {
        echo "<tr>";
        echo "<td>" . htmlspecialchars($pegawai->getNip()) . "</td>";
        echo "<td>" . htmlspecialchars($pegawai->getNama()) . "</td>";
        echo "<td>" . htmlspecialchars($pegawai->getJenis()) . "</td>";
        echo "<td>Rp" . number_format(
            $pegawai->hitungGaji(), 0, ',', '.'
        ) . "</td>";
        echo "</tr>";
    }
}

// ===============================
// DATA AWAL PEGAWAI
// ===============================
if (!isset($_SESSION['pegawai'])) {
    $_SESSION['pegawai'] = [
        new PegawaiTetap("P001", "Andi"),
        new PegawaiKontrak("P002", "Siti"),
        new PegawaiTetap("P003", "Budi")
    ];
}

$pesan = "";

// ===============================
// TAMBAH PEGAWAI
// ===============================
if (isset($_POST['tambah'])) {

    $nip = trim($_POST['nip']);
    $nama = trim($_POST['nama']);
    $jenis = $_POST['jenis'];

    if ($nip == "" || $nama == "") {
        $pesan = "Semua data wajib diisi!";
    } else {

        // Memeriksa NIP agar tidak duplikat
        $nipAda = false;

        foreach ($_SESSION['pegawai'] as $pegawai) {
            if ($pegawai->getNip() == $nip) {
                $nipAda = true;
                break;
            }
        }

        if ($nipAda) {
            $pesan = "NIP sudah digunakan!";
        } else {

            if ($jenis == "Tetap") {
                $pegawaiBaru = new PegawaiTetap($nip, $nama);
            } else {
                $pegawaiBaru = new PegawaiKontrak($nip, $nama);
            }

            $_SESSION['pegawai'][] = $pegawaiBaru;

            header("Location: " . $_SERVER['PHP_SELF'] . "?status=berhasil");
            exit;
        }
    }
}

// ===============================
// HAPUS PEGAWAI
// ===============================
if (isset($_GET['hapus'])) {

    $index = (int) $_GET['hapus'];

    if (isset($_SESSION['pegawai'][$index])) {
        array_splice($_SESSION['pegawai'], $index, 1);
    }

    header("Location: " . $_SERVER['PHP_SELF']);
    exit;
}

if (isset($_GET['status']) && $_GET['status'] == "berhasil") {
    $pesan = "Data pegawai berhasil ditambahkan!";
}

$laporan = new LaporanPegawai();

?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Data Pegawai</title>

<style>
* {
    box-sizing: border-box;
}

body {
    font-family: Arial, sans-serif;
    background: #f1f5f9;
    margin: 0;
    padding: 30px;
}

.container {
    max-width: 1000px;
    margin: auto;
}

h2 {
    color: #24527a;
}

.card {
    background: white;
    padding: 25px;
    border-radius: 10px;
    margin-bottom: 25px;
    box-shadow: 0 3px 10px rgba(0,0,0,0.06);
}

input, select {
    width: 100%;
    padding: 12px;
    margin-top: 8px;
    margin-bottom: 15px;
    border: 1px solid #ccc;
    border-radius: 6px;
}

label {
    font-weight: bold;
}

button {
    background: #24527a;
    color: white;
    border: none;
    padding: 12px 20px;
    border-radius: 6px;
    cursor: pointer;
}

button:hover {
    background: #173c5d;
}

table {
    width: 100%;
    border-collapse: collapse;
    background: white;
}

th, td {
    border: 1px solid #ddd;
    padding: 12px;
    text-align: left;
}

th {
    background: #d5e2f1;
    color: #24527a;
}

tr:nth-child(even) {
    background: #f3f7fb;
}

.hapus {
    background: #dc3545;
    color: white;
    padding: 7px 12px;
    text-decoration: none;
    border-radius: 5px;
}

.pesan {
    background: #d1e7dd;
    color: #155724;
    padding: 12px;
    margin-bottom: 15px;
    border-radius: 5px;
}

.error {
    background: #f8d7da;
    color: #842029;
}

@media(max-width: 650px) {
    body {
        padding: 12px;
    }

    .card {
        padding: 15px;
        overflow-x: auto;
    }

    table {
        min-width: 600px;
    }
}
</style>
</head>

<body>

<div class="container">

    <h2>DATA PEGAWAI</h2>
    <p>Sistem Pengelolaan Data Pegawai</p>

    <!-- FORM TAMBAH PEGAWAI -->
    <div class="card">

        <h3>Tambah Pegawai Baru</h3>

        <?php if ($pesan != ""): ?>
            <div class="pesan <?php echo strpos($pesan, 'berhasil') !== false ? '' : 'error'; ?>">
                <?php echo htmlspecialchars($pesan); ?>
            </div>
        <?php endif; ?>

        <form method="POST">

            <label>NIP Pegawai</label>
            <input
                type="text"
                name="nip"
                placeholder="Masukkan NIP"
                required
            >

            <label>Nama Pegawai</label>
            <input
                type="text"
                name="nama"
                placeholder="Masukkan nama pegawai"
                required
            >

            <label>Jenis Pegawai</label>
            <select name="jenis" required>
                <option value="Tetap">Pegawai Tetap</option>
                <option value="Kontrak">Pegawai Kontrak</option>
            </select>

            <button type="submit" name="tambah">
                + Tambah Pegawai
            </button>

        </form>

    </div>

    <!-- TABEL DATA PEGAWAI -->
    <div class="card">

        <h3>Daftar Data Pegawai</h3>

        <table>

            <tr>
                <th>NIP</th>
                <th>Nama</th>
                <th>Jenis</th>
                <th>Gaji</th>
                <th>Aksi</th>
            </tr>

            <?php foreach ($_SESSION['pegawai'] as $index => $pegawai): ?>

            <tr>
                <td>
                    <?php echo htmlspecialchars($pegawai->getNip()); ?>
                </td>

                <td>
                    <?php echo htmlspecialchars($pegawai->getNama()); ?>
                </td>

                <td>
                    <?php echo htmlspecialchars($pegawai->getJenis()); ?>
                </td>

                <td>
                    Rp<?php echo number_format(
                        $pegawai->hitungGaji(), 0, ',', '.'
                    ); ?>
                </td>

                <td>
                    <a
                        class="hapus"
                        href="?hapus=<?php echo $index; ?>"
                        onclick="return confirm('Yakin ingin menghapus pegawai ini?')"
                    >
                        Hapus
                    </a>
                </td>
            </tr>

            <?php endforeach; ?>

        </table>

        <p>
            Total Pegawai:
            <b><?php echo count($_SESSION['pegawai']); ?> Orang</b>
        </p>

    </div>

</div>

</body>
</html>
