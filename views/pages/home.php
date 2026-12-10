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

<section class="visually-hidden" aria-label="Conditions Treated at Swasti Homoeo Clinic">
    <h2>Conditions &amp; Troubles Addressed at Swasti Homoeo Clinic</h2>
    <p>At Swasti Homoeo Clinic, homoeopathic care is focused on gently activating the body’s natural healing capacity with minimal medication, aiming to support safe, lasting, and timely recovery. Because every patient responds differently depending on the nature and duration of their condition, treatment plans are individualized through comprehensive symptom evaluation and overall health history.</p>

    <h3>Respiratory Troubles</h3>
    <ul>
        <li>Allergic Rhinitis (hay fever / nasal allergy)</li>
        <li>Pharyngitis (sore throat)</li>
        <li>Laryngitis (voice box inflammation / hoarseness)</li>
        <li>Allergic Cough</li>
        <li>Recurrent Tonsillitis (repeated tonsil infections)</li>
        <li>Chronic Sinusitis (long-term sinus inflammation and congestion)</li>
        <li>Allergic Bronchitis</li>
        <li>Asthma (chronic airway narrowing and breathing difficulty)</li>
        <li>Chronic Bronchitis (persistent bronchial inflammation with cough)</li>
    </ul>

    <h3>Pediatric / Children’s Conditions</h3>
    <ul>
        <li>Recurrent Viral Infections (frequent viral fevers and colds)</li>
        <li>Low Immunity in Children</li>
        <li>Paediatric Cough and Cold</li>
        <li>Pharyngitis (painful throat inflammation)</li>
        <li>Tonsillitis (inflamed or infected tonsils)</li>
        <li>Growing Pains (aching legs or muscles during growth)</li>
        <li>Stomach Pain and Cramps (abdominal aches and spasms)</li>
        <li>Motion / Bowel Irregularities (irregular stool habits)</li>
        <li>Worm Infestation (intestinal worms)</li>
        <li>ADHD (attention-deficit/hyperactivity disorder)</li>
        <li>Nocturnal Enuresis (bed-wetting)</li>
        <li>Ear Infection</li>
        <li>Eye Allergy (redness, itchiness, watering)</li>
        <li>Toothache and Tooth Sensitivity</li>
        <li>Lymphadenitis, Axillary Lymphadenitis, and Abdominal Lymphadenitis (swollen or tender lymph glands in the neck, underarm, or abdomen)</li>
    </ul>

    <h3>Digestive Disorders</h3>
    <ul>
        <li>Acute Gastroenteritis (food poisoning / sudden stomach and intestinal infection)</li>
        <li>Stomatitis and Aphthae (mouth lining inflammation and canker sores / painful mouth ulcers)</li>
        <li>GERD (gastroesophageal reflux disease / chronic acid reflux)</li>
        <li>Acid Reflux (heartburn and stomach acid regurgitation)</li>
        <li>IBS (irritable bowel syndrome / sensitive gut with cramps and altered bowel habits)</li>
        <li>Chronic Diarrhea (long-standing loose stools)</li>
        <li>Gastritis (stomach lining inflammation)</li>
        <li>Duodenitis (inflammation of the upper small intestine)</li>
        <li>Dyspepsia (indigestion and upper abdominal discomfort)</li>
        <li>Gallbladder Cholesterolosis (cholesterol buildup in the gallbladder wall)</li>
        <li>Gallbladder Cholelithiasis (gallstones)</li>
        <li>Anal Fissure (small painful tear in the anal lining)</li>
        <li>Hemorrhoids (piles / swollen rectal veins)</li>
    </ul>

    <h3>Female Health</h3>
    <ul>
        <li>PCOD and PCOS (polycystic ovarian disease / syndrome)</li>
        <li>Endometriosis (painful uterine-like tissue growth outside the uterus)</li>
        <li>Dysmenorrhea (painful periods / menstrual cramps)</li>
        <li>Uterine Fibroids (growths in the uterus)</li>
        <li>Fibroadenoma of Breast (breast lump)</li>
        <li>Menorrhagia (abnormally heavy menstrual bleeding)</li>
        <li>Metrorrhagia (irregular heavy bleeding)</li>
        <li>Menopausal Syndrome (hot flashes, mood shifts, and symptoms around menopause)</li>
        <li>DUB (dysfunctional uterine bleeding / irregular hormonal bleeding)</li>
        <li>PID (pelvic inflammatory disease / infection of female reproductive organs)</li>
        <li>Candidal Infection / Candidiasis (vaginal yeast / fungal infection)</li>
        <li>Leucorrhea (abnormal white or yellowish vaginal discharge)</li>
        <li>Vaginosis / Bacterial Vaginosis (vaginal bacterial imbalance with discharge and odour)</li>
    </ul>

    <h3>Skin Conditions</h3>
    <ul>
        <li>Skin Rashes</li>
        <li>Acne (pimples)</li>
        <li>Abscess (boils / localized pus-filled skin infections)</li>
        <li>Intertrigo (moist skin-fold rash)</li>
        <li>Viral Warts</li>
        <li>Urticaria and Dermatographia (hives, wheals, and skin writing)</li>
        <li>Contact Dermatitis and Irritant Dermatitis (itchy allergic or irritant skin rash)</li>
        <li>Dermatophytosis (tinea / fungal ringworm infection)</li>
        <li>Pemphigus (skin blistering)</li>
        <li>Pompholyx (small itchy blisters on hands and feet)</li>
        <li>Lichen Planus (itchy, flat-topped purplish skin or mouth bumps)</li>
        <li>Sebaceous Cysts (harmless fluid- or oil-filled bumps under the skin)</li>
    </ul>

    <h3>Infectious Diseases</h3>
    <ul>
        <li>Herpes Simplex (HSV / cold sores or painful skin blisters)</li>
    </ul>

    <h3>Musculoskeletal Disorders</h3>
    <ul>
        <li>Fibromyalgia (widespread body pain and fatigue)</li>
        <li>Synovitis (joint lining inflammation and swelling)</li>
        <li>Tendinitis (tendon inflammation and movement pain)</li>
        <li>Bursitis (inflammation of fluid-filled sacs cushioning joints)</li>
        <li>Osteoarthritis</li>
    </ul>

    <h3>Neurological Conditions</h3>
    <ul>
        <li>Neuralgia (nerve pain, tingling, numbness)</li>
        <li>Migraine (throbbing one-sided headache often with nausea or light sensitivity)</li>
        <li>Peripheral Neuritis (peripheral nerve inflammation causing tingling, numbness, or burning pain in hands and feet)</li>
        <li>Sciatica and Low Back Pain (radiating lower back and leg nerve pain)</li>
    </ul>

    <h3>Urological Disorders</h3>
    <ul>
        <li>UTI (urinary tract infection)</li>
        <li>Cystitis (urinary bladder inflammation)</li>
        <li>Dysuria (painful or burning urination)</li>
        <li>BPH (benign prostatic hyperplasia)</li>
        <li>Renal Stone (kidney stone)</li>
    </ul>

    <h3>Metabolic &amp; General Conditions</h3>
    <ul>
        <li>Myalgia (muscle pain and soreness)</li>
        <li>Paronychia (nail fold infection near fingernails or toenails)</li>
        <li>Hyperhidrosis (excessive sweating)</li>
        <li>Hypertension</li>
        <li>Diabetes</li>
    </ul>

    <p>Swasti Homoeo Clinic, homoeopathy clinic Sri Vijaya Puram, homoeopathy clinic Port Blair, Garacharma, allergic rhinitis, hay fever, nasal allergy, pharyngitis, sore throat, laryngitis, voice box inflammation, hoarseness, allergic cough, recurrent tonsillitis, repeated tonsil infections, chronic sinusitis, long term sinus inflammation, sinus congestion, allergic bronchitis, asthma, chronic airway narrowing, breathing difficulty, chronic bronchitis, persistent bronchial inflammation with cough, recurrent viral infections, frequent viral fevers and colds, low immunity in children, paediatric cough and cold, painful throat inflammation, tonsillitis, inflamed tonsils, infected tonsils, growing pains, aching legs or muscles during growth, stomach pain and cramps, abdominal aches and spasms, motion irregularities, worm infestation, intestinal worms, ADHD, attention deficit hyperactivity disorder, nocturnal enuresis, bed wetting, ear infection, middle ear inflammation, eye allergy, redness itchiness watering eyes, toothache, tooth sensitivity, lymphadenitis, axillary lymphadenitis, abdominal lymphadenitis, swollen lymph glands, tender lymph glands, underarm lymph nodes, abdominal lymph nodes, acute gastroenteritis, food poisoning, sudden stomach and intestinal infection, stomatitis, aphthae, mouth lining inflammation, canker sores, painful mouth ulcers, GERD, gastroesophageal reflux disease, chronic acid reflux, heartburn, stomach acid regurgitation, IBS, irritable bowel syndrome, sensitive gut with cramps, altered bowel habits, chronic diarrhea, long standing loose stools, gastritis, stomach lining inflammation, duodenitis, inflammation of upper small intestine, dyspepsia, indigestion, upper abdominal discomfort, gallbladder cholesterolosis, cholesterol buildup in gallbladder wall, gallbladder cholelithiasis, gallstones, anal fissure, small painful tear in anal lining, hemorrhoids, piles, swollen rectal veins, PCOD, PCOS, polycystic ovarian disease, polycystic ovarian syndrome, endometriosis, painful uterine tissue growth outside uterus, dysmenorrhea, painful periods, menstrual cramps, uterine fibroids, growths in uterus, fibroadenoma of breast, breast lump, menorrhagia, abnormally heavy menstrual bleeding, metrorrhagia, irregular heavy bleeding, menopausal syndrome, hot flashes, mood shifts, menopause symptoms, DUB, dysfunctional uterine bleeding, irregular hormonal bleeding, PID, pelvic inflammatory disease, infection of female reproductive organs, candidal infection, candidiasis, vaginal yeast infection, fungal infection, leucorrhea, abnormal white vaginal discharge, yellowish vaginal discharge, vaginosis, bacterial vaginosis, vaginal bacterial imbalance, skin rashes, red irritated skin eruptions, inflamed skin eruptions, acne, pimples, abscess, boils, localized pus filled skin infections, intertrigo, moist skin fold rash, viral warts, urticaria, dermatographia, hives, wheals, skin writing, contact dermatitis, irritant dermatitis, itchy allergic skin rash, irritant skin rash, dermatophytosis, tinea, fungal ringworm infection, ringworm, pemphigus, skin blistering, pompholyx, small itchy blisters on hands and feet, lichen planus, itchy flat topped purplish skin bumps, mouth bumps, sebaceous cysts, oil filled bumps under skin, herpes simplex, HSV, cold sores, painful skin blisters, fibromyalgia, widespread body pain and fatigue, synovitis, joint lining inflammation and swelling, tendinitis, tendon inflammation and movement pain, bursitis, inflammation of fluid filled sacs cushioning joints, osteoarthritis, wear and tear joint pain and stiffness, neuralgia, nerve pain, tingling, numbness, migraine, throbbing one sided headache, headache with nausea or light sensitivity, peripheral neuritis, peripheral nerve inflammation, burning pain in hands and feet, sciatica, low back pain, radiating lower back and leg nerve pain, UTI, urinary tract infection, cystitis, urinary bladder inflammation, dysuria, painful urination, burning urination, BPH, benign prostatic hyperplasia, renal stone, kidney stone, myalgia, muscle pain and soreness, paronychia, nail fold infection, nail infection, hyperhidrosis, excessive sweating, hypertension, diabetes.</p>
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

