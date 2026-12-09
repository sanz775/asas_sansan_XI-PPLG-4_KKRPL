
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Website Jurusan PPLG</title>

<style>
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
    font-family: Arial, sans-serif;
}

body {
    background: #eeeeee;
    color: #111;
}

/* HEADER */
.header {
    height: 58px;
    background: #61d4f2;
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 5px 15px;
    position: fixed;
    top: 0;
    left: 0;
    right: 0;
    z-index: 10;
}

.logo-area {
    display: flex;
    align-items: center;
    gap: 10px;
}

.logo {
    width: 36px;
    height: 36px;
    background: white;
    border-radius: 50%;
    color: #1599a5;
    font-size: 24px;
    font-weight: bold;
    display: flex;
    align-items: center;
    justify-content: center;
}

.header h2 {
    font-size: 17px;
    color: white;
}

.header p {
    font-size: 10px;
    color: white;
}

.school-logo {
    width: 32px;
    height: 32px;
    background: white;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 21px;
}

/* SIDEBAR */
.sidebar {
    position: fixed;
    top: 58px;
    left: 0;
    width: 65px;
    height: calc(100vh - 58px);
    background: #61d4f2;
    display: flex;
    flex-direction: column;
    align-items: center;
    padding-top: 20px;
    gap: 35px;
}

.sidebar button {
    border: none;
    background: transparent;
    cursor: pointer;
    color: #064b5b;
    display: flex;
    flex-direction: column;
    align-items: center;
    gap: 4px;
}

.sidebar button span {
    font-size: 10px;
}

.sidebar button .icon {
    font-size: 25px;
}

/* MAIN CONTENT */
.main {
    margin-left: 65px;
    padding: 75px 15px 25px;
    min-height: 100vh;
    background: white;
}

.page {
    display: none;
    animation: muncul .3s ease;
}

.page.active {
    display: block;
}

@keyframes muncul {
    from { opacity: 0; }
    to { opacity: 1; }
}

/* DASHBOARD */
.welcome {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 10px;
}

.welcome h1 {
    font-size: 23px;
}

.welcome h2 {
    color: #315cff;
    font-size: 21px;
    text-align: center;
}

.welcome p {
    font-size: 11px;
    color: #555;
    margin-top: 7px;
}

.computer {
    width: 115px;
    height: 75px;
    object-fit: contain;
}

.section-title {
    font-size: 12px;
    margin-top: 27px;
    margin-bottom: 10px;
}

.info-box {
    background: #62d6f5;
    border-radius: 35px;
    padding: 14px;
    width: 45%;
    font-size: 11px;
    line-height: 1.4;
}

.lab-title {
    text-align: right;
    margin-top: -12px;
    margin-right: 10px;
    font-size: 12px;
}

.lab-box {
    margin-left: auto;
    margin-top: 8px;
    width: 48%;
    background: #62d6f5;
    border-radius: 35px;
    padding: 12px;
    display: flex;
    align-items: center;
    gap: 8px;
    font-size: 10px;
}

.lab-box img {
    width: 85px;
    height: 65px;
    border-radius: 25px;
    object-fit: cover;
}

/* DATA GURU */
.page-title {
    font-size: 22px;
    margin-bottom: 3px;
}

.subtitle {
    font-size: 10px;
    color: #555;
    margin-bottom: 12px;
}

.search {
    width: 55%;
    padding: 8px;
    border: none;
    background: #dedede;
    border-radius: 5px;
    font-size: 10px;
    outline: none;
}

.teacher-list {
    margin-top: 40px;
    display: flex;
    flex-direction: column;
    gap: 15px;
}

.teacher {
    background: #62d6f5;
    width: 75%;
    min-height: 70px;
    border-radius: 40px;
    display: flex;
    align-items: center;
    padding: 10px 15px;
    gap: 12px;
    font-size: 10px;
}

.teacher:nth-child(2) {
    margin-left: auto;
}

.teacher:nth-child(3) {
    margin-left: auto;
}

.teacher img {
    width: 42px;
    height: 48px;
    object-fit: contain;
}

.teacher p {
    line-height: 1.5;
}

/* PROFIL */
.profile-title {
    text-align: center;
    margin-bottom: 12px;
}

.profile-title h1 {
    font-size: 23px;
}

.profile-title p {
    font-size: 10px;
    color: #555;
}

.profile-card {
    width: 65%;
    margin: auto;
    border: 1px solid #31cafa;
    min-height: 260px;
    padding: 15px;
}

.avatar {
    width: 52px;
    height: 52px;
    border: 1px solid #31cafa;
    border-radius: 50%;
    margin: auto;
    display: flex;
    justify-content: center;
    align-items: center;
    font-size: 30px;
}

.identity {
    font-size: 10px;
    line-height: 1.5;
    margin-top: 12px;
}

.about {
    margin-top: 20px;
}

.about h3 {
    font-size: 11px;
    margin-bottom: 10px;
}

.about p {
    font-size: 10px;
    line-height: 1.5;
    color: #444;
}

/* RESPONSIVE */
@media (max-width: 500px) {
    .header {
        height: 55px;
    }

    .sidebar {
        top: 55px;
        width: 58px;
        gap: 30px;
    }

    .main {
        margin-left: 58px;
        padding: 75px 10px 20px;
    }

    .welcome h1 {
        font-size: 19px;
    }

    .welcome h2 {
        font-size: 17px;
    }

    .computer {
        width: 90px;
    }

    .info-box {
        width: 60%;
    }

    .lab-box {
        width: 65%;
    }

    .teacher {
        width: 90%;
    }

    .profile-card {
        width: 90%;
    }
}
</style>
</head>

<body>

<!-- HEADER -->
<header class="header">
    <div class="logo-area">
        <div class="logo">P</div>
        <div>
            <h2>PPLG</h2>
            <p>SMK Negeri 4 Tasikmalaya</p>
        </div>
    </div>
    <div class="school-logo">🏫</div>
</header>

<!-- SIDEBAR -->
<nav class="sidebar">
    <button onclick="showPage('dashboard')">
        <span class="icon">▦</span>
        <span>Dashboard</span>
    </button>

    <button onclick="showPage('guru')">
        <span class="icon">♧</span>
        <span>Data Guru</span>
    </button>

    <button onclick="showPage('profil')">
        <span class="icon">♙</span>
        <span>Profil</span>
    </button>
</nav>

<!-- MAIN -->
<main class="main">

    <!-- HALAMAN DASHBOARD -->
    <section id="dashboard" class="page active">

        <div class="welcome">
            <div>
                <h1>Selamat Datang Di</h1>
                <h2>Jurusan PPLG</h2>
                <p>Pengembangan Perangkat Lunak dan Gim</p>
            </div>

            <div class="computer">🖥️</div>
        </div>

        <h3 class="section-title">
            Profil singkat jurusan PPLG
        </h3>

        <div class="info-box">
            PPLG adalah jurusan yang mempelajari
            Pemrograman, Pengembangan perangkat
            lunak, dan pembuatan gim.
        </div>

        <h3 class="lab-title">Laboratorium Komputer</h3>

        <div class="lab-box">
            <p>Fasilitas Komputer Modern</p>
            <img
                src="https://images.unsplash.com/photo-1498050108023-c5249f4df085?w=300"
                alt="Laboratorium Komputer">
        </div>

    </section>

    <!-- HALAMAN DATA GURU -->
    <section id="guru" class="page">

        <h1 class="page-title">Data Guru</h1>
        <p class="subtitle">
            Daftar Guru Dan Mata Pelajaran
        </p>

        <input
            type="text"
            class="search"
            id="searchGuru"
            placeholder="🔍 cari nama guru..."
            oninput="searchTeacher()">

        <div class="teacher-list" id="teacherList">

            <div class="teacher">
                <img src="https://cdn-icons-png.flaticon.com/512/4140/4140048.png">
                <div>
                    <p>Nama Guru : Budi</p>
                    <p>Nip : 1234567890</p>
                    <p>Mata Pelajaran : MP (Mapel Pilihan)</p>
                </div>
            </div>

            <div class="teacher">
                <img src="https://cdn-icons-png.flaticon.com/512/4140/4140048.png">
                <div>
                    <p>Nama Guru : Asep</p>
                    <p>Nip : 0987654321</p>
                    <p>Mata Pelajaran : Pemrograman</p>
                </div>
            </div>

            <div class="teacher">
                <img src="https://cdn-icons-png.flaticon.com/512/4140/4140047.png">
                <div>
                    <p>Nama Guru : Sarah</p>
                    <p>Nip : 1234567890</p>
                    <p>Mata Pelajaran : Basis Data</p>
                </div>
            </div>

        </div>
    </section>

    <!-- HALAMAN PROFIL -->
    <section id="profil" class="page">

        <div class="profile-title">
            <h1>Profil Pembuat</h1>
            <p>Kenali lebih dekat dengan pembuat website ini</p>
        </div>

        <div class="profile-card">

            <div class="avatar">♙</div>

            <div class="identity">
                <p>Muhammad Sansan Hasan Dakwani</p>
                <p>Siswa Kelas : X PPLG 4</p>
                <p>Sekolah : SMK Negeri 4 Tasikmalaya</p>
                <p>Email : sansanhasan@gmail.com</p>
            </div>

            <div class="about">
                <h3>Tentang Saya</h3>
                <p>
                    Saya adalah siswa di SMK Negeri 4
                    Tasikmalaya, jurusan saya adalah PPLG
                    yang sedang belajar membuat website
                    sederhana dan tertarik di bidang
                    teknologi.
                </p>
            </div>

        </div>

    </section>

</main>

<script>
// NAVIGASI HALAMAN
function showPage(pageId) {

    document.querySelectorAll('.page').forEach(page => {
        page.classList.remove('active');
    });

    document.getElementById(pageId).classList.add('active');
}

// PENCARIAN DATA GURU
function searchTeacher() {

    let input = document
        .getElementById('searchGuru')
        .value.toLowerCase();

    let teachers = document.querySelectorAll('.teacher');

    teachers.forEach(teacher => {

        let text = teacher.innerText.toLowerCase();

        if (text.includes(input)) {
            teacher.style.display = 'flex';
        } else {
            teacher.style.display = 'none';
        }

    });
}
</script>

</body>
</html>
