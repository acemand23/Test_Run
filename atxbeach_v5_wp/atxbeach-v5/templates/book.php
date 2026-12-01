<?php
if (!defined('ABSPATH')) exit;
$ATXB = ATXBEACH_ASSETS;
$LINK = [
    'index'   => esc_url(atxb_v5_url('home')),
    'play'    => esc_url(atxb_v5_url('play')),
    'train'   => esc_url(atxb_v5_url('train')),
    'juniors' => esc_url(atxb_v5_url('juniors')),
    'events'  => esc_url(atxb_v5_url('events')),
    'leagues' => esc_url(atxb_v5_url('leagues')),
    'book'    => esc_url(atxb_v5_url('book')),
];
?>
<!DOCTYPE html>
<html lang="en" data-style="a">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Book a Court | ATX Beach</title>
<meta name="description" content="Reserve one of 8 professional-grade sand volleyball courts at ATX Beach in Austin. See live availability and book online.">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<?php wp_head(); ?>
<link href="https://fonts.googleapis.com/css2?family=Oswald:wght@500;600;700&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="<?php echo $ATXB; ?>pages.css?v=<?php echo ATXBEACH_V5_VER; ?>">
<link rel="stylesheet" href="<?php echo $ATXB; ?>brand.css?v=<?php echo ATXBEACH_V5_VER; ?>">
</head>
<body class="page-play">

<!-- ticker -->
<div class="ticker" role="region" aria-label="Latest news and deals">
  <a class="ticker__brand" href="<?php echo $LINK['index']; ?>" aria-label="ATX Beach home"><img src="<?php echo $ATXB; ?>images/photos/logo-white.png" alt="ATX Beach"></a>
  <span class="ticker__flag" aria-hidden="true">News &amp; Deals</span>
  <div class="ticker__viewport"><div class="ticker__track">
    <div class="ticker__group">
      <span class="ticker__item"><b>NEW</b> Summer memberships are open — train year-round on 8 pro courts</span>
      <span class="ticker__item">🏐 Coed 4s &amp; 6s leagues forming now — grab your team's spot</span>
      <span class="ticker__item">🎉 Book the whole venue — corporate &amp; private events, 8 courts + full bar</span>
      <span class="ticker__item">☀️ Open play daily — check in at the Turtle Shack</span>
      <span class="ticker__item"><b>DEAL</b> New-player clinic — first session on us</span>
      <span class="ticker__item">🧒 ATX Juniors summer camps — spots filling fast</span>
      <span class="ticker__item">🍹 Turtle Shack: full bar, 7 TVs, cold drinks &amp; concessions</span>
    </div>
    <div class="ticker__group" aria-hidden="true">
      <span class="ticker__item"><b>NEW</b> Summer memberships are open — train year-round on 8 pro courts</span>
      <span class="ticker__item">🏐 Coed 4s &amp; 6s leagues forming now — grab your team's spot</span>
      <span class="ticker__item">🎉 Book the whole venue — corporate &amp; private events, 8 courts + full bar</span>
      <span class="ticker__item">☀️ Open play daily — check in at the Turtle Shack</span>
      <span class="ticker__item"><b>DEAL</b> New-player clinic — first session on us</span>
      <span class="ticker__item">🧒 ATX Juniors summer camps — spots filling fast</span>
      <span class="ticker__item">🍹 Turtle Shack: full bar, 7 TVs, cold drinks &amp; concessions</span>
    </div>
  </div></div>
  <a class="ticker__cta" href="<?php echo $LINK['book']; ?>">Book a Court</a>
  <button class="burger" type="button" aria-label="Menu" aria-expanded="false" aria-controls="site-menu"><span></span><span></span><span></span></button>
</div>

<nav class="menu" id="site-menu" aria-label="Site menu" hidden>
  <a href="<?php echo $LINK['index']; ?>">Home</a>
  <a href="<?php echo $LINK['play']; ?>">Play</a>
  <a href="<?php echo $LINK['train']; ?>">Train</a>
  <a href="<?php echo $LINK['juniors']; ?>">ATX Juniors</a>
  <a href="<?php echo $LINK['leagues']; ?>">Leagues</a>
  <a href="<?php echo $LINK['events']; ?>">Host Events</a>
  <a class="menu__cta" href="<?php echo $LINK['book']; ?>" aria-current="page">Book a Court</a>
</nav>
<script>
(function(){
  var b=document.querySelector('.burger'),m=document.getElementById('site-menu');
  if(!b||!m)return;
  function set(open){m.hidden=!open;b.setAttribute('aria-expanded',open?'true':'false')}
  b.addEventListener('click',function(e){e.stopPropagation();set(m.hidden)});
  document.addEventListener('click',function(e){if(!m.hidden&&!m.contains(e.target))set(false)});
  document.addEventListener('keydown',function(e){if(e.key==='Escape'&&!m.hidden){set(false);b.focus()}});
  m.addEventListener('click',function(e){if(e.target.closest('a'))set(false)});
})();
</script>

<main>
  <header class="phero" style="background-image:url(<?php echo $ATXB; ?>images/photos/action-43.jpg)">
    <div class="wrap">
      <div class="breadcrumb"><a href="<?php echo $LINK['index']; ?>">Home</a> &rsaquo; <a href="<?php echo $LINK['play']; ?>">Play</a> &rsaquo; Book a Court</div>
      <span class="eyebrow">Court Reservations</span>
      <h1>Book a court.</h1>
      <p>Eight professional-grade sand volleyball courts, lit and open daily 7am to 11pm. Pick your court and time below.</p>
      <div class="actions">
        <a href="#reserve" class="btn btn-accent">See Availability</a>
        <a href="https://www.yourcourts.com/yourcourts/security/register/2892776" target="_blank" rel="noopener" class="btn btn-ghost">Sign Waiver</a>
      </div>
    </div>
  </header>

  <!-- rates (from the previous Book a Court page) -->
  <section class="panel"><div class="wrap">
    <div class="panel-head">
      <span class="eyebrow">Court rates</span>
      <h2>Pick your time</h2>
    </div>
    <div class="cards">
      <div class="sand card" style="--c:var(--teal)">
        <h3>Weekday Days</h3>
        <p class="price">$20 <small>/ hour</small></p>
        <p><b>Mon–Fri, 7am–6pm.</b> Non-holiday weekdays. Beat the clock and the crowds.</p>
      </div>
      <div class="sand card" style="--c:var(--coral)">
        <h3>Weekday Nights</h3>
        <p class="price">$40 <small>/ hour</small></p>
        <p><b>Mon–Fri, 6pm–11pm.</b> Prime time under the lights.</p>
      </div>
      <div class="sand card" style="--c:var(--gold)">
        <h3>Weekends</h3>
        <p class="price">$30 <small>/ hour</small></p>
        <p><b>Sat &amp; Sun, 7am–11pm.</b> One rate all day.</p>
      </div>
    </div>
    <p class="rates-note">Rates are per court for court reservations. Every player signs a waiver before stepping on the sand — <a class="inline-link" href="https://www.yourcourts.com/yourcourts/security/register/2892776" target="_blank" rel="noopener">sign yours online</a> to speed up check-in.</p>
  </div></section>

  <!-- live reservations: same YourCourts embed as the previous page -->
  <section class="panel" id="reserve"><div class="wrap">
    <div class="panel-head">
      <span class="eyebrow">Powered by YourCourts</span>
      <h2>Reserve your court</h2>
      <p>Choose a day, a court and a time. Trouble seeing the schedule? <a class="inline-link" href="https://www.yourcourts.com/yourcourts/facility/viewer/2892776" target="_blank" rel="noopener">Open it in YourCourts</a>.</p>
    </div>
    <div class="sand embed">
      <iframe name="viewer" title="ATX Beach court reservations (YourCourts)" src="https://www.yourcourts.com/yourcourts/facility/viewer/2892776" loading="lazy"></iframe>
    </div>
  </div></section>
</main>

<footer class="venue">
  <span class="venue__pitch"><b>8 lit pro courts</b> · white sand · full bar · leagues &amp; tournaments</span>
  <span class="venue__meta">
    <span>Open daily 7a–11p</span><span class="dot">·</span>
    <a href="tel:+15128789459">(512) 878-9459</a><span class="dot">·</span>
    <a href="https://maps.google.com/?q=11000+Middle+Fiskville+Road+Bldg+E+Austin+TX+78753" target="_blank" rel="noopener">11000 Middle Fiskville Rd, Austin</a><span class="dot">·</span>
    <span class="venue__social">
      <a href="https://www.instagram.com/atxbeach/" target="_blank" rel="noopener" aria-label="ATX Beach on Instagram"><svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="2.5" y="2.5" width="19" height="19" rx="5.5"/><circle cx="12" cy="12" r="4.3"/><circle cx="17.6" cy="6.4" r="1.1" fill="currentColor" stroke="none"/></svg></a>
      <a href="https://www.facebook.com/profile.php?id=61553887867812" target="_blank" rel="noopener" aria-label="ATX Beach on Facebook"><svg viewBox="0 0 24 24" width="18" height="18" fill="currentColor" aria-hidden="true"><path d="M22 12a10 10 0 1 0-11.56 9.88v-6.99H7.9V12h2.54V9.8c0-2.5 1.49-3.89 3.77-3.89 1.09 0 2.24.2 2.24.2v2.46h-1.26c-1.24 0-1.63.77-1.63 1.56V12h2.78l-.44 2.89h-2.34v6.99A10 10 0 0 0 22 12z"/></svg></a>
    </span>
  </span>
</footer>

<a class="waiver-fab" href="https://www.yourcourts.com/yourcourts/security/register/2892776" target="_blank" rel="noopener" aria-label="Sign your waiver">
  <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 20h9"/><path d="M16.5 3.5a2.12 2.12 0 0 1 3 3L7 19l-4 1 1-4Z"/></svg>
  Sign Waiver
</a>

<?php wp_footer(); ?>
</body>
</html>
