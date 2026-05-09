<?php
include 'header.php';
require './includes/DB.php'; // adjust path if DB.php is elsewhere
$data = include 'siteControllers/fetch.php';
$all_faqs = $data['all_faqs'];

?>

<!-- ===============================
   Blog Hero Section
================================ -->
<section class="blog-hero-section d-flex align-items-center justify-content-center text-center">
  <div class="container">
    <h1 class="blog-hero-title">Frequently Asked Questions</h1>
  </div>
  <!-- floating shapes for design -->
  <div class="floating-shape shape-1"></div>
  <div class="floating-shape shape-2"></div>
  <div class="floating-shape shape-3"></div>

          <!-- Bootstrap Accordion -->
        <!-- <div class="accordion accordion-flush" id="faqAccordion">
          <?php //if (!empty($all_faqs)): ?>
            <?php //foreach ($all_faqs as $index => $faq): ?>
              <div class="accordion-item bg-transparent border-bottom border-light">
                <h2 class="accordion-header" id="faqHeading<?php //echo $index ?>">
                  <button
                    class="accordion-button <?php //echo $index !== 0 ? 'collapsed' : '' ?> bg-transparent  fw-semibold"
                    type="button"
                    data-bs-toggle="collapse"
                    data-bs-target="#faqCollapse<?php //echo $index ?>"
                    aria-expanded="<?php //echo $index === 0 ? 'true' : 'false' ?>"
                    aria-controls="faqCollapse<?php //echo $index ?>">
                    <?php //echo //htmlspecialchars($faq['question']) ?>
                  </button>
                </h2>
                <div
                  id="faqCollapse<?php //echo $index ?>"
                  class="accordion-collapse collapse <?php //echo $index === 0 ? 'show' : '' ?>"
                  aria-labelledby="faqHeading<?php //echo $index ?>"
                  data-bs-parent="#faqAccordion">
                  <div class="accordion-body ">
                    <?php //echo htmlspecialchars($faq['answer']) ?>
                  </div>
                </div>
              </div>
            <?php //endforeach; ?>
          <?php //else: ?>
            <p class="text-black-50">No FAQs available at the moment.</p>
          <?php //endif; ?>
        </div> -->
</section>

<!-- FAQs Section -->
<section id="faqs" class="py-5 ">
  <h2 class="fw-bold mb-4 text-center">Frequently Asked Questions</h2>
  <div class="container">
    <div class="row align-items-center g-5">

      <!-- Text -->
      <div class=" text-center text-md-start">

        <!-- Bootstrap Accordion -->
        <div class="accordion accordion-flush" id="faqAccordion">
          <?php if (!empty($all_faqs)): ?>
            <?php foreach ($all_faqs as $index => $faq): ?>
              <div class="accordion-item bg-transparent border-bottom border-light">
                <h2 class="accordion-header" id="faqHeading<?= $index ?>">
                  <button
                    class="accordion-button <?= $index !== 0 ? 'collapsed' : '' ?> bg-transparent  fw-semibold"
                    type="button"
                    data-bs-toggle="collapse"
                    data-bs-target="#faqCollapse<?= $index ?>"
                    aria-expanded="<?= $index === 0 ? 'true' : 'false' ?>"
                    aria-controls="faqCollapse<?= $index ?>">
                    <?= htmlspecialchars($faq['question']) ?>
                  </button>
                </h2>
                <div
                  id="faqCollapse<?= $index ?>"
                  class="accordion-collapse collapse <?= $index === 0 ? 'show' : '' ?>"
                  aria-labelledby="faqHeading<?= $index ?>"
                  data-bs-parent="#faqAccordion">
                  <div class="accordion-body ">
                    <?= htmlspecialchars($faq['answer']) ?>
                  </div>
                </div>
              </div>
            <?php endforeach; ?>
          <?php else: ?>
            <p class="text-black-50">No FAQs available at the moment.</p>
          <?php endif; ?>
        </div>


      </div>
    </div>
  </div>
</section>


<?php include 'footer.php'; ?>
