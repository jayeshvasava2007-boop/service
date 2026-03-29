<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Digital Seva Center</title>
  <!-- Google Fonts -->
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
  <!-- Font Awesome for icons -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
  <style>
    body {
      font-family: 'Poppins', 'Segoe UI', Arial, sans-serif;
      margin: 0;
      padding: 0;
      background: linear-gradient(135deg, #f5f7fa 0%, #e8ecf1 100%);
      color: #333;
      line-height: 1.6;
    }
    /* Top Navigation Bar */
    .top-nav {
      background: linear-gradient(135deg, #003d6b 0%, #0077b6 100%);
      padding: 15px 0;
      box-shadow: 0 4px 15px rgba(0,0,0,0.15);
      position: sticky;
      top: 0;
      z-index: 1000;
    }
    .nav-container {
      max-width: 1200px;
      margin: 0 auto;
      padding: 0 20px;
      display: flex;
      justify-content: space-between;
      align-items: center;
    }
    .logo-container {
      display: flex;
      align-items: center;
      gap: 15px;
    }
    .logo {
      width: 60px;
      height: 60px;
      background: linear-gradient(135deg, #ffb703 0%, #fb8500 100%);
      border-radius: 12px;
      display: flex;
      align-items: center;
      justify-content: center;
      box-shadow: 0 4px 10px rgba(255, 183, 3, 0.3);
      transition: transform 0.3s ease;
    }
    .logo:hover {
      transform: scale(1.1) rotate(5deg);
    }
    .logo i {
      font-size: 32px;
      color: #fff;
    }
    .logo-text {
      color: #fff;
      font-size: 24px;
      font-weight: 700;
      text-shadow: 2px 2px 4px rgba(0,0,0,0.2);
    }
    .logo-text span {
      color: #ffb703;
    }
    .contact-info {
      display: flex;
      gap: 20px;
      align-items: center;
    }
    .contact-item {
      color: #fff;
      text-decoration: none;
      display: flex;
      align-items: center;
      gap: 8px;
      font-size: 14px;
      padding: 8px 15px;
      background: rgba(255,255,255,0.1);
      border-radius: 25px;
      transition: background 0.3s ease;
    }
    .contact-item:hover {
      background: rgba(255,255,255,0.2);
    }
    .contact-item i {
      color: #ffb703;
    }
    
    header {
      background: linear-gradient(135deg, #0077b6 0%, #00b4d8 100%);
      color: #fff;
      padding: 80px 20px;
      text-align: center;
      position: relative;
      overflow: hidden;
    }
    header::before {
      content: '';
      position: absolute;
      top: 0;
      left: 0;
      right: 0;
      bottom: 0;
      background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1440 320"><path fill="%23ffffff" fill-opacity="0.05" d="M0,96L48,112C96,128,192,160,288,160C384,160,480,128,576,122.7C672,117,768,139,864,138.7C960,139,1056,117,1152,106.7C1248,96,1344,96,1392,96L1440,96L1440,320L1392,320C1344,320,1248,320,1152,320C1056,320,960,320,864,320C768,320,672,320,576,320C480,320,384,320,288,320C192,320,96,320,48,320L0,320Z"></path></svg>') no-repeat bottom;
      background-size: cover;
      opacity: 0.3;
    }
    header h1 {
      margin: 0;
      font-size: 42px;
      letter-spacing: 2px;
      text-shadow: 3px 3px 6px rgba(0,0,0,0.3);
      position: relative;
      z-index: 1;
    }
    header p {
      margin: 10px 0;
      font-size: 18px;
      position: relative;
      z-index: 1;
      opacity: 0.95;
    }
    .banner {
      background: linear-gradient(135deg, rgba(0, 180, 216, 0.95) 0%, rgba(0, 119, 182, 0.95) 100%),
                  url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1440 320"><path fill="%23ffffff" fill-opacity="0.1" d="M0,64L48,80C96,96,192,128,288,128C384,128,480,96,576,112C672,128,768,192,864,197.3C960,203,1056,149,1152,133.3C1248,117,1344,139,1392,149.3L1440,160L1440,320L1392,320C1344,320,1248,320,1152,320C1056,320,960,320,864,320C768,320,672,320,576,320C480,320,384,320,288,320C192,320,96,320,48,320L0,320Z"></path></svg>');
      background-size: cover;
      background-position: center;
      color: #fff;
      text-align: center;
      padding: 100px 20px;
      position: relative;
    }
    .banner h2 {
      font-size: 48px;
      margin-bottom: 15px;
      text-shadow: 3px 3px 6px rgba(0,0,0,0.3);
      animation: fadeInUp 0.8s ease;
    }
    .banner p {
      font-size: 22px;
      margin-bottom: 35px;
      opacity: 0.95;
      animation: fadeInUp 0.8s ease 0.2s both;
    }
    .banner button {
      background: linear-gradient(135deg, #ffb703 0%, #fb8500 100%);
      border: none;
      padding: 16px 40px;
      font-size: 18px;
      cursor: pointer;
      border-radius: 50px;
      font-weight: 700;
      transition: all 0.3s ease;
      box-shadow: 0 6px 20px rgba(255, 183, 3, 0.4);
      animation: fadeInUp 0.8s ease 0.4s both;
      text-transform: uppercase;
      letter-spacing: 1px;
    }
    .banner button:hover {
      transform: translateY(-3px);
      box-shadow: 0 8px 25px rgba(255, 183, 3, 0.6);
      background: linear-gradient(135deg, #fb8500 0%, #ffb703 100%);
    }
    
    @keyframes fadeInUp {
      from {
        opacity: 0;
        transform: translateY(30px);
      }
      to {
        opacity: 1;
        transform: translateY(0);
      }
    }
    .services {
      display: flex;
      flex-wrap: wrap;
      justify-content: center;
      padding: 80px 20px;
      background: #fff;
      gap: 30px;
    }
    .service-card {
      background: #fff;
      margin: 15px;
      padding: 35px 25px;
      border-radius: 20px;
      width: 280px;
      text-align: center;
      box-shadow: 0 10px 30px rgba(0,0,0,0.08);
      transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
      border: 2px solid transparent;
      position: relative;
      overflow: hidden;
    }
    .service-card::before {
      content: '';
      position: absolute;
      top: 0;
      left: -100%;
      width: 100%;
      height: 100%;
      background: linear-gradient(135deg, rgba(0, 119, 182, 0.1) 0%, rgba(0, 180, 216, 0.1) 100%);
      transition: left 0.5s ease;
    }
    .service-card:hover::before {
      left: 0;
    }
    .service-card:hover {
      transform: translateY(-15px) scale(1.03);
      box-shadow: 0 20px 40px rgba(0, 119, 182, 0.2);
      border-color: #00b4d8;
    }
    .service-card i {
      font-size: 56px;
      background: linear-gradient(135deg, #00b4d8 0%, #0077b6 100%);
      -webkit-background-clip: text;
      -webkit-text-fill-color: transparent;
      background-clip: text;
      margin-bottom: 20px;
      transition: transform 0.3s ease;
    }
    .service-card:hover i {
      transform: scale(1.2) rotate(10deg);
    }
    .service-card h3 {
      margin-bottom: 15px;
      color: #0077b6;
      font-size: 22px;
      font-weight: 600;
    }
    .service-card p {
      margin: 8px 0;
      font-size: 14px;
      color: #666;
    }
    .service-card p strong {
      color: #333;
      font-weight: 600;
    }
    .service-card button {
      margin-top: 20px;
      background: linear-gradient(135deg, #00b4d8 0%, #0077b6 100%);
      color: #fff;
      border: none;
      padding: 12px 28px;
      border-radius: 30px;
      cursor: pointer;
      transition: all 0.3s ease;
      font-weight: 600;
      font-size: 15px;
      box-shadow: 0 4px 15px rgba(0, 119, 182, 0.3);
    }
    .service-card button:hover {
      background: linear-gradient(135deg, #0077b6 0%, #023e8a 100%);
      transform: translateY(-2px);
      box-shadow: 0 6px 20px rgba(0, 119, 182, 0.4);
    }
    .contact {
      background: linear-gradient(135deg, #00b4d8 0%, #0077b6 100%);
      color: #fff;
      padding: 80px 20px;
      text-align: center;
      position: relative;
      overflow: hidden;
    }
    .contact::before {
      content: '';
      position: absolute;
      top: -50%;
      right: -10%;
      width: 300px;
      height: 300px;
      background: rgba(255,255,255,0.1);
      border-radius: 50%;
    }
    .contact::after {
      content: '';
      position: absolute;
      bottom: -30%;
      left: -5%;
      width: 250px;
      height: 250px;
      background: rgba(255,255,255,0.08);
      border-radius: 50%;
    }
    .contact h2 {
      margin-bottom: 30px;
      font-size: 32px;
      position: relative;
      z-index: 1;
      text-shadow: 2px 2px 4px rgba(0,0,0,0.2);
    }
    .contact p {
      margin: 15px 0;
      font-size: 18px;
      position: relative;
      z-index: 1;
      display: flex;
      align-items: center;
      justify-content: center;
      gap: 10px;
    }
    .contact p i {
      background: rgba(255,255,255,0.2);
      padding: 10px;
      border-radius: 50%;
      width: 45px;
      height: 45px;
      display: flex;
      align-items: center;
      justify-content: center;
    }
    .enquiry {
      background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
      padding: 80px 20px;
      text-align: center;
    }
    .enquiry h2 {
      margin-bottom: 35px;
      color: #0077b6;
      font-size: 32px;
      font-weight: 700;
      position: relative;
      display: inline-block;
    }
    .enquiry h2::after {
      content: '';
      position: absolute;
      bottom: -10px;
      left: 50%;
      transform: translateX(-50%);
      width: 80px;
      height: 4px;
      background: linear-gradient(135deg, #00b4d8 0%, #0077b6 100%);
      border-radius: 2px;
    }
    .enquiry form {
      max-width: 500px;
      margin: 0 auto;
      text-align: left;
      background: #fff;
      padding: 40px;
      border-radius: 20px;
      box-shadow: 0 10px 40px rgba(0,0,0,0.1);
    }
    .enquiry input, .enquiry select {
      width: 100%;
      padding: 15px;
      margin: 12px 0;
      border: 2px solid #e0e0e0;
      border-radius: 12px;
      font-size: 15px;
      font-family: 'Poppins', sans-serif;
      transition: all 0.3s ease;
      background: #fafafa;
    }
    .enquiry input:focus, .enquiry select:focus {
      outline: none;
      border-color: #00b4d8;
      box-shadow: 0 0 0 3px rgba(0, 180, 216, 0.1);
      background: #fff;
    }
    .enquiry button {
      background: linear-gradient(135deg, #00b4d8 0%, #0077b6 100%);
      color: #fff;
      border: none;
      padding: 16px 20px;
      border-radius: 30px;
      cursor: pointer;
      width: 100%;
      font-weight: 700;
      transition: all 0.3s ease;
      font-size: 16px;
      margin-top: 10px;
      box-shadow: 0 6px 20px rgba(0, 119, 182, 0.3);
      text-transform: uppercase;
      letter-spacing: 1px;
    }
    .enquiry button:hover {
      background: linear-gradient(135deg, #0077b6 0%, #023e8a 100%);
      transform: translateY(-2px);
      box-shadow: 0 8px 25px rgba(0, 119, 182, 0.4);
    }
    footer {
      background: linear-gradient(135deg, #1a1a2e 0%, #16213e 100%);
      color: #fff;
      text-align: center;
      padding: 40px 20px;
      font-size: 15px;
      box-shadow: 0 -4px 15px rgba(0,0,0,0.1);
    }
    footer p {
      margin: 10px 0;
    }
    footer .social-links {
      margin: 20px 0;
    }
    footer .social-links a {
      display: inline-flex;
      align-items: center;
      justify-content: center;
      width: 45px;
      height: 45px;
      background: rgba(255,255,255,0.1);
      border-radius: 50%;
      margin: 0 8px;
      color: #fff;
      text-decoration: none;
      transition: all 0.3s ease;
      font-size: 20px;
    }
    footer .social-links a:hover {
      background: #00b4d8;
      transform: translateY(-5px);
      box-shadow: 0 6px 20px rgba(0, 180, 216, 0.4);
    }
  </style>
</head>
<body>

  <!-- Top Navigation with Logo -->
  <nav class="top-nav">
    <div class="nav-container">
      <div class="logo-container">
        <div class="logo">
          <i class="fa fa-building"></i>
        </div>
        <div class="logo-text">Digital <span>Seva</span></div>
      </div>
      <div class="contact-info">
        <a href="tel:+919876543210" class="contact-item">
          <i class="fa fa-phone"></i>
          <span>+91 9876543210</span>
        </a>
        <a href="https://wa.me/919876543210" class="contact-item">
          <i class="fa fa-whatsapp"></i>
          <span>WhatsApp</span>
        </a>
      </div>
    </div>
  </nav>

  <header>
    <h1>Welcome to Digital Seva Center</h1>
    <p>Your One-Stop Solution for All Government Services</p>
  </header>

  <section class="banner">
    <h2>Your Trusted Document Service Center</h2>
    <p>Aadhaar • PAN Card • Driving License • Voter ID & More!</p>
    <button>Get Started Now</button>
  </section>

  <section class="services">
    <div class="service-card">
      <i class="fa fa-id-card"></i>
      <h3>Aadhaar Update</h3>
      <p><strong>Documents Required:</strong></p>
      <p>ID Proof, Address Proof</p>
      <p><strong>Charges:</strong> ₹100</p>
      <button>Book Service</button>
    </div>
    <div class="service-card">
      <i class="fa fa-credit-card"></i>
      <h3>New PAN Card</h3>
      <p><strong>Documents Required:</strong></p>
      <p>Aadhaar Card, Photo</p>
      <p><strong>Charges:</strong> ₹150</p>
      <button>Book Service</button>
    </div>
    <div class="service-card">
      <i class="fa fa-car"></i>
      <h3>Driving License Assistance</h3>
      <p><strong>Documents Required:</strong></p>
      <p>ID Proof, Address Proof</p>
      <p><strong>Charges:</strong> ₹300</p>
      <button>Book Service</button>
    </div>
    <div class="service-card">
      <i class="fa fa-users"></i>
      <h3>Voter ID Services</h3>
      <p><strong>Documents Required:</strong></p>
      <p>Aadhaar Card, Address Proof</p>
      <p><strong>Charges:</strong> ₹50</p>
      <button>Book Service</button>
    </div>
  </section>

  <section class="contact">
    <h2>Get in Touch</h2>
    <p><i class="fa fa-phone"></i> Phone: +91 9876543210</p>
    <p><i class="fa fa-envelope"></i> Email: info@gitalseva.com</p>
    <p><i class="fa fa-map-marker-alt"></i> Address: Main Market, City, India</p>
  </section>

  <section class="enquiry">
    <h2>Enquiry Form</h2>
    <form>
      <input type="text" placeholder="Your Name" required>
      <input type="text" placeholder="Mobile Number" required>
      <select required>
        <option value="">-- Select Service --</option>
        <option value="aadhaar">Aadhaar Update</option>
        <option value="pan">New PAN Card</option>
        <option value="license">Driving License Assistance</option>
        <option value="voter">Voter ID Services</option>
      </select>
      <input type="file" required>
      <button type="submit">Submit</button>
    </form>
  </section>

  <footer>
    <div class="social-links">
      <a href="#"><i class="fa fa-facebook-f"></i></a>
      <a href="#"><i class="fa fa-twitter"></i></a>
      <a href="#"><i class="fa fa-instagram"></i></a>
      <a href="#"><i class="fa fa-linkedin-in"></i></a>
    </div>
    <p>&copy; 2026 Digital Seva Center. All Rights Reserved.</p>
    <p>Making Government Services Accessible to All</p>
  </footer>

</body>
</html>