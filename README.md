# In Charge Services: WordPress homepage redesign

Custom WordPress theme for [inchargeservices.com.au](https://inchargeservices.com.au/) with a global header and footer, a conversion focused homepage and refined inner page templates.

## What's inside

```
incharge-services/          The theme (zip this folder to install)
  header.php / footer.php   Global header, contact + map + form section, footer
  front-page.php            Homepage redesign
  page.php / single.php     Inner pages (Elementor pages keep their own layout)
  index.php                 Latest News, archives and search
  templates/                Extra page templates (Full Width, Branded Banner)
  inc/                      Helpers, icons, Customizer options, enquiry handler, menus
  assets/css/main.css       All styles
  assets/js/main.js         Interactions and scroll effects
preview/                    Static HTML snapshots for quick review
```

## Install

Version 2.0 (compassion design, ACF fields, Contact Form 7 forms): see `incharge-services/INSTALL.md`.


1. Zip the `incharge-services` folder and upload it in **Appearance > Themes > Add New > Upload Theme**, then activate it.
2. **Settings > Reading**: keep a static homepage. The theme's `front-page.php` renders the new homepage automatically.
3. **Appearance > Menus**: assign your existing main menu to **Primary Menu**. If no menu is assigned, the theme shows the current site structure (Home, About Us, Services with all sub services, Referrals, Latest News, Careers, Contact Us). Footer columns can use their own menu locations or the built-in defaults.
4. **Appearance > Customize > In Charge Services**: phone, email, address, hours, social links, map location and forms.
5. **Appearance > Customize > Site Identity**: set the logo (otherwise the current logo is used).

### Forms

Both the banner form and the form above the footer work out of the box with a built-in enquiry handler (nonce, honeypot and timing spam checks) that emails `care@inchargeservices.com.au` through `wp_mail`.

To keep using WPForms (and its reCAPTCHA), paste the shortcode, for example `[wpforms id="2471" title="false"]`, into **Banner form shortcode** and/or **Contact section form shortcode** in the Customizer. The theme restyles the plugin form to match. When a reCAPTCHA badge is present, the scroll to top button moves above it automatically.

### Elementor inner pages

Pages built with Elementor render full width between the new global header and footer, and pick up the new typography and the 1440px / 1880px container widths. If the site uses Elementor Pro Theme Builder header or footer templates, disable those so the theme's global header and footer are used. Non Elementor pages get the branded banner with breadcrumbs and polished content typography. Two extra page templates are available: **Full Width (no banner)** and **Branded Banner + Content**.

## Design notes

- Brand colours from the current site (navy `#36465B`, deep navy `#1F2833`, sky `#6FB2CB`, light sky `#ADD8E6`), current logos, photography and copy.
- Typography upgraded to Fraunces (display serif headings) with Plus Jakarta Sans for body text.
- Full width photo banner, expanding service photo strip, stacked numbered cards, owner photo with animated timeline, outlined step numbers, map with contact tiles.
- Container max width 1440px on desktop and laptop, 1880px from 1920px screens.
- Banner: H1, paragraph and CTAs on the left, enquiry form on the right. Banner content shows immediately (no reveal animation).
- Phone icon in a dark circle with a sky ring sits to the left of the hamburger menu.
- Floating "Call Now" button at the bottom centre on mobile.
- Every service panel and news card is a single clickable link.
- All CTAs use solid backgrounds. No em dashes in any content or eyebrow.
- Centred titles and paragraphs have no max width.
- Scroll reveal, parallax, marquee, card spotlight, animated step line, scroll progress bar, all disabled for users who prefer reduced motion.
- No analytics or tracking code.
