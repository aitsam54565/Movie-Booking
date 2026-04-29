<!-- Top 10 Movie Slider Start -->

<style>
.top-movies{
    padding:40px;
    background:#000;
    color:white;
}

.top-header{
    display:flex;
    justify-content:space-between;
    align-items:center;
    margin-bottom:20px;
}

.top-header h2{
    color:#E50914;
    font-size:28px;
}

.view-btn{
    background:#E50914;
    color:white;
    padding:8px 15px;
    text-decoration:none;
    border-radius:6px;
    font-size:14px;
}

.view-btn:hover{
    background:#b20710;
}

.slider-container{
    position:relative; /* arrows ke liye relative container */
    overflow:hidden;
}

.movie-slider{
    display:flex;
    gap:20px;
    overflow-x:auto;
    scroll-behavior:smooth;
    padding-bottom:10px;
}

.movie-slider::-webkit-scrollbar{
    display:none;
}

.movie-card{
    min-width:200px;
    position:relative;
    flex-shrink:0;
}

.movie-card img{
    width:100%;
    height:300px;
    object-fit:cover;
    border-radius:10px;
    transition:0.3s;
}

.movie-card:hover img{
    transform:scale(1.05);
}

/* movie number */
.movie-number{
    position:absolute;
    /* bottom:1px; */
    right:20px;
    font-size:100px;
    font-weight:bold;
    color:white;
    text-shadow:2px 2px 10px black;
}

/* arrows */
.arrow{
    position:absolute;
    top:50%;
    transform:translateY(-50%);
    background:#E50914;
    border:none;
    color:white;
    font-size:25px;
    width:45px;
    height:45px;
    cursor:pointer;
    border-radius:50%;
    z-index:10; /* arrows slider ke upar */
}

.arrow:hover{
    background:#b20710;
}

.left{
    left:10px;
}

.right{
    right:10px;
}

/* Responsive */
@media (max-width:768px){
    .movie-card img{
        height:220px;
    }
    .movie-number{
        font-size:40px;
    }
}
</style>

<div class="top-movies">

    <div class="top-header">
        <h2>🔥 Top 10 Movies</h2>
        <a href="movies.php" class="view-btn">View All</a>
    </div>

    <div class="slider-container">

        <button class="arrow left" onclick="slideLeft()">❮</button>

        <div class="movie-slider" id="movieSlider">

            <?php
            include "connection.php";

            $top = mysqli_query($conn,"SELECT * FROM movies WHERE is_top=1 ORDER BY id DESC LIMIT 10");

            $count = 1;
            while($row = mysqli_fetch_assoc($top)){
            ?>

            <div class="movie-card">
                <img src="<?php echo $row['image']; ?>" alt="<?php echo $row['title']; ?>">
                <div class="movie-number"><?php echo $count; ?></div>
            </div>

            <?php
            $count++;
            }
            ?>

        </div>

        <button class="arrow right" onclick="slideRight()">❯</button>

    </div>

</div>

<script>
const slider = document.getElementById("movieSlider");

function slideLeft(){
    slider.scrollLeft -= 400; // adjust scroll amount
}

function slideRight(){
    slider.scrollLeft += 400; // adjust scroll amount
}
</script>

<!-- Top 10 Movie Slider End -->