<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta http-equiv="X-UA-Compatible" content="IE=edge">
<meta name="viewport" content="width=device-width, initial-scale=1">

<title>Learnergy</title>

<!-- Bootstrap Core CSS -->
<link href="css/bootstrap.min.css" rel="stylesheet">

<!-- Font Awesome -->
<link href="font-awesome/css/font-awesome.min.css" rel="stylesheet">

<!-- Google Font -->
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">

<style>
body {
    font-family: 'Poppins', sans-serif;
    margin: 0;
    padding: 0;
}

/* Navbar styling like student head */
.navbar {
    background-color: #ffffff !important;
    border-bottom: 2px solid #e0e0e0;
    box-shadow: 0 2px 6px rgba(0, 0, 0, 0.08);
    padding: 12px 0;
}

/* Brand */
.navbar-brand {
    color: #2e8b57 !important;
    font-weight: 700;
    font-size: 22px;
}

/* Navbar links */
.navbar-nav > li > a {
    color: #333 !important;
    font-weight: 500;
    padding: 10px 20px;
    border-radius: 6px;
    transition: background-color 0.3s ease, color 0.3s ease;
    margin-left: 6px;
}

/* Hover effect */
.navbar-nav > li > a:hover, 
.navbar-nav > li > a:focus {
    background-color: #2e8b57 !important;
    color: #fff !important;
}

/* Dropdown hover */
.navbar-nav > li.dropdown:hover > a {
    background-color: #2e8b57 !important;
    color: #fff !important;
}

.navbar-nav > li.dropdown:hover > .dropdown-menu {
    display: block;
}

.dropdown-menu > li > a {
    color: #333 !important;
    transition: background-color 0.3s ease, color 0.3s ease;
}

.dropdown-menu > li > a:hover {
    background-color: #2e8b57 !important;
    color: #fff !important;
}

/* Responsive adjustments */
@media (max-width: 767px) {
    .navbar-nav {
        text-align: center;
        margin-top: 10px;
    }

    .navbar-nav > li {
        float: none;
        display: block;
    }

    .navbar-nav > li > a {
        margin: 5px 0;
    }

    .dropdown-menu {
        position: static;
        float: none;
        width: 100%;
        margin: 0;
        padding: 0;
        background-color: #fff;
        border: none;
        box-shadow: none;
    }

    .dropdown-menu > li > a {
        padding: 10px 20px;
        border-bottom: 1px solid #e0e0e0;
    }

    .dropdown-menu > li:last-child > a {
        border-bottom: none;
    }
}

/* Space below navbar */
.page-content {
    margin-top: 80px;
}
</style>
</head>

<body>

<!-- Navbar -->
<nav class="navbar navbar-fixed-top" role="navigation">
    <div class="container">
        <!-- Brand -->
        <div class="navbar-header">
            <button type="button" class="navbar-toggle collapsed" data-toggle="collapse" data-target="#navbarResponsive">
                <span class="sr-only">Toggle navigation</span>
                <span class="icon-bar"></span>
                <span class="icon-bar"></span>
                <span class="icon-bar"></span>
            </button>
            <a class="navbar-brand" href="index">Learnergy</a>
        </div>

        <!-- Login Dropdown -->
        <div class="collapse navbar-collapse" id="navbarResponsive">
            <ul class="nav navbar-nav navbar-right">
                <li class="dropdown">
                    <a href="#" class="dropdown-toggle" data-toggle="dropdown">Login <b class="caret"></b></a>
                    <ul class="dropdown-menu">
                        <li><a href="studentlogin">Student Login</a></li>
                        <li><a href="facultylogin">Faculty Login</a></li>
                        <li><a href="adminlogin">Admin Login</a></li>
                    </ul>
                </li>
            </ul>
        </div>
    </div>
</nav>

<div class="page-content">
    <!-- Add your page content here -->
</div>

<!-- Scripts -->
<script src="js/jquery.js"></script>
<script src="js/bootstrap.min.js"></script>

</body>
</html>
