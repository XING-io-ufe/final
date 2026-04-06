<div class="sidebar">
<div class="sidebar-header">
        <img src="../uploads/logo.png" alt="Лого" class="sidebar-logo">
        <h2>Хэрэглэгч</h2>
    </div>
    <a href="dashboard.php">Dashboard</a>
    <a href="inventory.php">Миний эд хөрөнгө</a>

    <a href="request_repair.php">Засварын дуудлага өгөх</a>
    <a href="../logout.php">Гарах</a>
</div>
<style>
.sidebar {
    width: 220px;
    background:#004080;
    color:white;
    display:flex;
    flex-direction:column;
    padding-top:20px;
    min-height:100vh;
}
.sidebar h2 { text-align:center; margin-bottom:20px; font-size:18px; }
.sidebar a { text-decoration:none; color:white; padding:12px 20px; margin:5px 10px; border-radius:5px; transition:0.3s; }
.sidebar a:hover { background:#0066cc; }
.sidebar-header {
    text-align: center;
    margin-bottom: 20px;
}
.sidebar-logo {
    width: 100px;       /* Логоны өргөн */
    height: auto;       /* Автомат өндөр */
    margin-bottom: 10px; /* Толгойн текстээс зай */
    border-radius: 8px;  /* Хүсвэл булан тойргоор */
    border: 2px solid #fff; /* Хүсвэл хүрээ */
}
</style>