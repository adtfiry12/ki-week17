<?php 
    if(!$id = @$_GET['id']){
        header('location: index.php');
        exit;
    }
    include "system/koneksi.php";
    /** @var PDO $db */

    $user = $db->prepare("SELECT * FROM user WHERE id=:id");
    $user->execute([
        'id' => $id
    ]);
    $data = $user->fetch(PDO::FETCH_ASSOC);
    if (!$data){
        header('location: index.php');
        exit;
    }
?>
<body class="bg-gray-100">
    <div class="max-w-md mx-auto bg-white p-6 mt-6 rounded shadow">
        <h2 class="text-2xl font-semibold mb-6 text-center">edit data</h2>
        <form action="process/user/update.php" method="post" class="space-y-4">
            <input type="hidden" name="id" value="<?= htmlspecialchars($data['id']) ?>">
            <div>
                <label for="nama" class="block text-gray-700 font-medium mb-1">nama :</label>
                <input type="text" name="nama" id="nama" placeholder="nama lengkap" required
                    value="<?= htmlspecialchars($data['nama']) ?>"
                    class="w-full px-3 py-2 border border-gray-300 rounded focus:outline-none focus:ring-2 focus:ring-blue-400" />
            </div>
            <div>
                <label for="jenis_kelamin" class="block text-gray-700 font-medium mb-1">jenis kelamin :</label>
                <select name="jenis_kelamin" id="jenis_kelamin" required
                    class="w-full px-3 py-2 border border-gray-300 rounded focus:outline-none focus:ring-2 focus:ring-blue-400">
                    <option value="" <?= ($data['jenis_kelamin'] == '') ? 'selected' : '' ?>>---pilih---</option>
                    <option value="laki-laki" <?= ($data['jenis_kelamin'] == 'laki-laki') ? 'selected' : '' ?>>laki-laki</option>
                    <option value="perempuan" <?= ($data['jenis_kelamin'] == 'perempuan') ? 'selected' : '' ?>>perempuan</option>
                </select>
            </div>
            <div>
                <label for="alamat" class="block text-gray-700 font-medium mb-1">alamat :</label>
                <input type="text" name="alamat" id="alamat" placeholder="masukan alamat" required
                    value="<?= htmlspecialchars($data['alamat']) ?>"
                    class="w-full px-3 py-2 border border-gray-300 rounded focus:outline-none focus:ring-2 focus:ring-blue-400" />
            </div>
            <div>
                <label for="email" class="block text-gray-700 font-medium mb-1">email :</label>
                <input type="email" name="email" id="email" placeholder="masukan email anda" required
                    value="<?= htmlspecialchars($data['email']) ?>"
                    class="w-full px-3 py-2 border border-gray-300 rounded focus:outline-none focus:ring-2 focus:ring-blue-400" />
            </div>
            <div>
                <label for="password" class="block text-gray-700 font-medium mb-1">password :</label>
                <input type="password" name="password" id="password" placeholder="masukan password"
                    class="w-full px-3 py-2 border border-gray-300 rounded focus:outline-none focus:ring-2 focus:ring-blue-400" />
                <p class="text-sm text-gray-500 mt-1">Kosongkan jika tidak ingin mengubah password</p>
            </div>
            <div>
                <input type="submit" value="edit"
                    class="w-full bg-blue-600 text-white font-semibold py-2 rounded hover:bg-blue-700 cursor-pointer transition duration-300" />
            </div>
        </form>
    </div>
</body>
