<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta http-equiv="X-UA-Compatible" content="IE=edge">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="description" content="">
<meta name="author" content="">

<title>Learnergy</title>

<!-- Bootstrap Core CSS -->
<link href="css/bootstrap.min.css" rel="stylesheet">

<!-- Custom CSS -->
<link href="css/modern-business.css" rel="stylesheet">

<!-- Custom Fonts -->
<link href="font-awesome/css/font-awesome.min.css" rel="stylesheet" type="text/css">

<!-- Google Font -->
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">

<style>
body {
  font-family: 'Poppins', sans-serif;
  margin: 0;
  padding: 0;
}

/* NAVBAR STYLING */
.navbar {
  background-color: #ffffff !important;
  border: none;
  box-shadow: 0 2px 6px rgba(0, 0, 0, 0.08);
  padding: 12px 0;
}

/* Learnergy Brand */
.navbar-brand {
  color: #2e8b57 !important;
  font-weight: 700;
  font-size: 22px;
  margin-top: 2px;
}

/* Navbar Links */
.navbar-nav > li > a {
  color: #333 !important;
  font-weight: 500;
  padding: 10px 20px;
  border-radius: 6px;
  transition: background-color 0.3s ease, color 0.3s ease;
  margin-left: 6px;
}

/* Home Button Active Style */
.navbar-nav > li.active > a {
  background-color: #2e8b57 !important;
  color: #fff !important;
}

/* Hover Effect */
.navbar-nav > li > a:hover {
  background-color: #2e8b57 !important;
  color: #fff !important;
}

/* Logout Icon */
.navbar-nav > li > a > .glyphicon {
  font-size: 16px;
}

/* Space below navbar to avoid overlap */
.page-content {
  margin-top: 80px;
}
</style>
</head>

<body>

<!-- Navbar -->
<nav class="navbar navbar-inverse navbar-fixed-top" role="navigation">
  <div class="container">
    <!-- Brand and toggle get grouped for better mobile display -->
    <div class="navbar-header">
      <button type="button" class="navbar-toggle" data-toggle="collapse" data-target="#navbarResponsive">
        <span class="sr-only">Toggle navigation</span>
        <span class="icon-bar"></span>
        <span class="icon-bar"></span>
        <span class="icon-bar"></span>
      </button>
      <a class="navbar-brand" href="welcomeadmin">Learnergy</a>
    </div>

    <!-- Navigation Links -->
    <div class="collapse navbar-collapse" id="navbarResponsive">
      <ul class="nav navbar-nav navbar-right">
        <li class="active"><a href="welcomeadmin">Home</a></li>
        <li>
          <a href="logoutadmin" title="Logout">
            <span class="glyphicon glyphicon-off"></span>
          </a>
        </li>
      </ul>
    </div>
  </div>
</nav>

<!-- Page Content -->
<div class="page-content container text-center">

</div>

<!-- Scripts -->
<script src="js/jquery.js"></script>
<script src="js/bootstrap.min.js"></script>

</body>
</html>
