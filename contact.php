<?php
// Include header
require_once __DIR__ . "/includes/header.php";
?>

<style>
/* WHITE OVERLAY CONTAINER */
.overlay-box {
    background: rgba(255, 255, 255, 0.95);
    padding: 50px 40px;
    border-radius: 12px;
    max-width: 800px;
    margin: 50px auto;
    box-shadow: 0 5px 20px rgba(0,0,0,0.2);
    text-align: center;
}

.overlay-box h1 {
    font-size: 40px;
    color: #6b0f1a;
    margin-bottom: 30px;
}

.overlay-box p {
    font-size: 18px;
    color: #333;
    line-height: 1.8;
    margin-bottom: 20px;
}

.contact-link {
    display: inline-block;
    margin: 10px 15px;
    font-size: 18px;
    color: #6b0f1a;
    text-decoration: none;
    font-weight: bold;
    transition: 0.3s;
}

.contact-link:hover {
    color: #8b1c2d;
    text-decoration: underline;
}
</style>

<div class="overlay-box">
    <h1>Contact Us</h1>
    <p>
        For inquiries, support, or general information regarding the Kenya Judicial Filing System, you 
        can reach us through any of the following platforms. We aim to respond to all messages promptly 
        to ensure smooth operations and provide assistance wherever needed.
    </p>

    <p><strong>Email:</strong> <a href="mailto:info@kenyajudicial.go.ke" class="contact-link">info@kenyajudicial.go.ke</a></p>
    <p><strong>WhatsApp:</strong> <a href="https://wa.me/254741934436" target="_blank" class="contact-link">+254 741 934 436</a></p>
    <p><strong>Telegram:</strong> <a href="https://t.me/KenyaJudicial" target="_blank" class="contact-link">@KenyaJudicial</a></p>

    <p><strong>Social Media:</strong></p>
    <a href="https://www.instagram.com/kenyajudicial" target="_blank" class="contact-link">Instagram</a> |
    <a href="https://twitter.com/KenyaJudicial" target="_blank" class="contact-link">Twitter</a> |
    <a href="https://www.facebook.com/KenyaJudicial" target="_blank" class="contact-link">Facebook</a>

    <p style="margin-top:30px; font-size:16px; color:#555;">
        Office Address: Judiciary Headquarters, Harambee Avenue, Nairobi, Kenya
    </p>
</div>

<?php
// Include footer
require_once __DIR__ . "/includes/footer.php";
?>
