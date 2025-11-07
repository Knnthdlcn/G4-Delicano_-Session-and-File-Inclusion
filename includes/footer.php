<?php
// Reusable footer include. Use from project root with: require 'includes/footer.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>TechSphere</title>
  <style>
    body {
      font-family: Arial, sans-serif;
      margin: 0;
      padding: 0;
    }
    .content {
      min-height: 80vh; 
      padding: 20px;
    }
    footer {
      background-color: #333;
      color: white;
      text-align: center;
      padding: 20px;
      position: relative;
      bottom: 0;
      width: 100%;
    }
    footer .footer-section {
      display: flex;
      justify-content: space-around;
      flex-wrap: wrap;
      gap: 20px;
      padding: 10px 0;
    } 
    footer .footer-section div {
      flex: 1;
      min-width: 200px;
    }
    footer .footer-section a {
      color: white;
      text-decoration: none;
    }
    footer .footer-section a:hover {
      text-decoration: underline;
    }
    footer .social-links a {
      margin: 0 10px;
    }
    footer .newsletter input[type="email"] {
      padding: 5px;
      margin-right: 10px;
      width: 200px;
    }
    footer .newsletter button {
      padding: 5px 10px;
      background-color: #ffcc00;
      border: none;
      cursor: pointer;
    }
  </style>
</head>
<body>

  <footer>
    <div class="footer-section">
      <!-- Company Info Section -->
      <div class="company-info">
        <h4>Company Info</h4>
        <p>#55 Brgy. United Bayanihan, San Pedro Laguna,Philippines</p>
        <p>Phone: +63 912 302 4591</p>
        <p>Email: <a href="mailto:nethshop@gmail.com">TechSphere@gmail.com</a></p>
      </div>

      <!-- Quick Links Section -->
      <div class="quick-links">
        <h4>Quick Links</h4>
        <ul>
          <li><a href="#home">Home</a></li>
          <li><a href="#about">About Us</a></li>
          <li><a href="#services">Services</a></li>
          <li><a href="#contact">Contact</a></li>
        </ul>
      </div>

      <!-- Social Media Section -->
      <div class="social-links">
        <h4>Follow Us</h4>
        <a href="https://facebook.com" target="_blank">Facebook</a>
        <a href="https://instagram.com" target="_blank">Instagram</a>
        <a href="https://linkedin.com" target="_blank">LinkedIn</a>
      </div>

      <!-- Newsletter Subscription Section -->
      <div class="newsletter">
        <h4>Subscribe to Our Newsletter</h4>
        <form action="#">
          <input type="email" name="email" placeholder="TechSphere@gmail.com" required>
          <button type="submit">Subscribe</button>
        </form>
      </div>
    </div>

    <!-- Copyright and Legal Info -->
    <p>© 2025 TechSphere. All rights reserved.</p>
    <p><a href="#privacy-policy" style="color: #aaa;">Privacy Policy</a> | <a href="#terms" style="color: #aaa;">Terms of Service</a></p>
  </footer>

</body>
</html>
