<?php
// DB connection
$conn = mysqli_connect('localhost','root','','ticket_booking');
$slides = mysqli_query($conn, "SELECT * FROM carousel ORDER BY id ASC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Animated Image Slider</title>

<style>
@import url('https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap');
*{margin:0;padding:0;box-sizing:border-box;font-family:'Poppins',sans-serif;}

/* Header */
header{width:100%;padding-left:100px;height:50px;display:flex;align-items:center;position:relative;z-index:1000;}
header nav a{color:#fff;margin-right:5px;padding:5px 10px;text-decoration:none;transition:.2s;}
header nav a.active, header nav a:hover{background:#14ff72cb;border-radius:2px;}

/* Carousel */
.carousel{width:100vw;height:100vh;margin-top:-50px;overflow:hidden;position:relative;}
.carousel .list .item{
    width:180px;height:250px;position:absolute;top:80%;transform:translateY(-70%);
    left:70%;border-radius:20px;box-shadow:0 25px 50px rgba(0,0,0,0.3);
    background-position:center;background-size:cover;z-index:100;transition:1s;
}
.carousel .list .item:nth-child(1),
.carousel .list .item:nth-child(2){
    top:0;left:0;transform:translate(0,0);border-radius:0;width:100%;height:100%;
}
.carousel .list .item:nth-child(3){left:67%;}
.carousel .list .item:nth-child(4){left:calc(67%+200px);}
.carousel .list .item:nth-child(5){left:calc(67%+400px);}
.carousel .list .item:nth-child(6){left:calc(67%+600px);}
.carousel .list .item:nth-child(n+7){left:calc(67%+800px);opacity:0;}

.list .item .content{
    position:absolute;top:50%;left:100px;transform:translateY(-50%);
    width:400px;text-align:left;color:#fff;display:none;
}
.list .item:nth-child(2) .content{display:block;}
.content .title{font-size:100px;color:#14ff72cb;font-weight:bold;line-height:1;opacity:0;animation:animate 1s ease-in-out 0.3s forwards;}
.content .name{font-size:100px;font-weight:bold;line-height:1;text-shadow:3px 4px 4px rgba(255,255,255,0.8);opacity:0;animation:animate 1s ease-in-out 0.6s forwards;}
.content .des{margin-top:10px;margin-bottom:20px;font-size:18px;margin-left:5px;opacity:0;animation:animate 1s ease-in-out 0.9s forwards;}
.content .btn{margin-left:5px;opacity:0;animation:animate 1s ease-in-out 1.2s forwards;}
.content .btn button{padding:10px 20px;border:none;cursor:pointer;font-size:16px;border:2px solid #fff;margin-right:10px;}
.content .btn button:nth-child(2){background:transparent;color:#14ff72cb;border:2px solid #fff;transition:.3s;}
.content .btn button:nth-child(2):hover{background:#14ff72cb;color:#fff;border-color:#14ff72cb;}

@keyframes animate{from{opacity:0;transform:translate(0,100px);filter:blur(33px);}to{opacity:1;transform:translate(0);filter:blur(0);}}

.arrows{position:absolute;top:80%;right:52%;z-index:100;width:300px;display:flex;gap:10px;align-items:center;}
.arrows button{width:50px;height:50px;border-radius:50%;background-color:#14ff72cb;color:#fff;border:none;font-size:16px;cursor:pointer;}
.arrows button:hover{background:#fff;color:#000;}

.carousel .timeRunning{position:absolute;z-index:1000;width:0;height:4px;background-color:#14ff72cb;left:0;top:0;animation:runningTime 7s linear 1 forwards;}
@keyframes runningTime{from{width:0;}to{width:100%;}}

</style>
</head>
<body>

<header>
<nav>
<a href="" class="active">Home</a>
<a href="">About</a>
<a href="">Portfolio</a>
<a href="">Services</a>
<a href="">Contact</a>
</nav>
</header>

<div class="carousel">
    <div class="list">
        <?php while($row = mysqli_fetch_assoc($slides)){ ?>
        <div class="item" style="background-image:url('<?php echo $row['image']; ?>');">
            <div class="content">
                <div class="title">SLIDER</div>
                <div class="name"><?php echo strtoupper($row['title']); ?></div>
                <div class="des"><?php echo $row['description']; ?></div>
                <div class="btn">
                    <button>See More</button>
                    <button>Subscribe</button>
                </div>
            </div>
        </div>
        <?php } ?>
    </div>

    <div class="arrows">
        <button class="prev"><</button>
        <button class="next">></button>
    </div>

    <div class="timeRunning"></div>
</div>

<script>
var nextBtn = document.querySelector('.next'),
    prevBtn = document.querySelector('.prev'),
    carousel = document.querySelector('.carousel'),
    list = document.querySelector('.list'),
    runningTime = document.querySelector('.carousel .timeRunning');

let timeRunning = 3000;
let timeAutoNext = 7000;

nextBtn.onclick = ()=>showSlider('next');
prevBtn.onclick = ()=>showSlider('prev');

let runTimeOut;
let runNextAuto = setTimeout(()=>{ nextBtn.click(); }, timeAutoNext);

function resetTimeAnimation(){
    runningTime.style.animation='none';
    runningTime.offsetHeight;
    runningTime.style.animation='runningTime 7s linear 1 forwards';
}

function showSlider(type){
    let sliderItems = list.querySelectorAll('.item');
    if(type==='next'){ list.appendChild(sliderItems[0]); carousel.classList.add('next'); }
    else{ list.prepend(sliderItems[sliderItems.length-1]); carousel.classList.add('prev'); }

    clearTimeout(runTimeOut);
    runTimeOut=setTimeout(()=>{carousel.classList.remove('next');carousel.classList.remove('prev');}, timeRunning);
    clearTimeout(runNextAuto);
    runNextAuto=setTimeout(()=>{nextBtn.click();}, timeAutoNext);
    resetTimeAnimation();
}

resetTimeAnimation();
</script>

</body>
</html>