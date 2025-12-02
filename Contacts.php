<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>www.VanGo.com/Contacts</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Montserrat', sans-serif;
        }
        
        body {

            background-image: url('IMAGE/test5.jpg');
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
            color: #333;
            line-height: 1.6;
        }
        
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
            color: white;
            font-size: 1.8rem;
            font-weight: bold;
        }
        
        .logo img {
            height: 80px;
            width: 80px;
            margin-right: 8px;
            border: none;
        }
        
        .navbar {
            display: flex;
            gap: 2rem;
        }
        
        .navbar a {
            text-decoration: none;
            color: white;
            font-weight: 600;
            padding: 0.5rem 1rem;
            border-radius: 4px;
            transition: background-color 0.3s;
        }
        
        .navbar a:hover, .navbar a.Active {
            color: #0f0f11ff;
            background-color: #3d9edaff;
        }
        
        .login-btn:hover {
            background-color: #3d9edaff;
            color: #0f0f11ff;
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
        
        .contact-us {
            max-width: 1200px;
            margin: 2rem auto;
            padding: 2rem;
        }
        
        .contact-us h2 {
            color: #7F55B1;
            font-size: 2.5rem;
            margin-bottom: 1rem;
            text-align: center;
        }
        
        .contact-us > p {
            text-align: center;
            margin-bottom: 2rem;
            color: #555;
            font-size: 1.1rem;
        }
        
        .contact-container {
            display: flex;
            flex-wrap: wrap;
            gap: 2rem;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
        }

        
        
        .contact-form {
            border: 2px solid #979393ff;
             background-color: rgba(255, 255, 255, 0.5);
            flex: 1;
            min-width: 300px;
            padding: 2rem;
            border-radius: 10px;
        }
        
        .contact-form label {
            display: block;
            margin-bottom: 0.5rem;
            color: #7F55B1;
            font-weight: bold;
        }
        
        .contact-form input,
        .contact-form textarea {
            width: 100%;
            padding: 0.8rem;
            margin-bottom: 1.5rem;
            border: 1px solid #ddd;
            border-radius: 4px;
            font-size: 1rem;
        }
        
        .contact-form input:focus,
        .contact-form textarea:focus {
            outline: none;
            border-color: #9B7EBD;
            box-shadow: 0 0 5px rgba(155, 126, 189, 0.5);
        }
        
        .submit-btn {
             background-color: #0f075aff;
            color: white;
            border: none;
            padding: 1rem 2rem;
            border-radius: 30px;
            font-weight: bold;
            cursor: pointer;
            transition: background-color 0.3s;
            width: 100%;
        }
        
        .submit-btn:hover {
            background-color: #e58a9a;
        }
        
        .contact-details {
           
            border-radius: 10px;
            border: 2px solid #979393ff;
            flex: 1;
            min-width: 300px;
            padding: 2rem;
             background-color: rgba(255, 255, 255, 0.5);
             
        }
        
        .contact-details h3 {   
            color: #7F55B1;
            margin-bottom: 1.5rem;
            font-size: 1.5rem;
        }
        
        .contact-details p {
            margin-bottom: 1.5rem;
            color: #555;
        }
        
        .contact-details a {
            color: #5b417aff;
            text-decoration: none;
        }
        
        .contact-details a:hover {
            color: #F49BAB;
            text-decoration: underline;
        }
        
        .toggle-map {
            background-color: #043874ff;
            color: white;
            border: none;
            padding: 0.5rem 1rem;
            border-radius: 4px;
            cursor: pointer;
            margin-top: 0.5rem;
            transition: background-color 0.3s;
        }
        
        .toggle-map:hover {
            background-color: #e58a9a;
        }
        
        .map-container {
            margin-top: 1rem;
            display: none;
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 3px 10px rgba(0, 0, 0, 0.1);
        }
        
        @media (max-width: 768px) {
            .header {
                flex-direction: column;
                padding: 1rem;
            }
            
            .navbar {
                margin: 1rem 0;
                flex-wrap: wrap;
                justify-content: center;
            }
            
            .contact-container {
                flex-direction: column;
            }
        }
    </style>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;600;700&display=swap" rel="stylesheet">
</head>
<body>
    <header class="header"> 
        <a href="index.php" class="logo">
            <img src="IMAGE/logo01.png" alt="Van Go Logo"
                style="height: 80px;width:80px;vertical-align:middle;margin-right:8px; border: none;">
            Van Go
        </a>

        <nav class="navbar">
            <a href="index.php">HOME</a>
            <a href="Service.php">SERVICES</a>
            <a href="Contacts.php" class="Active">CONTACT</a>
        </nav>

        <div class="login">
            <a href="NewCostumer.php">
                <button class="login-btn">RENT NOW</button>
            </a>
        </div>
    </header>
    
    <section class="contact-us">
        <h2 style="color: #ffffffff;text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.5);">Contact Us</h2>
        <p style="color:#222;">We'd love to hear from you! Reach out to us using the form below or the contact details provided.</p>
        
        <div class="contact-container">
            <!-- Contact Form -->
            <form class="contact-form" action="Feedback_form.php" method="post">
                <label for="name">Your Name:</label>
                <input type="text" id="name" name="name" placeholder="Mang Jose G. Osmenia" required>
                
                <label for="email">Your Email:</label>
                <input type="email" id="email" name="email" placeholder="Mang.jose@gmail.com" required>
                
                <label for="message">Message:</label>
                <textarea id="message" name="message" rows="12" placeholder="Write your message" required></textarea>
                
                <button type="submit" class="submit-btn">Send Message</button>
            </form>
    
            <!-- Contact Details -->
            <div class="contact-details">
                <h3>Our Contact Info:</h3>
                <p><strong>Email:</strong> 
                    <a href="mailto:www.VanGo@gmail.com">www.VanGo@gmail.com</a>
                </p>
                <p><strong>Phone:</strong> 
                    <a href="tel:+639319935597">+63 9319935597</a>
                </p>
                <p><strong>Address:</strong> 521 bilibiran Binangonan, Rizal.
                    <button class="toggle-map">Show Map</button>
                </p>
                
                <div class="map-container">
                    <iframe 
                        src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3862.7259568423274!2d121.17400557186753!3d14.500414986961305!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3397c3fe080c18dd%3A0x652584e7c942a2e0!2sMontevilla%20Subdivision!5e0!3m2!1sen!2sph!4v1755567129180!5m2!1sen!2sph"
                        width="100%" 
                        height="450" 
                        style="border:0;" 
                        allowfullscreen="" 
                        loading="lazy" 
                        referrerpolicy="no-referrer-when-downgrade">
                    </iframe>
                </div>
            </div>
        </div>
    </section>
    
    <script>
        document.querySelector(".toggle-map").addEventListener("click", function() {
            const mapContainer = document.querySelector(".map-container");
            if (mapContainer.style.display === "none" || !mapContainer.style.display) {
                mapContainer.style.display = "block";
                this.textContent = "Hide Map";
            } else {
                mapContainer.style.display = "none";
                this.textContent = "Show Map";
            }
        });
    </script>
</body>
</html>