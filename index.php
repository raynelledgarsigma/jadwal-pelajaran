<?php
$host = "localhost";
$user = "root";
$pass = "";
$db   = "db_penjadwalan";

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
}

$message = "";

if (isset($_POST['create'])) {
    $hari = $_POST['hari'];
    $jam_ke = $_POST['jam_ke'];
    $mata_pelajaran = $_POST['mata_pelajaran'];
    $guru_pengajar = $_POST['guru_pengajar'];

    $sql = "INSERT INTO jadwal (hari, jam_ke, mata_pelajaran, guru_pengajar) VALUES ('$hari', '$jam_ke', '$mata_pelajaran', '$guru_pengajar')";
    if ($conn->query($sql) === TRUE) {
        $message = "Jadwal berhasil ditambahkan!";
    }
}

if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $sql = "DELETE FROM jadwal WHERE id=$id";
    if ($conn->query($sql) === TRUE) {
        $message = "Jadwal berhasil dihapus!";
        header("Location: index.php");
        exit();
    }
}

if (isset($_POST['update'])) {
    $id = $_POST['id'];
    $hari = $_POST['hari'];
    $jam_ke = $_POST['jam_ke'];
    $mata_pelajaran = $_POST['mata_pelajaran'];
    $guru_pengajar = $_POST['guru_pengajar'];

    $sql = "UPDATE jadwal SET hari='$hari', jam_ke='$jam_ke', mata_pelajaran='$mata_pelajaran', guru_pengajar='$guru_pengajar' WHERE id=$id";
    if ($conn->query($sql) === TRUE) {
        $message = "Jadwal berhasil diperbarui!";
    }
}

$edit_data = null;
if (isset($_GET['edit'])) {
    $id = $_GET['edit'];
    $result_edit = $conn->query("SELECT * FROM jadwal WHERE id=$id");
    if ($result_edit->num_rows > 0) {
        $edit_data = $result_edit->fetch_assoc();
    }
}

$sql_read = "SELECT * FROM jadwal ORDER BY FIELD(hari, 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'), jam_ke ASC";
$daftar_jadwal = $conn->query($sql_read);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manajemen Jadwal Pelajaran</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 font-sans">

    <div class="container mx-auto p-6 max-w-6xl">
        <h1 class="text-3xl font-bold text-gray-800 mb-2 text-center">Sistem Manajemen Jadwal Pelajaran</h1>
        <p class="text-gray-500 text-center mb-8">Kelola jadwal pelajaran harian dan guru pengajar</p>

        <?php if ($message != ""): ?>
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4 text-center">
                <?php echo $message; ?>
            </div>
        <?php endif; ?>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            
            <div class="bg-white p-6 rounded-lg shadow-md h-fit">
                <h2 class="text-xl font-semibold mb-4 text-gray-700 border-b pb-2">Tambah Jadwal Baru</h2>
                <form action="index.php" method="POST" class="space-y-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-600">Hari</label>
                        <select name="hari" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm p-2 bg-gray-50 border focus:ring-blue-500 focus:border-blue-500">
                            <option value="Senin">Senin</option>
                            <option value="Selasa">Selasa</option>
                            <option value="Rabu">Rabu</option>
                            <option value="Kamis">Kamis</option>
                            <option value="Jumat">Jumat</option>
                            <option value="Sabtu">Sabtu</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-600">Jam Ke-</label>
                        <input type="number" name="jam_ke" min="1" max="12" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm p-2 bg-gray-50 border">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-600">Mata Pelajaran</label>
                        <input type="text" name="mata_pelajaran" required placeholder="Contoh: Biologi" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm p-2 bg-gray-50 border">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-600">Guru Pengajar</label>
                        <input type="text" name="guru_pengajar" required placeholder="Contoh: Dra. Sri Utami" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm p-2 bg-gray-50 border">
                    </div>
                    <button type="submit" name="create" class="w-full bg-blue-600 text-white p-2 rounded-md hover:bg-blue-700 transition font-medium">
                        Simpan Jadwal
                    </button>
                </form>
            </div>

            <div class="bg-white p-6 rounded-lg shadow-md lg:col-span-2">
                <h2 class="text-xl font-semibold mb-4 text-gray-700 border-b pb-2">Daftar Jadwal Pelajaran</h2>
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="bg-gray-800 text-white text-sm">
                                <th class="p-3 rounded-l">Hari</th>
                                <th class="p-3">Jam Ke</th>
                                <th class="p-3">Mata Pelajaran</th>
                                <th class="p-3">Guru Pengajar</th>
                                <th class="p-3 text-center rounded-r">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200">
                            <?php if ($daftar_jadwal->num_rows > 0): ?>
                                <?php while($row = $daftar_jadwal->fetch_assoc()): ?>
                                    <tr class="hover:bg-gray-50 text-sm text-gray-700">
                                        <td class="p-3 font-semibold text-blue-600"><?php echo $row['hari']; ?></td>
                                        <td class="p-3">Jam ke-<?php echo $row['jam_ke']; ?></td>
                                        <td class="p-3 font-medium"><?php echo $row['mata_pelajaran']; ?></td>
                                        <td class="p-3 text-gray-500"><?php echo $row['guru_pengajar']; ?></td>
                                        <td class="p-3 text-center space-x-2">
                                            <a href="index.php?edit=<?php echo $row['id']; ?>" class="text-yellow-600 hover:text-yellow-900 font-medium">Edit</a>
                                            <a href="index.php?delete=<?php echo $row['id']; ?>" onclick="return confirm('Apakah Anda yakin ingin menghapus jadwal ini?')" class="text-red-600 hover:text-red-900 font-medium">Hapus</a>
                                        </td>
                                    </tr>
                                <?php endwhile; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="5" class="p-4 text-center text-gray-400 italic">Belum ada jadwal pelajaran.</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>

        </div>
    </div>

    <?php if ($edit_data): ?>
    <div class="fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full flex items-center justify-center">
        <div class="relative p-6 border w-96 shadow-lg rounded-md bg-white">
            <div class="flex justify-between items-center border-b pb-2 mb-4">
                <h3 class="text-lg font-semibold text-gray-700">Edit Jadwal Pelajaran</h3>
                <a href="index.php" class="text-gray-400 hover:text-gray-600 text-xl">&times;</a>
            </div>
            <form action="index.php" method="POST" class="space-y-4">
                <input type="hidden" name="id" value="<?php echo $edit_data['id']; ?>">
                <div>
                    <label class="block text-sm font-medium text-gray-600">Hari</label>
                    <select name="hari" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm p-2 bg-gray-50 border">
                        <option value="Senin" <?php echo ($edit_data['hari'] == 'Senin') ? 'selected' : ''; ?>>Senin</option>
                        <option value="Selasa" <?php echo ($edit_data['hari'] == 'Selasa') ? 'selected' : ''; ?>>Selasa</option>
                        <option value="Rabu" <?php echo ($edit_data['hari'] == 'Rabu') ? 'selected' : ''; ?>>Rabu</option>
                        <option value="Kamis" <?php echo ($edit_data['hari'] == 'Kamis') ? 'selected' : ''; ?>>Kamis</option>
                        <option value="Jumat" <?php echo ($edit_data['hari'] == 'Jumat') ? 'selected' : ''; ?>>Jumat</option>
                        <option value="Sabtu" <?php echo ($edit_data['hari'] == 'Sabtu') ? 'selected' : ''; ?>>Sabtu</option>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-600">Jam Ke-</label>
                    <input type="number" name="jam_ke" value="<?php echo $edit_data['jam_ke']; ?>" min="1" max="12" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm p-2 bg-gray-50 border">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-600">Mata Pelajaran</label>
                    <input type="text" name="mata_pelajaran" value="<?php echo $edit_data['mata_pelajaran']; ?>" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm p-2 bg-gray-50 border">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-600">Guru Pengajar</label>
                    <input type="text" name="guru_pengajar" value="<?php echo $edit_data['guru_pengajar']; ?>" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm p-2 bg-gray-50 border">
                </div>
                <div class="flex space-x-2 pt-2">
                    <a href="index.php" class="w-1/2 bg-gray-300 text-gray-700 p-2 rounded-md hover:bg-gray-400 text-center transition font-medium">Batal</a>
                    <button type="submit" name="update" class="w-1/2 bg-yellow-600 text-white p-2 rounded-md hover:bg-yellow-700 transition font-medium">
                        Perbarui
                    </button>
                </div>
            </form>
        </div>
    </div>
    <?php endif; ?>

</body>
</html>
<?php
$conn->close();
?>