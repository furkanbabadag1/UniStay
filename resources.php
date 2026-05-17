<!DOCTYPE html>
<html lang="en">
<head>
  <?php include 'includes/head.php'; ?>
  <meta name="description" content="Contact UniStay Maribor and access helpful resources for student housing.">
  <title>Resources &amp; Contact - UniStay Maribor</title>
</head>
<body>
  <?php include 'includes/navbar.php'; ?>
  <main class="page-section py-5">
    <div class="container" style="max-width: 900px;">
      <hgroup class="mb-4">
        <h1 class="section-title">Resources &amp; Contact</h1>
        <p class="section-subtitle">Get in touch and find helpful information</p>
      </hgroup>
      <div class="row g-4">
        <!-- Contact Information -->
        <div class="col-12 col-md-6">
          <aside class="info-card h-100" id="contact-info">
            <div class="card-header">
              <h2 class="card-title h5 mb-1">Contact Information</h2>
              <p class="card-subtitle mb-0">Reach out for any inquiries</p>
            </div>
            <div class="card-body">
              <div class="contact-item">
                <i class="bi bi-envelope contact-icon"></i>
                <div>
                  <p class="contact-label mb-0">Email</p>
                  <p class="contact-value mb-0"><a href="mailto:contact@unistaymaribor.com">contact@unistaymaribor.com</a></p>
                </div>
              </div>
              <div class="contact-item mt-3">
                <i class="bi bi-linkedin contact-icon"></i>
                <div>
                  <p class="contact-label mb-0">LinkedIn</p>
                  <p class="contact-value mb-0">
                    <a href="https://linkedin.com/company/unistay-maribor" target="_blank" rel="noopener noreferrer">
                      UniStay Maribor <i class="bi bi-box-arrow-up-right" style="font-size:0.7rem;"></i>
                    </a>
                  </p>
                </div>
              </div>
              <div class="contact-item mt-3">
                <i class="bi bi-telephone contact-icon"></i>
                <div>
                  <p class="contact-label mb-0">Phone</p>
                  <p class="contact-value mb-0"><a href="tel:+38612345678">+386 1 234 5678</a></p>
                </div>
              </div>
            </div>
          </aside>
        </div>
        <!-- Quick Actions -->
        <div class="col-12 col-md-6">
          <aside class="info-card h-100" id="quick-actions">
            <div class="card-header">
              <h2 class="card-title h5 mb-1">Quick Actions</h2>
              <p class="card-subtitle mb-0">Easy access to common tasks</p>
            </div>
            <div class="card-body d-flex flex-column gap-3">
              <a href="mailto:contact@unistaymaribor.com" class="quick-action-btn"><i class="bi bi-envelope"></i> Send us an Email</a>
              <a href="https://linkedin.com/company/unistay-maribor" target="_blank" rel="noopener noreferrer" class="quick-action-btn"><i class="bi bi-linkedin"></i> Connect on LinkedIn</a>
              <a href="https://maps.google.com/?q=Slom%C5%A1kov+trg+15+Maribor" target="_blank" rel="noopener noreferrer" class="quick-action-btn"><i class="bi bi-geo-alt"></i> Get Directions</a>
            </div>
          </aside>
        </div>
        <!-- Helpful Resources -->
        <div class="col-12">
          <section class="info-card" id="helpful-resources">
            <div class="card-header">
              <h2 class="card-title h5 mb-1">Helpful Resources</h2>
              <p class="card-subtitle mb-0">Documents and guides for students</p>
            </div>
            <div class="card-body">
              <div class="row g-3">
                <div class="col-12 col-sm-6">
                  <article class="resource-tile d-flex gap-3">
                    <i class="bi bi-file-earmark-text resource-icon"></i>
                    <div>
                      <h3 class="resource-title h6">Student Housing Guide</h3>
                      <p class="resource-desc">Complete guide to finding and settling into student accommodation in Maribor</p>
                      <a href="#" class="resource-link">Download PDF <i class="bi bi-box-arrow-up-right"></i></a>
                    </div>
                  </article>
                </div>
                <div class="col-12 col-sm-6">
                  <article class="resource-tile d-flex gap-3">
                    <i class="bi bi-file-earmark-text resource-icon"></i>
                    <div>
                      <h3 class="resource-title h6">City Guide - Maribor</h3>
                      <p class="resource-desc">Everything you need to know about living in Maribor as a student</p>
                      <a href="#" class="resource-link">Download PDF <i class="bi bi-box-arrow-up-right"></i></a>
                    </div>
                  </article>
                </div>
                <div class="col-12 col-sm-6">
                  <article class="resource-tile d-flex gap-3">
                    <i class="bi bi-file-earmark-text resource-icon"></i>
                    <div>
                      <h3 class="resource-title h6">FAQs</h3>
                      <p class="resource-desc">Frequently asked questions about dormitories and registration</p>
                      <a href="#" class="resource-link">View FAQs <i class="bi bi-box-arrow-up-right"></i></a>
                    </div>
                  </article>
                </div>
                <div class="col-12 col-sm-6">
                  <article class="resource-tile d-flex gap-3">
                    <i class="bi bi-file-earmark-text resource-icon"></i>
                    <div>
                      <h3 class="resource-title h6">Emergency Contacts</h3>
                      <p class="resource-desc">Important phone numbers and emergency services in Maribor</p>
                      <a href="#" class="resource-link">View List <i class="bi bi-box-arrow-up-right"></i></a>
                    </div>
                  </article>
                </div>
              </div>
            </div>
          </section>
        </div>
      </div>
    </div>
  </main>
  <?php include 'includes/footer.php'; ?>
</body>
</html>
