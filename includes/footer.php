<footer class="py-5 bg-white">
  <div class="container">
    <div class="row g-4 align-items-start">
      <div class="col-lg-5">
        <img src="assets/img/logo-tim-coach.png" alt="TIMCOACH" height="64" class="mb-2 brand-logo">
        <div class="text-secondary small">TIMCOACH, LIFE AND BUSINESS COACHING</div>
        <div class="text-secondary mt-2">
          Coaching • Formation • Team building • Conférences • Consultation
        </div>

        <!-- Réseaux sociaux -->
        <div class="tc-social mt-3">
          <a href="https://web.facebook.com/CoachFatimToure" target="_blank"><i class="bi bi-facebook"></i></a>
          <a href="https://twitter.com/timcoach_bf" target="_blank"><i class="bi bi-twitter-x"></i></a>
          <a href="https://www.linkedin.com/in/timcoach-sarl-5b4716256/" target="_blank"><i class="bi bi-linkedin"></i></a>
          <a href="https://www.youtube.com/channel/UCqbkPv3gBTD3fUgWryMZ1gg" target="_blank"><i class="bi bi-youtube"></i></a>
          <a href="https://www.instagram.com/timcoach_bf/" target="_blank"><i class="bi bi-instagram"></i></a>
        </div>
      </div>

      <div class="col-6 col-lg-3">
        <div class="fw-semibold mb-2">Navigation</div>
        <ul class="list-unstyled mb-0">
          <li><a class="link-secondary text-decoration-none" href="pages/timcoach.php">TIMCOACH</a></li>
          <li><a class="link-secondary text-decoration-none" href="pages/expertises.php">Expertises</a></li>
          <li><a class="link-secondary text-decoration-none" href="pages/news.php">News</a></li>
          <li><a class="link-secondary text-decoration-none" href="pages/blog.php">Blog</a></li>
        </ul>
      </div>

      <div class="col-6 col-lg-4">
        <div class="fw-semibold mb-2">Info & Contact</div>
        <div class="text-secondary small">Email : info@tim-coach.com</div>
        <div class="text-secondary small">Téléphone : (+226) 74 66 32 72 / 65 74 92 42</div>
        <div class="text-secondary small">Adresse : Bd Muammar Kaddafi, 01 BP 6128 Ouaga 01 – Secteur 16 Ouaga 2000 – Section Q – Lot 24</div>
        <a class="btn btn-outline-dark btn-sm mt-3" href="pages/contact.php">Contact</a>
      </div>
    </div>

    <hr class="my-4">
    <div class="d-flex flex-wrap justify-content-between gap-2 small text-secondary">
      <div>© <span id="y"></span> TIMCOACH. Tous droits réservés.</div>
      <div><a class="link-secondary text-decoration-none" href="pages/contact.php">Mentions & Contact</a></div>
    </div>
  </div>
</footer>

<script>
  document.getElementById("y").textContent = new Date().getFullYear();

  /* Auto-scroll partenaires */
  const scroller = document.querySelector('.tc-partners-scroll');
  if (scroller) {
    const track = scroller.querySelector('.tc-partners-track');
    if (track) track.innerHTML += track.innerHTML;

    let speed = 0.35, paused = false;

    setInterval(() => {
      if (paused) return;
      scroller.scrollLeft += speed;
      if (scroller.scrollLeft >= track.scrollWidth / 2) {
        scroller.scrollLeft = 0;
      }
    }, 16);

    scroller.addEventListener('mouseenter', () => paused = true);
    scroller.addEventListener('mouseleave', () => paused = false);
    scroller.addEventListener('touchstart', () => paused = true, { passive:true });
    scroller.addEventListener('touchend', () => paused = false);
  }
</script>

</body>
</html>
