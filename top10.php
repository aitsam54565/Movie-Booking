<?php
include "connection.php";

$query = "SELECT * FROM movies WHERE is_top = 1 ORDER BY id DESC LIMIT 10";
$result = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html>
<head>
<title>Top 10 Movies</title>
<style>
body{
    /* background:#000; */
    /* margin:0; */
    font-family:Arial, sans-serif;
    color:white;
}

/* TOP 10 HEADER */
.top-header-wrapper{
    display:flex;
    align-items:center;
    justify-content:space-between;
    max-width:1200px;
    margin:20px auto 0;
}

.top-header-wrapper h2{
    color: white;
    font-size:18px;
    margin:0;
}

/* VIEW ALL BUTTON */
.view-btn{
   
    color: #e50914;
    padding: 8px 15px;
    border-radius: 6px;
    text-decoration: none;
    font-size:14px;
    transition:0.3s;
}


/* SLIDER WRAPPER */
.slider-wrapper{
    position:relative;
    display:flex;
    justify-content:center;
    align-items:center;
    width:1200px;
    margin:10px auto 60px;
}

/* TRACK */
.track{
    display:flex;
    gap:80px; /* bigger spacing */
    overflow-x:auto;
    /* scroll-behavior:smooth; */
    padding:10px 0;
}

.track::-webkit-scrollbar{
    display:none;
}

/* CARD */
.card{
    position: relative;
    width:170px;
    height:260px;
    border-radius:3px;
    /* overflow:hidden; */
    flex-shrink:0;
    cursor:pointer;
    /* background: #111; */
    transition:.3s;
}

.card img{
    width:100%;
    height:100%;
    object-fit:cover;
    transition:.3s;
}



/* NUMBER OVERLAY */
.rank{
    position:absolute;
    top:200px;
    left:100px;
    font-size:100px;
    font-weight:900;
    color: white;
    text-shadow:2px 2px 8px rgba(0,0,0,0.8);
    transition: 0.5s
}

.rank:hover{
    font-size:120px;
    transition: 0.5s
}

/* ARROWS */
.arrow{
    position:absolute;
    top:50%;
    /* transform:translateY(-50%); */
    width:35px;
    height:35px;
    border:none;
    border-radius:50%;
    border: 1px solid white;
    background: none;
    color:#fff;
    cursor:pointer;
    z-index:10;
    display:flex;
    justify-content:center;
    align-items:center;
    /* font-size:20px; */
    transition:0.5s;
}

.arrow:hover{
    background: #e50914;
    border: none;
    transition:0.5s;
}

.left{
    left: 20px;
}

.right{
    right:20px;
}

/* RESPONSIVE */
@media(max-width:768px){
    .card{min-width:140px;height:220px;}
    .rank{font-size:22px;}
    .arrow{width:40px;height:40px;font-size:20px;left:-15px;right:-15px;}
    .top-header-wrapper{flex-direction:column; align-items:flex-start; gap:10px;}
}
</style>
</head>
<body>

<!-- HEADER -->
<div class="top-header-wrapper">
    <h3>  top ten movies to watch</h3>
    <a href="../admin/movies.php" class="view-btn">View All</a>
</div>

<!-- SLIDER -->
<div class="slider-wrapper">
    <button class="arrow left" onclick="leftScroll()">&#10094;</button>

    <div class="track" id="track">
        <?php 
        $count = 1;
        while($row = mysqli_fetch_assoc($result)){ 
        ?>
        <div class="card">
            <img src="../admin/<?php echo $row['image']; ?>" alt="<?php echo htmlspecialchars($row['title']); ?>">
            <div class="rank"><?php echo $count; ?></div>
        </div>
        <?php 
        $count++;
        } 
        ?>
    </div>

    <button class="arrow right" onclick="rightScroll()">&#10095;</button>
</div>

<script>
const track = document.getElementById("track");

function leftScroll(){
    track.scrollBy({left:-300, behavior:'smooth'});
}

function rightScroll(){
    track.scrollBy({left:300, behavior:'smooth'});
}

/* AUTO SLIDE */
setInterval(()=>{
    track.scrollBy({left:250, behavior:'smooth'});
},3000);
</script>

</body>
</html>