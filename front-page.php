<?php
$services = [
    [
        'icon' => 'utensils', 'label' => 'Rénovation de cuisine',
        'title' => 'Des cuisines fonctionnelles et esthétiques',
        'text' => "Nous concevons des cuisines où l’esthétique rencontre l’ergonomie. De la conception à l’installation, nos experts façonnent un espace unique qui reflète votre style de vie.",
        'points' => ['Optimisation de l’espace pour un usage quotidien pratique', 'Matériaux de qualité et finitions haut de gamme', 'Design personnalisé, pensé pour vous et avec vous'],
        'image' => 'service-kitchen.jpg',
    ],
    [
        'icon' => 'bath', 'label' => 'Rénovation de salle de bain',
        'title' => 'Confort, bien-être et modernité',
        'text' => "Transformez votre pièce d’eau en un sanctuaire de confort. Nous prenons en charge l’intégralité de vos travaux de rénovation pour un résultat clé en main.",
        'points' => ['Amélioration du confort et de la sécurité', 'Design moderne et esthétique, adapté à votre espace', 'Solutions de rangements intelligentes et gain de place'],
        'image' => 'bathroom.jpg',
    ],
    [
        'icon' => 'sofa', 'label' => 'Rénovation de sous-sol',
        'title' => 'Maximisez vos espaces habitables',
        'text' => "Ne voyez plus votre sous-sol comme un espace de stockage, mais comme une extension de votre confort. Salle familiale, bureau, salle de jeux ou salle de sport : nous donnons vie à vos envies.",
        'points' => ['Exploitation maximale de chaque mètre carré', 'Isolation performante et finitions durables', 'Aménagement personnalisé selon vos besoins et projets'],
        'image' => 'basement.jpg',
    ],
    [
        'icon' => 'hammer', 'label' => 'Agrandissement de maison',
        'title' => 'Des extensions sécurisées et durables',
        'text' => "Gagnez en pieds carrés sans déménager. Nos extensions sont conçues pour s’intégrer parfaitement à votre architecture actuelle tout en respectant les normes de construction.",
        'points' => ['Gain d’espace et valorisation de votre propriété', 'Fondations et pieux conformes aux standards les plus élevés', 'Structure robuste, sécuritaire et conçue pour durer'],
        'image' => 'house-extension.jpg',
    ],
];
$advantages = [
    ['key', 'Projet clé en main', 'Nous prenons en charge toutes les étapes, de la planification à la livraison, sans que vous ayez à coordonner plusieurs entrepreneurs.'],
    ['shield', 'Assurance de 2M$', 'Entièrement assuré pour la responsabilité afin de vous offrir une tranquillité d’esprit totale.'],
    ['file', 'Licencié RBQ', 'Licence #5630-1427-01. Conforme à tous les codes du bâtiment.'],
    ['check', "Membre de l’APCHQ", "Membre fier de l’Association des professionnels de la construction."],
    ['award', 'Expérience et fiabilité', '25 ans d’expertise dans la rénovation résidentielle sur la Rive-Sud, avec des clients satisfaits et des projets réussis.'],
    ['users', 'Équipe Qualifiée', 'Des professionnels expérimentés et spécialisés dans chaque domaine de la rénovation résidentielle.'],
    ['heart', 'Service client à l’écoute', 'Nous sommes disponibles sur place et répondons rapidement à vos questions pour un suivi personnalisé.'],
    ['pin', 'Soutien sur Site', 'Visites régulières sur le site et supervision du projet pour assurer la qualité.'],
];
$project_categories = [
    'cuisine' => [
        'Cuisine lumineuse ouverte sur la salle à manger',
        'Cuisine sur mesure aux finis chaleureux',
        'Cuisine moderne avec grand îlot central',
        'Cuisine blanche aux lignes épurées',
        'Cuisine lumineuse avec coin repas',
        'Cuisine avec rangements ouverts sur mesure',
        'Cuisine rénovée aux accents contrastés',
        'Cuisine familiale ouverte sur le jardin',
    ],
    'maison' => [
        'Fondations d’un agrandissement résidentiel',
        'Agrandissement de maison en cours de réalisation',
        'Nouvel espace de vie lumineux',
        'Agrandissement résidentiel achevé',
        'Extension de maison avec toiture intégrée',
        'Structure d’un agrandissement contemporain',
        'Charpente intérieure d’une maison neuve',
        'Façade contemporaine entièrement rénovée',
    ],
    'salle-de-bain' => [
        'Salle de bain avec baignoire autoportante',
        'Douche vitrée avec robinetterie noire',
        'Salle de bain lumineuse avec vanité en bois',
        'Salle de bain sur mesure aux finis chaleureux',
        'Salle de bain complète avec douche vitrée',
        'Espace bain contemporain et apaisant',
        'Douche en pierre avec robinetterie dorée',
        'Salle de bain moderne avec double vasque',
    ],
    'sous-sol' => [
        'Sous-sol aménagé avec espace de loisirs',
        'Salon au sous-sol avec rangement intégré',
        'Escalier et espace de vie entièrement rénovés',
        'Salle familiale lumineuse au sous-sol',
        'Sous-sol ouvert avec espace détente',
        'Pièce polyvalente rénovée au sous-sol',
        'Escalier contemporain avec rangement sur mesure',
        'Sous-sol fini aux tons clairs',
    ],
];
$projects = [];
$project_number = 1;
foreach ($project_categories as $category => $descriptions) {
    foreach ($descriptions as $description) {
        $projects[] = [sprintf('gallery-%02d.jpg', $project_number++), $category, $description];
    }
}
?><!doctype html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="Entreprise Mathieu Morin, entrepreneur général en rénovation résidentielle sur la Rive-Sud.">
    <?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<a class="skip-link" href="#main">Aller au contenu</a>

<header class="site-header">
    <div class="shell header-inner">
        <a class="brand" href="#accueil" aria-label="Entreprise Mathieu Morin — accueil">
            <?php emm_picture('logo.jpg', 'Entreprise Mathieu Morin', ['loading' => 'eager', 'fetchpriority' => 'high']); ?>
        </a>
        <button class="menu-toggle" type="button" aria-expanded="false" aria-controls="site-navigation" aria-label="Ouvrir le menu"><span></span><span></span><span></span></button>
        <nav class="site-nav" id="site-navigation" aria-label="Navigation principale">
            <a href="#a-propos">À propos</a>
            <a href="#services">Services</a>
            <a href="#projets">Projets</a>
            <a href="#avantages">Pourquoi nous</a>
            <a class="nav-phone" href="tel:+15148136802"><?php emm_icon('phone'); ?><span>(514) 813-6802</span></a>
        </nav>
    </div>
</header>

<main id="main">
    <section class="hero" id="accueil">
        <div class="hero-shade"></div>
        <div class="shell hero-inner">
            <div class="hero-copy">
                <p class="eyebrow">Expertise &amp; projets clés en main</p>
                <h1>Entrepreneur général en rénovation résidentielle sur la Rive-Sud</h1>
                <p>Rénovation de cuisines, salles de bain, sous-sols et agrandissements avec un accompagnement complet, une équipe qualifiée et un service à l’écoute pour vos projets résidentiels.</p>
                <div class="actions">
                    <a class="button button-gold" href="tel:+15148136802"><?php emm_icon('phone'); ?> Appelez maintenant</a>
                    <a class="button button-outline" href="#services">Consultez nos services <?php emm_icon('arrow'); ?></a>
                </div>
            </div>
        </div>
    </section>

    <section class="about section" id="a-propos">
        <div class="shell about-grid">
            <div class="about-copy">
                <p class="eyebrow">À propos de notre entreprise</p>
                <h2>À propos de l’Entreprise<br>Mathieu Morin</h2>
                <div class="about-text">
                    <p>Vous rêvez d'un espace qui vous ressemble ? Forts de plusieurs années d’expérience, nous sommes spécialisés dans la gestion complète de vos projets de rénovation résidentielle.</p>
                    <p>En tant qu'entrepreneur général résidentiel sur la Rive-Sud, Entreprise Mathieu Morin vous offre une approche clé en main : de la planification à la touche finale, nous prenons tout en charge pour vous assurer une tranquillité d'esprit totale.</p>
                    <p>Qu'il s'agisse d'une rénovation majeure ou d'un projet sur mesure, notre équipe qualifiée s'engage à créer des espaces alliant esthétique, durabilité et fonctionnalité.</p>
                </div>
                <div class="credentials">
                    <div><span class="round-icon"><?php emm_icon('shield'); ?></span><p><strong>Licencié</strong>RBQ 5630-1427-01</p></div>
                    <div><span class="round-icon"><?php emm_icon('file'); ?></span><p><strong>Assuré</strong>Couverture de responsabilité de 2M $</p></div>
                    <div><span class="round-icon"><?php emm_icon('award'); ?></span><p><strong>Membre</strong>Certifié APCHQ</p></div>
                </div>
            </div>
            <div class="portrait-card">
                <?php emm_picture('mathieu-morin.jpg', 'Mathieu Morin sur un chantier'); ?>
                <div class="experience"><strong>25+</strong><span>Années<br>d’expérience</span></div>
            </div>
        </div>
    </section>

    <section class="services section" id="services">
        <div class="shell">
            <header class="section-heading">
                <p class="eyebrow">Notre expertise de rénovation</p>
                <h2>Services de rénovation résidentielle complets</h2>
                <p>Nous proposons une gamme complète de services de rénovation résidentielle adaptée à vos besoins et à votre budget. Chaque projet est réalisé avec rigueur, qualité et souci du détail, pour transformer votre maison en un espace fonctionnel et esthétique.</p>
            </header>
            <div class="service-grid">
                <?php foreach ($services as $service) : ?>
                    <article class="service-card">
                        <?php emm_picture($service['image'], '', ['class' => 'service-image'], 'service-media'); ?>
                        <div class="service-card-content">
                            <div class="service-label"><span><?php emm_icon($service['icon']); ?></span><?php echo esc_html($service['label']); ?></div>
                            <h3><?php echo esc_html($service['title']); ?></h3>
                            <p><?php echo esc_html($service['text']); ?></p>
                            <ul><?php foreach ($service['points'] as $point) : ?><li><?php echo esc_html($point); ?></li><?php endforeach; ?></ul>
                            <a href="#quote-dialog" data-open-quote>Demander un devis <?php emm_icon('arrow'); ?></a>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <section class="feature feature-kitchen section">
        <div class="shell feature-grid">
            <div class="feature-copy light-copy">
                <p class="feature-kicker"><span><?php emm_icon('tools'); ?></span>Conception de cuisine sur mesure</p>
                <h2>Design, fonctionnalité et élégance</h2>
                <p>Nous imaginons des cuisines uniques, pensées pour allier esthétisme, confort d’utilisation et performance au quotidien. Chaque détail est optimisé pour créer un espace pratique, convivial et durable.</p>
                <ul class="check-list"><li>Aménagement intelligent adapté à votre mode de vie</li><li>Sélection de matériaux haut de gamme, résistants et faciles d’entretien</li><li>Accompagnement personnalisé pour optimiser chaque centimètre carré</li></ul>
                <a class="button button-white" href="#quote-dialog" data-open-quote>Demandez un devis <?php emm_icon('arrow'); ?></a>
            </div>
            <div class="before-after" data-comparison style="--position:50%">
                <div class="comparison-layer comparison-before">
                    <?php emm_picture('kitchen-before.jpg', 'Cuisine avant rénovation'); ?>
                    <span class="comparison-label label-before">Avant</span>
                </div>
                <div class="comparison-layer comparison-after">
                    <?php emm_picture('kitchen-after.jpg', 'Cuisine après rénovation'); ?>
                    <span class="comparison-label label-after">Après</span>
                </div>
                <span class="compare-line" aria-hidden="true"></span>
                <span class="compare-handle" aria-hidden="true"><?php emm_icon('arrow'); ?><?php emm_icon('arrow'); ?></span>
                <input class="compare-range" type="range" min="0" max="100" value="50" aria-label="Comparer la cuisine avant et après la rénovation">
            </div>
        </div>
    </section>

    <section class="feature feature-interior section">
        <div class="interior-image" role="img" aria-label="Salle de bain rénovée"></div>
        <div class="interior-copy">
            <div class="feature-copy light-copy">
                <p class="feature-kicker"><span><?php emm_icon('pen'); ?></span>Design d’intérieur résidentiel</p>
                <h2>Des espaces harmonieux et fonctionnels</h2>
                <p>Nous concevons des intérieurs sur mesure qui reflètent votre style tout en maximisant l’ergonomie et le bien-être. Chaque aménagement est pensé pour créer une ambiance chaleureuse, fluide et durable, adaptée à votre mode de vie.</p>
                <ul class="check-list"><li>Conception personnalisée selon vos besoins et votre budget</li><li>Optimisation intelligente des volumes et de la luminosité naturelle</li><li>Création d’ambiances cohérentes, modernes et intemporelles</li></ul>
                <a class="button button-white" href="#quote-dialog" data-open-quote>Demandez un devis <?php emm_icon('arrow'); ?></a>
            </div>
        </div>
    </section>

    <section class="projects section" id="projets">
        <div class="shell">
            <header class="section-heading">
                <p class="eyebrow">Projets en vedette</p>
                <h2>Explorez nos projets de rénovation<br>résidentielle en images</h2>
            </header>
            <div class="project-tabs" role="group" aria-label="Filtrer les projets">
                <button class="active" type="button" data-project-filter="cuisine" aria-pressed="true">Cuisine</button>
                <button type="button" data-project-filter="maison" aria-pressed="false">Maison neuve</button>
                <button type="button" data-project-filter="salle-de-bain" aria-pressed="false">Salle de bain</button>
                <button type="button" data-project-filter="sous-sol" aria-pressed="false">Sous-sol</button>
            </div>
            <div class="project-grid" aria-live="polite">
                <?php foreach ($projects as [$image, $category, $alt]) : ?>
                    <figure data-project-category="<?php echo esc_attr($category); ?>"<?php echo $category !== 'cuisine' ? ' hidden' : ''; ?>><?php emm_picture(
                        $image,
                        $alt,
                        ['sizes' => '(max-width: 900px) calc((100vw - 66px) / 2), (max-width: 1344px) calc((100vw - 112px) / 4), 302px'],
                        '',
                        [480, 800],
                        $category !== 'cuisine'
                    ); ?></figure>
                <?php endforeach; ?>
            </div>
            <p class="facebook-note">Découvrez nos autres réalisations sur notre page Facebook</p>
            <a class="button button-gold" href="https://www.facebook.com/entreprisemathieumorin/" target="_blank" rel="noopener noreferrer">Voir plus <?php emm_icon('arrow'); ?></a>
        </div>
    </section>

    <section class="advantages section" id="avantages">
        <div class="shell">
            <header class="section-heading"><p class="eyebrow">L’Avantage Rive-Sud</p><h2>Pourquoi les propriétaires nous choisissent</h2></header>
            <div class="advantage-grid">
                <?php foreach ($advantages as [$icon, $title, $text]) : ?>
                    <article><span class="advantage-icon"><?php emm_icon($icon); ?></span><h3><?php echo esc_html($title); ?></h3><p><?php echo esc_html($text); ?></p></article>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <section class="testimonials section" aria-labelledby="testimonials-title">
        <div class="shell">
            <header class="section-heading"><p class="eyebrow">Témoignages</p><h2 id="testimonials-title">Ce que nos clients pensent de nous !</h2></header>
            <div class="reviews-widget">
                <div class="elfsight-app-1e384533-f687-40a1-a4b4-f96e62d98ec2" data-elfsight-app-lazy></div>
            </div>
        </div>
    </section>

    <section class="cta-band" id="contact" aria-label="Entreprise Mathieu Morin sur un chantier"></section>
</main>

<dialog class="quote-dialog" id="quote-dialog" aria-labelledby="quote-dialog-title">
    <div class="quote-dialog-bar">
        <h2 id="quote-dialog-title">Demander une soumission</h2>
        <button type="button" data-close-quote aria-label="Fermer le formulaire"><span aria-hidden="true">×</span></button>
    </div>
    <div class="jotform-embed">
        <p class="embed-status" role="status">Chargement du formulaire…</p>
    </div>
    <div class="quote-success" data-quote-success role="status" tabindex="-1" hidden>
        <img src="<?php echo esc_url(get_template_directory_uri() . '/assets/images/merci.svg'); ?>" alt="Merci ! Nous avons bien reçu votre demande et vous contacterons dans les plus brefs délais.">
        <a href="tel:+15148136802" aria-label="Appeler Entreprise Mathieu Morin au 514 813-6802"></a>
    </div>
</dialog>

<footer class="site-footer">
    <div class="shell footer-grid">
        <div class="footer-about"><?php emm_picture('logo.jpg', 'Entreprise Mathieu Morin'); ?><p>Services de rénovation experts pour cuisines, salles de bains, sous-sols et extensions de maison. Offrant l'excellence depuis plus de 25 ans.</p><div class="socials"><a href="https://www.facebook.com/entreprisemathieumorin/" target="_blank" rel="noopener noreferrer" aria-label="Voir les réalisations sur Facebook"><img src="<?php echo esc_url(get_template_directory_uri() . '/assets/icons/facebook.svg'); ?>" alt=""></a><a href="https://www.instagram.com/entreprisemathieumorin" target="_blank" rel="noopener noreferrer" aria-label="Suivre Entreprise Mathieu Morin sur Instagram"><img src="<?php echo esc_url(get_template_directory_uri() . '/assets/icons/instagram.svg'); ?>" alt=""></a></div></div>
        <div><h2>Services</h2><ul><li>Rénovation de Cuisine</li><li>Rénovation de Salle de Bain</li><li>Rénovation de Sous-Sol</li><li>Extensions de Maison</li><li>Design Intérieur</li></ul></div>
        <div><h2>Contactez-nous</h2><ul class="contact-list"><li><?php emm_icon('phone'); ?><a href="tel:+15148136802">514-813-6802</a></li><li><?php emm_icon('mail'); ?><a href="mailto:entmorin@hotmail.com">entmorin@hotmail.com</a></li><li><?php emm_icon('pin'); ?><span>4033, rue des Escadrons,<br>Longueuil, QC, J3Y 0N9</span></li></ul></div>
        <div><h2>Qualifications</h2><dl><dt>Licence RBQ</dt><dd>5630-1427-01</dd><dt>Assurance</dt><dd>2 000 000 $ Responsabilité Civile</dd><dt>Affiliation</dt><dd>Membre de l'APCHQ</dd></dl></div>
    </div>
    <div class="shell copyright">© <?php echo esc_html(wp_date('Y')); ?> Entreprise Mathieu Morin. Tous droits réservés.</div>
</footer>
<?php wp_footer(); ?>
</body>
</html>
