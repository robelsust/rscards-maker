=== RsCards Maker – Greeting Cards, E-Cards, Birthday & Holiday Wishes ===
Contributors: therssoftware
Donate link: https://therssoftware.com/
Tags: greeting cards, ecards, birthday cards, card maker, holiday cards
Requires at least: 6.0
Tested up to: 7.2
Requires PHP: 7.4
Stable tag: 1.2.3
License: GPLv2 or later
License URI: http://www.gnu.org/licenses/gpl-2.0.html

Create, customize, and share 3D greeting cards, birthday e-cards, and holiday wishes with animated envelope reveal and scheduled delivery.

== Description ==

**Watch the Full Video Walkthrough:**

https://youtu.be/PkxG1hZWTBk

[Try Live Interactive Demo](https://rscards.gowpdemo.com/)


Bring holiday joy, celebration, and connection to your WordPress website! **RsCards Maker** is the complete, self-hosted **All-in-One WordPress Digital Greeting & eCard Platform**. Unlike third-party SaaS widgets that charge hefty monthly subscription fees, RsCards Maker is 100% self-hosted, privacy-friendly, and completely free!

### 🌟 Key All-in-One Features:

* 💌 **24 Bundled Holiday & Celebration Card Designs + Custom Uploads:** High-resolution templates for Christmas, New Year, Birthday, Valentine's, Thanksgiving, Winter Holidays, Season's Greetings, Thank You, and Celebrations—plus the ability to upload your own artwork directly from the WordPress Media Library!
* 👁️ **Template Visibility & Curation Controls:** Toggle individual templates between Active and Hidden with a single click, or hide all default templates to showcase only your own custom designs.
* ✉️ **3D Interactive Animated Envelope Reveal:** Recipients open an interactive digital envelope that unseals with celebratory confetti and an optional cheerful holiday chime sound.
* 📅 **Scheduled Delivery via WP-Cron:** Visitors can send cards immediately or schedule them for a future holiday morning (e.g. Dec 25th or Jan 1st).
* 👥 **Multi-Recipient Delivery:** Send holiday cheer to multiple friends or colleagues simultaneously with comma-separated recipient addresses.
* 💬 **Instant WhatsApp & Direct Link Sharing:** Generate a shareable 3D envelope link with one click to share directly via WhatsApp, messaging apps, or social media.
* 👁️ **Real-Time Interactive Live Preview:** Visitors see their personalized message, typography, font size, and text color render live on the card before sending.
* 🎨 **Typography & Color Customizer:** Choose from elegant festive handwriting fonts (Dancing Script, Pacifico, Caveat, Sacramento, Poppins) and custom text colors.
* 📥 **Client-Side High-Res Image Download:** Visitors can download their personalized card directly as a high-res PNG image with custom typography to save or share.
* 🛒 **WooCommerce Checkout Gift eCard:** (Optional) Seamlessly attaches a personalized digital holiday eCard option to WooCommerce checkout.
* 📊 **Admin Submissions Log & CSV Export:** Track all sent, scheduled, and viewed greeting cards, view interactive cards, and export logs to CSV.
* 🔒 **100% Autonomous & Privacy-Safe:** All card templates, audio, and scripts run locally on your WordPress site. Zero third-party tracking, zero external SaaS lock-in, and zero monthly fees.

---

### 👑 Premium Features (RsCards Maker Pro):

Looking for professional-grade greeting card capabilities? RsCards Maker Pro unlocks:

* 🎨 **Premium Template Library:** 100+ professionally designed templates across 20+ categories including Wedding, Baby Shower, Graduation, Corporate, and more.
* 📸 **Photo Card Builder:** Upload personal photos as card backgrounds with overlay text, filters, and frames.
* 🏢 **White-Label Branding:** Remove "Powered by RsCards", add your company logo, and use custom domain links.
* 📊 **Advanced Analytics:** Open rates, view duration, device breakdown, and geographic data for sent cards.
* 👥 **Unlimited Recipients:** Send to unlimited recipients per card (free edition: 5 max).
* ✍️ **Advanced Text Editor:** Multiple text zones, text shadows, outlines, and gradient text effects.
* 📱 **QR Code Cards:** Generate printable QR codes that link to the 3D envelope experience.
* 📧 **SMTP Delivery:** SMTP integration, delivery tracking, bounce handling, and retry logic.
* 🔤 **Custom Font Uploads:** Upload your own .woff2 font files for unique typography.

[Learn more about RsCards Maker Pro & Pricing](https://wp.therssoftware.com/plugins/rscards-maker/)

---

== Installation ==

1. In your WordPress Admin, go to **Plugins > Add New**.
2. Search for `RsCards Maker`.
3. Click **Install Now**, then click **Activate**.
4. Use the shortcode `[rs-cards-maker]` or add the **RsCards Greeting Card Maker** block to any page!
5. Manage templates, upload custom artwork, and view sent cards in **RS Cards Maker** in the admin sidebar.

== Frequently Asked Questions ==

= How do I display the greeting card maker on a page? =
You can either paste the shortcode `[rs-cards-maker]` or add the native **RsCards Greeting Card Maker** Gutenberg block in the WordPress block editor.

= Can I hide the default templates or show only specific cards? =
Yes! In **RS Cards Maker > All Cards**, you can toggle any template between Active and Hidden with one click, or use the **Hide All Default Templates** button to showcase only your own custom designs. You can also use the shortcode `[rs-cards-maker include="100,101"]` or `[rs-cards-maker hide_defaults="true"]` to embed only specific card designs on any page.

= Can I upload my own card designs? =
Yes! In **RS Cards Maker > All Cards**, click **+ Upload Custom Card Artwork** to upload any image from your WordPress Media Library with custom title, category, and default message.

= Can visitors schedule cards for Christmas or New Year? =
Yes! Visitors can toggle **Schedule for Later** and pick their desired delivery date and time. WordPress Cron automatically processes and sends scheduled cards on time.

= Does the recipient experience an animated envelope? =
Yes! Each card email and shareable link opens a private, dedicated 3D interactive envelope with celebratory confetti, holiday bell chimes (with sound toggle), and action buttons.

= Can I export sent card records? =
Yes, simply visit **RS Cards Maker > Submissions Log** and click **Export to CSV**.

= Why are greeting card emails not arriving in the inbox? =
RsCards Maker sends emails via WordPress's built-in `wp_mail()` function. If cards are marked as accepted for sending but do not arrive, your web host's default PHP mail is likely being filtered by Gmail, Outlook, or Yahoo. Go to **RS Cards Maker > Settings**, set a **Sender "From" Email Address** matching your own domain (instead of a free Gmail/Yahoo address), install an authenticated SMTP plugin such as FluentSMTP or WP Mail SMTP, and use the built-in **Send Test Email** tool to verify inbox delivery.

== Screenshots ==

1. **Interactive Greeting Card Customizer:** Real-time live preview with card selector and styling controls.
2. **Festive Card Templates Gallery:** 12 bundled holiday cards across Christmas, New Year, and Celebrations.
3. **Responsive HTML Email Delivery:** Gorgeous mobile-friendly greeting card received in recipient's inbox.
4. **Instant Card Image Download:** High-resolution card export generated directly in the browser.
5. **Admin Submissions Log:** History of sent cards with recipient details and date tracking.
6. **Native Gutenberg Block:** Visual block editor integration for pages and posts.

== Changelog ==

= 1.2.3 =
* **Feature:** Added a dedicated **Sender "From" Email Address** setting in **RS Cards Maker > Settings** so cards can be sent from a domain-matched email address instead of falling back to the WordPress Administration Email.
* **Feature:** Added a built-in **Test Email Delivery** tool in Settings to verify `wp_mail()` / SMTP delivery and surface exact `wp_mail_failed` error messages.
* **Enhancement:** Added an automatic domain-mismatch deliverability notice when the active `From` email does not match your site's domain.
* **Fix:** Improved email header sanitization for `From` and `Reply-To` display names so characters like `&` are no longer HTML-encoded in recipient inboxes.

= 1.2.2 =
* **Enhancement:** Added clickable PRO feature badges in Free edition settings linking to RsCards Maker Pro details.

= 1.2.1 =
* **Feature:** Template Visibility Controls — Enable or disable individual greeting card templates directly from the All Cards admin gallery with one-click Show/Hide action buttons.
* **Feature:** Hide Default Templates Global Setting — Option in Settings and All Cards toolbar to hide all 24 built-in holiday templates and showcase only custom uploaded designs.
* **Feature:** Enhanced Shortcode Filtering — Added `include`, `cards`, `exclude`, `categories`, and `hide_defaults` attributes to `[rs-cards-maker]` for granular per-page card curation.
* **Enhancement:** Dynamic Category Filters — Frontend category filter bar automatically adapts to show only categories with active cards, cleanly hiding when a single category is displayed.
* **Enhancement:** WooCommerce Checkout sync — Only active, visible cards are offered in the checkout gift eCard dropdown.

= 1.2.0 =
* **Feature:** 3D Interactive Animated Envelope Reveal on dedicated recipient view page (`?rscard_view=TOKEN`).
* **Feature:** Web Audio holiday chime music and celebratory confetti effect upon opening.
* **Feature:** Scheduled Delivery option powered by automated WP-Cron.
* **Feature:** Multi-recipient sending supported with comma-separated email list.
* **Feature:** Instant WhatsApp and direct shareable link generator with copy-to-clipboard.
* **Feature:** Custom Card Artwork Uploader directly from WordPress Media Library.
* **Feature:** Optional WooCommerce checkout eCard gift add-on.
* **Feature:** Submissions Log search filter and one-click CSV export.
* **UI/UX:** Redesigned customize header to clean, modern native WordPress card styling.

= 1.1.0 =
* **Major Overhaul:** Eliminated all external server dependencies; bundled 12 high-resolution card templates locally for 100% offline reliability.
* **Feature:** Added Real-Time Interactive Live Card Preview on frontend and admin customizer.
* **Feature:** Added direct client-side high-res Card Image Download (HTML5 Canvas).
* **Feature:** Added native Gutenberg Block (`rscards-maker/card-creator`).
* **Feature:** Added Admin Submissions Log dashboard to monitor and manage sent cards.
* **Feature:** Added Category filtering (Christmas, Winter, New Year, Holiday, Thank You, Celebration).
* **Performance:** Removed jQuery dependencies — now 100% modern, lightweight Vanilla JavaScript.
* **Security:** Added CSRF nonce protection and user capability checks to all admin actions.
* **Fix:** Removed Imagick dependency to eliminate server fatal errors on PHP environments without Imagick.
* **Fix:** Resolved PHP 8.1–8.4 `FILTER_SANITIZE_STRING` deprecations with modern sanitization routines.
* **Compatibility:** Tested and verified with WordPress 7.1 and PHP 8.1, 8.2, 8.3, 8.4.
* **i18n:** Added translation packages for Spanish, German, French, Italian, and Portuguese.

= 1.0.0 =
* Initial release.

== Upgrade Notice ==

= 1.2.1 =
Maintenance & feature update: Template visibility controls, custom design only mode, and granular shortcode card inclusion.

= 1.2.0 =
Major upgrade: All-in-One eCard platform with 3D animated envelope opening, scheduled delivery, WhatsApp sharing, custom media uploads, and WooCommerce integration.

= 1.1.0 =
Major update: Bundled local card templates, real-time live preview, Gutenberg block, submissions log, and WordPress 7.1 compatibility.
