<?php
require __DIR__ . '/config.php';
require __DIR__ . '/includes/icons.php';
$year = date('Y');
?>
<!DOCTYPE html>
<html lang="en-GB">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Diamond Glow Cleaning Company — Residential, Commercial & End of Tenancy Cleaning in Telford, Shrewsbury & Newport</title>
<meta name="description" content="Background-checked, professionally supervised cleaning teams for homes, landlords and businesses across Telford & Wrekin, Shrewsbury and Newport. Part of Janaura Group Ltd.">
<link rel="icon" href="data:image/svg+xml,<svg xmlns=%22http://www.w3.org/2000/svg%22 viewBox=%220 0 24 24%22><rect width=%2224%22 height=%2224%22 rx=%226%22 fill=%22%23123D2F%22/><path d=%22M6 8h12l3 4-9 9-9-9z%22 fill=%22none%22 stroke=%22%23C7A153%22 stroke-width=%221.6%22/></svg>">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:opsz,wght@12..96,500;12..96,600;12..96,700&family=Instrument+Sans:wght@400;500;600;700&family=IBM+Plex+Mono:wght@500;600&display=swap" rel="stylesheet">
<link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<header class="site-header">
  <div class="container">
    <a href="#top" class="brand">
      <span class="brand-mark"><?= dg_icon('diamond') ?></span>
      <span class="brand-word">Diamond Glow<small>Cleaning Company</small></span>
    </a>
    <nav class="nav-links" id="nav-links">
      <a href="#services">Services</a>
      <a href="#how">How it works</a>
      <a href="#areas">Areas we cover</a>
      <a href="#reviews">Reviews</a>
      <a href="#book" class="btn btn-primary" style="padding:10px 20px;">Get a quote</a>
    </nav>
    <div class="header-actions">
      <a class="header-phone" href="tel:<?= htmlspecialchars(preg_replace('/\s+/', '', BUSINESS_PHONE_DISPLAY)) ?>">
        <?= dg_icon('phone') ?> <?= htmlspecialchars(BUSINESS_PHONE_DISPLAY) ?>
      </a>
      <button class="nav-toggle" id="nav-toggle" aria-label="Toggle menu" aria-expanded="false">
        <?= dg_icon('menu') ?>
      </button>
    </div>
  </div>
</header>

<main id="top">

  <!-- ================= HERO ================= -->
  <section class="hero">
    <div class="container">
      <div class="hero-copy">
        <span class="eyebrow">Telford &amp; Wrekin · Shrewsbury · Newport</span>
        <h1>A cleaner home is<br>never <em>far off the shine.</em></h1>
        <p class="lead">Diamond Glow sends a background-checked, professionally supervised team to your door — for homes, rentals and businesses that expect the job done properly, every time.</p>
        <div class="hero-ctas">
          <a href="#book" class="btn btn-primary"><?= dg_icon('calendar') ?> Book your clean</a>
          <a href="tel:<?= htmlspecialchars(preg_replace('/\s+/', '', BUSINESS_PHONE_DISPLAY)) ?>" class="btn btn-ghost"><?= dg_icon('phone') ?> Call <?= htmlspecialchars(BUSINESS_PHONE_DISPLAY) ?></a>
        </div>
        <div class="trust-row">
          <span class="trust-item"><?= dg_icon('badge') ?> Background-checked team</span>
          <span class="trust-item"><?= dg_icon('shield') ?> Fully insured</span>
          <span class="trust-item"><?= dg_icon('users') ?> Professionally supervised</span>
        </div>
      </div>

      <div class="glow-panel" aria-hidden="true">
        <div class="surface"></div>
        <div class="grid-lines"></div>
        <div class="glow-sweep"></div>
        <div class="panel-content">
          <span class="panel-tag"><?= dg_icon('sparkle') ?> Diamond Glow standard</span>
          <p class="panel-quote">Every surface checked. Every visit <span>supervised.</span></p>
          <div class="panel-stats">
            <div class="panel-stat"><b>3</b><small>Counties covered</small></div>
            <div class="panel-stat"><b>100%</b><small>Vetted staff</small></div>
            <div class="panel-stat"><b>Janaura</b><small>Group Ltd</small></div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- ================= TRUST STRIP ================= -->
  <div class="trust-strip">
    <div class="container">
      <div class="trust-strip-item"><?= dg_icon('badge') ?><div><b>Vetted cleaners</b><span>Every team member background-checked</span></div></div>
      <div class="trust-strip-item"><?= dg_icon('shield') ?><div><b>Fully insured</b><span>Cover for your home and belongings</span></div></div>
      <div class="trust-strip-item"><?= dg_icon('users') ?><div><b>Supervised visits</b><span>Quality checked, not left to chance</span></div></div>
      <div class="trust-strip-item"><?= dg_icon('leaf') ?><div><b>Janaura Group Ltd</b><span>Backed by an established group</span></div></div>
    </div>
  </div>

  <!-- ================= SERVICES ================= -->
  <section id="services">
    <div class="container">
      <div class="section-head">
        <span class="eyebrow">What we clean</span>
        <h2>One team, every kind of clean.</h2>
        <p>From a weekly refresh to a full end-of-tenancy turnaround, we scope the job to the property — not the other way round.</p>
      </div>
      <div class="services-grid">

        <div class="service-card">
          <div class="service-icon"><?= dg_icon('spray') ?></div>
          <h3>Residential Cleaning</h3>
          <p>Regular or one-off cleans for houses and flats — kitchens, bathrooms, living spaces, done properly.</p>
          <span class="from">One-off · Weekly · Fortnightly</span>
        </div>

        <div class="service-card">
          <div class="service-icon"><?= dg_icon('key') ?></div>
          <h3>End of Tenancy</h3>
          <p>A deposit-ready deep clean for tenants, landlords and letting agents, top to bottom.</p>
          <span class="from">Move-in &amp; move-out ready</span>
        </div>

        <div class="service-card">
          <div class="service-icon"><?= dg_icon('building') ?></div>
          <h3>Commercial Cleaning</h3>
          <p>Offices, shops and communal spaces kept presentable on a schedule that fits your opening hours.</p>
          <span class="from">Daily · Weekly contracts</span>
        </div>

        <div class="service-card">
          <div class="service-icon"><?= dg_icon('sparkle') ?></div>
          <h3>Deep Cleaning</h3>
          <p>The clean behind the clean — skirting boards, appliances, grout and every overlooked corner.</p>
          <span class="from">Recommended twice yearly</span>
        </div>

        <div class="service-card">
          <div class="service-icon"><?= dg_icon('sofa') ?></div>
          <h3>Carpet &amp; Upholstery</h3>
          <p>Stains, odours and everyday wear lifted from carpets, sofas and soft furnishings.</p>
          <span class="from">Add-on or standalone</span>
        </div>

        <div class="service-card">
          <div class="service-icon"><?= dg_icon('window') ?></div>
          <h3>Window Cleaning</h3>
          <p>Streak-free glass, frames and sills — inside, outside, or both.</p>
          <span class="from">Add-on to any visit</span>
        </div>

      </div>
    </div>
  </section>

  <!-- ================= HOW IT WORKS ================= -->
  <section id="how" class="band-bottle">
    <div class="container">
      <div class="section-head">
        <span class="eyebrow">How it works</span>
        <h2>Three steps to a properly clean space.</h2>
      </div>
      <div class="steps">
        <div class="step">
          <span class="num">01 — Request</span>
          <h3>Tell us the job</h3>
          <p>Fill in the form below with your property, service and preferred date. Takes under a minute.</p>
        </div>
        <div class="step">
          <span class="num">02 — Confirm</span>
          <h3>We schedule you in</h3>
          <p>We'll confirm your slot by phone, email or WhatsApp — whichever suits you.</p>
        </div>
        <div class="step">
          <span class="num">03 — Shine</span>
          <h3>The team arrives</h3>
          <p>A vetted, supervised cleaner turns up on time and leaves the place properly done.</p>
        </div>
      </div>
    </div>
  </section>

  <!-- ================= AREAS ================= -->
  <section id="areas">
    <div class="container">
      <div class="section-head">
        <span class="eyebrow">Where we work</span>
        <h2>Covering Telford &amp; Wrekin, Shrewsbury and Newport.</h2>
        <p>Based in Wellington, Telford — reachable across the wider county for both homes and businesses.</p>
      </div>
      <div class="areas-wrap">
        <span class="area-pill"><?= dg_icon('pin') ?> Telford &amp; Wrekin</span>
        <span class="area-pill"><?= dg_icon('pin') ?> Shrewsbury</span>
        <span class="area-pill"><?= dg_icon('pin') ?> Newport</span>
        <span class="area-pill"><?= dg_icon('pin') ?> Wellington</span>
      </div>
    </div>
  </section>

  <!-- ================= TESTIMONIALS ================= -->
  <section id="reviews" class="band-sage">
    <div class="container">
      <div class="section-head center" style="margin-bottom:44px;">
        <span class="eyebrow">Reviews</span>
        <h2>What clients notice first.</h2>
      </div>
      <div class="testi-grid">
        <div class="testi-card">
          <div class="stars"><?= str_repeat(dg_icon('star'), 5) ?></div>
          <p>“Turned up on time, worked through the whole flat without cutting corners. Booked them again the next month.”</p>
          <div class="testi-name">
            <span class="testi-avatar">R.</span>
            <div><b>Rachel, Telford</b><span>Residential clean</span></div>
          </div>
        </div>
        <div class="testi-card">
          <div class="stars"><?= str_repeat(dg_icon('star'), 5) ?></div>
          <p>“Used them for an end-of-tenancy clean between tenants. Got the deposit signed off with no back-and-forth.”</p>
          <div class="testi-name">
            <span class="testi-avatar">M.</span>
            <div><b>Michael, Shrewsbury</b><span>Landlord — end of tenancy</span></div>
          </div>
        </div>
        <div class="testi-card">
          <div class="stars"><?= str_repeat(dg_icon('star'), 5) ?></div>
          <p>“Our office is booked in weekly now. Same supervised team, consistent standard, easy to deal with.”</p>
          <div class="testi-name">
            <span class="testi-avatar">S.</span>
            <div><b>Sarah, Newport</b><span>Commercial contract</span></div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- ================= BOOKING ================= -->
  <section id="book">
    <div class="container">
      <div class="section-head">
        <span class="eyebrow">Get a quote</span>
        <h2>Book your clean.</h2>
        <p>Send us the details below — we'll email you back and can confirm instantly over WhatsApp.</p>
      </div>

      <div class="booking-wrap">
        <aside class="booking-aside">
          <div>
            <span class="panel-tag" style="background:rgba(246,245,239,.08);border:1px solid rgba(246,245,239,.18);"><?= dg_icon('diamond') ?> Diamond Glow standard</span>
            <h3>What every booking includes</h3>
            <p>No hidden extras. What you request is what turns up.</p>
            <ul class="aside-list">
              <li><?= dg_icon('check') ?> Background-checked, supervised cleaner</li>
              <li><?= dg_icon('check') ?> Confirmation by email or WhatsApp</li>
              <li><?= dg_icon('check') ?> Flexible one-off or recurring visits</li>
              <li><?= dg_icon('check') ?> Fully insured for your peace of mind</li>
            </ul>
          </div>
          <div class="aside-contact">
            <a href="tel:<?= htmlspecialchars(preg_replace('/\s+/', '', BUSINESS_PHONE_DISPLAY)) ?>"><?= dg_icon('phone') ?> <?= htmlspecialchars(BUSINESS_PHONE_DISPLAY) ?></a>
            <a href="mailto:<?= htmlspecialchars(BUSINESS_EMAIL) ?>"><?= dg_icon('mail') ?> <?= htmlspecialchars(BUSINESS_EMAIL) ?></a>
            <a href="https://wa.me/<?= htmlspecialchars(WHATSAPP_NUMBER) ?>" target="_blank" rel="noopener"><?= dg_icon('whatsapp') ?> Message us on WhatsApp</a>
          </div>
        </aside>

        <form class="booking-form" id="booking-form" novalidate>
          <input type="text" name="company_website" class="hp-field" tabindex="-1" autocomplete="off">

          <div class="form-grid">
            <div class="field">
              <label for="name">Full name</label>
              <input type="text" id="name" name="name" required autocomplete="name">
              <span class="err-msg"></span>
            </div>
            <div class="field">
              <label for="phone">Phone number</label>
              <input type="tel" id="phone" name="phone" required autocomplete="tel" placeholder="07…">
              <span class="err-msg"></span>
            </div>
            <div class="field">
              <label for="email">Email</label>
              <input type="email" id="email" name="email" required autocomplete="email">
              <span class="err-msg"></span>
            </div>
            <div class="field">
              <label for="postcode">Postcode</label>
              <input type="text" id="postcode" name="postcode" required autocomplete="postal-code" placeholder="TF1 2JJ">
              <span class="err-msg"></span>
            </div>
          </div>

          <div class="field full">
            <label for="address">Property address</label>
            <input type="text" id="address" name="address" required autocomplete="street-address">
            <span class="err-msg"></span>
          </div>

          <div class="form-grid">
            <div class="field">
              <label for="service_type">Service needed</label>
              <select id="service_type" name="service_type" required>
                <option value="">Choose a service</option>
                <option>Residential Cleaning</option>
                <option>End of Tenancy Cleaning</option>
                <option>Commercial Cleaning</option>
                <option>Deep Cleaning</option>
                <option>Carpet &amp; Upholstery</option>
                <option>Window Cleaning</option>
              </select>
              <span class="err-msg"></span>
            </div>
            <div class="field">
              <label for="property_size">Property size</label>
              <select id="property_size" name="property_size">
                <option value="">Select size</option>
                <option>Studio / 1 bed</option>
                <option>2 bedrooms</option>
                <option>3 bedrooms</option>
                <option>4+ bedrooms</option>
                <option>Commercial unit</option>
              </select>
            </div>
            <div class="field">
              <label for="preferred_date">Preferred date</label>
              <input type="date" id="preferred_date" name="preferred_date">
            </div>
            <div class="field">
              <label for="preferred_time">Preferred time</label>
              <select id="preferred_time" name="preferred_time">
                <option value="">Any time</option>
                <option>Morning (8am–12pm)</option>
                <option>Afternoon (12pm–4pm)</option>
                <option>Evening (4pm–7pm)</option>
              </select>
            </div>
          </div>

          <div class="field full">
            <label for="frequency">How often</label>
            <select id="frequency" name="frequency">
              <option value="">One-off</option>
              <option>Weekly</option>
              <option>Fortnightly</option>
              <option>Monthly</option>
            </select>
          </div>

          <div class="field full">
            <label>Extras</label>
            <div class="extras-grid">
              <label class="extra-check"><input type="checkbox" name="extras[]" value="Inside oven"> Inside oven</label>
              <label class="extra-check"><input type="checkbox" name="extras[]" value="Inside fridge"> Inside fridge</label>
              <label class="extra-check"><input type="checkbox" name="extras[]" value="Carpet cleaning"> Carpet cleaning</label>
              <label class="extra-check"><input type="checkbox" name="extras[]" value="Windows"> Windows</label>
            </div>
          </div>

          <div class="field full">
            <label for="notes">Anything else we should know</label>
            <textarea id="notes" name="notes" placeholder="Access instructions, pets, parking, specific areas to focus on…"></textarea>
          </div>

          <div class="form-foot">
            <button type="submit" class="btn btn-primary" id="booking-submit"><?= dg_icon('arrow') ?> Send booking request</button>
            <span class="form-note">We reply within one working day. Urgent? Call or WhatsApp us directly.</span>
          </div>

          <div class="form-status" id="form-status"></div>
        </form>
      </div>
    </div>
  </section>

</main>

<a class="wa-float" href="https://wa.me/<?= htmlspecialchars(WHATSAPP_NUMBER) ?>" target="_blank" rel="noopener" aria-label="Message us on WhatsApp">
  <?= dg_icon('whatsapp') ?>
</a>

<footer class="site-footer">
  <div class="container">
    <div class="footer-grid">
      <div class="footer-brand">
        <a href="#top" class="brand"><span class="brand-mark" style="color:var(--gold);"><?= dg_icon('diamond') ?></span><span class="brand-word">Diamond Glow<small style="color:rgba(246,245,239,.55);">Cleaning Company</small></span></a>
        <p><?= htmlspecialchars(BUSINESS_ADDRESS) ?>. Part of <?= htmlspecialchars(BUSINESS_GROUP) ?>.</p>
        <div class="footer-social">
          <a href="<?= htmlspecialchars(BUSINESS_FACEBOOK) ?>" target="_blank" rel="noopener" aria-label="Facebook"><?= dg_icon('facebook') ?></a>
          <a href="https://wa.me/<?= htmlspecialchars(WHATSAPP_NUMBER) ?>" target="_blank" rel="noopener" aria-label="WhatsApp"><?= dg_icon('whatsapp') ?></a>
        </div>
      </div>
      <div class="footer-col">
        <h4>Services</h4>
        <ul>
          <li><a href="#services">Residential Cleaning</a></li>
          <li><a href="#services">End of Tenancy</a></li>
          <li><a href="#services">Commercial Cleaning</a></li>
          <li><a href="#services">Deep Cleaning</a></li>
        </ul>
      </div>
      <div class="footer-col">
        <h4>Areas</h4>
        <ul>
          <li><a href="#areas">Telford &amp; Wrekin</a></li>
          <li><a href="#areas">Shrewsbury</a></li>
          <li><a href="#areas">Newport</a></li>
        </ul>
      </div>
      <div class="footer-col">
        <h4>Contact</h4>
        <ul>
          <li><a href="tel:<?= htmlspecialchars(preg_replace('/\s+/', '', BUSINESS_PHONE_DISPLAY)) ?>"><?= htmlspecialchars(BUSINESS_PHONE_DISPLAY) ?></a></li>
          <li><a href="mailto:<?= htmlspecialchars(BUSINESS_EMAIL) ?>"><?= htmlspecialchars(BUSINESS_EMAIL) ?></a></li>
          <li><a href="#book">Book online</a></li>
        </ul>
      </div>
    </div>
    <div class="footer-bottom">
      <span>© <?= $year ?> Diamond Glow Cleaning Company · <?= htmlspecialchars(BUSINESS_GROUP) ?></span>
      <span>Built with care in Telford</span>
    </div>
  </div>
</footer>

<script src="assets/js/main.js"></script>
</body>
</html>
