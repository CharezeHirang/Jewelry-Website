<!DOCTYPE html>
<html lang="en">
<head>

  <title>About Elare Artisan Jewelry</title>
  <!-- Bootstrap CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700&family=Montserrat:wght@400;600&display=swap" rel="stylesheet">
  <style>
    body {
      background: linear-gradient(135deg, #f8f6f3 0%, #e6e1d9 100%);
      font-family: 'Montserrat', Arial, sans-serif;
      color: #2a275f;
      overflow-x: hidden;
    }
    .card {
      background: rgba(255,255,255,0.98);
      border-radius: 24px;
      box-shadow: 0 8px 32px rgba(44, 37, 95, 0.18);
      border: none;
      padding: 2.5rem 2rem;
      opacity: 0;
      transform: translateY(40px);
      animation: fadeSlideIn 1.2s cubic-bezier(.77,0,.18,1) 0.2s forwards;
    }
    @keyframes fadeSlideIn {
      to {
        opacity: 1;
        transform: translateY(0);
      }
    }
    .display-5 {
      font-family: 'Playfair Display', serif;
      color: #bfa46d;
      letter-spacing: 1px;
      text-shadow: 0 2px 8px rgba(191,164,109,0.08);
      position: relative;
      overflow: hidden;
    }
    .display-5::after {
      content: "";
      display: block;
      width: 0;
      height: 3px;
      background: linear-gradient(90deg, #bfa46d 60%, #e6e1d9 100%);
      margin: 0.5rem auto 0;
      border-radius: 2px;
      transition: width 0.7s cubic-bezier(.77,0,.18,1);
      animation: underlineGrow 1.2s 0.7s forwards;
    }
    @keyframes underlineGrow {
      to { width: 80px; }
    }
    .lead {
      font-family: 'Montserrat', sans-serif;
      color: #bfa46d;
      font-size: 1.25rem;
      font-weight: 600;
      opacity: 0;
      transform: translateY(20px);
      animation: fadeUp 0.8s 0.7s forwards;
    }
    .highlight {
      color: #bfa46d;
      font-family: 'Playfair Display', serif;
      font-size: 1.15em;
    }
    .text-info {
      color: #bfa46d !important;
      font-family: 'Playfair Display', serif;
      font-size: 1.35rem;
      font-weight: 700;
      position: relative;
      opacity: 0;
      transform: translateY(20px);
      animation: fadeUp 0.8s 1.1s forwards;
    }
    .text-info + p {
      opacity: 0;
      transform: translateY(20px);
      animation: fadeUp 0.8s 1.3s forwards;
    }
    @keyframes fadeUp {
      to {
        opacity: 1;
        transform: translateY(0);
      }
    }
    .list-group-item {
      border: none;
      background: transparent;
      color: #2a275f;
      font-size: 1.07rem;
      font-family: 'Montserrat', sans-serif;
      padding-left: 0;
      padding-right: 0;
      opacity: 0;
      transform: translateX(-30px);
      transition: background 0.3s, color 0.3s;
    }
    .list-group-item strong {
      color: #bfa46d;
      font-family: 'Playfair Display', serif;
      font-weight: 700;
    }
    .list-group-item:hover {
      background: #f8f6f3;
      color: #bfa46d;
      cursor: pointer;
      transform: scale(1.02);
    }
    .footer {
      border-top: 1px solid #e6e1d9;
      margin-top: 2.5rem;
      padding-top: 1.2rem;
      opacity: 0;
      animation: fadeInFooter 1s 2.2s forwards;
    }
    .footer p {
      color: #bfa46d;
      font-family: 'Playfair Display', serif;
      font-size: 1.15rem;
      letter-spacing: 0.5px;
    }
    @keyframes fadeInFooter {
      to { opacity: 1; }
    }
    @media (max-width: 768px) {
      .card { padding: 1.2rem 0.5rem; }
      .display-5 { font-size: 2rem; }
    }
  </style>
</head>
<body>
  <div class="container py-5">
    <div class="row justify-content-center">
      <div class="col-lg-9">
        <div class="card shadow-lg border-0">
          <div class="card-body">
            <h1 class="display-5 fw-bold text-center mb-4">About Us</h1>
            <p class="lead text-center mb-4"><span class="highlight">Welcome to Elare Artisan Jewelry</span> – Where Every Piece Tells a Story</p>
            <p class="mb-3">At <span class="highlight">Elare</span>, jewelry is more than an accessory – it's an expression of identity, passion, and artistry. Our mission is to offer handcrafted, meaningful pieces that celebrate individuality and timeless beauty. Whether you seek a subtle accent or a bold statement, Elare Artisan Jewelry is your destination for authentic, handcrafted elegance.</p>
            <h2 class="mt-4 text-info">Our Goal: Craftsmanship Meets Meaning</h2>
            <p class="mb-3">Elare is dedicated to bringing you exceptional artisan jewelry made with heart and purpose. We work closely with skilled local artisans to ensure each creation reflects meticulous craftsmanship and artistic passion. Our goal is to create wearable art that connects, empowers, and inspires – all while staying accessible and authentic.</p>
            <h2 class="mt-4 text-info">Why Choose Elare Artisan Jewelry?</h2>
            <ul class="list-group list-group-flush mb-4" id="animated-list">
              <li class="list-group-item"><strong>Handmade Elegance:</strong> Every piece is carefully crafted by artisans, making each design unique and full of character.</li>
              <li class="list-group-item"><strong>Authenticity &amp; Quality:</strong> We use quality materials and traditional techniques to ensure durability and beauty in every item.</li>
              <li class="list-group-item"><strong>Meaningful Designs:</strong> Our collections are inspired by nature, culture, and stories – perfect for gifting or personal expression.</li>
              <li class="list-group-item"><strong>Support Local Artisans:</strong> By choosing Elare, you support the craft of local Filipino artisans and help preserve traditional jewelry-making techniques.</li>
              <li class="list-group-item"><strong>Secure &amp; Convenient Shopping:</strong> Shop with peace of mind through our safe and user-friendly online store.</li>
            </ul>
            <!-- Shop Now Button Area -->
            <div class="text-center my-4"></div>
              <a href="user_dashboard.php" class="btn btn-lg btn-warning px-5 py-2 fw-bold" style="background-color:#bfa46d; border:none; color:#fff; font-family:'Montserrat',sans-serif; letter-spacing:1px;">
                Shop Now
              </a>
            </div>
            <div class="footer text-center mt-4">
              <p class="fw-semibold">Elare Artisan Jewelry – Handcrafted with Heart, Worn with Pride.</p>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
  <!-- Bootstrap JS -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
  <script>
    // Animate list items in sequence
    document.addEventListener('DOMContentLoaded', function() {
      const items = document.querySelectorAll('#animated-list .list-group-item');
      items.forEach((item, i) => {
        setTimeout(() => {
          item.style.opacity = '1';
          item.style.transform = 'translateX(0)';
        }, 1700 + i * 180);
      });
    });
  </script>
</body>
</html>
