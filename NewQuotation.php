<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>www.VanGo.com/Quotes</title>
    <style>
        /* Color Variables */
        :root {
            --primary: #7F55B1;
            --secondary: #9B7EBD;
            --accent: #F49BAB;
            --light: #FFE1E0;
            --dark: #333333;
        }
        
        /* Base Styles */
        body {
            font-family: 'Montserrat', sans-serif;
            margin: 50px;
            margin-bottom: 20px;
            padding: 20px;
            background-image: url('IMAGE/test5.jpg');
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
            display: flex;
            align-items: center;
            padding: 2rem 5%;
            color: var(--dark);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }
        
        /* Header Styles */
       .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 1rem 10%;
            width: 100%;
            background-color: #0f075aff;
            position: absolute;
            top: 0%;
            z-index: 999;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        }
        
       .logo {
            display: flex;
            align-items: center;
            text-decoration: none;
            color: #FFE1E0;
            font-weight: 700;
            font-size: 1.8rem;
            padding-left: 40px;
        }
        
      .navbar {
            display: flex;
            gap: 2rem;
            justify-content: space-between;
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
        
        /* Main Container */
        .Quota-container {
            display: flex;
            max-width: 1200px;
            margin: 50px auto;
            padding: 20px;
            gap: 40px;
            flex: 1;
        }
        
        /* Form Styles */
        .calculationform {

             background-color: rgba(255, 255, 255, 0.5);
            flex: 1;
            backdrop-filter: blur(10px);
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.05);
        }
        
        .calculationform label {
            display: block;
            margin-top: 15px;
            margin-bottom: 5px;
            font-weight: 600;
            color: var(--primary);
        }
        
        .calculationform input, 
        .calculationform select {
            width: 100%;
            padding: 12px;
            border: 1px solid #ddd;
            border-radius: 5px;
            margin-bottom: 10px;
            box-sizing: border-box;
            font-family: 'Montserrat', sans-serif;
        }
        
        .calculationform input[type="submit"] {
            background-color: var(--primary);
            color: white;
            border: none;
            padding: 15px;
            margin-top: 20px;
            font-weight: 600;
            cursor: pointer;
            transition: background-color 0.3s;
        }
        
        .calculationform input[type="submit"]:hover {
            background-color: var(--secondary);
        }
        
        /* Output Box - UPDATED FOR CENTERING */
        .output-box {
            flex: 1;
            background-color: var(--light);
            padding: 30px;
            border-radius: 10px;
            background-color: rgba(255, 255, 255, 0.5);
            box-shadow: 0 5px 15px rgba(0,0,0,0.05);
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            text-align: center;
        }
        
        .output-box h2 {
            color: var(--primary);
            margin-top: 0;
            margin-bottom: 20px;
        }
        
        .Quotebtns a {
            display: inline-block;
            background-color: var(--accent);
            color: white;
            padding: 12px 25px;
            border-radius: 5px;
            text-decoration: none;
            font-weight: 600;
            transition: background-color 0.3s;
            margin-top: 20px;
        }
        
        .Quotebtns a:hover {
            background-color: var(--primary);
        }
        
        /* Footer */
        .footer {
            background-color: var(--primary);
            color: white;
            text-align: center;
            padding: 20px;
            margin-top: 50px;
        }
        
        /* Autocomplete Styles */
        .autocomplete-suggestions {
            border: 1px solid #ccc;
            background: white;
            position: absolute;
            z-index: 1000;
            max-height: 180px;
            overflow-y: auto;
            width: calc(100% - 2px); /* match input width */
            font-size: 14px;
            margin-top: -10px;
            padding-left: 0;
            list-style: none;
            color: var(--dark);
            box-shadow: 0 2px 8px rgba(0,0,0,0.15);
            border-radius: 0 0 5px 5px;
        }

        .autocomplete-suggestions li {
            padding: 10px;
            cursor: pointer;
            color: var(--dark);
            border-bottom: 1px solid #eee;
        }
        
        .autocomplete-suggestions li:hover {
            background: var(--light);
            transition: ease 0.3s;
        }

        .position-relative {
            position: relative;
        }
        
        #dropoff-location-error {
            color: #e74c3c;
            font-size: 14px;
            margin-top: 5px;
            display: none;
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
            <a href="Service.php" class="Active">SERVICES</a>
            <a href="Contacts.php">CONTACT</a>
        </nav>
        <div class="login">
            <a href="NewCostumer.php"><button class="login-btn">RENT NOW</button></a>
        </div>
         <div class="hover-zone"></div>
    </header>

    <div class="Quota-container">
        <div class="calculationform">
            <form id="quoteForm" method="POST">
                <label for="service">Service Type:</label>
                <select name="service" id="service" onchange="toggleVanType()">
                    <option value="van_rental">Van Rental</option>
                    <option value="cargo_delivery">Cargo Delivery</option>
                </select>

                <label for="van_type" id="van_type_label" style="display:none;">Van Type:</label>
                <select name="van_type" id="van_type" style="display:none;">
                    <option value="Nissan NV350">Nissan NV350</option>
                    <option value="Toyota Hi Ace">Toyota Hi Ace</option>
                </select>

                <!-- Drop-off Location (Exact Address) -->
                <label for="dropoff_location">Drop-off Location (Exact Address):</label>
                <div class="position-relative">
                    <input type="text" id="dropoff_location" name="dropoff_location" class="form-control" placeholder="e.g., House No. Street Village, City" required>
                    <span id="dropoff-location-error">Please enter a valid address in the format: Street Village, City</span>
                    <!-- The suggestion box will be inserted here by JS -->
                </div>

                <label for="duration">Duration (in days):</label>
                <input type="number" id="duration" name="duration" required>

                <label for="discount">Need a Discount?</label>
                <select name="discount" id="discount">
                    <option value="none">No Discount</option>
                    <option value="repeat">Loyal Customer (15%)</option>
                    <option value="senior">Senior Citizen (30%)</option>
                    <option value="student">Student (20%)</option>
                </select>

                <input type="submit" value="Get Quote">
            </form>
        </div>

        <!-- Output box on the right - UPDATED FOR CENTERING -->
        <div class="output-box">
            <div>
                <h2>Quote Summary</h2>
                <p id="quoteMessage">Your quotation will appear here.</p>

                <div class="Quotebtns">
                    <a href="NewCostumer.php">Rent now</a>
                </div>
            </div>
        </div>
    </div>

    <script>
        function toggleVanType() {
            const service = document.getElementById('service').value;
            const vanTypeLabel = document.getElementById('van_type_label');
            const vanType = document.getElementById('van_type');

            if (service === 'van_rental') {
                vanTypeLabel.style.display = 'block';
                vanType.style.display = 'block';
            } else {
                vanTypeLabel.style.display = 'none';
                vanType.style.display = 'none';
            }
        }

        // Validate drop-off location
        document.getElementById("dropoff_location").addEventListener("blur", function() {
            const dropoff_location = this.value;
            const errorMessage = document.getElementById("dropoff-location-error");
            const addressRegex = /^[A-Za-z0-9\s\.\-\'\,]+(,\s[A-Za-z0-9\s\.\-\'\,]+)*,\s[A-Za-z\s\.\-\'\,]+$/;

            if (!addressRegex.test(dropoff_location)) {
                errorMessage.style.display = "block";
            } else {
                errorMessage.style.display = "none";
            }
        });

        document.getElementById("quoteForm").addEventListener("submit", function(event) {
            event.preventDefault();
            const formData = new FormData(this);
            fetch('calculate_quote.php', {
                method: 'POST',
                body: formData
            })
            .then(response => response.text())
            .then(data => {
                document.getElementById('quoteMessage').innerText = data;
            })
            .catch(error => console.error('Error:', error));
        });

        document.addEventListener('DOMContentLoaded', toggleVanType);

        (function() {
            const input = document.getElementById('dropoff_location');
            const errorSpan = document.getElementById('dropoff-location-error');

            // wrap input + error together
            const wrapper = document.createElement('div');
            wrapper.classList.add('position-relative');
            input.parentNode.insertBefore(wrapper, input);
            wrapper.appendChild(input);
            wrapper.appendChild(errorSpan);

            // suggestion box
            let suggestionBox = document.createElement('ul');
            suggestionBox.className = 'autocomplete-suggestions';
            suggestionBox.style.display = 'none';
            wrapper.appendChild(suggestionBox);

            input.addEventListener('input', function() {
                const query = input.value;
                if (query.length < 3) {
                    suggestionBox.style.display = 'none';
                    return;
                }
                fetch(`https://nominatim.openstreetmap.org/search?format=json&q=${encodeURIComponent(query)}&addressdetails=1&countrycodes=ph`)
                    .then(response => response.json())
                    .then(data => {
                        suggestionBox.innerHTML = '';
                        data.slice(0, 5).forEach(item => {
                            const li = document.createElement('li');
                            li.textContent = item.display_name;
                            li.onclick = () => {
                                input.value = item.display_name;
                                suggestionBox.style.display = 'none';
                            };
                            suggestionBox.appendChild(li);
                        });
                        suggestionBox.style.display = data.length ? 'block' : 'none';
                    });
            });

            document.addEventListener('click', function(e) {
                if (e.target !== input) suggestionBox.style.display = 'none';
            });
        })();
    </script>

    
</body>
</html>