<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>FAQs - StepUp Score</title>

  <!-- Bootstrap CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

  <!-- Font Awesome Icons -->
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">

  <style>
    body {
      font-family: 'Segoe UI', sans-serif;
      background-color: #f8f9fa;
      color: #333;
    }

    .faq-header {
      background: linear-gradient(135deg, #00c9a7, #007bff);
      color: white;
      padding: 80px 0;
      text-align: center;
    }

    .faq-header h1 {
      font-weight: 700;
      font-size: 42px;
    }

    .accordion-button {
      font-weight: 600;
      font-size: 17px;
      transition: all 0.3s ease;
    }

    .accordion-button:focus {
      box-shadow: none;
      border-color: #00c9a7;
    }

    .accordion-button:not(.collapsed) {
      color: #00c9a7;
      background-color: #e8fafa;
    }

    .accordion-body {
      font-size: 15px;
      color: #555;
    }

    .accordion-item {
      border-radius: 8px;
      overflow: hidden;
      margin-bottom: 15px;
      border: 1px solid #ddd;
      background-color: white;
    }

    .faq-icon {
      color: #00c9a7;
      margin-right: 10px;
    }

    footer {
      background-color: #222;
      color: #aaa;
      padding: 20px 0;
      text-align: center;
      margin-top: 60px;
    }
  </style>
</head>
<body>

  <!-- FAQ Header -->
  <section class="faq-header">
    <div class="container">
      <h1>Frequently Asked Questions</h1>
      <p class="lead">Everything you need to know before joining as a DSA Partner</p>
    </div>
  </section>

  <!-- FAQ Section -->
  <section class="py-5">
    <div class="container">
      <div class="accordion" id="faqAccordion">

        <!-- FAQ 1 -->
        <div class="accordion-item">
          <h2 class="accordion-header" id="faqOne">
            <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#collapseOne">
              <i class="fas fa-user-check faq-icon"></i> Who can become a partner?
            </button>
          </h2>
          <div id="collapseOne" class="accordion-collapse collapse show" data-bs-parent="#faqAccordion">
            <div class="accordion-body">
              Anyone with an interest in financial services and growth potential can become a partner.
            </div>
          </div>
        </div>

        <!-- FAQ 2 -->
        <div class="accordion-item">
          <h2 class="accordion-header" id="faqTwo">
            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseTwo">
              <i class="fas fa-file-alt faq-icon"></i> What documents are required?
            </button>
          </h2>
          <div id="collapseTwo" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
            <div class="accordion-body">
              PAN Card, Aadhaar Card (or GST Certificate for firms), and contact number.
            </div>
          </div>
        </div>

        <!-- FAQ 3 -->
        <div class="accordion-item">
          <h2 class="accordion-header" id="faqThree">
            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseThree">
              <i class="fas fa-id-badge faq-icon"></i> What is the eligibility criteria?
            </button>
          </h2>
          <div id="collapseThree" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
            <div class="accordion-body">
              You must be over 25 years old, an Indian citizen, and no specific educational background is required.
            </div>
          </div>
        </div>

        <!-- FAQ 4 -->
        <div class="accordion-item">
          <h2 class="accordion-header" id="faqFour">
            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseFour">
              <i class="fas fa-clipboard-check faq-icon"></i> How does registration work?
            </button>
          </h2>
          <div id="collapseFour" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
            <div class="accordion-body">
              Apply online, expect a call from our team, attend a meeting, and sign the agreement to begin.
            </div>
          </div>
        </div>

        <!-- FAQ 5 -->
        <div class="accordion-item">
          <h2 class="accordion-header" id="faqFive">
            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseFive">
              <i class="fas fa-star faq-icon"></i> What benefits do I get?
            </button>
          </h2>
          <div id="collapseFive" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
            <div class="accordion-body">
              Unlimited earnings, training, support, access to loan and insurance products, and much more.
            </div>
          </div>
        </div>

      </div>
    </div>
  </section>

  <!-- Footer -->
  <footer>
    &copy; 2025 StepUp Score. All Rights Reserved.
  </footer>

  <!-- Bootstrap Bundle JS -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
