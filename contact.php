<?php
include "config.php";
include "navbar.php";

if(isset($_POST['send'])){
    $name = $_POST['name'];
    $email = $_POST['email'];
    $message = $_POST['message'];
    $method = $_POST['contact_method'];

    $stmt = $conn->prepare("
        INSERT INTO contact_messages(name, email, message, contact_method)
        VALUES (?, ?, ?, ?)
    ");
    $stmt->bind_param("ssss", $name, $email, $message, $method);
    $stmt->execute();

    echo "<div class='container mt-3 alert alert-success'>
            Message sent successfully!
          </div>";
}
?>

<div class="container mt-5 col-md-6">

    <h3>Contact Us</h3>

    <!-- CONTACT FORM -->
    <form method="POST">

        <input name="name" class="form-control mb-2" placeholder="Your Name" required>

        <input name="email" class="form-control mb-2" placeholder="Email" required>

        <textarea name="message" class="form-control mb-2" placeholder="Message" required></textarea>

        <input type="hidden" name="contact_method" value="form_submission">

        <button name="send" class="btn btn-dark w-100 mb-3">Send Message</button>

    </form>

    <hr>

    <h5>Or contact us directly:</h5>

    <!-- EMAIL -->
    <a href="mailto:namategekodelapaix@gmail.com"
       class="btn btn-primary w-100 mb-2">
        📧 Contact via Email
    </a>

    <!-- WHATSAPP -->
    <a href="https://wa.me/250791866946?text=Hello%20I%20want%20to%20contact%20you"
       target="_blank"
       class="btn btn-success w-100 mb-3">
        💬 Contact via WhatsApp
    </a>

    <hr>

    <!-- ================= ONE STOP CENTER REPORTING ================= -->
    <h5 class="text-danger">🚨 Report Violence (One Stop Center)</h5>

    <p class="text-muted">
        If you are experiencing or witnessing any form of violence, you can report it immediately:
    </p>

    <!-- TOLL FREE CALL -->
    <a href="tel:3512" class="btn btn-danger w-100 mb-2">
        📞 Call GBV Toll-Free Line: 3512
    </a>

    <!-- EMERGENCY -->
    <a href="tel:112" class="btn btn-warning w-100 mb-2">
        🚔 Emergency Police Line: 112
    </a>

    <!-- EMAIL PLACEHOLDER -->
    <a href="mailto:one.stop.center@example.com"
       class="btn btn-secondary w-100 mb-2">
        📧 Email One Stop Center 
    </a>

    

</div>