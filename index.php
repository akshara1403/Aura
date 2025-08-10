<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Aura Wellness - A Holistic Wellness Monitoring Website</title>
    <!-- font awesome cdn link  -->
   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
   <!-- swiper cdn link -->
   <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@9/swiper-bundle.min.css"/>
    <!-- Unicons -->
   <link rel="stylesheet" href="https://unicons.iconscout.com/release/v4.0.0/css/line.css" />
    <!-- custom css link -->
    <link rel="stylesheet" href="style.css">

</head>
<body>
   

    <!-- header section starts -->

    <header class="header">

        <a href="#" class="logo">Aura Wellness</a>

        <nav class="navbar">
            <a href="#home">home</a>
            <a href="#about">about</a>
            <a href="#services">services</a>
            <a href="#diet">diet</a>
            <a href="#pricing">plans</a>
            <a href="#review">review</a>
            <a href="formindex.php">login</a>

        </nav>

        <div class="fas fa-bars" id="menu"></div>
    </header>
</body>

    

    <!-- header section ends  -->

    <!-- home section starts -->

    <section class="home" id="home">

        <div class="content">
            <h3> Elevating Lives with Radiant Health and Empowerment</h3>
            <a href="#about" class="btn"> read more</a>
        </div>

        
    </section>

    <!-- home section ends -->

    <!-- about section starts -->

    <section class="about" id="about">

        <h1 class="heading">about us</h1>

        <div class="row">

            <div class="content">
                <h3>Our mission is to help individuals manage their lifestyle and maintain wellness</h3>
                <p>Welcome to Aura Wellness, your go-to platform for holistic wellness monitoring. At Aura Wellness, our mission is to promote and monitor individual health and well-being, empowering you to live your best life.Our user-friendly website serves as your chic companion on the journey to holistic well-being. We believe in fostering sustained engagement with personalized health insights, making wellness a stylish and enjoyable affair.Embark on a journey of wellness with us, where activity monitoring becomes seamless and fashionable. Let our nutritional insights guide you in crafting a tasteful menu for your well-being. Our progress dashboard showcases your health evolution, empowering you to track your achievements.Join us at Aura Wellness and embrace a lifestyle of holistic well-being. Let's thrive together.</p>
                <a href="#" class="btn"> read more</a>
            </div>

            <div class="image">
                <img src="images/about.png" alt="">
            </div>

        </div>

    </section>

    <!-- about section ends -->

    <!-- services section starts -->

    <section class="services" id="services">

        <h1 class="heading">our services</h1>

        <div class="box-container">

            <div class="box">

                <div class="icon">
                    <img src="images/service-1.png" alt="">
                </div>
                <div class="content">
                    <h3>Advanced Fitness Monitor</h3>
                    <div class="line"></div>
                    <p>Track Your Fitness Journey With Our Health Tracking Features.</p>
                    <ul>
                        <li><i class="fas fa-check"></i> Personalized Goal Setting&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</li>
                        <li><i class="fas fa-check"></i>Comprehensive Activity Tracking</li>
                        <li><i class="fas fa-check"></i>Health Metrics Analysis&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</li>
                        <li><i class="fas fa-check"></i>Progress Visualization&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</li>
                    </ul>
                </div>

            </div>

            <div class="box">

                <div class="icon">
                    <img src="images/service-2.png" alt="">
                </div>
                <div class="content">
                    <h3>personalized diet plans</h3>
                    <div class="line"></div>
                    <p>Explore Personalized Nutrition Plans Tailored to Your Dietary Needs and Goals.</p>
                    <ul>
                        <li><i class="fas fa-check"></i>Tailored Nutrition&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</li>
                        <li><i class="fas fa-check"></i>Customized Meal Options</li>
                        <li><i class="fas fa-check"></i>Nutrient Tracking&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</li>
                        <li><i class="fas fa-check"></i>Continuous Support&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</li>
                    </ul>
                </div>

            </div>

            <div class="box">

                <div class="icon">
                    <img src="images/service-3.png" alt="">
                </div>
                <div class="content">
                    <h3>Customized workout routines</h3>
                    <div class="line"></div>
                    <p>Access Personalized Workout Plans Tailored To Your Fitness Goals.</p>
                    <ul>
                        <li><i class="fas fa-check"></i>Tailored Fitness Plans&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</li>
                        <li><i class="fas fa-check"></i>Flexible Exercise Selection</li>
                        <li><i class="fas fa-check"></i>Adaptive Adjustments&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</li>
                        <li><i class="fas fa-check"></i>Progress Tracking&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</li>
                    </ul>
                </div>

            </div>

        </div>

    </section>

    <!-- services section ends -->

    <!-- diet section starts -->

    <section class="diet" id="diet">

        <h1 class="heading">diet plan</h1>

        <ul class="controls">
            <li class="buttons active" data-filter="all">
                <img src="images/diet-1.png" alt="">
                <h3>all</h3>
            </li>
            <li class="buttons" data-filter="breakfast">
                <img src="images/diet-2.png" alt="">
                <h3>breakfast</h3>
            </li>
            <li class="buttons" data-filter="lunch">
                <img src="images/diet-3.png" alt="">
                <h3>lunch</h3>
            </li>
            <li class="buttons" data-filter="dinner">
                <img src="images/diet-4.png" alt="">
                <h3>dinner</h3>
            </li>
        </ul>

        <div class="image-container">

            <div class="box lunch">
                <div class="image">
                    <img src="images/diet_blog1.jpg" alt="">
                </div>
                <div class="content">
                    <a href="#" class="link">Harmony in a Bowl: The Vibrant Ensemble of Yogurt, Blueberries, Bananas, and Nuts</a>
                    <p>ndulge in a delicious and nutritious yogurt bowl, adorned with vibrant blueberries, creamy bananas, crunchy nuts, and more, for a satisfying and wholesome lunch option.</p>
                    <div class="icon">
                        <a href="#"><i class="fas fa-clock"></i> 5 march, 2024</a>
                        <a href="#"><i class="fas fa-user"></i> by admin</a>
                    </div>
                </div>
            </div>

            <div class="box breakfast">
                <div class="image">
                    <img src="images/diet_blog2.jpg" alt="">
                </div>
                <div class="content">
                    <a href="#" class="link">Eggs: The Perfect Morning Fuel for a Healthy Start</a>
                    <p>Unlock the day's potential with the incredible health benefits of starting your morning with eggs, a versatile and nutrient-rich delight.</p>
                    <div class="icon">
                        <a href="#"><i class="fas fa-clock"></i> 10 march, 2043</a>
                        <a href="#"><i class="fas fa-user"></i> by admin</a>
                    </div>
                </div>
            </div>

            <div class="box breakfast">
                <div class="image">
                    <img src="images/diet_blog3.jpg" alt="">
                </div>
                <div class="content">
                    <a href="#" class="link">Unlocking the Secrets of Oats: Your Guide to Health and Vitality</a>
                    <p>Explore our comprehensive guide to discover the myriad health benefits and culinary versatility of oats, empowering you to make informed choices for a healthier lifestyle.</p>
                    <div class="icon">
                        <a href="#"><i class="fas fa-clock"></i> 18 march, 2024</a>
                        <a href="#"><i class="fas fa-user"></i> by admin</a>
                    </div>
                </div>
            </div>

            <div class="box breakfast">
                <div class="image">
                    <img src="images/diet_blog4.jpg" alt="">
                </div>
                <div class="content">
                    <a href="#" class="link">Bountiful Berries: Exploring the Nutritional Powerhouses of Nature</a>
                    <p>Discover the vibrant world of berries, packed with antioxidants and essential nutrients, offering a delicious boost to your overall health and well-being.</p>
                    <div class="icon">
                        <a href="#"><i class="fas fa-clock"></i> 22 march, 2024</a>
                        <a href="#"><i class="fas fa-user"></i> by admin</a>
                    </div>
                </div>
            </div>

            <div class="box lunch">
                <div class="image">
                    <img src="images/diet_blog5.jpg" alt="">
                </div>
                <div class="content">
                    <a href="#" class="link">Caprese Crunch: Crafting a Nutritious and Delightful Lunchtime Masterpiece</a>
                    <p>Savor the vibrant flavors and nourishing goodness of a Caprese Sandwich, your ticket to a delicious and healthy lunchtime delight</p>
                    <div class="icon">
                        <a href="#"><i class="fas fa-clock"></i> 25 march, 2024</a>
                        <a href="#"><i class="fas fa-user"></i> by admin</a>
                    </div>
                </div>
            </div>

            <div class="box dinner">
                <div class="image">
                    <img src="images/diet_blog6.jpg" alt="">
                </div>
                <div class="content">
                    <a href="#" class="link">Green Goddess: Savor the Goodness of Avocado Smoothie!</a>
                    <p>Indulge in the creamy bliss of an Avocado Smoothie, a refreshing and nutritious treat to kickstart your day.</p>
                    <div class="icon">
                        <a href="#"><i class="fas fa-clock"></i> 29 march, 2024</a>
                        <a href="#"><i class="fas fa-user"></i> by admin</a>
                    </div>
                </div>
            </div>

            <div class="box dinner">
                <div class="image">
                    <img src="images/diet_blog7.jpg" alt="">
                </div>
                <div class="content">
                    <a href="#" class="link">Nourish Your Body and Delight Your Palate: The Health Wonders of Vietnamese Noodles!</a>
                    <p>Discover the delightful fusion of flavors and the health-boosting benefits packed into every bowl of Vietnamese noodles</p>
                    <div class="icon">
                        <a href="#"><i class="fas fa-clock"></i> 31 march, 2024</a>
                        <a href="#"><i class="fas fa-user"></i> by admin</a>
                    </div>
                </div>
            </div>

            <div class="box dinner">
                <div class="image">
                    <img src="images/diet_blog8.jpg" alt="">
                </div>
                <div class="content">
                    <a href="#" class="link">Indulge in Nutritious Delight: Avocado Toast with Perfectly Poached Eggs</a>
                    <p>For a delectable dinner option, indulge in succulent grilled salmon served with a side of roasted vegetables for a nutritious and flavorful meal that's sure to satisfy your taste buds.</p>
                    <div class="icon">
                        <a href="#"><i class="fas fa-clock"></i> 1 june, 2024</a>
                        <a href="#"><i class="fas fa-user"></i> by admin</a>
                    </div>
                </div>
            </div>

            <div class="box dinner">
                <div class="image">
                    <img src="images/diet_blog9.jpg" alt="">
                </div>
                <div class="content">
                    <a href="#" class="link">Cashew Granola: Crunchy, Nutritious, and Irresistibly Delicious.</a>
                    <p>Cashew granola: A delectable mix of crunchy goodness, perfect for adding a nutritious crunch to your meals.</p>
                    <div class="icon">
                        <a href="#"><i class="fas fa-clock"></i> 2 march, 2024</a>
                        <a href="#"><i class="fas fa-user"></i> by admin</a>
                    </div>
                </div>
            </div>

        </div>

    </section>

    <!-- diet section ends -->

    <!-- pricing section starts -->

    <section class="pricing" id="pricing">

        <h1 class="heading">choose your plan</h1>

        <div class="box-container">

            <div class="box">
                <h3 class="title">weight lose</h3>
                <div class="price">
                    <span class="amount"style="font-size: 4em;">Customized</span>
                    <span class="duration"> cardio and strength</span>
                </div>
                <ul>
                    <li> <i class="fas fa-check"></i> nutrition plan</li>
                    <li> <i class="fas fa-check"></i>exclusive content </li>
                    <li> <i class="fas fa-check"></i> diet blogs</li>
                    
                </ul>
                <p>Cardio Workouts</p>
                <p>Strength Training</p>
                <p>Nutrition Guidance</p>
                <a href="basic.php" class="btn"> select</a>
            </div>

            <div class="box active">
                <h3 class="title">Health Maintain</h3>
                <div class="price">
                    <span class="amount"style="font-size: 5em;">Balanced</span>
                    <span class="duration">Fitness and Well-Being</span>
                </div>
                <ul>
                    <li> <i class="fas fa-check"></i> exclusive content</li>
                    <li> <i class="fas fa-check"></i> nutrition plan</li>
                    <li> <i class="fas fa-check"></i> training plan</li>
                </ul>
                <p>Balanced Workout Regimen</p>
                <p>Consistent Activity Schedule</p>
                <p>Holistic Health Approach</p>
                <a href="basic.php" class="btn"> select</a>
            </div>

            <div class="box">
                <h3 class="title">Muscle Gain</h3>
                <div class="price">

                    <span class="amount"style="font-size: 4em;">Advanced</span>
                    <span class="duration">Strength and Muscle Growth</span>
                </div>
                <ul>
                    <li> <i class="fas fa-check"></i> Progressive Strength Trainingt</li>
                    <li> <i class="fas fa-check"></i> Optimized Protein Intake</li>
                    <li> <i class="fas fa-check"></i> Recovery and Rest Protocols</li>
                   
                </ul>
                <p>health expert consultation</p>
                <p>accessible after 140 days</p>
                <p>body measurement</p>
                <a href="premium.php" class="btn"> select</a>
            </div>

        </div>

    </section>

    <!-- pricing section ends -->


    <!-- review section starts -->

    <section class="reviews" id="review">

        <h1 class="heading">client reviews</h1>

        <div class="swiper review-slider">

            <div class="swiper-wrapper">

                <div class="swiper-slide slide">
                    <p>Aura Wellness has transformed the way I approach my health. Their personalized fitness plans and insightful health tracking features have empowered me to make meaningful progress towards my wellness goals. I couldn't be happier with the results!</p>
                    <div class="user">
                        <img src="images/pic-1.png" alt="">
                        <div class="info">
                            <h3>john deo</h3>
                            <span>client</span>
                        </div>
                    </div>
                </div>

                <div class="swiper-slide slide">
                    <p>I've tried various wellness platforms before, but Aura Wellness stands out for its attention to detail and tailored approach. The customized workout routines and nutrition guidance have helped me achieve levels of fitness I never thought possible. Highly recommend!</p>
                    <div class="user">
                        <img src="images/pic-2.png" alt="">
                        <div class="info">
                            <h3>Serah Sussan</h3>
                            <span>client</span>
                        </div>
                    </div>
                </div>

                <div class="swiper-slide slide">
                    <p>Aura Wellness has been a game-changer for me. From the moment I started using their platform, I felt supported and motivated to prioritize my health. The progress tracking features keep me accountable, and the flexibility of the workout plans ensures that I never get bored. It's truly been a transformative experience!</p>
                    <div class="user">
                        <img src="images/pic-3.png" alt="">
                        <div class="info">
                            <h3>Alex Thomas</h3>
                            <span>client</span>
                        </div>
                    </div>
                </div>

                <div class="swiper-slide slide">
                    <p>Aura Wellness has exceeded my expectations in every way. The comprehensive health tracking features have provided invaluable insights into my progress, while the personalized diet plans have made healthy eating enjoyable and sustainable. I'm grateful to have found such a holistic approach to wellness!</p>
                    <div class="user">
                        <img src="images/pic-4.png" alt="">
                        <div class="info">
                            <h3>ann beth</h3>
                            <span>client</span>
                        </div>
                    </div>
                </div>

                <div class="swiper-slide slide">
                    <p>I can't thank Aura Wellness enough for helping me take control of my fitness journey. Their customized workout routines have kept me motivated and challenged, while the flexibility to adapt exercises based on my preferences has made it truly enjoyable. It's more than just a wellness platform; it's a lifestyle changer</p>
                    <div class="user">
                        <img src="images/pic-5.png" alt="">
                        <div class="info">
                            <h3>rahul sigh</h3>
                            <span>client</span>
                        </div>
                    </div>
                </div>

                <div class="swiper-slide slide">
                    <p>Aura Wellness is the epitome of excellence when it comes to personalized health solutions. Their dedication to understanding my unique needs and crafting tailored fitness and nutrition plans has been instrumental in my success. I wholeheartedly endorse Aura Wellness to anyone serious about their well-being.</p>
                    <div class="user">
                        <img src="images/pic-6.png" alt="">
                        <div class="info">
                            <h3>han do hee</h3>
                            <span>client</span>
                        </div>
                    </div>
                </div>

            </div>

        </div>

    </section>

    <!-- review section ends -->
    
    <!-- newsletter section starts -->

    <section class="newsletter">

        <div class="content">
            <h1 class="heading">Your thoughts matter!</h1>
            <p>Your feedback is important to us! Please consider taking a moment to share your thoughts and leave a review. Your valuable input helps us improve and better serve you.</p>
            <form action="">
                <input type="text" placeholder="share your thoughts" class="email">
                <input type="submit" value="share" class="btn">
            </form>
        </div>

    </section>

    <!-- newsletter section ends -->

    <!-- footer section starts -->

    <section class="footer">

        <div class="box-container">

            <div class="box">
                <h3>quick links</h3>
                <a href="#home"> <i class="fas fa-arrow-right"></i>home</a>
                <a href="#about"> <i class="fas fa-arrow-right"></i>about</a>
                <a href="#services"> <i class="fas fa-arrow-right"></i>services</a>
                <a href="#diet"> <i class="fas fa-arrow-right"></i>diet</a>
                <a href="#blog"> <i class="fas fa-arrow-right"></i>blog</a>
                <a href="#reviews"> <i class="fas fa-arrow-right"></i>reviews</a>
            </div>

            <div class="box">
                <h3>extra links</h3>
                <a href="#"> <i class="fas fa-arrow-right"></i>my account</a>
                <a href="#"> <i class="fas fa-arrow-right"></i>my order</a>
                <a href="#"> <i class="fas fa-arrow-right"></i>my wishlist</a>
                <a href="#"> <i class="fas fa-arrow-right"></i>ask questions</a>
                <a href="#"> <i class="fas fa-arrow-right"></i>terms of use</a>
                <a href="#"> <i class="fas fa-arrow-right"></i>privacy policy</a>
            </div>

            <div class="box">
                <h3>contact info</h3>
                <a href="#"> <i class="fas fa-phone"></i>+91-9836795827</a>
                <a href="#"> <i class="fas fa-phone"></i>+91-7863547927</a>
                <a href="#"> <i class="fas fa-envelope"></i>aurawellness@gmail.com</a>
                <a href="#"> <i class="fas fa-map"></i>Kochi, India -687234</a>
            </div>

            <div class="box">
                <h3>follow us</h3>
                <a href="#"> <i class="fab fa-facebook-f"></i>facebook</a>
                <a href="#"> <i class="fab fa-twitter"></i>twitter</a>
                <a href="#"> <i class="fab fa-instagram"></i>instagram</a>
                <a href="#"> <i class="fab fa-linkedin"></i>linkedin</a>
                <a href="#"> <i class="fab fa-github"></i>github</a>
            </div>

        </div>

    </section>

    <!-- footer section ends -->

        

    <!-- jquery cdn link -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
    <!-- swiper cdn link -->
    <script src="https://cdn.jsdelivr.net/npm/swiper@9/swiper-bundle.min.js"></script>
    <!-- custom js link -->



    <script src="script.js"></script>

</body>
</html>