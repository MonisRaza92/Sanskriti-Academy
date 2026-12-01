<?php if (!empty($landingFaqs)): ?>
<section class="landing-section pt-2" id="FAQ">
    <div class="container">
        <div class="text-center mb-4">
            <span class="badge badge-soft-muted mb-2">Support</span>
            <h2 class="section-heading">Frequently Asked Questions</h2>
            <p class="section-sub">Common questions about admissions, batches, and fees at <?= e(setting('institute_name', 'Sanskriti Academy')) ?>.</p>
        </div>

        <div class="row">
            <div class="col-12">
                <div class="accordion" id="faqAccordion">
                    <?php foreach ($landingFaqs as $idx => $faq):
                        $cid = 'faqItem' . (int)$faq['id'];
                        $isFirst = ($idx === 0);
                    ?>
                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button <?= $isFirst ? '' : 'collapsed' ?>" type="button" data-bs-toggle="collapse" data-bs-target="#<?= $cid ?>" aria-expanded="<?= $isFirst ? 'true' : 'false' ?>">
                                <?= e($faq['question']) ?>
                            </button>
                        </h2>
                        <div id="<?= $cid ?>" class="accordion-collapse collapse <?= $isFirst ? 'show' : '' ?>" data-bs-parent="#faqAccordion">
                            <div class="accordion-body"><?= nl2br(e($faq['answer'])) ?></div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </div>
</section>
<?php endif; ?>
