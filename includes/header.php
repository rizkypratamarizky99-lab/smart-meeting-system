<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Smart-Meeting System</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        body {
            background-color: #f4f7f6;
            color: #333;
        }
        
        .navbar {
            background-color: #ffffff;
            padding: 15px 40px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 2px 8px rgba(0,0,0,0.06);
            position: relative;
            z-index: 999;
        }
        .nav-logo a {
            font-size: 22px;
            font-weight: bold;
            color: #2c3e50;
            text-decoration: none;
        }
        
        .menu-toggle {
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            width: 30px;
            height: 21px;
            cursor: pointer;
            background: transparent;
            border: none;
            outline: none;
        }
        .menu-toggle span {
            display: block;
            height: 3px;
            width: 100%;
            background-color: #2c3e50;
            border-radius: 3px;
            transition: all 0.3s ease;
        }
        
        .menu-toggle.active span:nth-child(1) {
            transform: translateY(9px) rotate(45deg);
        }
        .menu-toggle.active span:nth-child(2) {
            opacity: 0;
        }
        .menu-toggle.active span:nth-child(3) {
            transform: translateY(-9px) rotate(-45deg);
        }
        
        .nav-menu {
            position: absolute;
            top: 100%;
            right: 40px;
            background-color: #ffffff;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
            border-radius: 8px;
            padding: 10px 0;
            width: 200px;
            display: flex;
            flex-direction: column;
            opacity: 0;
            visibility: hidden;
            transform: translateY(-10px);
            transition: all 0.3s ease;
        }
        
        .nav-menu.show {
            opacity: 1;
            visibility: visible;
            transform: translateY(0);
        }
        .nav-menu a {
            padding: 12px 20px;
            text-decoration: none;
            color: #475569;
            font-weight: 600;
            font-size: 14px;
            transition: background 0.2s, color 0.2s;
            border-left: 3px solid transparent;
        }
        .nav-menu a:hover {
            background-color: #f1f5f9;
            color: #0288d1;
            border-left: 3px solid #0288d1;
        }
        
        .nav-menu a:not(:last-child) {
            border-bottom: 1px solid #f1f5f9;
        }
        
        .container {
            max-width: 1200px;
            margin: 30px auto;
            padding: 0 20px;
        }
    </style>
</head>
<body>

    <nav class="navbar">
        <div class="nav-logo">
            <a href="http://localhost:8080/index.php">Smart-Meeting System</a>
        </div>
        
        <button class="menu-toggle" id="hamburgerBtn">
            <span></span>
            <span></span>
            <span></span>
        </button>

        <div class="nav-menu" id="navMenu">
            <a href="http://localhost:8080/index.php"> Dashboard</a>
            <a href="http://localhost:8080/index.php"> Data Pinjaman</a>
            <a href="http://localhost:8080/modules/ruangan/index.php"> Data Ruangan</a>
            <a href="http://localhost:8080/modules/karyawan/index.php"> Data Karyawan</a>
        </div>
    </nav>

    <div class="container">

    <script>
        const hamburgerBtn = document.getElementById('hamburgerBtn');
        const navMenu = document.getElementById('navMenu');

        hamburgerBtn.addEventListener('click', function(e) {
            e.stopPropagation(); 
            this.classList.toggle('active'); 
            navMenu.classList.toggle('show'); 
        });

        
        document.addEventListener('click', function(e) {
            if (!navMenu.contains(e.target) && !hamburgerBtn.contains(e.target)) {
                hamburgerBtn.classList.remove('active');
                navMenu.classList.remove('show');
            }
        });
    </script>