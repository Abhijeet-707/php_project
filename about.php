<?php include 'header.php';?>
<div class = "container mt-5">
<p>TICKET MASTER is a one stop solution that furnishes an expanse of data-based travel discovery at your disposal. So get connected for an inclusive experience of Smart Train booking, Food on Train service, Train Ticket booking & journey information.</p>
</div>
<html>
<head>
    <title>Why To Book Train Tickets With RailYatri?</title>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"></script>
</head>
<body>

<h2 style="text-align: center;">Why To Book Train Tickets With Ticket Master?</h2>
<br>
<table border="1" align="center" cellpadding="10">
    <?php
    // Define table data as an array
    $data = [
        ["Authorized & Reliable", "IRCTC Authorized Partner"],
        ["Ticket booking", "Within 2 minutes"],
        ["Free Cancellation", "Get full refund on base fare"],
        ["Trip Alerts", "Get alerts for your train timings"],
        ["Live Tracking", "Track your train's live status"],
        ["Customer Support", "On-time support and refund"]
    ];

    // Loop through the array to create table rows
    foreach ($data as $row) {
        echo "<tr>";
        echo "<td><b>" . $row[0] . "</b></td>";
        echo "<td>" . $row[1] . "</td>";
        echo "</tr>";
    }
    ?>
</table>
</body>
</html>
<?php include 'footer.php';?>