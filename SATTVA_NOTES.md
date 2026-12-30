# SATTVA x ARN Capital – Prototype Notes

## Links
- Live prototype: https://sattva-partnered.onrender.com
- GitHub: https://github.com/Karthikkk07/sattva_partnered-
- Render service: https://dashboard.render.com/web/srv-dcn29okipgvc73b2o8cg (service `sattva-partnered`, Docker, Free)

## What it is
PHP prototype site for ARN Capital in partnership with Sattva Group: Home, Sattva Aangane, Sattva Songbird, Sattva City, Contact, callback/enquiry form.
Code: `public_html/` (content and prices in `inc/data.php`).

## Contact on site
+91 98456 10894

## Sources
- Aangane: Janaki's message + Aangane brochure (4 BHK / duplex price "On request")
- Songbird: message + Phase 2 brochure (2 BHK / 3 BHK plan samples)
- Sattva City: cost sheet, master plan, binder (first cost sheet only; "20*5" plan not shown)

## Caveats
- Free Render plan sleeps; first load ~50 sec.
- Leads saved to `data/leads.csv`, wiped on each redeploy; email alerts off.
- Site is `noindex` + robots Disallow (remove before going live).
- Prices tentative, need ma'am's confirmation.
- Partnership wording assumed ("In partnership with Sattva Group").
- Spell check done; "Vaastu" made consistent.

## Message sent to Sir
Good afternoon Sir, I've made a prototype website for ARN Capital in partnership with Sattva (Aangane, Songbird and Sattva City): https://sattva-partnered.onrender.com

The first load may take about 50 seconds. Prices are tentative until confirmed. I'd appreciate your feedback.

## Possible next steps
- Add remaining Songbird / Sattva City unit plans
- Show second City payment plan
- Make repo private
- Persistent lead storage / email alerts

## Update: all ongoing Sattva Group Bangalore projects added (30 Dec)
Home page now also lists every other ongoing Sattva Group project in Bangalore (source: sattvagroup.com/residential/on-going/bengaluru-on-going/),
not just the 3 we have full pages for:
- Sattva Amritya, Sattva Ekatra, Sattva Aeropolis Phase II, Sattva Vasanta Cove, Sattva Aaranya, Sattva Vasanta Skye, Sattva Park Cubix - Phase II

Each card has a short description/location pulled from the Sattva Group site, a "Get a call back" button that opens our enquiry
form pre-filled with that project (so we still capture the lead), and a link to the official Sattva Group page for full details/images
(we don't have brochures for these 7 yet). `api-lead.php` now accepts these project names instead of resetting them to "Not sure yet".

Next: once ma'am/sir shares brochures and cost sheets for any of these 7, we can build full detail pages for them the same way we did
for Aangane, Songbird and Sattva City.

## Update: images fixed, Lumina + completed projects added, 3 marked as "Most Popular" (30 Dec, later same day)
- Images on the "all ongoing projects" cards were broken because sattvagroup.com's CDN blocks hotlinked embeds (checked a
  Referer header). Downloaded the real images and now serve them locally from `public_html/img/other/` and `public_html/img/completed/`.
- Added **Sattva Lumina** (Yelahanka, Doddaballapura Main Road) to the ongoing projects grid - it was missing before.
- Aangane, Songbird and Sattva City are now explicitly labelled **"Most popular Sattva projects"** at the top of the home page.
- Added a **"Completed Sattva Group projects in Bengaluru"** section (Senorita, Northland, Celesta, Cadenza, Aspire, Opus,
  Misty Charm) so resale/possession enquiries can also be captured.
- Added a short **"Sattva Group beyond Bengaluru"** list linking to Sattva's own Hyderabad/Pune/Goa/Coimbatore project pages
  for completeness, since ARN Capital currently only actively serves Bengaluru buyers.
- `lead_form()` and `api-lead.php` updated so enquiries for any of these (ongoing or completed) are saved with the correct
  project name instead of falling back to "Not sure yet".

## Update: footer rebuilt to match AUM Capital's depth (30 Dec, later again)
Footer only listed the 3 featured projects and had a plain 3-column layout. Rebuilt it to match the structure/depth used
on the AUM Capital site:
- **Quick links** column: Home, the 3 featured project pages, "All ongoing projects (8)" and "Completed projects (7)"
  (anchor links to the home page sections), Contact.
- **Visit & call us** column: full office address (P2, 4th Floor, No. 95, Gold Signature, Mosque Road, Frazer Town,
  Bengaluru - 560005 - same building as AUM Capital/ARN Property Advisors), phone, WhatsApp, email and office hours, each
  with an inline icon.
- **Find us on the map** column: embedded Google Maps iframe plus a "Get directions" link.
- Address/hours/map config added to `$cfg` in `inc/data.php` so it can be overridden later via `config.local.php`.

## Update: Lumina promoted to Most Popular, map fixed, CSS cache-busted (30 Dec, evening)
- **Sattva Lumina is now a 4th "Most popular" project** with its own full page (`sattva-lumina.php`), built the same way
  as Aangane/Songbird/City: hero, stats, highlights, amenities, gallery, masterplan, connectivity table and RERA
  (PRM/KA/RERA/1251/472/PR/060924/007009). Prices/sizes are "On request" until ma'am/sir shares the brochure - **update the
  `configs` array in `inc/data.php` and this note once the PDF arrives.**
- Images downloaded locally to `img/lumina/` (same hotlink-protection reason as before).
- **Map pin fixed**: ARN Capital doesn't have its own verified Google Business Profile yet, so `maps_query`/`maps_url` in
  `inc/data.php` now point to AUM Capital's listing (same office building) instead of a guessed/unverified "Arn Property
  Advisors" query that was showing the wrong pin. Swap this back to ARN's own profile once it exists and is pushed.
- **Fixed stale-footer-CSS complaint**: the footer looked broken (default bullets, icons on their own line) because the
  browser had cached the old `css/sattva.css` - the file on the server was already correct. Added `?v=3` cache-busting to
  the CSS and JS links in `inc/layout.php` so this won't happen again on future deploys (bump the version number next time
  CSS/JS changes).
