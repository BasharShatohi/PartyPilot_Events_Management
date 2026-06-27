<!DOCTYPE html>
<html>
    <head>
        <meta charset="UTF-8" />
        <meta http-equiv="X-UA-Compatible" content="IE=edge" />
        <meta name="viewport" content="width=device-width, initial-scale=1.0" />
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
        <link rel="stylesheet" type="text/css" href="style.css" />
        <link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Briem+Hand:wght@100..900&display=swap" rel="stylesheet">

<style>
     :root {
     --dark--color: #ae7faa;
     --pop--color:#33d1cc;
 }

 .navbar {
     background-color: var(--dark--color);
 }

 .navbar .navbar-nav .nav-link {
     color: white;
 }

 /* .Logo{
    font-family: "Briem Hand", cursive;
    font-weight: bold;
    font-size: 2.3rem;
    color: -webkit-linear-gradient(330deg, #eee, #333, #444);
 } */
 :root {
    --color-1: #ae7faa;
    --color-2: #fb56ed;
    --color-3: #64d790;
    --color-4: #d8ce59;
    --color-5: #f1b211;
  }
 .Logo {
     /* color: transparent;

     font-family: sans-serif;
     font-size: 5vw;
     font-weight: 900;
     text-align: center;
     width: min-content;
     margin: auto;
     text-transform: uppercase;
     background: linear-gradient(220deg, var(--color-1) 19%,
             red 19%, red 20%,
             var(--color-2) 20%, var(--color-2) 39%,
             blue 39%, rgb(254, 254, 254) 40%,
             var(--color-3) 40%, var(--color-3) 59%,
             pink 59%, rgb(155, 89, 100) 60%,
             var(--color-4) 60%, var(--color-4) 79%,
             green 79%, rgb(96, 170, 96) 80%,
             var(--color-5) 80%);
     -webkit-background-clip: text; */
     color:#ffffff;
     font-family: sans-serif;
     font-size: 5vw;
     font-weight: 900;

 }

.navbar .navbar-nav .nav-link:active,
.navbar .navbar-nav .nav-link:focus,
.navbar .navbar-nav .nav-link:hover{
    color:var(--pop--color) ;
}
.btn{
    color: #ffffff;
    background-color:#d75ecb;
}
.div1{
    position: relative; /* or absolute, fixed, etc. */
    top: 40px;
    left: 50px; }

.container {
    display: flex;
    justify-content: space-around;}

 .card {
    width: 300px;
    border: 1px solid #ccc;
    padding: 20px;
    box-sizing: border-box;
    height: 350px;
    background-color:   #eed5ec;
  }

 .card img {
    width: 100%;
    height: 220px;
  }

 .card button {
    display: block;
    margin-top: 10px;}

  .dr{
    position: relative;
    top: 50px;}

  .end{
position: relative;
top: 600px;
background-color: #ae7faa;
height: 100px;}


</style>


        <title>home_page</title>


    </head>

<body>

     <nav class="navbar navbar-expand-lg">
  <div class="container">
    <a class="navbar-brand" href="#">

      <h2 class="Logo">party pilot</h2>
    </a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarSupportedContent">
      <ul class="navbar-nav ms-auto mb-2 mb-lg-0">
        <li class="nav-item">
          <a   class="nav-link p-lg-2 active fs-1"   aria-current="page"  href="{{route('showPlanner')}}"><h4>Planner</h4></a>
        </li>
        <li class="nav-item">
          <a class="nav-link p-lg-2  fs-1"  href="{{route('showEvents')}}"><h4>Events</h4></a>
        </li>
        <li class="nav-item">
          <a class="nav-link p-lg-2 fs-1" href="{{route('showFood')}}"><h4> Foods  </h4> </a>
        </li>
        <li class="nav-item">
          <a class="nav-link p-lg-2 fs-1" href="{{route('showAllEquipments')}}"><h4> Equipments  </h4> </a>
        </li>

     <li class="nav-item">
          <a class="nav-link p-lg-2 fs-6" href="{{route('showUser')}}"><h4>Customers</h4></a>
        </li>

          <li class="nav-item">
              <a class="nav-link p-lg-2 fs-6" href="{{route('showAllRestaurant')}}"><h4>Restaurant</h4></a>
          </li>

          <li class="nav-item">
              <a class="nav-link p-lg-2 fs-9" href="{{route('showAllLocation')}}"><h4>Location</h4></a>
          </li>

      </ul>
    </div>
  </div>
</nav>




<div class="end">

<h5>connect with us</h5>

</div>


<div class="csdiv container  ">


<div class="col-4 card">
  <img src="/images/h4.jpg" class="card-img-top" alt="...">

  <div class="card-body">
    <h5 class="card-title">Card staffs</h5>
    <p class="card-text">number of staffs</p>

  </div>
</div>
<div class="col-4  card ">
  <img src="/images/h5.webp" class="card-img-top" alt="...">

  <div class="card-body">
    <h5 class="card-title">Card customer</h5>
    <p class="card-text">number of customer</p>

  </div>
</div>
<div class="col-4 card">
  <img src="/images/h8.jpg" class="card-img-top" alt="...">

  <div class="card-body">
    <h5 class="card-title">Card shops</h5>
    <p class="card-text">number of shops</p>

  </div>
</div>
<div class="col-4 card">
  <img src="/images/h7.webp" class="card-img-top" alt="...">

  <div class="card-body">
    <h5 class="card-title">Card event</h5>
    <p class="card-text"> number of event</p>

  </div>
</div>
</div>
</body>
</html>
