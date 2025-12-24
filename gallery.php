<?php include 'header.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Train Booking Gallery</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            padding-top: 70px;
            background-color: #f8f9fa;
        }

        .gallery-title {
            font-size: 2.5rem;
            font-weight: bold;
            margin-bottom: 40px;
            text-align: center;
            color: #343a40;
        }

        .card {
            border: none;
            border-radius: 15px;
            overflow: hidden;
            transition: transform 0.3s, box-shadow 0.3s;
        }

        .card:hover {
            transform: scale(1.03);
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.15);
        }

        .card-img-top {
            height: 200px;
            object-fit: cover;
            border-bottom: 2px solid #dee2e6;
        }

        .card-body {
            background: #fff;
            padding: 15px;
        }

        .card-text {
            font-size: 0.95rem;
            color: #555;
        }
    </style>
</head>
<body>

<div class="container">
    <div class="gallery-title">Why Choose Online Train Booking?</div>
    <div class="row g-4">
        <?php
        $galleryItems = [
            ["img_1.jpg", "Seat Selection: Easily choose your seat or berth during booking for comfort."],
            ["img_2.jpg", "Live Status: Get real-time updates on train schedule, delays, and platforms."],
            ["img_3.jpg", "Exclusive Deals: Enjoy cashback and special discounts for loyal customers."],
            ["img_4.jpg", "Flexible Payments: Pay using UPI, credit/debit cards, net banking, or wallets."],
            ["img_5.jpg", "24/7 Support: Access customer service any time for quick problem resolution."],
            ["img_6.jpg", "Paperless Travel: Use e-tickets directly on your phone – no printing needed."]
        ];

        foreach ($galleryItems as $item) {
            echo '
            <div class="col-md-4 col-sm-6">
                <div class="card h-100 shadow-sm">
                    <img src="images/' . htmlspecialchars($item[0]) . '" class="card-img-top" alt="Gallery Image">
                    <div class="card-body">
                        <p class="card-text">' . htmlspecialchars($item[1]) . '</p>
                    </div>
                </div>
            </div>';
        }
        ?>
    </div>
</div>

<?php include 'footer.php'; ?>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
