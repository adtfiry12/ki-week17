<?php
include "system/koneksi.php";

/** @var PDO $db */
$users = $db->query("SELECT * FROM user");

include "system/title.php";
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title><?= htmlspecialchars($title) ?></title>
    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        /* Underline animation for navbar links */
        .nav-link {
            position: relative;
            padding-bottom: 0.25rem;
        }
        .nav-link::after {
            content: '';
            position: absolute;
            width: 0;
            height: 2px;
            bottom: 0;
            left: 0;
            background-color: #3b82f6; /* Tailwind blue-500 */
            transition: width 0.3s ease;
        }
        .nav-link:hover::after,
        .nav-link:focus::after {
            width: 100%;
        }
    </style>
</head>
<body class="bg-gray-100">

    <!-- Navbar fixed top -->
    <nav class="fixed top-0 left-0 right-0 z-50 bg-black bg-opacity-90 backdrop-blur-md shadow-md">
        <div class="max-w-4xl mx-auto px-6">
            <div class="flex justify-center space-x-12 py-4">
                <a href="index.php?page=dasboard" class="nav-link text-white font-semibold text-lg hover:text-blue-500 focus:outline-none focus:text-blue-500 transition">home</a>
                <a href="index.php?page=user/index" class="nav-link text-white font-semibold text-lg hover:text-blue-500 focus:outline-none focus:text-blue-500 transition">user</a>
                <a href="#" class="nav-link text-white font-semibold text-lg hover:text-blue-500 focus:outline-none focus:text-blue-500 transition">other</a>
            </div>
        </div>
    </nav>

    <!-- Content wrapper with padding top to avoid navbar overlap -->
    <div class="max-w-4xl mx-auto bg-white p-6 mt-24 rounded shadow">
        <?php 

        if(isset($_GET['page'])) {
            $page = $_GET['page'];

            if($page) {
                include "page/$page.php";
            } else {
                echo "halaman tidak ditemukan";
            }
        } else {
            include "page/dasboard.php";
        }
        

        ?>
    </div>

</body>
</html>
