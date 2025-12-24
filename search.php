
<div class="container">
    <h1>Search Results</h1>
<?php
if ($_SERVER["REQUEST_METHOD"] == "GET" && isset($_GET['departure'], $_GET['arrival'], $_GET['travel_date'], $_GET['class'])) {
    $departure = htmlspecialchars($_GET["departure"]);
    $arrival = htmlspecialchars($_GET["arrival"]);
    $travel_date = htmlspecialchars($_GET["travel_date"]);
    $class = htmlspecialchars($_GET["class"]);


        $travelTimestamp = strtotime($travel_date);

        echo "<h2>Results for: $departure → $arrival</h2>";
        echo "<p>Date: $travel_date</p>";
        echo "<p>Class: $class</p>";

        // Generate dynamic train availability based on user-selected travel date
        $availability = [];
        for ($i = 0; $i < 7; $i++) {  // Generate 7 days of availability
            $dateTimestamp = strtotime("+$i day", $travelTimestamp);
            $dayName = date("D", $dateTimestamp);  // Get day of the week (e.g., "Sun")
            $dateString = "$dayName, " . date("d M", $dateTimestamp);

            // Assign seat availability or waitlist dynamically
            if ($i == 0) {
                $status = "TRAIN DEPARTED"; // If it's the selected travel date
            } elseif ($i == 1) {
                $status = "WL" . rand(1, 10); // Assign random waitlist number
            } else {
                $availableSeats = rand(10, 250); // Randomly generate available seats
                $status = "AVAILABLE-" . str_pad($availableSeats, 4, "0", STR_PAD_LEFT);
            }

            $availability[] = ["date" => $dateString, "status" => $status];
        }

        // Dummy train data with dynamic availability
        $trains = [
            [
                "train_no" => "22926",
                "name" => "ADI VANDE BHARAT",
                "departure_time" => "06:40",
                "arrival_time" => "10:10",
                "runs_on" => "M T W T F S S",
                "fare" => "₹ 810",
                "availability" => $availability
            ]
        ];

        foreach ($trains as $train) {
            echo "<div class='train-box'>";
            echo "<h3>{$train['name']} ({$train['train_no']})</h3>";
            echo "<p><strong>{$train['departure_time']} | $departure</strong> → <strong>{$train['arrival_time']} | $arrival</strong></p>";
            echo "<p><strong>Runs On:</strong> {$train['runs_on']}</p>";
            
            echo "<div class='availability'>";
            foreach ($train["availability"] as $day) {
                $statusClass = strpos($day["status"], "AVAILABLE") !== false ? "available" : "waitlist";
            
                // Set price based on seat availability
                if (strpos($day["status"], "AVAILABLE") !== false) {
                    preg_match('/\d+/', $day["status"], $matches);
                    $availableSeats = intval($matches[0]);
                    if ($availableSeats > 200) {
                        $fare = 750;
                    } elseif ($availableSeats > 50) {
                        $fare = 810; 
                    } else {
                        $fare = 950;
                    }
                } else {
                    $fare = 1000; 
                }
            
                $train['fare'] = $fare;
            
                echo "<div class='availability-box $statusClass' onclick='updateFare($fare)'>";
                echo "<p>{$day['date']}</p>";
                echo "<p>{$day['status']}</p>";
                echo "<p><strong>₹ $fare</strong></p>";
                echo "</div>";
            }
            echo "</div>";
            
            
            echo "<p class='fare'>Selected Fare: ₹ <span id='selectedFare'>{$train['fare']}</span></p>";

            
            echo "<div class='train-footer'>";
            echo "<button class='book-btn' onclick='bookTicket()'>Book Now</button>";
            echo "<button class='cancel-btn' onclick='goBack()'>Cancel</button>";
            echo "<button class='back-btn' onclick='goBack()'>Back</button>"; 
            echo "</div>";


            echo "</div>";
        }
    } else {
        echo '<p>No search data found. <a href="booking.php" class="btn btn-primary">Go to Booking Page</a></p>';
    }
    ?>

</div>
<style>
    body {
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        background-color: #f1f3f6;
        margin: 0;
        padding: 0;
    }
    .container {
        margin: 40px auto;
        max-width: 1000px;
        background: #ffffff;
        padding: 30px;
        border-radius: 10px;
        box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
    }
    h1 {
        color: #333;
        margin-bottom: 20px;
    }
    .train-box {
        background: #f9f9f9;
        border: 1px solid #ddd;
        border-radius: 10px;
        padding: 20px;
        margin: 30px 0;
        transition: 0.3s;
    }
    .train-box:hover {
        box-shadow: 0 4px 12px rgba(0,0,0,0.15);
    }
    .train-box h3 {
        background: #212529;
        color: #ffffff;
        padding: 12px;
        margin: -20px -20px 20px;
        border-radius: 10px 10px 0 0;
        font-size: 20px;
    }
    .availability {
        display: flex;
        justify-content: center;
        flex-wrap: wrap;
        margin-top: 15px;
    }
    .availability-box {
        background: #eee;
        padding: 12px;
        margin: 6px;
        border-radius: 8px;
        text-align: center;
        width: 130px;
        cursor: pointer;
        transition: 0.3s;
    }
    .availability-box:hover {
        background: #e0e0e0;
    }
    .available {
        background: #d4edda;
        color: #155724;
        font-weight: bold;
    }
    .waitlist {
        background: #f8d7da;
        color: #721c24;
        font-weight: bold;
    }
    .train-footer {
        display: flex;
        justify-content: center;
        gap: 15px;
        margin-top: 20px;
    }
    .book-btn, .cancel-btn, .back-btn {
        padding: 12px 20px;
        border: none;
        border-radius: 6px;
        font-size: 16px;
        cursor: pointer;
        transition: 0.3s;
    }
    .book-btn {
        background: #28a745;
        color: #fff;
    }
    .book-btn:hover {
        background: #218838;
    }
    .cancel-btn {
        background: #dc3545;
        color: #fff;
    }
    .cancel-btn:hover {
        background: #c82333;
    }
    .back-btn {
        background: #ffc107;
        color: #212529;
    }
    .back-btn:hover {
        background: #e0a800;
    }
    .fare {
        font-size: 20px;
        font-weight: bold;
        margin-top: 20px;
        color: #212529;
    }
    form {
        margin-top: 40px;
        background: #ffffff;
        padding: 20px;
        border: 1px solid #ccc;
        border-radius: 10px;
    }
    form input, form select {
        width: 100%;
        padding: 10px;
        margin: 10px 0;
        border: 1px solid #ccc;
        border-radius: 5px;
    }
    form button {
        background: #212529;
        color: #fff;
        border: none;
        padding: 12px 20px;
        border-radius: 6px;
        width: 100%;
        font-size: 16px;
        margin-top: 10px;
        cursor: pointer;
        transition: 0.3s;
    }
    form button:hover {
        background: #343a40;
    }
</style>

<script>
    function updateFare(fare) {
        document.getElementById("selectedFare").innerText = fare;
    }

    function bookTicket() {
        let selectedFare = document.getElementById("selectedFare").innerText;
        alert("Your ticket has been booked! Fare: " + selectedFare);
    }

    function resetFare() {
        document.getElementById("selectedFare").innerText = "810"; // Reset to default fare
        alert("Selection has been canceled.");
    }

    function goBack() {
        window.location.href = "booking.php";
    }
</script>


<script src="https://checkout.razorpay.com/v1/checkout.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.10.1/html2pdf.bundle.min.js"></script>

<script>
    function bookTicket() {
    var selectedFare = document.getElementById("selectedFare").innerText;
    var amountInPaise = parseInt(selectedFare) * 100;

    var options = {
        "key": "rzp_test_8cLEqeA5DlyRbH", // Your Razorpay Test Key
        "amount": amountInPaise,
        "currency": "INR",
        "name": "Ticket Booking",
        "description": "Train Ticket Payment",
        "handler": function (response) {
            // After successful payment
            showTicket(response.razorpay_payment_id);
        },
        "prefill": {
            "name": "<?php echo isset($_SESSION['name']) ? $_SESSION['name'] : ''; ?>",
            "email": "<?php echo isset($_SESSION['email']) ? $_SESSION['email'] : ''; ?>",
            "contact": "<?php echo isset($_SESSION['phone_no']) ? $_SESSION['phone_no'] : ''; ?>"
        },
        "theme": {
            "color": "#3399cc"
        }
    };

    var rzp1 = new Razorpay(options);
    rzp1.open();
}

// New function to show ticket
function bookTicket() {
    var selectedFare = document.getElementById("selectedFare").innerText;
    var amountInPaise = parseInt(selectedFare) * 100; 

    var options = {
        "key": "rzp_test_8cLEqeA5DlyRbH", // Your Razorpay Test Key
        "amount": amountInPaise,
        "currency": "INR",
        "name": "Ticket Booking",
        "description": "Train Ticket Payment",
        "handler": function (response) {
            // After successful payment
            showTicket(response.razorpay_payment_id);
        },
        "prefill": {
            "name": "<?php echo isset($_SESSION['name']) ? $_SESSION['name'] : ''; ?>",
            "email": "<?php echo isset($_SESSION['email']) ? $_SESSION['email'] : ''; ?>",
            "contact": "<?php echo isset($_SESSION['phone_no']) ? $_SESSION['phone_no'] : ''; ?>"
        },
        "theme": {
            "color": "#3399cc"
        }
    };

    var rzp1 = new Razorpay(options);
    rzp1.open();
}

// New function to show ticket
function bookTicket() {
    var selectedFare = document.getElementById("selectedFare").innerText;
    var amountInPaise = parseInt(selectedFare) * 100; // Razorpay needs paise

    var options = {
        "key": "rzp_test_8cLEqeA5DlyRbH", // Your Razorpay Test Key
        "amount": amountInPaise,
        "currency": "INR",
        "name": "Ticket Booking",
        "description": "Train Ticket Payment",
        "handler": function (response) {
            // After successful payment
            showTicket(response.razorpay_payment_id);
        },
        "prefill": {
            "name": "<?php echo isset($_SESSION['name']) ? $_SESSION['name'] : ''; ?>",
            "email": "<?php echo isset($_SESSION['email']) ? $_SESSION['email'] : ''; ?>",
            "contact": "<?php echo isset($_SESSION['phone_no']) ? $_SESSION['phone_no'] : ''; ?>"
        },
        "theme": {
            "color": "#3399cc"
        }
    };

    var rzp1 = new Razorpay(options);
    rzp1.open();
}

// New function to show ticket
function showTicket(paymentId) {
    var container = document.querySelector('.container');
    var selectedFare = document.getElementById("selectedFare").innerText;

    container.innerHTML = `
        <div class="ticket-box">
            <h2>🎟️ Ticket Confirmed!</h2>
            <p><strong>Payment ID:</strong> ${paymentId}</p>
            <p><strong>Train:</strong> ADI VANDE BHARAT (22926)</p>
            <p><strong>From:</strong> <?php echo $departure; ?> <strong>→</strong> <?php echo $arrival; ?></p>
            <p><strong>Date of Journey:</strong> <?php echo $travel_date; ?></p>
            <p><strong>Class:</strong> <?php echo $class; ?></p>
            <p><strong>Fare Paid:</strong> ₹${selectedFare}</p>
            <p><strong>Status:</strong> Confirmed ✅</p>
            <br>
            <a href="booking.php" class="btn btn-success">Book Another Ticket</a>
        </div>
    `;
}
function bookTicket() {
    var selectedFare = document.getElementById("selectedFare").innerText;
    var amountInPaise = parseInt(selectedFare) * 100;

    var options = {
        "key": "rzp_test_8cLEqeA5DlyRbH", // Your Razorpay Test Key
        "amount": amountInPaise,
        "currency": "INR",
        "name": "Ticket Booking",
        "description": "Train Ticket Payment",
        "handler": function (response) {
            // After successful payment
            showTicket(response.razorpay_payment_id);
        },
        "prefill": {
            "name": "<?php echo isset($_SESSION['name']) ? $_SESSION['name'] : ''; ?>",
            "email": "<?php echo isset($_SESSION['email']) ? $_SESSION['email'] : ''; ?>",
            "contact": "<?php echo isset($_SESSION['phone_no']) ? $_SESSION['phone_no'] : ''; ?>"
        },
        "theme": {
            "color": "#3399cc"
        }
    };

    var rzp1 = new Razorpay(options);
    rzp1.open();
}

// New function to show ticket
function showTicket(paymentId) {
    var container = document.querySelector('.container');
    var selectedFare = document.getElementById("selectedFare").innerText;

    container.innerHTML = `
        <div class="ticket-box">
            <h2>🎟️ Ticket Confirmed!</h2>
            <p><strong>Payment ID:</strong> ${paymentId}</p>
            <p><strong>Train:</strong> ADI VANDE BHARAT (22926)</p>
            <p><strong>From:</strong> <?php echo $departure; ?> <strong>→</strong> <?php echo $arrival; ?></p>
            <p><strong>Date of Journey:</strong> <?php echo $travel_date; ?></p>
            <p><strong>Class:</strong> <?php echo $class; ?></p>
            <p><strong>Fare Paid:</strong> ₹${selectedFare}</p>
            <p><strong>Status:</strong> Confirmed ✅</p>
            <br>
            <a href="booking.php" class="btn btn-success">Book Another Ticket</a>
        </div>
    `;
}
function bookTicket() {
    var selectedFare = document.getElementById("selectedFare").innerText;
    var amountInPaise = parseInt(selectedFare) * 100; // Razorpay needs paise

    var options = {
        "key": "rzp_test_8cLEqeA5DlyRbH", // Your Razorpay Test Key
        "amount": amountInPaise,
        "currency": "INR",
        "name": "Ticket Booking",
        "description": "Train Ticket Payment",
        "handler": function (response) {
            // After successful payment
            showTicket(response.razorpay_payment_id);
        },
        "prefill": {
            "name": "<?php echo isset($_SESSION['name']) ? $_SESSION['name'] : ''; ?>",
            "email": "<?php echo isset($_SESSION['email']) ? $_SESSION['email'] : ''; ?>",
            "contact": "<?php echo isset($_SESSION['phone_no']) ? $_SESSION['phone_no'] : ''; ?>"
        },
        "theme": {
            "color": "#3399cc"
        }
    };

    var rzp1 = new Razorpay(options);
    rzp1.open();
}

// New function to show ticket
function showTicket(paymentId) {
    var container = document.querySelector('.container');
    var selectedFare = document.getElementById("selectedFare").innerText;

    container.innerHTML = `
        <div class="ticket-box" id="ticketArea">
            <h2>🎟️ Ticket Confirmed!</h2>
            <p><strong>Payment ID:</strong> ${paymentId}</p>
            <p><strong>Train:</strong> ADI VANDE BHARAT (22926)</p>
            <p><strong>From:</strong> <?php echo $departure; ?> <strong>→</strong> <?php echo $arrival; ?></p>
            <p><strong>Date of Journey:</strong> <?php echo $travel_date; ?></p>
            <p><strong>Class:</strong> <?php echo $class; ?></p>
            <p><strong>Fare Paid:</strong> ₹${selectedFare}</p>
            <p><strong>Status:</strong> Confirmed ✅</p>
        </div>

        <div style="text-align:center; margin-top: 20px;">
            <button class="btn btn-primary" onclick="downloadTicket()">📄 Download Ticket</button>
            <a href="booking.php" class="btn btn-success">Book Another Ticket</a>
        </div>
    `;

}
function downloadTicket() {
    const ticket = document.getElementById("ticketArea");
    const opt = {
        margin:       0.5,
        filename:     'Train_Ticket_<?php echo date("YmdHis"); ?>.pdf',
        image:        { type: 'jpeg', quality: 0.98 },
        html2canvas:  { scale: 2 },
        jsPDF:        { unit: 'in', format: 'letter', orientation: 'portrait' }
    };

    html2pdf().from(ticket).set(opt).save();
}

</script>
<style>
.ticket-box {
    background: #ffffff;
    border: 2px solid #28a745;
    border-radius: 12px;
    padding: 30px;
    max-width: 700px;
    margin: 40px auto;
    text-align: left;
    box-shadow: 0 8px 20px rgba(0, 0, 0, 0.1);
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    position: relative;
}

.ticket-box h2 {
    text-align: center;
    color: #28a745;
    font-size: 26px;
    margin-bottom: 25px;
}

.ticket-box p {
    font-size: 18px;
    line-height: 1.6;
    margin: 10px 0;
    color: #333;
}

.ticket-box strong {
    color: #000;
}

.ticket-box .btn {
    margin-top: 30px;
    padding: 10px 20px;
    font-size: 16px;
    border-radius: 6px;
    text-decoration: none;
    display: inline-block;
    border: none;
    cursor: pointer;
}

.btn-primary {
    background-color: #007bff;
    color: #fff;
}

.btn-primary:hover {
    background-color: #0069d9;
}

.btn-success {
    background-color: #28a745;
    color: #fff;
}

.btn-success:hover {
    background-color: #218838;
}

/* Optional: Print-specific formatting */
@media print {
    body * {
        visibility: hidden;
    }
    .ticket-box, .ticket-box * {
        visibility: visible;
    }
    .ticket-box {
        position: absolute;
        left: 0;
        top: 0;
        width: 100%;
        box-shadow: none;
        border: none;
    }
}
</style>
<script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.10.1/html2pdf.bundle.min.js"></script>