# Diamond Glow Cleaning Company — Website

A booking website built for Diamond Glow Cleaning Company (part of Janaura
Group Ltd). Visitors fill in the booking form; the order is emailed
straight to the business Gmail inbox, and the customer gets a one-tap
WhatsApp link to confirm instantly.

## What's inside

```
index.php              The site (hero, services, how it works, areas,
                        reviews, booking form, footer)
process-booking.php    Handles the booking form, sends the email, builds
                        the WhatsApp link
config.php              All the settings you need to edit (see below)
includes/icons.php      Custom hand-built line-icon set (no icon fonts,
                        no stock clip-art)
lib/PHPMailer/          PHPMailer, used to send mail over Gmail SMTP
                        (App Passwords don't work with PHP's built-in
                        mail() function on most hosts, so this is the
                        reliable route)
assets/css/style.css    All styling — colour, type, layout, animation
assets/js/main.js       Mobile menu, scroll reveal, form submission
```

## 1. Set up Gmail so it can send mail

Gmail requires an **App Password** for this — your normal Gmail password
will not work here.

1. Turn on 2-Step Verification on `info.cleaningserviceuk@gmail.com`:
   https://myaccount.google.com/security
2. Create an App Password: https://myaccount.google.com/apppasswords
   (choose "Mail" as the app).
3. Copy the 16-character password Google gives you.
4. Open `config.php` and paste it into `SMTP_APP_PASSWORD`.

That's it — every booking will now land in that inbox, formatted and
ready to action, with "reply" already addressed back to the customer.

## 2. WhatsApp — how it actually works here

Being upfront about this, because it's easy to overpromise:

- **What's fully automatic:** every booking is emailed the moment it's
  submitted — no action needed from anyone.
- **What's one tap, not zero taps:** after submitting, the customer sees
  a "Confirm instantly on WhatsApp" button (and there's a floating
  WhatsApp button site-wide). It opens WhatsApp with the booking details
  already typed in, addressed to `+44 7904 287836` — the customer just
  hits send. This is the standard, reliable, free way for a website to
  hand off to WhatsApp.
- **Fully hands-off "server texts the customer on WhatsApp"** requires
  Meta's paid WhatsApp Business API (or a reseller like Twilio) — that's
  a genuine limitation of WhatsApp itself, not of this site.
- **Optional middle ground:** if you want the *server* to auto-ping the
  *business owner's own* WhatsApp the moment a booking comes in (in
  addition to the email), you can use CallMeBot's free API. Message
  their number from +44 7904 287836 to get a personal API key (see
  https://www.callmebot.com/blog/free-api-whatsapp-messages/), then
  paste it into `CALLMEBOT_API_KEY` in `config.php`. This only sends to
  that one phone — it can't message customers directly.

## 3. Hosting requirements

- PHP 7.4+ (PHP 8.x recommended).
- Outbound connections allowed on port 587 (most standard web hosts
  allow this; some very restrictive hosts block outbound SMTP — check
  with your host if mail doesn't arrive).
- No database needed — nothing else to set up.

Upload the whole folder to your host (e.g. via FTP/cPanel File Manager),
keeping the folder structure intact, then visit `index.php`.

## 4. Customising

- **Colours & fonts:** all defined as CSS variables at the top of
  `assets/css/style.css` (`--bottle`, `--gold`, `--chalk`, etc.) —
  change them once, they apply everywhere.
- **Business details, phone, email, service areas:** edit the bottom
  section of `config.php`.
- **Copy (headlines, service descriptions, testimonials):** edit
  directly in `index.php` — it's plain HTML/PHP, no build step.
- **Icons:** `includes/icons.php` holds every icon as a simple SVG path
  — add a new one by adding a key to the `$icons` array.

## 5. Before going live

- [ ] Add the real Gmail App Password in `config.php`
- [ ] Swap the three testimonials for real client reviews when available
- [ ] Point a real domain at the hosting folder
- [ ] Test the booking form end-to-end and confirm the email arrives
- [ ] Consider adding Google Analytics / Meta Pixel if you track leads
