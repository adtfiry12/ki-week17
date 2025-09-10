<div class="max-w-4xl mx-auto bg-white p-6 mt-6 rounded shadow">
    <a href="index.php?page=user/create" class="inline-block mb-4 px-4 py-2 bg-blue-600 text-white font-semibold rounded hover:bg-blue-700 transition duration-300">tambah</a>
    <div class="overflow-x-auto">
        <table class="min-w-full border border-gray-300 divide-y divide-gray-200">
            <thead class="bg-gray-100">
                <tr>
                    <th class="px-4 py-2 text-left text-sm font-medium text-gray-700 border border-gray-300">id</th>
                    <th class="px-4 py-2 text-left text-sm font-medium text-gray-700 border border-gray-300">nama</th>
                    <th class="px-4 py-2 text-left text-sm font-medium text-gray-700 border border-gray-300">jenis kelamin</th>
                    <th class="px-4 py-2 text-left text-sm font-medium text-gray-700 border border-gray-300">alamat</th>
                    <th class="px-4 py-2 text-left text-sm font-medium text-gray-700 border border-gray-300">email</th>
                    <th class="px-4 py-2 text-left text-sm font-medium text-gray-700 border border-gray-300">aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200">
                <?php foreach($users as $data): ?>
                <tr class="hover:bg-gray-50">
                    <td class="px-4 py-2 border border-gray-300 text-sm text-gray-700"><?= htmlspecialchars($data['id']) ?></td>
                    <td class="px-4 py-2 border border-gray-300 text-sm text-gray-700"><?= htmlspecialchars($data['nama']) ?></td>
                    <td class="px-4 py-2 border border-gray-300 text-sm text-gray-700"><?= htmlspecialchars($data['jenis_kelamin']) ?></td>
                    <td class="px-4 py-2 border border-gray-300 text-sm text-gray-700"><?= htmlspecialchars($data['alamat']) ?></td>
                    <td class="px-4 py-2 border border-gray-300 text-sm text-gray-700"><?= htmlspecialchars($data['email']) ?></td>
                    <td class="px-4 py-2 border border-gray-300 text-sm text-gray-700 space-x-2">
                        <a href="index.php?page=user/update&id=<?= urlencode($data['id']) ?>" class="text-blue-600 hover:text-blue-800 font-semibold">edit</a>
                        <form action="process/user/delete.php?id=<?= urlencode($data['id']) ?>" method="post" class="inline" onsubmit="return confirm('Anda yakin ingin menghapus?');">
                            <button type="submit" class="text-red-600 hover:text-red-800 font-semibold">hapus</button>
                        </form>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
