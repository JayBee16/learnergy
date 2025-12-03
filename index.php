<?php include('allhead.php'); ?>
<style>
/* Carousel */
.carousel .fill {
    width: 100%;
    height: 500px;
    background-position: center;
    background-size: cover;
}
.carousel-caption h2 {
    background-color: rgba(111, 170, 124, 0.8); 
    display: inline-block;
    padding: 10px 20px;
    border-radius: 8px;
    font-weight: 600;
}

/* Page content */
.container {
    max-width: 1200px;
    margin-top: 0px;
}

.page-header h1 {
    text-align: center;
    font-weight: 700;
    color: #66545e;
    margin-bottom: 50px;
}

/* Cards */
.card {
    background: linear-gradient(135deg, #d7f9d0, #a1e09a);
    border-radius: 12px;
    box-shadow: 0 4px 8px rgba(0,0,0,0.1);
    padding: 20px;
    margin-bottom: 30px;
    display: flex;
    flex-direction: column;
    justify-content: space-between;
    height: 300px; 
    transition: transform 0.3s, box-shadow 0.3s;
}
.card:hover {
    transform: translateY(-5px);
    box-shadow: 0 8px 16px rgba(0,0,0,0.2);
}
.card h4 {
    font-weight: 600;
    color: #0b3d0b;
    margin-bottom: 15px;
}
.card p, .card ul {
    color: #66545e;
    flex-grow: 1;
}
.card a.btn {
    background-color: #0b3d0b;
    color: white;
    border-radius: 0;
    padding: 8px 16px;
    text-decoration: none;
    align-self: flex-start;
}
.card a.btn:hover {
    background-color: #006b3c;
    color: #0b3d0b;
    border: 1px solid #0b3d0b;
}

/* Responsive adjustments */
@media (max-width: 767px) {
    .carousel .fill {
        height: 300px;
    }
    .card {
        height: auto; /* allow auto height on small screens */
    }
}
</style>

<!-- Header Carousel -->
<header id="myCarousel" class="carousel slide" data-ride="carousel">
    <ol class="carousel-indicators">
        <li data-target="#myCarousel" data-slide-to="0" class="active"></li>
        <li data-target="#myCarousel" data-slide-to="1"></li>
        <li data-target="#myCarousel" data-slide-to="2"></li>
    </ol>

    <div class="carousel-inner">
        <div class="item active">
            <div class="fill" style="background-image:url('images/bg1.jpg');"></div>
            <div class="carousel-caption">
                <h2>Making Learning Easy</h2>
            </div>
        </div>
        <div class="item">
            <div class="fill" style="background-image:url('images/bg2.jpg');"></div>
            <div class="carousel-caption">
                
            </div>
        </div>
        <div class="item">
            <div class="fill" style="background-image:url('images/bg3.jpg');"></div>
            <div class="carousel-caption">
            </div>
        </div>
    </div>

    <a class="left carousel-control" href="#myCarousel" data-slide="prev">
        <span class="icon-prev"></span>
    </a>
    <a class="right carousel-control" href="#myCarousel" data-slide="next">
        <span class="icon-next"></span>
    </a>
</header>

<!-- Page Content -->
<div class="container">

    <div class="row">
        <div class="col-lg-12">
            <h1 class="page-header">Welcome to Learnergy: A Playful Pathways to Progress</h1>
        </div>
    </div>

    <div class="row">
        <div class="col-md-4">
            <div class="card">
                <h4><i class="fa fa-fw fa-check"></i> About Us</h4>
                <ul>
                    <li>At Learnergy, we revolutionize learning through gamification, making education engaging, interactive, and fun. Achievements, challenges, and rewards turn learning into an adventure for students and educators alike.</li>
                </ul>
                <a href="#" class="btn">Learn More</a>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card">
                <h4><i class="fa fa-fw fa-gift"></i> Objectives</h4>
                <ul>
                    <li>To evaluate the effectiveness of Learnergy, a culturally adaptive gamified learning platform, in enhancing student engagement, academic performance, and intrinsic motivation in mission schools.</li>
                </ul>
                <a href="#" class="btn">Learn More</a>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card">
                <h4><i class="fa fa-fw fa-lightbulb-o"></i> Vision</h4>
                <ul>
                    <li>Empowering students and educators with immersive gamified experiences that make learning exciting, motivating, and effective in any educational setting.</li>
                </ul>
                <a href="#" class="btn">Learn More</a>
            </div>
        </div>
    </div>
</div>

<hr>

<?php include('allfoot.php'); ?>
