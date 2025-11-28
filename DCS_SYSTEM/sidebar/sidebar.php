<?php
$dept = $_SESSION['department']; // CS, IT, CPE
$base = "/DCS_SYSTEM/";
?>

<div class="sidebar" id="sidebar">
    <h2><?php echo $dept; ?> Faculty</h2>
    <ul>
        <li><a href="<?php echo $base . $dept . '/dashboard.php'; ?>">Dashboard</a></li>
        <li><a href="<?php echo $base . $dept . '/students.php'; ?>">Students</a></li>
        <li><a href="<?php echo $base . $dept . '/grades.php'; ?>">Grades</a></li>
        <li><a href="<?php echo $base . $dept . '/logout.php'; ?>">Logout</a></li>

    </ul>
</div>


</body>

<style>
body {
    margin: 0;
    font-family: Arial, sans-serif;
    background: #f4f4f4;
}

/* Sidebar */
.sidebar {
    width: 200px;
    height: 100vh;
    background: #6a6ae9ff;
    color: white;
    padding: 20px;
    position: fixed;
    top: 0;
    left: 0;
    transition: width 0.3s ease;
    overflow: hidden;
    z-index: 100;
}

.sidebar.closed {
    width: 60px;
}

.sidebar .logo {
    font-size: 20px;
    font-weight: bold;
    margin-bottom: 40px;
    white-space: nowrap;
    transition: opacity 0.3s;
}

.sidebar.closed .logo {
    opacity: 0;
}

.sidebar ul {
    padding: 0;
}

.sidebar ul li {
    list-style: none;
    margin: 20px 0;
}

.sidebar ul li a {
    color: white;
    text-decoration: none;
    font-size: 17px;
    display: block;
    padding: 10px;
    border-radius: 6px;
    white-space: nowrap;
    transition: 0.3s;
}

.sidebar ul li a:hover {
    background: #34344A;
}
</style>
