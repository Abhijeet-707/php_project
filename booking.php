<?php 
// session_start();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Ticket Master</title>
    <link rel="icon" href="logo2.png">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- FontAwesome Icons -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css" rel="stylesheet">

    <style>
        body {
            background-image: url('images/train.jpg');
            background-repeat: no-repeat;
            background-size: cover;
            background-position: center;
            min-height: 100vh;
            margin: 0;
            padding: 0;
            font-family: Arial, sans-serif;
        }
        .container {
            margin-top: 0;
            padding: 0 30px;
        }
        h1 {
            top: 100px;
            font-size: 60px;
            background-color: tomato;
            color: black;
            font-family: Broadway, sans-serif;
            padding: 10px;  
            text-align: center;
            margin-top: 20px;
            margin-bottom: 20px;
        }
        .booking-box {
            background: #fff;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 6px 18px rgba(0, 0, 0, 0.1);
            max-width: 600px;
            margin: auto;
            text-align: left;
        }
        .booking-box h2 {
            margin-bottom: 20px;
            font-size: 28px;
            color: #333;
            text-align: center;
        }
        .booking-form {
            width: 100%;
        }
        .input-group {
            display: flex;
            align-items: center;
            margin-bottom: 20px;
            position: relative;
        }
        .input-group i {
            position: absolute;
            left: 15px;
            color: #555;
            font-size: 18px;
        }
        .input-group input, 
        .input-group select {
            width: 100%;
            padding: 12px 12px 12px 45px;
            border: 1px solid #ccc;
            border-radius: 8px;
            font-size: 16px;
            background: #f9f9f9;
            transition: border-color 0.3s, background 0.3s;
        }
        .input-group input:focus, 
        .input-group select:focus {
            border-color: #007bff;
            background: #fff;
            outline: none;
        }
        .checkbox-group {
            display: flex;
            flex-direction: column;
            margin-bottom: 20px;
        }
        .checkbox-group label {
            font-size: 14px;
            margin-bottom: 8px;
            cursor: pointer;
        }
        .checkbox-group input[type="checkbox"] {
            margin-right: 10px;
        }
        .button-group {
            text-align: center;
        }
        .btn-search {
            background: #212529;
            color: white;
            padding: 14px 30px;
            font-size: 18px;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            transition: background 0.3s;
            width: 100%;
        }
        .btn-search:hover {
            background: #343a40;
        }
    </style>
</head>

<body>

<?php include 'header.php'; ?>

<!-- Ticket Master Heading -->
<div class="container">
    <h1>TICKET MASTER</h1>
</div>

<!-- Booking Form Section -->
<div class="container">
    <div class="booking-box">
        <h2>BOOK TICKET</h2>

        <form id="ticketBookingForm" action="search.php" method="GET" class="booking-form">
            <div class="input-group">
                <i class="fa-solid fa-train"></i>
                <input type="text" name="departure" placeholder="Departure Station" required>
            </div>

            <div class="input-group">
                <i class="fa-solid fa-train"></i>
                <input type="text" name="arrival" placeholder="Arrival Station" required>
            </div>

            <div class="input-group">
                <i class="fa-solid fa-calendar-days"></i>
                <input type="date" name="travel_date" required>
            </div>

            <div class="input-group">
                <i class="fa-solid fa-ticket"></i>
                <select name="class" required>
                    <option value="All Classes">All Classes</option>
                    <option value="AC First Class">AC First Class</option>
                    <option value="AC 2-Tier">AC 2-Tier</option>
                    <option value="AC 3-Tier">AC 3-Tier</option>
                    <option value="Sleeper">Sleeper</option>
                    <option value="General">General</option>
                </select>
            </div>

            <div class="checkbox-group">
                <label><input type="checkbox" name="disability_concession"> Person With Disability Concession</label>
                <label><input type="checkbox" name="flexible_date"> Flexible With Date</label>
                <label><input type="checkbox" name="available_berth"> Train with Available Berth</label>
                <label><input type="checkbox" name="railway_pass"> Railway Pass Concession</label>
            </div>

            <div class="button-group">
                <button type="submit" class="btn-search">Search</button>
            </div>
        </form>
    </div>
</div>

<!-- Bootstrap Bundle JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
<?php include 'footer.php'; ?>