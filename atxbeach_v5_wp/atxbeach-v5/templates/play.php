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
<title>Play — Open Play &amp; Court Reservations | ATX Beach</title>
<meta name="description" content="Reserve one of 8 pro sand volleyball courts or drop into open play at ATX Beach in Austin. Check in at the Turtle Shack, sign your waiver, and get on the sand. Booking via YourCourts.">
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
  <a href="<?php echo $LINK['play']; ?>" aria-current="page">Play</a>
  <a href="<?php echo $LINK['train']; ?>">Train</a>
  <a href="<?php echo $LINK['juniors']; ?>">ATX Juniors</a>
  <a href="<?php echo $LINK['leagues']; ?>">Leagues</a>
  <a href="<?php echo $LINK['events']; ?>">Host Events</a>
  <a class="menu__cta" href="<?php echo $LINK['book']; ?>">Book a Court</a>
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
  <!-- court-style hero -->
  <header class="phero" style="background-image:url(<?php echo $ATXB; ?>images/photos/venue-9468.jpg)">
    <div class="wrap">
      <div class="breadcrumb"><a href="<?php echo $LINK['index']; ?>">Home</a> &rsaquo; Play</div>
      <span class="eyebrow">Open Play &amp; Court Reservations</span>
      <h1>Get on the sand.</h1>
      <p>Reserve one of our 8 pro courts for your crew, or drop into open play and jump straight into games. Court reservations run through YourCourts; open play runs on an ATX Beach membership.</p>
      <div class="actions">
        <a href="<?php echo $LINK['book']; ?>" class="btn btn-accent">Book a Court</a>
        <a href="https://goteamup.com/w9142954/p/9142954-atx-beach/memberships/223927/" target="_blank" rel="noopener" class="btn btn-ghost">Join Open Play</a>
      </div>
    </div>
  </header>

  <!-- ways to play: open play / leagues / tournaments -->
  <section class="panel"><div class="wrap">
    <div class="panel-head">
      <span class="eyebrow">Ways to play</span>
      <h2>Open play, leagues &amp; tournaments</h2>
      <p>However you like your volleyball — drop in for a session, join a season-long league, or bring a team to a tournament.</p>
    </div>
    <div class="cards">
      <div class="sand card" style="--c:var(--teal)">
        <h3>Open Play</h3>
        <p>Drop in solo or with a partner and rotate into games. All levels, all week — no full team required.</p>
        <a href="https://goteamup.com/w9142954/p/9142954-atx-beach/memberships/223927/" target="_blank" rel="noopener" class="btn btn-accent">Join Open Play</a>
      </div>
      <div class="sand card" style="--c:var(--purple)">
        <h3>Leagues</h3>
        <p>Coed 4s &amp; 6s leagues forming now — weekly matches, real standings, and a season-ending bracket.</p>
        <a href="<?php echo $LINK['leagues']; ?>" class="btn btn-accent">See Leagues</a>
      </div>
      <div class="sand card" style="--c:var(--coral)">
        <h3>Tournaments</h3>
        <p>One-day and weekend tournaments for every level, grassroots to open. Register a team and compete.</p>
        <a href="https://atxbeach.volleyballlife.com/tournaments/upcoming" target="_blank" rel="noopener" class="btn btn-accent">Find Tournaments</a>
      </div>
    </div>
  </div></section>

  <!-- how it works -->
  <section class="panel"><div class="wrap">
    <div class="panel-head">
      <span class="eyebrow">How it works</span>
      <h2>From reservation to first serve</h2>
      <p>Three quick steps and you're playing. New here? Open play is the easiest way to get a game going.</p>
    </div>
    <div class="cards">
      <div class="sand card"><span class="num">1</span><h3>Reserve or drop in</h3><p>Book a court by the hour through YourCourts, or grab a spot in an open play session — no full team required.</p></div>
      <div class="sand card"><span class="num">2</span><h3>Check in &amp; sign your waiver</h3><p>Stop by the Turtle Shack to check in. Every player completes a waiver before stepping on the sand.</p></div>
      <div class="sand card"><span class="num">3</span><h3>Play ball</h3><p>Eight pro-grade courts under 200-ft shade runways. Grab water at the Turtle Shack and play.</p></div>
    </div>
  </div></section>

  <!-- details + booking -->
  <section class="panel"><div class="wrap">
    <div class="split">
      <div class="sand prose">
        <h2>Open play &amp; court rentals</h2>
        <p>Whether you're rallying with friends or looking to meet new players, ATX Beach keeps the courts busy from 7am to 11pm.</p>
        <h3>Court reservations</h3>
        <ul>
          <li>Book any of 8 professional-grade sand courts by the hour.</li>
          <li>Great for groups, leagues, birthday games, and practice.</li>
          <li>Shaded by 200-ft runway structures — playable through Austin summers.</li>
        </ul>
        <h3>Open play</h3>
        <ul>
          <li>Drop in solo or with a partner and rotate into games.</li>
          <li>All levels welcome — from first-timers to competitive players.</li>
          <li>Check the live schedule in YourCourts for today's sessions.</li>
        </ul>
        <h3>What to bring</h3>
        <ul>
          <li>Outside food is welcome — bring a cooler. (No outside drinks except coffee, smoothies &amp; water.)</li>
          <li>Chairs are welcome; canopies are fine if they don't block walkways or views.</li>
          <li>Sunscreen, water, and your A-game.</li>
        </ul>
      </div>
      <aside class="sand aside">
        <span class="label">Powered by YourCourts</span>
        <h3>Ready to play?</h3>
        <p>Reserve a court or find an open play session. Waivers and check-in are handled at the venue.</p>
        <a href="<?php echo $LINK['book']; ?>" class="btn btn-accent">Book a Court</a>
        <a href="<?php echo $LINK['book']; ?>" class="btn btn-outline">See Open Play Times</a>
        <p class="fine">Live court schedule, powered by YourCourts.</p>
      </aside>
    </div>
  </div></section>

  <!-- tournaments (moved from Events) -->
  <section class="panel" id="tournaments"><div class="wrap">
    <div class="panel-head">
      <span class="eyebrow">Tournaments</span>
      <h2>Active &amp; upcoming brackets</h2>
      <p>Find your division, grab a partner, and register through VolleyballLife. Sample lineup below — see the live calendar for current events.</p>
    </div>
    <div class="events">
      <div class="sand event">
        <div class="date"><span class="m">Jun</span><span class="d">07</span></div>
        <div class="meta"><h3>Saturday Doubles — All Divisions</h3><p>2s tournament · AA / A / BB / B · cash &amp; prizes</p><span class="tag">VolleyballLife</span></div>
        <a href="https://atxbeach.volleyballlife.com/tournaments/upcoming" target="_blank" rel="noopener" class="btn btn-outline">Register</a>
      </div>
      <div class="sand event">
        <div class="date"><span class="m">Jun</span><span class="d">21</span></div>
        <div class="meta"><h3>TruVolley Texas Summer Series — Stop 1</h3><p>Multi-venue series · TVR-rated · all levels</p><span class="tag">VolleyballLife</span></div>
        <a href="https://atxbeach.volleyballlife.com/tournaments/upcoming" target="_blank" rel="noopener" class="btn btn-outline">Register</a>
      </div>
      <div class="sand event">
        <div class="date"><span class="m">Jul</span><span class="d">12</span></div>
        <div class="meta"><h3>Coed 4s Beach Bash</h3><p>Reverse coed 4s · team registration · food trucks</p><span class="tag">VolleyballLife</span></div>
        <a href="https://atxbeach.volleyballlife.com/tournaments/upcoming" target="_blank" rel="noopener" class="btn btn-outline">Register</a>
      </div>
    </div>
    <p class="note">Dates shown are samples — see the VolleyballLife calendar for the current schedule and divisions.</p>
  </div></section>

  <!-- truvolley (moved from Events) -->
  <section class="panel"><div class="wrap">
    <div class="split">
      <div class="sand prose">
        <h2>TruVolley &amp; the TVR rating system</h2>
        <p>ATX Beach is rolling out TruVolley and the TVR rating system to make matches more competitive and fair across every division. Earn a rating, track your progress, and find events at your level.</p>
        <ul>
          <li>TVR ratings tier players for balanced, competitive brackets.</li>
          <li>The TruVolley Texas summer series runs across multiple venues.</li>
          <li>Register and follow your results through VolleyballLife.</li>
        </ul>
      </div>
      <aside class="sand aside">
        <span class="label">Powered by VolleyballLife</span>
        <h3>Tournament registration</h3>
        <p>Browse active tournaments, divisions, and the TruVolley Texas series.</p>
        <a href="https://atxbeach.volleyballlife.com/tournaments/upcoming" target="_blank" rel="noopener" class="btn btn-accent">View Tournaments</a>
        <a href="<?php echo $LINK['events']; ?>" class="btn btn-outline">Host / Sponsor an Event</a>
        <p class="fine">Opens VolleyballLife in a new tab.</p>
      </aside>
    </div>
  </div></section>

  <!-- major events (moved from Events) -->
  <section class="panel" id="major"><div class="wrap">
    <div class="panel-head">
      <span class="eyebrow">Major Events</span>
      <h2>ATX Fit Fest &amp; festival-style events</h2>
      <p>Big, ticketed experiences for the whole community. Major event tickets are handled through TicketSocket.</p>
    </div>
    <div class="cards">
      <div class="sand card"><span class="num">5K</span><h3>ATX Fit Fest — 5K &amp; 10K</h3><p>A community run paired with a wellness expo. Bring the family, get moving, and celebrate at the venue.</p></div>
      <div class="sand card"><span class="num">EXPO</span><h3>Wellness Expo</h3><p>Local vendors, fitness brands, and activations alongside the race and the courts.</p></div>
      <div class="sand card"><span class="num">SUM</span><h3>Summer Series Finale</h3><p>The capstone celebration of the TruVolley Texas summer series — competition plus festival energy.</p></div>
    </div>
    <p class="note">Major-event ticketing runs through TicketSocket — link your TicketSocket event page here when it's live.</p>
  </div></section>

  <!-- cta -->
  <section class="panel"><div class="wrap">
    <div class="cta">
      <h2>Bring the crew. We've got the courts.</h2>
      <p>Eight courts, shade for days, and the Turtle Shack bar steps away. Book your spot and we'll see you on the sand.</p>
      <div class="actions">
        <a href="<?php echo $LINK['book']; ?>" class="btn btn-accent">Book Now</a>
        <a href="<?php echo $LINK['index']; ?>" class="btn btn-ghost">Back to Courts</a>
      </div>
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
