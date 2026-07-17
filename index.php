<?php include __DIR__.'/includes/header.php'; ?>

  <!-- HERO -->
  <header class="hero">
    <div class="container py-5 py-lg-6">
      <div class="row align-items-center g-4 g-lg-5">
        <div class="col-lg-6">
          <span class="badge rounded-pill text-bg-light border mb-3">TEAM & INDIVIDUAL MANAGEMENT & COACHING</span>

          <h1 class="display-5 fw-semibold lh-sm mb-3">
            LIFE AND BUSINESS COACHING.
          </h1>

          <p class="lead text-secondary mb-4">
            TIMCOACH accompagne les organisations avec des formats concrets : coaching, formation,
            team building, conférences et missions de consultation.
          </p>

          <div class="d-flex flex-wrap gap-2">
            <a class="btn btn-primary btn-lg" href="pages/contact.php#contact">Parler de votre besoin</a>
            <a class="btn btn-outline-dark btn-lg" href="pages/expertises.php">Voir les expertises</a>
          </div>

          <div class="mt-4 d-flex flex-wrap gap-3 text-secondary small">
            <div class="d-flex align-items-center gap-2"><span class="dot"></span> Sur site & à distance</div>
            <div class="d-flex align-items-center gap-2"><span class="dot"></span> Programmes sur mesure</div>
            <div class="d-flex align-items-center gap-2"><span class="dot"></span> Résultats mesurables</div>
          </div>
        </div>

        <div class="col-lg-6">
          <div class="hero-media">
            <img src="assets/img/coaching-featured.jpg" alt="Coaching TIMCOACH" class="img-fluid hero-img">
            <div class="hero-float">
              <div class="d-flex align-items-start gap-3">
                <div class="icon-bubble">✓</div>
                <div>
                  <div class="fw-semibold">Diagnostic express (30 min)</div>
                  <div class="text-secondary small">Clarifions votre besoin et la meilleure approche.</div>
                  <a class="btn btn-dark btn-sm mt-2" href="pages/contact.php#rdv">Réserver</a>
                </div>
              </div>
            </div>
          </div>
        </div>

      </div>
    </div>
  </header>

  <!-- EXPERTISES (cards with your images) -->
  <section class="py-5">
    <div class="container">
      <div class="d-flex flex-wrap justify-content-between align-items-end gap-3 mb-4">
        <div>
          <h2 class="fw-semibold mb-1">Nos expertises</h2>
          <p class="text-secondary mb-0">Des formats adaptables, centrés sur l’humain et orientés action.</p>
        </div>
        <a class="btn btn-outline-dark" href="/pages/expertises.php">Tout voir</a>
      </div>

      <div class="row g-3">
        <!-- Coaching -->
        <div class="col-md-6 col-lg-4">
          <a class="card card-hover h-100 text-decoration-none" href="/pages/expertises.php#coaching">
            <img src="assets/img/coaching-featured.jpg" class="card-img-top card-img" alt="Coaching">
            <div class="card-body">
              <div class="pill">Coaching</div>
              <h3 class="h5 fw-semibold mt-2 mb-1">Leadership & posture</h3>
              <p class="text-secondary mb-0">Développer la clarté, la confiance, la communication et la décision.</p>
            </div>
          </a>
        </div>

        <!-- Formation -->
        <div class="col-md-6 col-lg-4">
          <a class="card card-hover h-100 text-decoration-none" href="/pages/expertises.php#formation">
            <img src="assets/img/timcoach-team-bulding-8.jpg" class="card-img-top card-img" alt="Formation">
            <div class="card-body">
              <div class="pill">Formation</div>
              <h3 class="h5 fw-semibold mt-2 mb-1">Compétences & outils</h3>
              <p class="text-secondary mb-0">Ateliers pratiques, méthodes, cas concrets et mise en application.</p>
            </div>
          </a>
        </div>

        <!-- Team building -->
        <div class="col-md-6 col-lg-4">
          <a class="card card-hover h-100 text-decoration-none" href="/pages/expertises.php#team-building">
            <img src="assets/img/timcoach-team-bulding-22.jpg" class="card-img-top card-img" alt="Team building">
            <div class="card-body">
              <div class="pill">Team building</div>
              <h3 class="h5 fw-semibold mt-2 mb-1">Cohésion & coopération</h3>
              <p class="text-secondary mb-0">Créer de la confiance, aligner l’équipe et renforcer la dynamique.</p>
            </div>
          </a>
        </div>

        <!-- Conférences -->
        <div class="col-md-6 col-lg-6">
          <a class="card card-hover h-100 text-decoration-none" href="/pages/expertises.php#conferences">
            <div class="row g-0 h-100">
              <div class="col-md-5">
                <img src="assets/img/timcoach-formation-2.jpg" class="img-fluid h-100 w-100 cover-left" alt="Conférences">
              </div>
              <div class="col-md-7">
                <div class="card-body h-100 d-flex flex-column">
                  <div class="pill">Conférences</div>
                  <h3 class="h5 fw-semibold mt-2 mb-2">Inspirer, clarifier, mobiliser</h3>
                  <p class="text-secondary mb-4">Des interventions à forte valeur, adaptées à votre public.</p>
                  <div class="mt-auto">
                    <span class="link-arrow">Découvrir →</span>
                  </div>
                </div>
              </div>
            </div>
          </a>
        </div>

        <!-- Consultation -->
        <div class="col-md-6 col-lg-6">
          <a class="card card-hover h-100 text-decoration-none" href="/pages/expertises.php#consultation">
            <div class="row g-0 h-100">
              <div class="col-md-5">
                <img src="assets/img/timcoach-team-bulding-17.jpg" class="img-fluid h-100 w-100 cover-left" alt="Missions de consultation">
              </div>
              <div class="col-md-7">
                <div class="card-body h-100 d-flex flex-column">
                  <div class="pill">Consultation</div>
                  <h3 class="h5 fw-semibold mt-2 mb-2">Diagnostic & feuille de route</h3>
                  <p class="text-secondary mb-4">Analyser, structurer, accompagner le changement et le déploiement.</p>
                  <div class="mt-auto">
                    <span class="link-arrow">Voir l’approche →</span>
                  </div>
                </div>
              </div>
            </div>
          </a>
        </div>

      </div>
    </div>
  </section>

  <!-- HOW IT WORKS -->
  <section class="py-5 bg-soft">
    <div class="container">
      <div class="row align-items-start g-4">
        <div class="col-lg-5">
          <h2 class="fw-semibold mb-2">Une méthode claire</h2>
          <p class="text-secondary mb-0">
            Une démarche en 3 étapes : cadrer, intervenir, mesurer.
          </p>
        </div>
        <div class="col-lg-7">
          <div class="row g-3">
            <div class="col-md-4">
              <div class="step p-4 h-100">
                <div class="step-n">01</div>
                <div class="fw-semibold">Cadrage</div>
                <div class="text-secondary small">Objectifs, contexte, critères de succès.</div>
              </div>
            </div>
            <div class="col-md-4">
              <div class="step p-4 h-100">
                <div class="step-n">02</div>
                <div class="fw-semibold">Intervention</div>
                <div class="text-secondary small">Ateliers, coaching, outils, pratique.</div>
              </div>
            </div>
            <div class="col-md-4">
              <div class="step p-4 h-100">
                <div class="step-n">03</div>
                <div class="fw-semibold">Suivi</div>
                <div class="text-secondary small">Bilan, apprentissages, plan d’action.</div>
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- mini proof -->
      <div class="row g-3 mt-4">
        <div class="col-md-4">
          <div class="proof p-4 h-100">
            <div class="fw-semibold">Approche humaine</div>
            <div class="text-secondary small">Centré sur les relations, la confiance et le leadership.</div>
          </div>
        </div>
        <div class="col-md-4">
          <div class="proof p-4 h-100">
            <div class="fw-semibold">Outils concrets</div>
            <div class="text-secondary small">Des livrables et routines applicables rapidement.</div>
          </div>
        </div>
        <div class="col-md-4">
          <div class="proof p-4 h-100">
            <div class="fw-semibold">Impact mesurable</div>
            <div class="text-secondary small">Objectifs & indicateurs, feedback, amélioration continue.</div>
          </div>
        </div>
      </div>

    </div>
  </section>

<!-- NEWS + BLOG PREVIEW (3 News + 2 Blog) -->
<section class="py-5">
  <div class="container">
    <div class="row g-4">

      <!-- NEWS -->
      <div class="col-lg-6">
        <div class="d-flex justify-content-between align-items-end mb-3">
          <h2 class="h4 fw-semibold mb-0">News</h2>
          <a class="btn btn-sm btn-outline-dark" href="https://web.facebook.com/CoachFatimToure" target="_blank">Voir tout</a>
        </div>

        <div class="d-grid gap-3">

          <!-- News 1 -->
          <a class="card card-hover text-decoration-none" href="https://web.facebook.com/share/p/1BDqLJuAbN/" target="_blank">
            <div class="row g-0">
              <div class="col-4">
                <img src="assets/img/faites-de-vos-talents-des-leviers-de-reussite.jpg"
                     class="img-fluid h-100 w-100 object-fit-cover"
                     alt="Teambuilding TIMCOACH Helvetas">
              </div>
              <div class="col-8">
                <div class="card-body">
                  <div class="d-flex justify-content-between gap-2">
                    <div class="fw-semibold">Faites de vos talents des leviers de reussite </div>
                    <small class="text-secondary text-nowrap">13 mars 2026</small>
                  </div>
                  <div class="text-secondary small mt-1">
                    Ce vendredi 13 Mars 2026, TIMCOACH a animé avec plaisir et enthousiasme la formation des talentueuses femmes du Groupe GA (Générale des Assurances) en marge de la célébration du 08 Mars 2026.
                  </div>
                </div>
              </div>
            </div>
          </a>

          <!-- News 2 -->
          <a class="card card-hover text-decoration-none" href="https://web.facebook.com/share/p/1ApVSGENsD/" target="_blank">
            <div class="row g-0">
              <div class="col-4">
                <img src="assets/img/teambuilding-bunge.jpg"
                     class="img-fluid h-100 w-100 object-fit-cover"
                     alt="Causerie brunch TIMCOACH">
              </div>
              <div class="col-8">
                <div class="card-body">
                  <div class="d-flex justify-content-between gap-2">
                    <div class="fw-semibold">Teambuilding Bunge</div>
                    <small class="text-secondary text-nowrap">05 déc. 2025</small>
                  </div>
                  <div class="text-secondary small mt-1">
                    "Intelligence émotionnelle et communication interpersonnelle" c'est le thème du teambuilding que TIMCOACH a eu le plaisir d'animer pour la très dynamique équipe engagée de Bunge le 29 Novembre 2025 à Bobo Dioulasso.
                  </div>
                </div>
              </div>
            </div>
          </a>

          <!-- News 3 -->
          <a class="card card-hover text-decoration-none" href="https://web.facebook.com/share/p/18Ezpwjv5A/" target="_blank">
            <div class="row g-0">
              <div class="col-4">
                <img src="assets/img/renforcer-la-resilience-collective-pour-conduire-le-changement-en-toute-confiance.jpg"
                     class="img-fluid h-100 w-100 object-fit-cover"
                     alt="Formation TIMCOACH Talents">
              </div>
              <div class="col-8">
                <div class="card-body">
                  <div class="d-flex justify-content-between gap-2">
                    <div class="fw-semibold">Renforcer la résilience collective pour conduire le changement en toute confiance</div>
                    <small class="text-secondary text-nowrap">20 nov. 2025</small>
                  </div>
                  <div class="text-secondary small mt-1">
                    C'est le thème du teambuilding 2025 de Coris Bourse que TIMCOACH a eu le plaisir d'animer pour la troisième année consécutive le samedi 15 Novembre 2025 à l'oasis Saint Michel de Tintilou. 
                  </div>
                </div>
              </div>
            </div>
          </a>

        </div>
      </div>

      <!-- BLOG -->
      <div class="col-lg-6">
        <div class="d-flex justify-content-between align-items-end mb-3">
          <h2 class="h4 fw-semibold mb-0">Blog</h2>
          <a class="btn btn-sm btn-outline-dark" href="pages/blog.php">Voir tout</a>
        </div>

        <div class="row g-3">

          <!-- Blog 1 -->
          <div class="col-md-6">
            <a class="card card-hover h-100 text-decoration-none" href="pages/blog.php#article-1">
              <img src="assets/img/timcoach-team-bulding-15.jpg"
                   class="card-img-top card-img"
                   alt="Team building performance">
              <div class="card-body">
                <div class="pill">Team building</div>
                <div class="fw-semibold mt-2">
                  Du team building au levier de performance collective
                </div>
                <div class="text-secondary small mt-1">
                  Comment structurer un team building utile, aligné sur des objectifs concrets et mesurables.
                </div>
              </div>
            </a>
          </div>

          <!-- Blog 2 -->
          <div class="col-md-6">
            <a class="card card-hover h-100 text-decoration-none" href="pages/blog.php#article-2">
              <img src="assets/img/timcoach-formation.jpg"
                   class="card-img-top card-img"
                   alt="Talents et leadership">
              <div class="card-body">
                <div class="pill">Leadership</div>
                <div class="fw-semibold mt-2">
                  Transformer les talents en résultats durables
                </div>
                <div class="text-secondary small mt-1">
                  Identifier, développer et aligner les talents pour renforcer l’engagement et la performance.
                </div>
              </div>
            </a>
          </div>

        </div>
      </div>

    </div>
  </div>
</section>



  <!-- CTA -->
  <section class="py-5 bg-soft border-top">
    <div class="container">
      <div class="cta p-4 p-lg-5">
        <div class="row align-items-center g-3">
          <div class="col-lg-8">
            <h2 class="h3 fw-semibold mb-2">Prêt à avancer ?</h2>
            <p class="text-secondary mb-0">Décrivez votre besoin. On vous répond rapidement avec une proposition claire.</p>
          </div>
          <div class="col-lg-4 text-lg-end">
            <a class="btn btn-primary btn-lg w-100 w-lg-auto" href="/pages/contact.php#contact">Nous contacter</a>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- PARTENAIRES (scroll horizontal) -->
  <section class="py-4 border-top border-bottom bg-white">
    <div class="container">
      <div class="d-flex justify-content-between align-items-center gap-3 flex-wrap">
        <p class="mb-0 text-secondary small fw-semibold">Nos partenaires</p>
        
      </div>

      <div class="tc-partners-wrap mt-3">
        <div class="tc-partners-scroll" role="region" aria-label="Logos des partenaires (défilement horizontal)">
          <div class="tc-partners-track">
            <div class="tc-partner"><img src="assets/img/partners/allianz.jpg" alt="Allianz" loading="lazy"></div>
            <div class="tc-partner"><img src="assets/img/partners/auf-unversite-francophone.jpg" alt="AUF — Agence Universitaire de la Francophonie" loading="lazy"></div>
            <div class="tc-partner"><img src="assets/img/partners/behind-mind.jpg" alt="Behind Mind" loading="lazy"></div>
            <div class="tc-partner"><img src="assets/img/partners/bravia-hotel.jpg" alt="Bravia Hotel" loading="lazy"></div>
            <div class="tc-partner"><img src="assets/img/partners/bunce-loders-croklaan.jpg" alt="Behind Mind" loading="lazy"></div>
            <div class="tc-partner"><img src="assets/img/partners/cbao.jpg" alt="cbao" loading="lazy"></div>
            <div class="tc-partner"><img src="assets/img/partners/coris-bank.jpg" alt="coris-bank" loading="lazy"></div>
            <div class="tc-partner"><img src="assets/img/partners/coris-holding.jpg" alt="coris-holding" loading="lazy"></div>
            <div class="tc-partner"><img src="assets/img/partners/ga.jpg" alt="GA" loading="lazy"></div>
            <div class="tc-partner"><img src="assets/img/partners/helvetas.jpg" alt="helvetas" loading="lazy"></div>
            <div class="tc-partner"><img src="assets/img/partners/interpeace.jpg" alt="interpeace" loading="lazy"></div>
            <div class="tc-partner"><img src="assets/img/partners/la-fabrique.jpg" alt="la-fabrique" loading="lazy"></div>
            <div class="tc-partner"><img src="assets/img/partners/massaka.jpg" alt="Massaka" loading="lazy"></div>
            <div class="tc-partner"><img src="assets/img/partners/oms.jpg" alt="OMS" loading="lazy"></div>
            <div class="tc-partner"><img src="assets/img/partners/satguru.jpg" alt="satguru" loading="lazy"></div>
            <div class="tc-partner"><img src="assets/img/partners/esupj.jpg" alt="ESUPJ" loading="lazy"></div>
            <div class="tc-partner"><img src="assets/img/partners/sunu-assurance.jpg" alt="sunu-assurance" loading="lazy"></div>
            <div class="tc-partner"><img src="assets/img/partners/snv.jpg" alt="snv" loading="lazy"></div>
            <div class="tc-partner"><img src="assets/img/partners/coris-assurance.jpg" alt="coris-assurance" loading="lazy"></div>
            <div class="tc-partner"><img src="assets/img/partners/gggi.jpg" alt="GGGI" loading="lazy"></div>
            <div class="tc-partner"><img src="assets/img/partners/dgi.jpg" alt="DGI" loading="lazy"></div>
            <div class="tc-partner"><img src="assets/img/partners/endeavour.jpg" alt="ENDEAVOUR" loading="lazy"></div>
            <div class="tc-partner"><img src="assets/img/partners/coris-bourse.jpg" alt="Coris Bourse" loading="lazy"></div>
            <div class="tc-partner"><img src="assets/img/partners/duni-vs.jpg" alt="Duni VS" loading="lazy"></div>
            <div class="tc-partner"><img src="assets/img/partners/unicef.jpg" alt="UNICEF" loading="lazy"></div>
          </div>
        </div>
      </div>
    </div>
  </section>

<?php include __DIR__.'/includes/footer.php'; ?>