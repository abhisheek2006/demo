<?php
/**
 * Home page.
 *
 * @var array<string,string> $clinic
 * @var array<string,mixed> $doctor
 * @var array<int,array{icon:string,title:string,text:string}> $pillars
 * @var array<int,array<string,mixed>> $testimonials
 * @var array<int,array{question:string,answer:string}> $faqs
 */

$waBooking = whatsapp_link(
    "Hello {$clinic['name']}, I would like to book a homoeopathic consultation.\n"
    . "Name:\nPreferred day and time:\nMain problem:"
);
?>

<section class="hero" data-hero>
    <div class="hero__bg" aria-hidden="true"></div>
    <div class="container hero__inner">
        <div class="hero__text">
            <h1 class="hero__title">Homoeopathy Clinic <br>in <span>Sri Vijaya Puram</span></h1>

            <div class="hero-principles">
                <p class="hero-principles__eyebrow"><strong>TRUE HOMOEOPATHY</strong></p>
                <p class="hero-principles__promise"><em>Minimal Medicine.<br><strong>Maximum Results.</strong></em></p>
                <p class="hero-principles__single"><strong>Only Single-Constituent Medicines.</strong></p>
                <div class="hero-principles__standards" aria-label="Our medicine standards">
                    <span>No Patent Medicines.</span>
                    <span>No Combination Medicines.</span>
                    <span>No Syrups.</span>
                    <span>No Combination Drops.</span>
                </div>
                <p class="hero-principles__authentic"><strong><em>Authentic. Individualised Prescriptions.</em></strong></p>
                <p class="hero-principles__closing">Following the principles of <em>Classical Homoeopathy.</em></p>
            </div>

            <div class="hero__actions">
                <a class="btn btn--white btn--lg" href="<?= e(url('/book-consultation')) ?>">
                    Book a Consultation <?= icon('arrow-right', 'icon icon--xs', 18) ?>
                </a>
                <a class="btn btn--whatsapp btn--lg" href="<?= e($waBooking) ?>" rel="noopener nofollow" target="_blank" data-track="hero-whatsapp">
                    <?= icon('whatsapp', 'icon icon--xs', 18) ?> WhatsApp the clinic
                </a>
            </div>

        </div>

        <div class="hero__media">
            <div class="hero__figure">
                <?php
                $clinicPhotos = [
                    ['file' => 'clinic-room-2.jpg', 'alt' => 'Swasti Homoeo Clinic entrance decorated with yellow flower garlands'],
                    ['file' => 'clinic-room.jpg', 'alt' => 'Consultation room at Swasti Homoeo Clinic in Garacharma'],
                    ['file' => 'clinic-room-3.jpg', 'alt' => 'Reception and patient waiting area at Swasti Homoeo Clinic in Garacharma, Sri Vijaya Puram'],
                    ['file' => 'clinic-room-5.jpg', 'alt' => 'Clinic interior and waiting area at Swasti Homoeo Clinic'],
                ];
                ?>
                <div class="hero__slides" data-hero-slides>
                    <?php foreach ($clinicPhotos as $index => $photo): ?>
                    <img class="hero__slide<?= $index === 0 ? ' is-active' : '' ?>"
                         src="<?= e(image_url('/assets/images/hero/' . $photo['file'])) ?>"
                         alt="<?= e($photo['alt']) ?>" width="1600" height="900" decoding="async"
                         aria-hidden="<?= $index === 0 ? 'false' : 'true' ?>"<?= $index === 0 ? ' fetchpriority="high"' : '' ?>>
                    <?php endforeach; ?>
                </div>
                <div class="hero__caption">
                    <p class="hero__caption-title">Treatment that respects your body’s own healing</p>
                </div>
            </div>

            <div class="hero__card">
                <div class="hero__card-row">
                    <span class="hero__card-icon"><?= icon('phone', 'icon icon--sm', 20) ?></span>
                    <div>
                        <p class="hero__card-label">Call the clinic</p>
                        <a class="hero__card-value" href="<?= e(tel_link()) ?>"><?= e(format_phone()) ?></a>
                    </div>
                </div>
                <div class="hero__card-row">
                    <span class="hero__card-icon"><?= icon('pin', 'icon icon--sm', 20) ?></span>
                    <div>
                        <p class="hero__card-label">Clinic address</p>
                        <p class="hero__card-value hero__card-value--sm"><?= e($clinic['address'] ?? '') ?></p>
                    </div>
                </div>
                <div class="hero__card-row">
                    <span class="hero__card-icon"><?= icon('clock-open', 'icon icon--sm', 20) ?></span>
                    <div>
                        <p class="hero__card-label">OPD timings</p>
                        <p class="hero__card-value hero__card-value--sm">Mon–Sat 9 AM–12:30 PM and 4:30–7:30 PM · Sun closed</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="hero__wave" aria-hidden="true"></div>
</section>

<section class="section section--about">
    <div class="container split">
        <div class="split__media" data-reveal>
            <div class="split__frame">
                <img src="<?= e(image_url('/assets/images/about/doctor-smriti-das.jpg')) ?>"
                     alt="<?= e($doctor['image_alt'] ?? 'Dr. Smriti Das') ?>"
                     width="700" height="1050" loading="lazy" decoding="async">
            </div>
            <div class="split__badge">
                <p class="split__badge-value"><?= e($doctor['name'] ?? 'Dr. Smriti Das') ?></p>
                <p class="split__badge-label"><?= e($doctor['short_qualification'] ?? 'BHMS, MD (WBUHS)') ?></p>
            </div>
        </div>

        <div class="split__text" data-reveal>
            <p class="eyebrow">About the clinic</p>
            <h2 class="section__title">Classical Homoeopathy Care in Sri Vijaya Puram (Port Blair)</h2>
            <h3 class="visually-hidden">Consultation with Dr. Smriti Das (BHMS, MD)</h3>
            <p class="section__lead">
                <?= e(\App\Content\Clinic::intro()) ?>
            </p>

            <div class="split__actions">
                <a class="btn btn--primary" href="<?= e(url('/about-us')) ?>">Read about the doctor <?= icon('arrow-right', 'icon icon--xs', 16) ?></a>
                <a class="btn btn--ghost" href="<?= e(url('/book-consultation')) ?>">Book a consultation</a>
            </div>
        </div>
    </div>
</section>

<section class="visually-hidden" aria-label="Clinical Focus and Areas of Care">
    <h2>Conditions Treated Through Classical Prescriptions</h2>
    <h3>Clinical Focus &amp; Areas of Care</h3>
    <h3>Skin, Allergies &amp; Chronic Conditions</h3>
    <p>Addressing deep-seated health concerns requires targeted, root-cause interventions. In the realm of chronic dermatological care, comprehensive protocols successfully manage stubborn conditions such as eczema, seborrheic dermatitis, and persistent skin allergies without relying on suppressive topical steroids. Similarly, respiratory and seasonal illnesses—including recurring coughs, chronic bronchitis, and allergic rhinitis—are treated by strengthening internal vitality and reducing systemic hypersensitivity rather than merely masking acute flare-ups.</p>
    <h3>Pediatric &amp; Family Consultations</h3>
    <p>Beyond respiratory and skin health, modern well-being demands proactive lifestyle and metabolic support. Evidence-informed therapeutic strategies effectively address functional digestive disorders, hormonal irregularities, and stress-induced physical complaints that disrupt daily life. As a trusted homeopathy health care provider in Andaman, the clinic remains anchored in the disciplined methodology of classical homoeopathy. Care never follows a generalized template; instead, every patient receives a precisely evaluated, individualised prescription tailored to their unique constitutional, emotional, and physical profile.</p>
    <p>Central to this clinical standard is the commitment to pure classical dispensing. Every single-remedy formulation is prepared and dispensed directly from the clinic’s dedicated in-house pharmacy. By avoiding complex mixtures and maintaining strict pharmaceutical standards, each remedy delivers optimal therapeutic potency, ensuring gentle, safe, and sustainable healing for patients seeking lasting relief from chronic ailments.</p>
</section>

<section class="section section--testimonials">
    <div class="container">
        <header class="section__head">
            <p class="eyebrow">Patient experiences</p>
            <h2 class="section__title">Patient Experiences &amp; Clinical Results</h2>
        </header>

        <div class="testimonials">
            <div class="testimonials__track" data-testimonials>
            <?php foreach ($testimonials as $testimonial): ?>
            <figure class="testimonial">
                <?= icon('quote', 'testimonial__quote-mark', 34) ?>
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
                        <span class="testimonial__meta-line">Verified patient<?= ($testimonial['when'] ?? '') !== '' ? ' · ' . e((string) $testimonial['when']) : '' ?></span>
                    </span>
                    <?= stars((int) $testimonial['rating']) ?>
                </figcaption>
            </figure>
            <?php endforeach; ?>
            </div>
        </div>

        <p class="section__more">
            <a class="btn btn--ghost" href="<?= e(url('/about-us#testimonials')) ?>">More about our patients</a>
        </p>
    </div>
</section>


<section class="section section--faq section--soft">
    <div class="container container--narrow">
        <header class="section__head" data-reveal>
            <h2 class="section__title">Frequently Asked Questions</h2>
        </header>

        <?= component('faq-accordion', [
            'grouped' => ['Common questions' => $faqs],
            'id' => 'home-faq',
            'hideGroupTitles' => true,
        ]) ?>

        <p class="section__more">
            <a class="btn btn--outline" href="<?= e(url('/faq')) ?>">Read all <?= count(\App\Content\FaqData::all()) ?> questions</a>
        </p>
    </div>
</section>

