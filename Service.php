<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>www.VanGo.com/Service</title>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@600&display=swap" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Montserrat', sans-serif;
        }

        body {

             background-image: url('IMAGE/test4.jpg');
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
            font-size: 24px;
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
            gap: 30px;
        }

        .navbar a {
            text-decoration: none;
            color: white;
            font-size: 16px;
            padding: 8px 15px;
            border-radius: 5px;
            transition: all 0.3s ease;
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
        

        .C-container {
            max-width: 1200px;
            margin: 30px auto;
            padding: 0 20px;
            
        }

        .C-slider {
            background-color: white;
            border-radius: 10px;
            padding: 25px;
            margin-bottom: 30px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
        }

        .Vancontainer {
            display: flex;
            flex-wrap: wrap;
            gap: 30px;
        }

        .left-section {
            flex: 1;
            min-width: 300px;
        }

        .image-container {
            margin-bottom: 20px;
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 3px 10px rgba(0, 0, 0, 0.1);
        }

        .image-container img {
            width: 100%;
            height: auto;
            display: block;
        }

        .left-section p {
            margin-bottom: 10px;
            color: #555;
        }

        .right-section {
            flex: 1;
            min-width: 300px;
        }

        .pricing-container {
            display: flex;
            flex-wrap: wrap;
            gap: 20px;
            margin-bottom: 20px;
        }

        .south-luzon, .north-luzon {
            flex: 1;
            min-width: 250px;
            background-color: #3b2e8dff;
            padding: 15px;
            border-radius: 8px;
            color: white;
        }

        .south-luzon p, .north-luzon p {
            font-weight: bold;
            margin-bottom: 10px;
            font-size: 18px;
        }

        .south-luzon ul, .north-luzon ul {
            list-style-type: none;
        }

        .south-luzon li, .north-luzon li {
            padding: 5px 0;
            background-color: #3b2e8dff;
        }

        .package-details {
            background-color: #3b2e8dff;
            padding: 20px;
            border-radius: 8px;
            margin-bottom: 20px;
            color: white;
        }

        .package-details ul {
            list-style-type: none;
        }

        .package-details li {
            padding: 5px 0;
        }

        .package-details p {
            font-weight: bold;
            margin-top: 15px;
            color: #FFE1E0;
        }

        .contact-info {
            text-align: center;
        }

        .rent-btn {
            background-color: #445462ff;
            color: white;
            border: none;
            padding: 12px 30px;
            border-radius: 5px;
            cursor: pointer;
            font-weight: bold;
            font-size: 16px;
            transition: all 0.3s ease;
        }

        .rent-btn:hover {
            background-color: #7F55B1;
            transform: translateY(-2px);
        }

        .rent-btn a {
            text-decoration: none;
            color: white;
        }

        .L300 {
            display: flex;
            flex-direction: column;
            gap: 20px;
        }

        .L300 > div {
            margin-bottom: 20px;
        }

        .L300 img {
            width: 100%;
            max-height: 300px;
            object-fit: cover;
            border-radius: 8px;
        }

        .L300 h2 {
            color: #7F55B1;
            margin-bottom: 15px;
        }

        .L300 ul {
            list-style-type: none;
        }

        .L300 li {
            padding: 8px 0;
            border-bottom: 1px solid #eee;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin: 20px 0;
        }

        th, td {
            padding: 12px 15px;
            text-align: left;
            border-bottom: 1px solid #ddd;
        }

        th {
             background-color: #3b2e8dff;
            color: white;
        }

        tr:nth-child(even) {
            background-color: #f9f9f9;
        }

        tr:hover {
            background-color: #FFE1E0;
        }

        .cta {
            text-align: center;
            margin-top: 20px;
        }

        @media (max-width: 768px) {
            .header {
                flex-direction: column;
                padding: 15px;
            }
            
            .navbar {
                margin: 15px 0;
                flex-wrap: wrap;
                justify-content: center;
            }
            
            .Vancontainer {
                flex-direction: column;
            }
            
            .pricing-container {
                flex-direction: column;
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
            <a href="index.php">HOME</a>
            <a href="Service.php" class="Active">SERVICES</a>
            <a href="Contacts.php">CONTACT</a>
        </nav>

        <div class="login">
            <a href="NewCostumer.php">
                <button class="login-btn">RENT NOW</button>
            </a>
        </div>
    </header>

    <section class="C-container">
        <div class="C-slider C-slides1">
            <div class="Vancontainer">
                <div class="left-section">
                    <div class="image-container">
                        <img src="IMAGE/Toyota Quantum modified.jpg" alt="Van 1">
                    </div>
                    <div class="image-container">
                        <img src="IMAGE/HiAceLAyout.jpg" alt="Van 2">
                    </div>
                    <p>Toyota Hi Ace "Ace"</p>
                    <br>
                    <p>Passenger Capacity: Up to 14 passengers (depending on the seating configuration).</p>
                    <br>
                    <p>Standard Capacity: Approximately 70 liters (18.5 gallons).</p>
                    <br>
                    <p>8–12 km/L (kilometers per liter) in mixed driving conditions (city and highway)</p>
                </div>

                <div class="right-section">
                    <div class="pricing-container">
                        <div class="south-luzon">
                            <p><strong>South Luzon:</strong></p>
                            <ul>
                                <li>Bicol - ₱6,000/DAY</li>
                                <li>Legaspi - ₱6,000/DAY</li>
                                <li>Quezon Province - ₱5,500/DAY</li>
                                <li>Subic - ₱4,000/DAY</li>
                                <li>Pampanga - ₱3,000/DAY</li>
                                <li>Bulacan - ₱3,000/DAY</li>
                                <li>Tagaytay - ₱4,500/DAY</li>
                                <li>Batangas - ₱4,000/DAY</li>
                                <li>Cavite - ₱3,000/DAY</li>
                                <li>Laguna - ₱3,500/DAY</li>
                            </ul>
                        </div>
                        <div class="north-luzon">
                            <p><strong>North Luzon:</strong></p>
                            <ul>
                                <li>Ilocos Sur & Norte - ₱6,000/DAY</li>
                                <li>Banaue - ₱6,000/DAY</li>
                                <li>Sagada - ₱6,000/DAY</li>
                                <li>Baguio - ₱5,000/DAY</li>
                                <li>La Union - ₱5,000/DAY</li>
                            </ul>
                        </div>
                    </div>
                    <div class="package-details">
                        <ul>
                            <li>►ALL-OUT PACKAGES</li>
                            <li>►INCLUSIVE OF VAN & DRIVER ONLY.</li>
                            <li>►MAXIMUM PERSONS - 12</li>
                            <li>►MINIMUM DAYS-2</li>
                            <li>►EXCLUSIVE: FUEL, TOLLS, DRIVERS MEAL & DRIVER'S ACCOMODATION</li>
                            <li>►CUT-OFF 12MN</li>
                            <li>►SUCCEEDING HRS: 300PHP/HR</li>
                            <br>
                            <ul> 
                                <p>we offer <Strong>DISCOUNT</Strong></p>
                                <br>
                                <li>Loyal Costumer (15%)</li>
                                <li>Student (20%)</li>
                                <li>Senior Citizen (30%)</li>
                            </ul>
                        </ul>
                    </div>
                    <div class="contact-info">
                        <button class="rent-btn">
                            <a href="NewQuotation.php">Need Quotation?</a>
                        </button>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="C-slider C-slides2">   
            <div class="Vancontainer">
                <div class="left-section">
                    <div class="image-container">
                        <img src="IMAGE/Nissan.jpg" alt="Van 1">
                    </div>
                    <div class="image-container">
                        <img src="IMAGE/Onissan-Capacity.jpg" alt="Van 2">
                    </div>
                    <p>Nissan NV350 " Onissan "</p>
                    <br>
                    <p>Passenger Capacity: Up to 14 passengers (depending on the seating configuration).</p>
                    <br>
                    <p>Fuel Tank Capacity: Approximately 55 liters.</p>
                    <br>
                    <p>Fuel Efficiency: Around 12-15 km per liter, depending on driving conditions and load.</p>
                </div>
                <div class="right-section">
                    <div class="pricing-container">
                        <div class="south-luzon">
                            <p><strong>South Luzon:</strong></p>
                            <ul>
                                <li>Bicol - ₱6,000/DAY</li>
                                <li>Legaspi - ₱6,000/DAY</li>
                                <li>Quezon Province - ₱5,500/DAY</li>
                                <li>Subic - ₱4,000/DAY</li>
                                <li>Pampanga - ₱3,000/DAY</li>
                                <li>Bulacan - ₱3,000/DAY</li>
                                <li>Tagaytay - ₱4,500/DAY</li>
                                <li>Batangas - ₱4,000/DAY</li>
                                <li>Cavite - ₱3,000/DAY</li>
                                <li>Laguna - ₱3,500/DAY</li>
                            </ul>
                        </div>
                        <div class="north-luzon">
                            <p><strong>North Luzon:</strong></p>
                            <ul>
                                <li>Ilocos Sur & Norte - ₱6,000/DAY</li>
                                <li>Banaue - ₱6,000/DAY</li>
                                <li>Sagada - ₱6,000/DAY</li>
                                <li>Baguio - ₱5,000/DAY</li>
                                <li>La Union - ₱5,000/DAY</li>
                            </ul>
                        </div>
                    </div>
                    <div class="package-details">
                        <ul>
                            <li>►ALL-OUT PACKAGES</li>
                            <li>►INCLUSIVE OF VAN & DRIVER ONLY.</li>
                            <li>►MAXIMUM PERSONS - 12</li>
                            <li>►MINIMUM DAYS-2</li>
                            <li>►EXCLUSIVE: FUEL, TOLLS, DRIVERS MEAL & DRIVER'S ACCOMODATION</li>
                            <li>►CUT-OFF 12MN</li>
                            <li>►SUCCEEDING HRS: 300PHP/HR</li>
                            <BR>
                            <ul> 
                                <p>we offer <Strong>DISCOUNT</Strong></p>
                                <br>
                                <li>Loyal Costumer (15%)</li>
                                <li>Student (20%)</li>
                                <li>Senior Citizen (30%)</li>
                            </ul>
                        </ul>
                    </div>
                    <div class="contact-info">
                        <button class="rent-btn">
                            <a href="NewQuotation.php">Need Quotation?</a>
                        </button>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="C-slider C-slides3"> 
            <div class="L300">
                <div>
                    <img src="IMAGE/L300.2.jpg">
                </div>
                <div>
                    <h2>Why Choose the L300?</h2>
                    <ul>
                        <li>Spacious cargo capacity: 2,600mm (L) x 1,410mm (W) x 1,340mm (H).</li>
                        <li>Fuel-efficient performance: 12-15 km/l.</li>
                        <li>Durable and reliable for tough road conditions.</li>
                        <li>Versatile applications: food delivery, furniture transport, and more.</li>
                    </ul>
                </div>
                <div>
                    <h2>Rates and Coverage</h2>
                    <table>
                        <thead>
                            <tr>
                                <th>Route</th>
                                <th>Rate (PHP)</th>
                                <th>Inclusions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>Metro Manila</td>
                                <td>₱2,500/day</td>
                                <td>Driver, fuel, toll fees</td>
                            </tr>
                            <tr>
                                <td>North Luzon</td>
                                <td>₱4,500/day</td>
                                <td>Driver, fuel, toll fees</td>
                            </tr>
                            <tr>
                                <td>South Luzon</td>
                                <td>₱4,000/day</td>
                                <td>Driver, fuel, toll fees</td>
                            </tr>
                            <tr>
                                <td>Visayas (via RORO)</td>
                                <td>Custom pricing</td>
                                <td>Driver, fuel, RORO fees</td>
                            </tr>
                            <tr>
                                <td>Mindanao (via RORO)</td>
                                <td>Custom pricing</td>
                                <td>Driver, fuel, RORO fees</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
                <div>
                    <h2>Booking Information</h2>
                    <p>Contact us at <strong> +63 9319935597 </strong> or email us at <strong> www.VanGo@gmail.com </strong>.</p>
                    <p>Operating Hours: 7:00 AM - 9:00 PM (Monday to Sunday).</p>
                </div>

                <div class="cta">
                    <button class="rent-btn">
                        <a href="NewQuotation.php">Need Quotation?</a>
                    </button>
                </div>
            </div>
        </div>
    </section>
</body>
</html>