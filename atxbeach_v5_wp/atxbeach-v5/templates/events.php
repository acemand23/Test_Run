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
<title>Host an Event | ATX Beach</title>
<meta name="description" content="Host your corporate field day, private party, tournament, or sponsorship at ATX Beach — Austin's largest sand volleyball venue. Tell us your plans and our events team will follow up.">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<?php wp_head(); ?>
<link href="https://fonts.googleapis.com/css2?family=Oswald:wght@500;600;700&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="<?php echo $ATXB; ?>pages.css?v=<?php echo ATXBEACH_V5_VER; ?>">
<link rel="stylesheet" href="<?php echo $ATXB; ?>brand.css?v=<?php echo ATXBEACH_V5_VER; ?>">
</head>
<body class="page-events">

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
  <a href="<?php echo $LINK['events']; ?>" aria-current="page">Host Events</a>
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
  <header class="phero" style="background-image:url(<?php echo $ATXB; ?>images/site/league-group.jpg)">
    <div class="wrap">
      <div class="breadcrumb"><a href="<?php echo $LINK['index']; ?>">Home</a> &rsaquo; Host an Event</div>
      <span class="eyebrow">Private &amp; Corporate Events</span>
      <h1>Host it on the sand.</h1>
      <p>Corporate field days, team building, birthday parties, private tournaments, and sponsorships — the whole venue, 8 pro courts, and the full Turtle Shack bar are yours. Tell us what you're planning and our events team will follow up.</p>
      <div class="actions">
        <a href="#inquiry" class="btn btn-accent">Start Your Inquiry</a>
        <a href="tel:+15128789459" class="btn btn-ghost">Call (512) 878-9459</a>
      </div>
    </div>
  </header>

  <section class="panel" id="inquiry"><div class="wrap">
    <div class="split">
      <div class="sand prose">
        <span class="eyebrow">Tell us your plans</span>
        <h2>Request a host booking</h2>
        <p>Share a few details and LJ and the events team will get back to you with availability, options, and a quote.</p>
        <?php atxb_host_notice(); ?>
        <form class="hostform" method="post" action="<?php echo esc_url(admin_url('admin-post.php')); ?>">
          <input type="hidden" name="action" value="atxb_host_inquiry">
          <?php wp_nonce_field('atxb_host_inquiry', 'atxb_nonce'); ?>
          <!-- honeypot: real people leave this empty -->
          <div class="hp" aria-hidden="true"><label>Website<input type="text" name="website" tabindex="-1" autocomplete="off"></label></div>
          <div class="field-row">
            <label>Name<input type="text" name="name" required placeholder="Your name"></label>
            <label>Email<input type="email" name="email" required placeholder="you@example.com"></label>
          </div>
          <div class="field-row">
            <label>Phone<input type="tel" name="phone" placeholder="(512) 555-0100"></label>
            <label>Event type
              <select name="event_type">
                <option>Corporate / team building</option>
                <option>Private party / birthday</option>
                <option>Private tournament / league buyout</option>
                <option>Sponsorship / partnership</option>
                <option>Other</option>
              </select>
            </label>
          </div>
          <div class="field-row">
            <label>Preferred date<input type="date" name="event_date"></label>
            <label>Estimated guests<input type="number" name="guests" min="1" placeholder="e.g. 40"></label>
          </div>
          <label>Tell us about your event<textarea name="message" rows="5" placeholder="What are you planning? Dates, group size, catering/bar, anything else we should know."></textarea></label>
          <button type="submit" class="btn btn-accent">Send Inquiry</button>
          <p class="fine">We'll only use your info to follow up about your event.</p>
        </form>
      </div>
      <aside class="sand aside">
        <span class="label">What you can host</span>
        <h3>The whole venue is yours</h3>
        <ul>
          <li>8 lit pro sand courts under 200-ft shade runways</li>
          <li>Full Turtle Shack bar — 7 TVs, cold drinks &amp; concessions</li>
          <li>Corporate field days &amp; team building</li>
          <li>Birthday parties &amp; private groups</li>
          <li>Private tournaments &amp; league buyouts</li>
          <li>Sponsorships &amp; brand activations</li>
        </ul>
        <p class="fine">Prefer to talk it through? Call <a href="tel:+15128789459">(512) 878-9459</a>.</p>
      </aside>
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
