<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Aura Wellness-starter plan</title>
    <!-- font awesome cdn link  -->
   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
   <!-- swiper cdn link -->
   <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@9/swiper-bundle.min.css"/>
    <!-- custom css link -->
    <link rel="stylesheet" href="bstyle.css">
</head>
<body>
   

    <!-- header section starts -->

    <header class="header">

        <a href="#" class="logo">Aura Wellness</a>

        <nav class="navbar">
            <a href="account.php">home</a>
            <a href="#diet">diet</a>
        </nav>

        <div class="fas fa-bars" id="menu"></div>
        

    </header>

    <!-- header section ends -->

    


    <!-- diet section starts -->

    <section class="diet" id="diet">

        <h1 class="heading">diet plan</h1>

        <ul class="controls">
            <li class="buttons active" data-filter="all">
                <img src="images/diet-1.png" alt="">
                <h3>all</h3>
            </li>
            <li class="buttons" data-filter="breakfast">
                <img src="images/salad2.png" alt="">
                <h3>keto</h3>
            </li>
            <li class="buttons" data-filter="lunch">
                <img src="images/vegan.png" alt="">
                <h3>vegan</h3>
            </li>
            <li class="buttons" data-filter="dinner">
                <img src="images/gluten.png" alt="">
                <h3>gluten-free</h3>
            </li>
        </ul>

        <div class="image-container">

            <div class="box lunch">
                <div class="image">
                    <img src="images/k1.jpg" alt="">
                </div>
                <div class="content">
                    <a href="#" class="link">vegan diet</a>
                    <p>Excludes all animal products, including meat, dairy, eggs, and sometimes honey.</p>
                    <div class="icon">
                        <a href="#"><i class="fas fa-clock"></i> 11 march, 2024</a>
                        <a href="#"><i class="fas fa-user"></i> by admin</a>
                    </div>
                </div>
            </div>

            <div class="box breakfast">
                <div class="image">
                    <img src="images/k4.jpg" alt="">
                </div>
                <div class="content">
                    <a href="#" class="link">Keto Diet </a>
                    <p>High-fat, low-carbohydrate diet that aims to induce ketosis, where the body burns fat for fuel.
                    </p>
                    <div class="icon">
                        <a href="#"><i class="fas fa-clock"></i> 16 march, 2024</a>
                        <a href="#"><i class="fas fa-user"></i> by admin</a>
                    </div>
                </div>
            </div>

            <div class="box dinner">
                <div class="image">
                    <img src="images/k5.jpg" alt="">
                </div>
                <div class="content">
                    <a href="#" class="link">Gluten-Free Diet</a>
                    <p>Eliminates gluten, a protein found in wheat, barley, and rye, typically followed by individuals with celiac disease or gluten sensitivity.
                    </p>
                    <div class="icon">
                        <a href="#"><i class="fas fa-clock"></i> 12 march, 2024</a>
                        <a href="#"><i class="fas fa-user"></i> by admin</a>
                    </div>
                </div>
            </div>

           
        </div>

    </section>

    <!-- diet section ends -->


    <!-- jquery cdn link -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
    <!-- swiper cdn link -->
    <script src="https://cdn.jsdelivr.net/npm/swiper@9/swiper-bundle.min.js"></script>
    <!-- custom js link -->
    <script src="bscript.js"></script>

</body>
</html>