<?php
/**
 * Diamond Glow Cleaning Company — site configuration
 * -----------------------------------------------------------------
 * Fill in the SMTP_* values below before going live. Everything else
 * (business details, WhatsApp number, service areas) is already set
 * from the information provided.
 * -----------------------------------------------------------------
 */

// ---- Gmail SMTP (used to email every booking to the business) ----
// 1. Go to https://myaccount.google.com/apppasswords (2-Step Verification
//    must be turned on for info.cleaningserviceuk@gmail.com first).
// 2. Create an App Password for "Mail" / "Other (Diamond Glow site)".
// 3. Paste the 16-character password below (no spaces).
define('SMTP_HOST', 'smtp.gmail.com');
define('SMTP_PORT', 587);
define('SMTP_USERNAME', 'info.cleaningserviceuk@gmail.com');
define('SMTP_APP_PASSWORD', 'PASTE_YOUR_16_CHARACTER_GMAIL_APP_PASSWORD_HERE');

// Where booking emails are sent (can be the same Gmail address, or split
// several recipients with a comma).
define('NOTIFY_TO_EMAIL', 'info.cleaningserviceuk@gmail.com');
define('NOTIFY_TO_NAME', 'Diamond Glow Cleaning Company');
define('NOTIFY_FROM_EMAIL', 'info.cleaningserviceuk@gmail.com');
define('NOTIFY_FROM_NAME', 'Diamond Glow Website');

// ---- WhatsApp ----
// UK mobile number in international format, digits only (no + or spaces).
define('WHATSAPP_NUMBER', '447904287836');

// Optional: fully automatic "server sends the WhatsApp message for you"
// via CallMeBot's free API. This only works for sending TO THE PHONE
// THAT GENERATED THE API KEY (i.e. it can message the business owner's
// own WhatsApp automatically, it cannot message arbitrary customers —
// that requires the paid WhatsApp Business API). Leave blank to skip.
// Get a key by messaging CallMeBot's number from +44 7904 287836 —
// see https://www.callmebot.com/blog/free-api-whatsapp-messages/
define('CALLMEBOT_API_KEY', '');

// ---- Business details ----
define('BUSINESS_NAME', 'Diamond Glow Cleaning Company');
define('BUSINESS_PHONE_DISPLAY', '+44 7904 287836');
define('BUSINESS_EMAIL', 'info.cleaningserviceuk@gmail.com');
define('BUSINESS_ADDRESS', 'Wellington, Telford, United Kingdom, TF1 2JJ');
define('BUSINESS_AREAS', 'Telford & Wrekin, Shrewsbury, Newport');
define('BUSINESS_GROUP', 'Janaura Group Ltd');
define('BUSINESS_FACEBOOK', 'https://www.facebook.com/profile.php?id=61586857318989');
