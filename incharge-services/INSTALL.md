# In Charge Services (Compassion) theme 2.0

## Before you start
1. Take a full backup (UpdraftPlus: database, plugins, themes, uploads).
2. Keep **WPForms Lite** active (the forms use it). Contact Form 7 also works if WPForms is not installed.
3. Keep **Advanced Custom Fields** active (free ACF or ACF Pro both work).

## Install
1. Appearance > Themes > Add New > Upload Theme, choose `incharge-services-2.0.0.zip`, Install.
2. Use **Live Preview** first to check the homepage and a few pages, then **Activate**.
3. Visit the dashboard once as an administrator. The theme creates three forms in
   WPForms > All Forms: *In Charge: Enquiry*, *In Charge: Referral* and
   *In Charge: Careers application*. They email the address set in
   Appearance > Customise > In Charge Services. Field CSS classes (ics-half,
   ics-chips, ics-ico--*, ics-group--*) control the layout, so keep them when editing.
4. If Elementor Pro Theme Builder has header or footer templates, set their display
   conditions to none so the theme's header and footer show.

## How pages are built
Pages on these addresses use their new layouts automatically, nothing to change:

| Address | Layout |
|---|---|
| / (static homepage) | Homepage |
| /about-us/ | About Us |
| /disability-support-services/ | Services |
| /ndis-personal-care-providers/, /social-support-services-adelaide/, /ndis-community-access-adelaide/, /house-cleaning-cleaning-services-adelaide/, /home-gardening-services-adelaide/, /home-maintenance-services-adelaide/, /decluttering-services-adelaide/, /continence-assessment/ | Service page |
| /referrals/ | Referrals |
| /careers/ | Careers |
| /contact-us/ | Contact |

Any other page can use these layouts by picking an "In Charge: ..." template in
Page Attributes. Other pages keep their Elementor design inside the new header and footer.
The old Elementor content of the pages above is not deleted, just not shown.

## Editing content (ACF)
* **Home page**: every homepage section, plus the shared NDIS plan band, Getting started
  steps, FAQ and Get in touch text used across the site.
* **Every other page**: banner, intro, steps, FAQ and which extra sections show.
* **About Us**: welcome, mission and vision, values and the team.

Every field is optional. An empty field keeps the approved design copy, so the site
looks complete before anything is entered. Lists (steps, FAQ, values, team) have
numbered slots and a "Number to show" field.

Phone, email, address, hours, social links and the map come from
Appearance > Customise > In Charge Services.

## Rolling back
Activate the previous theme (In Charge Services, Astra Child). Nothing in the database
is changed by this theme apart from the three new WPForms forms and any ACF
values you enter.
