<?php
echo '
<!-- Include FontAwesome CSS -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

<!-- Social Media Footer -->
<style>
.footer-social {
    background: linear-gradient(to right, #2c2353, #9b4397);
    padding: 20px 0;
    text-align: center;
    color: white;
    font-family: Arial, sans-serif;
}
.footer-social .footer-text {
    margin-bottom: 20px;
    font-size: 18px;
}
.footer-social .social-icons a {
    display: inline-block;
    margin: 0 8px;
    background-color: #3b5998;
    border-radius: 50%;
    width: 50px;
    height: 50px;
    line-height: 50px;
    text-align: center;
    color: white;
    font-size: 24px;
    transition: 0.3s;
}
.footer-social .social-icons a.whatsapp { background-color: #25D366; }
.footer-social .social-icons a.youtube { background-color: #FF0000; }
.footer-social .social-icons a.instagram { background-color: #405DE6; }
.footer-social .social-icons a.linkedin { background-color: #0077b5; }
.footer-social .social-icons a.telegram { background-color: #0088cc; }
.footer-social .social-icons a.pinterest { background-color: #bd081c; }
.footer-social .social-icons a.tumblr { background-color: #35465c; }
.footer-social .social-icons a.snapchat { background-color: #FFFC00; color: black; }
.footer-social .social-icons a.twitter { background-color: #1DA1F2; }

.footer-social .social-icons a:hover {
    transform: scale(1.1);
    box-shadow: 0 4px 8px rgba(0,0,0,0.3);
}

.footer-copyright {
    background-color: #f8f9fa;
    padding: 10px 20px;
    text-align: center;
    font-family: Arial, sans-serif;
    font-size: 14px;
    color: #333;
}
</style>

<!-- Social Icons Section -->
<div class="footer-social">
    <div class="footer-text">Get Connected with us on social networks</div>
    <div class="social-icons">
        <a href="#"><i class="fab fa-facebook-f"></i></a>
        <a href="#" class="whatsapp"><i class="fab fa-whatsapp"></i></a>
        <a href="#" class="youtube"><i class="fab fa-youtube"></i></a>
        <a href="#" class="instagram"><i class="fab fa-instagram"></i></a>
        <a href="#" class="linkedin"><i class="fab fa-linkedin-in"></i></a>
        <a href="#" class="telegram"><i class="fab fa-telegram-plane"></i></a>
        <a href="#" class="pinterest"><i class="fab fa-pinterest-p"></i></a>
        <a href="#" class="tumblr"><i class="fab fa-tumblr"></i></a>
        <a href="#" class="snapchat"><i class="fab fa-snapchat-ghost"></i></a>
        <a href="#" class="twitter"><i class="fab fa-twitter"></i></a>
    </div>
</div>

<!-- Copyright Section -->
<footer class="footer-copyright">
    <p style="margin: 0;">&copy; ' . date("Y") . ' Ticket Master. All rights reserved.</p>
</footer>
';
?>
