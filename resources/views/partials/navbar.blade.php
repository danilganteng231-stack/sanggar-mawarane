<div class="navbar">
    <div class="logo">MAWA RANE</div>

    <div class="hamburger" id="hamburger">
        ☰
    </div>

    <div class="menu" id="menu">
        <a href="{{ route('home') }}">Beranda</a>
        <a href="{{ route('profil') }}">Profil</a>
        <a href="{{ route('kegiatan.index') }}">Kegiatan</a>
        <a href="{{ route('galeri.index') }}">Galeri</a>
        <a href="{{ route('layanan.index') }}">Layanan</a>
        <a href="{{ route('admin.login') }}" class="login-btn">Login</a>
    </div>
</div>

<script>
document.addEventListener("DOMContentLoaded", function () {
    const hamburger = document.getElementById("hamburger");
    const menu = document.getElementById("menu");

    hamburger.addEventListener("click", function () {
        menu.classList.toggle("active");
    });
});
</script>
