<?php
/**
 * About Us.
 *
 * @var array<string,mixed> $clinic
 * @var array<string,mixed> $doctor
 * @var array<int,array{heading:string,body:string}> $biography
 * @var array<int,string> $languages
 * @var array<int,array<string,mixed>> $testimonials
 */
?>

<?= component('page-hero', [
    'eyebrow'    => 'About Dr. Smriti Das',
    'heading'    => 'Dr. Smriti Das, BHMS, MD',
    'seoHeading' => 'Dr. Smriti Das — Classical Homoeopathy at Swasti Homoeo Clinic',
    'principles' => true,
    'lead'       => 'Homoeopathic physician at Swasti Homoeo Clinic, Garacharma, Sri Vijaya Puram (Port Blair).',
    'trail'      => [['name' => 'Home', 'url' => '/'], ['name' => 'About Us']],
]) ?>

<section class="section" id="doctor">
    <div class="container split">
        <div class="split__media" data-reveal>
            <div class="split__frame split__frame--portrait">
                <img src="<?= e(asset('assets/images/about/doctor-smriti-das.jpg')) ?>"
                     alt="Dr. Smriti Das, BHMS MD, Classical Homoeopathic Doctor at Swasti Homoeo Clinic, Garacharma"
                     width="700" height="1050" loading="lazy" decoding="async">
            </div>
            <div class="split__badge">
                <p class="split__badge-value"><?= e((string) $doctor['experience']) ?></p>
                <p class="split__badge-label">Homoeopathic Physician</p>
            </div>
        </div>

        <div class="split__text" data-reveal>
            <p class="eyebrow">The doctor</p>
            <h2 class="visually-hidden">About Dr. Smriti Das (BHMS, MD) — Background &amp; Qualifications</h2>
            <p class="section__title section__title--heading">About Dr. Smriti Das</p>
            <p class="section__title about-doctor__qualification"><?= e((string) $doctor['short_qualification']) ?></p>

            <ul class="tag-list">
                <?php foreach ((array) $doctor['qualifications'] as $qualification): ?>
                    <li class="tag"><?= icon('certificate', 'icon icon--xs', 14) ?> <?= e((string) $qualification) ?></li>
                <?php endforeach; ?>
            </ul>

            <div class="prose">
                <h3>Education and academic recognition</h3>
                <?php foreach ([
                    'Dr. Smriti Das is a homoeopathic physician with more than eight years of clinical experience. She completed her BHMS at D.N. De Homoeopathic Medical College & Hospital and her MD in Homeopathy at Mahesh Bhattacharya Homoeopathic Medical College & Hospital under the West Bengal University of Health Sciences.',
                    'In 2017, she received the Dr. Malati Allen Noble Award for academic excellence in homoeopathy.',
                ] as $paragraph): ?>
                    <p><?= e($paragraph) ?></p>
                <?php endforeach; ?>
            </div>

            <div class="about-award-gallery" data-hero-slides aria-label="Dr. Smriti Das receiving the Dr. Malati Allen Noble Award">
                <figure class="about-award-gallery__slide hero__slide is-active" aria-hidden="false">
                    <img src="<?= e(asset('assets/images/about/dr-smriti-malati-allen-award-medal.jpg')) ?>"
                         alt="Dr. Smriti Das receiving the Dr. Malati Allen Noble Award medal"
                         width="3216" height="2136" loading="lazy" decoding="async">
                    <figcaption>Receiving the Dr. Malati Allen Noble Award</figcaption>
                </figure>
                <figure class="about-award-gallery__slide hero__slide" aria-hidden="true">
                    <img src="<?= e(asset('assets/images/about/dr-smriti-malati-allen-award-certificate.jpg')) ?>"
                         alt="Dr. Smriti Das receiving her Dr. Malati Allen Noble Award certificate"
                         width="3216" height="2136" loading="lazy" decoding="async">
                    <figcaption>The award presentation</figcaption>
                </figure>
            </div>

            <h3 class="visually-hidden">Medical Registrations &amp; Academic Honors</h3>
            <h3 class="about__detail-heading">Professional registration and languages</h3>
            <div class="detail-grid">
                <div class="detail">
                    <p class="detail__label">Registration</p>
                    <p class="detail__value">Registered with the National Commission for Homoeopathy (NCH), National Register of Homoeopathy (NRH), registration no. NRH/0030897; also registered under the Central Council of Homoeopathy (CCH), CRH no. 149349.</p>
                </div>
                <div class="detail">
                    <p class="detail__label">Languages</p>
                    <p class="detail__value">English · Hindi · Bengali</p>
                </div>
            </div>

            <div class="split__actions">
                <a class="btn btn--primary" href="<?= e(url('/book-consultation')) ?>">Book with Dr. Das</a>
                <a class="btn btn--ghost" href="<?= e(url('/contact')) ?>">Clinic location and directions</a>
                <a class="btn btn--ghost" href="<?= e(tel_link()) ?>">Call <?= e(format_phone()) ?></a>
            </div>
        </div>
    </div>
</section>

<section class="visually-hidden" aria-label="Our Treatment Approach and Clinical Philosophy">
    <h2>Our Treatment Approach &amp; Clinical Philosophy</h2>
    <h3>What to Expect During Your Consultation</h3>
    <p>During your initial consultation at our Garacharma clinic, you can expect an attentive, unhurried experience that typically lasts 45 to 60 minutes. Unlike conventional appointments that often conclude with a hurried, two-minute prescription, classical homeopathy relies on a patient-centered approach. Through an in-depth case-taking process, we thoroughly examine your past medical history, daily lifestyle factors, emotional and mental state, and chronic symptom patterns.</p>
    <h3>Chronic Illnesses &amp; Individualised Care</h3>
    <p>This detailed dialogue is vital because genuine healing requires addressing the whole person rather than suppressing isolated complaints. By understanding how your physical and mental systems interact, we identify the root cause of your imbalances. This meticulous evaluation forms the foundation of your individualised treatment plan, ensuring that your prescribed remedy aligns precisely with your constitutional needs to stimulate lasting, natural recovery.</p>
</section>

<section class="section section--testimonials" id="testimonials">
    <div class="container">
        <header class="section__head" data-reveal>
            <p class="eyebrow">In their words</p>
            <h2 class="visually-hidden">Patient Experiences &amp; Clinical Outcomes</h2>
            <p class="section__title section__title--heading">Patient experiences</p>
        </header>

        <div class="testimonials">
            <div class="testimonials__track" data-testimonials>
                <?php foreach ($testimonials as $testimonial): ?>
                <figure class="testimonial" data-reveal>
                    <?= icon('quote', 'testimonial__quote-mark', 30) ?>
                    <blockquote class="testimonial__quote"><?= e($testimonial['quote']) ?></blockquote>
                    <figcaption class="testimonial__meta">
                        <?php $avatar = (string) ($testimonial['avatar'] ?? ''); ?>
                        <?php if (has_image($avatar)): ?>
                        <img class="testimonial__avatar" src="<?= e(asset($avatar)) ?>" width="108" height="108" loading="lazy" decoding="async" alt="<?= e($testimonial['name']) ?>">
                        <?php else: ?>
                        <span class="testimonial__avatar testimonial__avatar--initials" aria-hidden="true"><?= e(initials((string) $testimonial['name'])) ?></span>
                        <?php endif; ?>
                        <span>
                            <span class="testimonial__name"><?= e($testimonial['name']) ?></span>
                            <span class="testimonial__meta-line"><?= !empty($testimonial['source']) ? e((string) $testimonial['source']) : 'Verified patient' ?><?= ($testimonial['when'] ?? '') !== '' ? ' · ' . e((string) $testimonial['when']) : '' ?></span>
                        </span>
                        <?= stars((int) $testimonial['rating']) ?>
                    </figcaption>
                </figure>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</section>

