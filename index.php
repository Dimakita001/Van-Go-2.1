<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Van Go - Premium Van Rentals</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Nunito+Sans:wght@400;600;700&display=swap" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Poppins', sans-serif;
            color: #333;
            line-height: 1.6;
            overflow-x: hidden;
        }
        
        /* Header Styles */
        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 1rem 5%;
            background-color: #0f075aff;
            position: sticky;
            top: 0;
            z-index: 100;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        }
        
        .logo {
            display: flex;
            align-items: center;
            text-decoration: none;
            color: #FFE1E0;
            font-weight: 700;
            font-size: 1.8rem;
        }
        
        .navbar {
            display: flex;
            gap: 2rem;
        }
        
        .navbar a {
            text-decoration: none;
            color: #FFE1E0;
            font-weight: 600;
            transition: color 0.3s;
            padding: 0.5rem 1rem;
            border-radius: 4px;
        }
        
        .navbar a:hover, .navbar a.Active {
            color: #0f0f11ff;
            background-color: #3d9edaff;
        }
        
        .login-btn {
            background-color: #445462ff;
            color: #fff;
            border: none;
            padding: 0.8rem 1.5rem;
            border-radius: 30px;
            font-weight: 600;
            cursor: pointer;
            transition: background-color 0.3s;
        }
        
        .login-btn:hover {
            background-color: #3d9edaff;
            color: #0f0f11ff;
        }
        
        /* Home Section - Centered Left Content */
        .slides1 {
            background-image: url('IMAGE/test5.jpg');
         background-size: cover;
         background-position: center;
         background-repeat: no-repeat;
            display: flex;
            align-items: center;
            padding: 2rem 5%;
        }
       
        
        .home-content {
            max-width: 600px;
            margin-left: 10%;
        }
        
        .home-content h1 {
            font-size: 4.5rem;
            margin-bottom: 1rem;
            color: #FFE1E0;
            text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.3);
        }
        
        .home-content h2 {
            font-size: 1.8rem;
            margin-bottom: 2rem;
            font-weight: 400;
            color: #FFE1E0;
            line-height: 1.4;
        }
        
        .btns a {
            display: inline-block;
            padding: 1rem 2.5rem;
            background-color: #043874ff;
            color: white;
            text-decoration: none;
            border-radius: 30px;
            font-weight: 600;
            transition: all 0.3s;
            font-size: 1.1rem;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
        }
        
        .btns a:hover {
            background-color: #FFE1E0;
            color: #7F55B1;
            transform: translateY(-3px);
            box-shadow: 0 6px 12px rgba(0, 0, 0, 0.3);
        }
        
        /* About Section */
        .slides2 {
            background: linear-gradient(454deg,#637AB9,#91ADC8);
            padding: 5rem 10%;
        }
        
        .abouthome-content h1 {
            font-size: 3rem;
            color: #ffffffff;
            text-align: center;
            margin-bottom: 3rem;
        }
        
        .abouthome-content h2 {
            color: #e7e3ecff;
            margin-bottom: 2rem;
        }
        
        .abouthome-content p {
            font-size: 1.5rem;
            line-height: 1.8;
            margin-bottom: 1.5rem;
            color: #beb5b5ff;
        }
        
        /* Review Section */
        .slides3 {
            background-color: #8692bdff;
            padding: 5rem 10%;
        }
        
        .review-section {
            text-align: center;
        }
        
        .review-section h2 {
            font-size: 3rem;
            margin-bottom: 1rem;
            color: #FFE1E0;
        }
        
        .review-section > p {
            font-size: 1.2rem;
            margin-bottom: 3rem;
            color: #FFE1E0;
        }
        
        .reviews {
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            gap: 2rem;
        }
        
        .review-card {
            background-color: #FFE1E0;
            color: #7F55B1;
            padding: 2rem;
            border-radius: 10px;
            width: 280px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
            transition: transform 0.3s;
        }
        
        .review-card:hover {
            transform: translateY(-5px);
        }
        
        .review-card h3 {
            margin-bottom: 1rem;
            color: #7F55B1;
        }
        
        .rating {
            font-size: 1.5rem;
            margin-bottom: 1rem;
            color: #F49BAB;
        }
        
        .review-text {
            font-style: italic;
        }
        
        /* Review Form */
        .slides4 {
            background-color: #b8bdd0ff;
            padding: 5rem 10%;
            display: flex;
            justify-content: center;
        }
        
        .review-form {
            width: 100%;
            max-width: 800px;
            padding: 3rem;
            background-color: rgba(255, 255, 255, 0.7);
            border-radius: 10px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
        }
        
        .review-form h2 {
            text-align: center;
            margin-bottom: 2rem;
            color: #7F55B1;
        }
        
        .review-form label {
            display: block;
            margin-bottom: 0.5rem;
            font-weight: 600;
            color: #7F55B1;
        }
        
        .review-form input,
        .review-form textarea {
            width: 100%;
            padding: 0.8rem;
            margin-bottom: 1.5rem;
            border: 1px solid #9B7EBD;
            border-radius: 5px;
            font-family: 'Nunito Sans', sans-serif;
        }
        
        .review-form button {
            display: block;
            width: 100%;
            padding: 1rem;
            background-color: #043874ff;
            color: white;
            border: none;
            border-radius: 5px;
            font-weight: 600;
            cursor: pointer;
            transition: background-color 0.3s;
        }
        
        .review-form button:hover {
            background-color: #e37dd2ff;
        }
        
        .rating-display {
            margin-bottom: 1.5rem;
            font-weight: 600;
            color: #7F55B1;
        }
        
        /* Footer */
        .footer {
             background-color: #0f075aff;
            color: #FFE1E0;
            text-align: center;
            padding: 2rem;
        }
        
        /* Responsive Design */
        @media (max-width: 768px) {
            .header {
                flex-direction: column;
                padding: 1rem;
            }
            
            .navbar {
                margin: 1rem 0;
                gap: 1rem;
            }
            
            .home-content {
                margin: 0 auto;
                text-align: center;
            }
            
            .home-content h1 {
                font-size: 3rem;
            }
            
            .home-content h2 {
                font-size: 1.2rem;
            }
            
            .reviews {
                flex-direction: column;
                align-items: center;
            }
            
            .slides1 {
                background: linear-gradient(rgba(127, 85, 177, 0.9), rgba(127, 85, 177, 0.7)), url('https://images.unsplash.com/photo-1544620127-51c9215c5d6f?ixlib=rb-1.2.1&auto=format&fit=crop&w=1350&q=80') center/cover no-repeat;
            }
        }
    </style>
</head>
<body>
    <header class="header">
        <a href="index.php" class="logo">
           <img src="IMAGE/logo01.png" alt="Van Go Logo"
            style="height: 80px;width:80px;vertical-align:middle;margin-right:8px; border: none;">
           Van Go
        </a>

        <nav class="navbar">
            <a href="index.php" class="Active">HOME</a>
            <a href="Service.php">SERVICES</a>
            <a href="Contacts.php">CONTACT</a>
        </nav>

        <div class="login">
            <a href="NewCostumer.php">
                <button class="login-btn">RENT NOW</button>
            </a>
        </div>
    </header>

    <section class="slides1">
        <div class="home">
            <div class="home-content">
                <h1>Van Go</h1>
                <h2>From Rizal to anywhere sa Luzon – Vans ready,<br>kami na bahala sa'yo!</h2>
                <div class="btns">
                    <a href="Service.php">Check our fleet</a>
                </div>
            </div>
        </div>
    </section>
    
    <section class="slides2">
        <div class="review-section">
            <h2>Customer Reviews</h2>
            <p>Here's what our customers have to say about our services:</p>
            <div class="reviews">
                <div class="review-card">
                    <h3>John Deling</h3>
                    <p class="rating">⭐⭐⭐⭐⭐</p>
                    <p class="review-text">"VanGo made my trip stress-free! Highly recommend their services for anyone traveling around Luzon."</p>
                </div>
                <div class="review-card">
                    <h3>Jane Cavarubias</h3>
                    <p class="rating">⭐⭐⭐⭐</p>
                    <p class="review-text">"Very reliable and punctual. The van was clean and the driver was friendly. Will definitely use their service again!"</p>
                </div>
                <div class="review-card">
                    <h3>Mark Rivera</h3>
                    <p class="rating">⭐⭐⭐⭐</p>
                    <p class="review-text">"Affordable prices, they truly care about their customers!"</p>
                </div>
                <div class="review-card">
                    <h3>Sarah Cy</h3>
                    <p class="rating">⭐⭐⭐</p>
                    <p class="review-text">"Great experience! The service was quick, and the driver was very professional. Highly recommend!"</p>
                </div>
            </div>
        </div>
    </section>
    
    <section class="slides3">
        <div class="abouthome-content">
            <h1>About Us</h1>
            <br><br>
            <div>
                <h2 style="font-size: 64px; font-weight: 400;">Van Go</h2>
                <h2 style="font-size: 40px; font-weight: 200;">Your Trusted Transportation Partner in Rizal ✨</h2>
                <p style="font-family: 'Nunito Sans', sans-serif; font-weight: 150; color: #222;">Dito sa <b style="font-weight: 600;">Van Go</b>, we make van rentals and transportation services in Luzon super reliable and hassle-free!</p>
                <p style="font-family: 'Nunito Sans', sans-serif; font-weight: 150; color: #222;">Kahit delivery ng goods or group trips ang hanap mo, 
                   our wide range of vans + customer-first service make us your go-to choice — para sa personal man o business needs.</p>
            </div>
            <br>
            <div>
                <br><br>
                <h2 style="font-size: 40px; font-weight: 200;">Founded by Mr. Mark Levin Limpante, Ms. Czarina Mae Viray, and Mr. Patrick Saato ✨</h2>
                <p style="font-family: 'Nunito Sans', sans-serif; font-weight: 150; color: #222;"><b>Van Go</b> was born from a passion to give you convenient and budget-friendly transportation solutions.</p>
                <p style="font-family: 'Nunito Sans', sans-serif; font-weight: 150; color: #222;">With years of experience sa transport at logistics industry, 
                   alam namin how important ang safety, on-time delivery, at customer satisfaction.</p>
                <p style="font-family: 'Nunito Sans', sans-serif; font-weight: 150; color: #222;">That's why we're proud to offer not just quality vans, 
                   pero pati exceptional service — making sure every trip is smooth, stress-free, at sulit!</p>
            </div>
        </div>
    </section>

    <section class="slides4">
        <div class="review-form">
            <h2>Leave a Review</h2>
            <form action="submit_review.php" method="POST" enctype="multipart/form-data">
                <label for="name">Name</label>
                <input type="text" id="name" name="name" placeholder="Your Name" required>

                <label for="message">Message</label>
                <textarea id="message" name="message" placeholder="Write your review here..." rows="5" required></textarea>

                <label for="rating">Rating (1-10)</label>
                <input type="number" id="rating" name="rating" min="1" max="10" placeholder="Enter your rating from 1 - 10" required>
                <div class="rating-display">Rating: <span id="rating-text"></span></div>

                <label for="image-upload">Upload Picture/Album</label>
                <input type="file" id="image-upload" name="image-upload[]" accept="image/*" multiple>
                <div id="image-preview" style="display: flex; flex-wrap: wrap; margin-top: 10px;"></div>

                <button type="submit">Submit Review</button>
            </form>
        </div>
    </section>
    
    <div class="footer">
        <div class="footer-container">
            <p>This website was created solely for educational purposes.</p>
        </div>
    </div>

    <script>
        // Rating Display Logic
        document.getElementById('rating').addEventListener('input', function() {
            let rating = this.value;
            let ratingText = '';
            if (rating >= 1 && rating <= 2) ratingText = '1 Star';
            else if (rating >= 3 && rating <= 4) ratingText = '2 Stars';
            else if (rating >= 5 && rating <= 6) ratingText = '3 Stars';
            else if (rating >= 7 && rating <= 8) ratingText = '4 Stars';
            else if (rating >= 9 && rating <= 10) ratingText = '5 Stars';
            document.getElementById('rating-text').innerText = ratingText;
        });

        // Image Preview Logic
        document.getElementById('image-upload').addEventListener('change', function(event) {
            const files = event.target.files;
            const preview = document.getElementById('image-preview');
            preview.innerHTML = ""; // Clear previous previews

            Array.from(files).forEach(file => {
                if (file.type.startsWith('image/')) {
                    const reader = new FileReader();
                    reader.onload = function(e) {
                        const img = document.createElement('img');
                        img.src = e.target.result;
                        img.style.width = '100px';
                        img.style.margin = '5px';
                        img.style.borderRadius = '5px';
                        img.style.boxShadow = '0 0 5px rgba(0, 0, 0, 0.3)';
                        preview.appendChild(img);
                    };
                    reader.readAsDataURL(file);
                }
            });
        });
    </script>
</body>
</html>