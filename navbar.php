<!DOCTYPE html>
<html>
<head>
<title>Movie Booking</title>
<link rel="stylesheet" href="style.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>

<body>

<nav class="navbar">

<!-- Logo -->
<div class="logo">
<span class="s">S</span> STREAMIT
</div>

<!-- Menu -->
<ul class="menu">

<li class="dropdown">
<a href="#">Home <i class="fa fa-caret-down"></i></a>
<ul class="dropdown-menu">
<li><a href="#">Home 1</a></li>
<li><a href="#">Home 2</a></li>
<li><a href="#">Home 3</a></li>
</ul>
</li>

<li class="dropdown">
<a href="#">Movies <i class="fa fa-caret-down"></i></a>
<ul class="dropdown-menu">
<li><a href="#">All Movies</a></li>
<li><a href="#">Top Rated</a></li>
<li><a href="#">Latest Movies</a></li>
</ul>
</li>

<li class="dropdown">
<a href="#">Pages <i class="fa fa-caret-down"></i></a>
<ul class="dropdown-menu">
<li><a href="#">About Us</a></li>
<li><a href="#">Pricing</a></li>
<li><a href="#">FAQ</a></li>
</ul>
</li>

<li class="dropdown">
<a href="#">Blog <i class="fa fa-caret-down"></i></a>
<ul class="dropdown-menu">
<li><a href="#">Blog Grid</a></li>
<li><a href="#">Blog List</a></li>
<li><a href="#">Blog Detail</a></li>
</ul>
</li>

<li class="dropdown">
<a href="#">My Bookings <i class="fa fa-caret-down"></i></a>
<ul class="dropdown-menu">
<li><a href="#">Current Booking</a></li>
<li><a href="#">Booking History</a></li>
</ul>
</li>

</ul>

<!-- Signup Button -->
<div class="signup">
<a href="#"><i class="fa fa-user"></i> Signup</a>
</div>

</nav>

</body>
</html>


<style>
    body{
margin:0;
font-family:Arial;
background: rgba(0,0,0,.2);

}

.navbar{
    position: absolute;
display:flex;
justify-content:space-between;
align-items:center;/
padding:15px 60px;
background:linear-gradient(to right,#000,#222,#000);
height: 60px;


}

/* Logo */

.logo{
color:white;
font-size:24px;
font-weight:bold;
}

.logo .s{
color:red;
font-size:40px;
margin-right:5px;
}

/* Menu */

.menu{
display:flex;
list-style:none;
gap:35px;
}

.menu li{
position:relative;
}

.menu a{
color:white;
text-decoration:none;
font-weight:500;
font-size:16px;
}

.menu a:hover{
color:red;
}

/* Dropdown */

.dropdown-menu{
position:absolute;
top:35px;
left:0;
background:#111;
list-style:none;
padding:10px 0;
display:none;
min-width:160px;
border-radius:5px;
}

.dropdown-menu li{
padding:8px 15px;
}

.dropdown-menu li a{
color:white;
}

.dropdown-menu li:hover{
background:#222;
}

/* Show dropdown */

.dropdown:hover .dropdown-menu{
display:block;
}

/* Signup button */

.signup a{
background:red;
color:white;
padding:10px 20px;
border-radius:4px;
text-decoration:none;
font-weight:bold;
}

.signup a:hover{
background:#c70000;
}
</style>