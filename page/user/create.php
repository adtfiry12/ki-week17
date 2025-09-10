<body class="bg-gray-100">
    <div class="max-w-md mx-auto bg-white p-6 mt-6 rounded shadow">
        <h2 class="text-2xl font-semibold mb-6 text-center">tambah data</h2>
        <form action="process/user/create.php" method="post" class="space-y-4">
            <div>
                <label for="nama" class="block text-gray-700 font-medium mb-1">nama :</label>
                <input type="text" name="nama" id="nama" placeholder="nama lengkap" required
                    class="w-full px-3 py-2 border border-gray-300 rounded focus:outline-none focus:ring-2 focus:ring-blue-400" />
            </div>
            <div>
                <label for="jenis_kelamin" class="block text-gray-700 font-medium mb-1">jenis kelamin :</label>
                <select name="jenis_kelamin" id="jenis_kelamin" required
                    class="w-full px-3 py-2 border border-gray-300 rounded focus:outline-none focus:ring-2 focus:ring-blue-400">
                    <option value="">---pilih---</option>
                    <option value="laki-laki">laki-laki</option>
                    <option value="perempuan">perempuan</option>
                </select>
            </div>
            <div>
                <label for="alamat" class="block text-gray-700 font-medium mb-1">alamat :</label>
                <input type="text" name="alamat" id="alamat" placeholder="masukan alamat" required
                    class="w-full px-3 py-2 border border-gray-300 rounded focus:outline-none focus:ring-2 focus:ring-blue-400" />
            </div>
            <div>
                <label for="email" class="block text-gray-700 font-medium mb-1">email :</label>
                <input type="email" name="email" id="email" placeholder="masukan email anda" required
                    class="w-full px-3 py-2 border border-gray-300 rounded focus:outline-none focus:ring-2 focus:ring-blue-400" />
            </div>
            <div>
                <label for="password" class="block text-gray-700 font-medium mb-1">password :</label>
                <input type="password" name="password" id="password" placeholder="masukan password" required
                    class="w-full px-3 py-2 border border-gray-300 rounded focus:outline-none focus:ring-2 focus:ring-blue-400" />
            </div>
            <div>
                <input type="submit" value="tambah"
                    class="w-full bg-blue-600 text-white font-semibold py-2 rounded hover:bg-blue-700 cursor-pointer transition duration-300" />
            </div>
        </form>
    </div>
</body>
