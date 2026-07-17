<?php include __DIR__ . '/../includes/header.php'; ?>

  <!-- HERO -->
  <header class="py-5 bg-soft">
    <div class="container">
      <div class="row g-4 align-items-end">
        <div class="col-lg-8">
          <span class="badge rounded-pill text-bg-light border mb-3">Info & Contact</span>
          <h1 class="display-6 fw-semibold mb-2">Parlons de votre projet</h1>
          <p class="lead text-secondary mb-0">
            Décrivez votre besoin (coaching, formation, team building, conférence ou consultation).
            Nous vous répondons rapidement.
          </p>
        </div>
        <div class="col-lg-4 text-lg-end">
          <a class="btn btn-primary btn-lg w-100 w-lg-auto" href="#contact">Envoyer une demande</a>
        </div>
      </div>
    </div>
  </header>

  <main class="py-5">
    <div class="container">
      <div class="row g-4">

        <!-- INFO -->
        <div class="col-lg-4">
          <div class="proof p-4">
            <div class="pill">Coordonnées</div>
            <div class="mt-3">
              <div class="fw-semibold">Email</div>
              <div class="text-secondary">info@tim-coach.com</div>
            </div>
            <div class="mt-3">
              <div class="fw-semibold">Téléphone</div>
              <div class="text-secondary">(+226) 74 66 32 72 / 65 74 92 42</div>
            </div>
            <div class="mt-3">
              <div class="fw-semibold">Zone</div>
              <div class="text-secondary">Sur site ou à distance</div>
            </div>
            <hr class="my-4">
            <div class="text-secondary small">
              Burkina Faso / Ouagadougou
            </div>
          </div>

          <div id="rdv" class="cta p-4 mt-3">
            <div class="pill">RDV express</div>
            <h2 class="h5 fw-semibold mt-2 mb-2">Diagnostic (30 min)</h2>
            <p class="text-secondary mb-3">Clarifions votre contexte et la meilleure approche.</p>
            <a class="btn btn-dark w-100" href="#contact">Réserver</a>
            <div class="text-secondary small mt-2">
              
            </div>
          </div>
        </div>

        <!-- FORM -->
        <div class="col-lg-8">
          <section id="contact" class="card card-hover">
            <div class="card-body p-4 p-lg-5">
              <h2 class="h4 fw-semibold mb-2">Envoyer une demande</h2>
              <p class="text-secondary mb-4">Réponse rapide. Merci d’être précis sur votre besoin.</p>

              <!-- Remplace action par Formspree / Netlify Forms -->
              <form action="#" method="POST" class="row g-3">
                <div class="col-md-6">
                  <label class="form-label">Nom</label>
                  <input class="form-control" name="name" required>
                </div>
                <div class="col-md-6">
                  <label class="form-label">Organisation</label>
                  <input class="form-control" name="company">
                </div>
                <div class="col-md-6">
                  <label class="form-label">Email</label>
                  <input type="email" class="form-control" name="email" required>
                </div>
                <div class="col-md-6">
                  <label class="form-label">Téléphone (optionnel)</label>
                  <input class="form-control" name="phone">
                </div>

                <div class="col-12">
                  <label class="form-label">Sujet</label>
                  <select class="form-select" name="subject" required>
                    <option value="" selected disabled>Choisir…</option>
                    <option>Coaching</option>
                    <option>Formation</option>
                    <option>Team building</option>
                    <option>Conférences</option>
                    <option>Missions de consultation</option>
                    <option>Autre</option>
                  </select>
                </div>

                <div class="col-12">
                  <label class="form-label">Message</label>
                  <textarea class="form-control" name="message" rows="6" required
                    placeholder="Contexte, objectif, nombre de personnes, délai, localisation, contraintes…"></textarea>
                </div>

                <div class="col-12 d-flex flex-wrap gap-2 align-items-center">
                  <button class="btn btn-primary btn-lg" type="submit">Envoyer</button>
                  <a class="btn btn-outline-dark btn-lg" href="/pages/expertises.html">Voir les expertises</a>
                  <div class="text-secondary small ms-lg-auto">
                    En envoyant, vous acceptez d’être recontacté.
                  </div>
                </div>
              </form>
            </div>
          </section>
        </div>

      </div>
    </div>
  </main>

<?php include __DIR__.'/../includes/footer.php'; ?>
