<?php

?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Daftar Jurusan - SMK Midterra</title>
<link href="https://fonts.googleapis.com/css2?family=Orbitron:wght@500&family=Roboto&display=swap" rel="stylesheet">
<style>
body {
    font-family: 'Roboto', sans-serif;
    min-height: 100vh;
    background: radial-gradient(circle at top, #1a1a40, #0d0d1a);
    color: #e0e0ff;
    margin:0; padding:0;
}
header {
    background: linear-gradient(135deg, #4b0082, #0d47a1);
    color:white;
    text-align:center;
    padding:25px;
}
header h1 { font-family:'Orbitron',sans-serif; font-size:2rem; }
header p { margin-top:8px; font-size:14px; opacity:0.85; }

.container {
    width:85%;
    margin:30px auto;
}
.card {
    background: rgba(255,255,255,0.08);
    border:1px solid rgba(255,255,255,0.1);
    border-radius:12px;
    padding:20px;
    margin-bottom:25px;
    box-shadow:0 4px 20px rgba(0,0,0,0.4);
    backdrop-filter:blur(6px);
}
.card h2 { font-family:'Orbitron',sans-serif; color:#80dfff; margin-bottom:5px; }
.card p { line-height:1.6; color:#ddd; }
a.readmore {
    display:inline-block; margin-top:10px;
    text-decoration:none;
    color:#00e6ff; font-weight:bold;
    padding:6px 12px; border-radius:15px;
    background: rgba(0,195,255,0.2);
    transition:0.3s;
}
a.readmore:hover { background: #00c3ff; color:#000; }
footer { text-align:center; background:#0d0d1a; color:#aaa; padding:15px; margin-top: auto; border-top:1px solid rgba(255,255,255,0.1); }
</style>
</head>
<body>

<header>
<h1>Daftar Jurusan SMK Midterra</h1>
<p>Kelola ilmu antar dunia dengan penuh imajinasi</p>
</header>

<div class="container">
<?php
$jurusan = [
    [
        'nama'=>'Rekayasa Sistem dan Game Antar Dunia',
        'kode'=>'TSG',
        'deskripsi'=>'Technologia Ludica - Pemahaman Desain dan Media Antar Dunia',
        'detail'=>'Deskripsi lengkap TSG: Belajar merancang sistem game interdimensi, programming, desain level, dan mekanika dunia paralel.'
    ],
    [
        'nama'=>'Visual & Media Interworld Design',
        'kode'=>'VIM',
        'deskripsi'=>'Ars Communicatio - Desain Fesyen Hukum Fisika',
        'detail'=>'Deskripsi lengkap VIM: Fokus pada desain visual antar dunia, media kreatif, animasi, dan presentasi lintas dimensi.'
    ],
    [
        'nama'=>'Aesthetics & Intelligent Being Healthcare',
        'kode'=>'AIBH',
        'deskripsi'=>'Corpus Aesthetica - Biologi Antar Dunia',
        'detail'=>'Deskripsi lengkap AIBH: Estetika, kesehatan, dan perawatan makhluk berakal di berbagai dimensi.'
    ],
    [
        'nama'=>'Multiversal Energy & Material Engineering',
        'kode'=>'MEME',
        'deskripsi'=>'Materia Aeterna - Rekayasa Energi dan Material Multiverse',
        'detail'=>'Deskripsi lengkap MEME: Belajar energi, material, dan teknologi lintas dimensi.'
    ],
    [
        'nama'=>'Cultural Diplomacy & Marketing Management',
        'kode'=>'CDMM',
        'deskripsi'=>'Mercatura Culturae - Manajemen Diplomasi dan Pemasaran Budaya Antar Dunia',
        'detail'=>'Deskripsi lengkap CDMM: Fokus pada diplomasi antar dunia, budaya, dan strategi marketing lintas dimensi.'
    ],
    [
        'nama'=>'World Exploration Science',
        'kode'=>'WES',
        'deskripsi'=>'Exploratoria - Ilmu Penjelajahan Dunia',
        'detail'=>'Deskripsi lengkap WES: Teknik eksplorasi, navigasi, dan riset dunia-dunia baru.'
    ],
    [
        'nama'=>'Interdimensional Linguistics',
        'kode'=>'IL',
        'deskripsi'=>'Lingua Arcana - Kebahasaan Antar Dunia',
        'detail'=>'Deskripsi lengkap IL: Belajar bahasa, linguistik, dan komunikasi antar dimensi.'
    ],
    [
        'nama'=>'Interworld Economics & Finance',
        'kode'=>'IEF',
        'deskripsi'=>'Oeconomia Universalis - Ekonomi dan Keuangan Antar Dunia',
        'detail'=>'Deskripsi lengkap IEF: Ekonomi, keuangan, dan perdagangan antar dunia.'
    ],
    [
        'nama'=>'Transdimensional Vehicle Engineering',
        'kode'=>'TVE',
        'deskripsi'=>'Machina Transversa - Teknik Kendaraan Lintas Dimensi',
        'detail'=>'Deskripsi lengkap TVE: Merancang dan memahami kendaraan untuk perjalanan antar dunia.'
    ],
    [
        'nama'=>'Interdimensional Zoology & Fauna',
        'kode'=>'IZF',
        'deskripsi'=>'Zoologi Antar Dunia',
        'detail'=>'Deskripsi lengkap IZF: Mempelajari flora dan fauna antar dunia, ekosistem, dan konservasi.'
    ],
];


foreach($jurusan as $j){
    echo "<div class='card'>";
    echo "<h2>".$j['nama']." (".$j['kode'].")</h2>";
    echo "<p>".$j['deskripsi']."</p>";
    echo "<a class='readmore' href='#' onclick='alert(\"".$j['detail']."\")'>Baca Selengkapnya</a>";
    echo "</div>";
}
?>
</div>

<footer>
<p>&copy; <?php echo date("Y"); ?> SMK Midterra | Star</p>
</footer>

</body>
</html>
