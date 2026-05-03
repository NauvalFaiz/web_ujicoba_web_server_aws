<?php
$nama_kelompok = "Angela Masuk";
$kelas = "XI RPL";

$anggota = [
    [
        "nama" => "Nauval",
        "absen" => "01",
        "foto" => "../images/nauval.jpg",
        "posisi" => "Frontend Developer",
        "deskripsi" => "Specializes in creating beautiful and responsive user interfaces.",
        "lokasi" => "Jakarta, Indonesia",
        "likes" => "5.2K",
        "posts" => "124",
        "views" => "28.7K"
    ],
    [
        "nama" => "Suradianzah",
        "absen" => "02",
        "foto" => "../images/ian.jpg",
        "posisi" => "Backend Engineer",
        "deskripsi" => "Builds robust and scalable server-side applications.",
        "lokasi" => "Bandung, Indonesia",
        "likes" => "4.8K",
        "posts" => "98",
        "views" => "22.4K"
    ],
    [
        "nama" => "Avis",
        "absen" => "03",
        "foto" => "../images/avis.jpg",
        "posisi" => "Full Stack Developer",
        "deskripsi" => "Passionate about both frontend and backend technologies.",
        "lokasi" => "Surabaya, Indonesia",
        "likes" => "6.1K",
        "posts" => "156",
        "views" => "35.2K"
    ],
    [
        "nama" => "Anggito",
        "absen" => "04",
        "foto" => "../images/anggito.jpg",
        "posisi" => "UI/UX Designer",
        "deskripsi" => "Creates intuitive and user-friendly digital experiences.",
        "lokasi" => "Yogyakarta, Indonesia",
        "likes" => "7.3K",
        "posts" => "203",
        "views" => "42.8K"
    ],
    [
        "nama" => "Zidan",
        "absen" => "05",
        "foto" => "../images/zidan.jpg",
        "posisi" => "Mobile Developer",
        "deskripsi" => "Specializes in building cross-platform mobile applications.",
        "lokasi" => "Semarang, Indonesia",
        "likes" => "4.5K",
        "posts" => "112",
        "views" => "25.9K"
    ]
];

$current_member = isset($_GET['member']) ? strtolower($_GET['member']) : 'nauval';
$member_index = 0;

foreach ($anggota as $i => $m) {
    if (strtolower($m['nama']) === $current_member) {
        $member_index = $i;
        break;
    }
}

$current = $anggota[$member_index];
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title><?= $current['nama'] ?> - <?= $nama_kelompok ?></title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>

<body class="bg-gradient-to-br from-slate-100 to-slate-300 min-h-screen">

<!-- NAVBAR -->
<nav class="bg-white shadow sticky top-0">
    <div class="max-w-6xl mx-auto px-4 py-4 flex justify-between">
        <h1 class="font-bold text-purple-600"><?= $nama_kelompok ?> | <?= $kelas ?></h1>
        <div class="space-x-4">
            <?php foreach ($anggota as $m): ?>
                <a href="?member=<?= strtolower($m['nama']) ?>"
                   class="<?= $current['nama']===$m['nama'] ? 'text-purple-600 font-semibold' : 'text-gray-600' ?>">
                    <?= $m['nama'] ?>
                </a>
            <?php endforeach; ?>
        </div>
    </div>
</nav>

<!-- PROFILE -->
<div class="max-w-4xl mx-auto mt-10 bg-gradient-to-r from-indigo-500 to-purple-600 text-white rounded-3xl p-8 shadow-xl">

    <div class="flex items-center gap-6">
        <!-- FOTO PROFIL -->
        <img src="<?= $current['foto'] ?>"
             class="w-32 h-32 rounded-full object-cover border-4 border-white shadow-md"
             alt="<?= $current['nama'] ?>">

        <div class="flex-1">
            <h2 class="text-3xl font-bold"><?= $current['nama'] ?></h2>
            <p><?= $current['posisi'] ?></p>
            <p class="text-sm opacity-80 mt-2"><?= $current['deskripsi'] ?></p>
            <p class="text-sm opacity-80 mt-2">
                <i class="fas fa-map-marker-alt"></i> <?= $current['lokasi'] ?> • Absen <?= $current['absen'] ?>
            </p>
        </div>

        <button id="followBtn"
            class="bg-white text-purple-600 px-5 py-2 rounded-full font-semibold">
            <i class="fas fa-plus"></i> Follow
        </button>
    </div>

    <div class="grid grid-cols-3 text-center mt-8">
        <div><p id="likes" class="text-2xl font-bold"><?= $current['likes'] ?></p><span>Likes</span></div>
        <div><p class="text-2xl font-bold"><?= $current['posts'] ?></p><span>Posts</span></div>
        <div><p class="text-2xl font-bold"><?= $current['views'] ?></p><span>Views</span></div>
    </div>
</div>

<!-- TEAM -->
<div class="max-w-4xl mx-auto mt-10 bg-white rounded-2xl p-6 shadow">
    <h3 class="font-bold mb-4">Team Members</h3>
    <div class="grid grid-cols-5 gap-4 text-center">
        <?php foreach ($anggota as $m): ?>
            <a href="?member=<?= strtolower($m['nama']) ?>">
                <img src="<?= $m['foto'] ?>"
                     class="w-16 h-16 mx-auto rounded-full object-cover border-2 border-purple-400">
                <p class="text-sm mt-2"><?= $m['nama'] ?></p>
            </a>
        <?php endforeach; ?>
    </div>
</div>

<footer class="text-center text-gray-500 text-sm my-6">
    © 2023 <?= $nama_kelompok ?>
</footer>

<script>
let follow = false;
const btn = document.getElementById('followBtn');
const likesEl = document.getElementById('likes');

btn.onclick = () => {
    let likes = parseFloat(likesEl.innerText.replace('K',''));
    follow ? likes -= 0.1 : likes += 0.1;
    likesEl.innerText = likes.toFixed(1) + 'K';
    btn.innerHTML = follow
        ? '<i class="fas fa-plus"></i> Follow'
        : '<i class="fas fa-check"></i> Following';
    follow = !follow;
};
</script>

</body>
</html>