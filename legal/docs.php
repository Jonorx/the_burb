<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Terms, Privacy Policy & Cookies Policy</title>
  <link rel="stylesheet" href="assets/bootstrap/css/bootstrap.css" />
  <link rel="stylesheet" href="assets/fontawesome/css/all.min.css" />
  <style>
    body {
      font-family: "Showcase Sans Mini", sans-serif;
      background: linear-gradient(135deg, #020817 0%, #0f172a 100%);
      color: #f8fafc;
      min-height: 100vh;
    }
    h2 {
      color: #bb86fc;
      font-weight: 600;
      margin-bottom: 1rem;
    }
    p {
      color: #d1d5db;
    }
    ul li {
      margin-bottom: 0.5rem;
      color: #e5e7eb;
    }
    .policy-card {
      background-color: #111827;
      border-radius: 15px;
      padding: 2rem;
      margin-bottom: 2rem;
      box-shadow: 0 8px 20px rgba(0,0,0,0.6);
      transition: transform 0.3s ease, box-shadow 0.3s ease;
    }
    .policy-card:hover {
      transform: translateY(-5px);
      box-shadow: 0 12px 25px rgba(0,0,0,0.8);
    }
    .policy-icon {
      font-size: 2rem;
      color: #03dac6;
      margin-right: 10px;
    }
    .last-updated {
      text-align: center;
      margin-top: 2rem;
      font-size: 0.9rem;
      color: #9ca3af;
    }
    a {
      color: #03dac6;
      text-decoration: none;
    }
    a:hover {
      text-decoration: underline;
    }
  </style>
</head>
<body>
  <div class="container py-5">
    <div class="text-center mb-5">
      <h1 class="fw-bold text-light">📜 Our Policies</h1>
      <p class="text-secondary">Understand how we protect your rights, privacy, and browsing experience.</p>
    </div>

    <div class="row justify-content-center">
      <div class="col-md-8">
        <!-- Terms of Service -->
        <div class="policy-card">
          <h2><i class="fa-solid fa-scale-balanced policy-icon"></i> Terms of Service</h2>
          <p>By accessing and using this website, you agree to comply with these terms and conditions.</p>
          <ul>
            <li>You must be at least 16 years old to use this service</li>
            <li>The content shared on this platform is solely based on the opinions of the writer and does not reflect the opinions of Burb</li>
            <li>You agree not to misuse our services or help anyone else do so</li>
            <li>We reserve the right to modify or terminate services at any time</li>
          </ul>
        </div>

        <!-- Privacy Policy -->
        <div class="policy-card">
          <h2><i class="fa-solid fa-user-shield policy-icon"></i> Privacy Policy</h2>
          <p>We respect your privacy and are committed to protecting your personal data.</p>
          <ul>
            <li>We collect basic information when you visit our website</li>
            <li>Your data is securely stored and never shared with third parties</li>
            <li>You can request access to your personal data at any time</li>
          </ul>
        </div>

        <!-- Cookies Policy -->
        <div class="policy-card">
          <h2><i class="fa-solid fa-cookie-bite policy-icon"></i> Cookies Policy</h2>
          <p>We use cookies to enhance your browsing experience.</p>
          <ul>
            <li>Essential cookies are necessary for website functionality</li>
            <li>Analytics cookies help us improve our services</li>
            <li>You can disable cookies in your browser settings</li>
          </ul>
        </div>

        <!-- Last Updated -->
        <div class="last-updated">
          <p>Last updated: <?php echo date('F d, Y'); ?></p>
        </div>
      </div>
    </div>
  </div>

  <script src="assets/bootstrap/js/bootstrap.bundle.js"></script>
</body>
</html>
