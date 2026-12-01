# Blackfin local WordPress

Open [the site](http://localhost:8881/) or [local wp-admin](http://localhost:8881/wp-admin/). The URLs below belong to the WordPress Studio instance for this workspace.

The [Blackfin block theme](wp-content/themes/blackfin/) contains the templates, styles and frontend interactions. The [seed](../blackfin-content/seed.php) creates the pages, Media Library attachments, shared quote pattern, navigation and Contact Form 7 record. Initial page copy and image order come from [pages.json](../blackfin-content/pages.json) and the [reference checkout](../blackfin-reference/). After import, edit page text and images in WordPress. Use Appearance → Editor to edit the header, footer, and shared navigation. Edit the form in Contact → Contact Forms and its surrounding section in the synced Blackfin Quote Section pattern.

## Homepage design review

Run `npm run dev` from the repository root to open the [local design chooser](http://localhost:8881/). Choose [Original Home](http://localhost:8881/template-1/home/), [Project Home](http://localhost:8881/template-2/home/), [Editorial Home](http://localhost:8881/template-3/home/) or [Welcome Home](http://localhost:8881/template-4/home/). The designs share the same WordPress service pages and quote form. Each keeps its own navigation and design as you browse. The logo returns to the selected homepage, and **Compare designs** returns to the chooser.

On December 1, UpdraftPlus completed a themes-only backup on staging. The restore point appears as **Dec 01, 2026 1:42** in the backup screen’s time zone. WordPress then replaced Blackfin 1.5.0 with the [tested 1.6.0 theme ZIP](../ui-review/2026-12-01-blackfin-theme-1.6.0.zip). All three hosted previews now display **(727) 555-0142** and dial `tel:+17275550142`, including Editorial Home, which previously had no phone link. A number specified in **Settings → Reading → Blackfin phone link** or saved in the main Site Editor header takes precedence. [Hosted preview chooser](https://dev.blackfincon.com/)

Select **Appearance → Design previews → Add new design previews** to add a missing design. For a first installation, select **Enable homepage chooser**. To return to the previous homepage, use **Restore previous homepage** on the same screen.

The command-line equivalents, run against the development WordPress installation, are `wp eval-file /path/to/blackfin-content/setup-design-review.php` and `wp eval-file /path/to/blackfin-content/setup-design-review.php restore`. Setup records the previous homepage, reuses review pages on subsequent runs and preserves unrelated pages at conflicting URLs.

### Shared homepage and logo

Original Home and Editorial Home display the same saved WordPress homepage, including its slideshow, service summaries, project photographs, residential and commercial links, and quote form. Edit that page once to update both previews.

Welcome Home pairs its own opening photograph with the shared service descriptions, gallery, reviews and quote form. Its dedicated header puts click-to-call and quote links above the primary menu on every Template 4 page. **Our Services** sits above four cards, with two per row on wider screens and one on phones. **Our Work** stacks one captioned photograph per row. The heading rules respect reduced-motion preferences. A signed-out check on staging confirmed the four service destinations, five quote fields and all 27 reviews. The local form passed validation, submission and reset with outgoing mail suppressed. [Template 4 preview](https://dev.blackfincon.com/template-4/home/) · [Theme 1.8.1](../ui-review/2026-12-01-blackfin-theme-1.8.1.zip)

All templates use the horizontal Blackfin Construction & Painting SVG. Use the transparent white version over dark headers, hero images and dark footers, and the original navy artwork on light surfaces. The theme renders both through `blackfin_horizontal_logo()`.

## Amanda’s review copy

The local homepage lists four services, followed by three captioned project photos. Each service has an editable WordPress page, its own project image, a scope overview, a customer question and a link that opens the quote form with the project type filled in. The About page lists the 12 communities from the original site. All ten pages are published to localhost for review. The source copy for a fresh install is in [services.json](../blackfin-content/services.json) and [service-blocks.php](../blackfin-content/service-blocks.php).

| Page | What to confirm |
| --- | --- |
| [New Construction & Additions](http://localhost:8881/new-construction-and-additions/) | Specify which additions, ADUs, buildouts and ground-up projects the team accepts. The current copy invites inquiries about ground-up work. |
| [Remodeling](http://localhost:8881/remodeling/) | Confirm the residential scope and choose a representative kitchen or bathroom project. |
| [Interior Painting](http://localhost:8881/interior-painting/) | Confirm the surfaces and property types the team wants to highlight. |
| [Exterior Painting](http://localhost:8881/exterior-painting/) | Confirm the prep and coating services for homes and commercial properties. |
| [About Us and service areas](http://localhost:8881/about-us/#service-areas) | Review the communities, company background and any team details to add. |

### Google reviews

The first three entries in the shared WordPress review pattern appear on each preview homepage without stars. Selecting a card opens that review on the same template’s Reviews page. **View all 27 reviews** opens the collection from the top. Each entry links to the full review on Google. The sections use their template’s typography, colors and gutters. [Original Home reviews](https://dev.blackfincon.com/template-1/home/#google-reviews) · [Project Home reviews](https://dev.blackfincon.com/template-2/home/#google-reviews) · [Editorial Home reviews](https://dev.blackfincon.com/template-3/home/#google-reviews)

On December 1, WordPress installed the [1.7.0 theme ZIP](../ui-review/2026-12-01-blackfin-theme-1.7.0.zip) on staging. The published Reviews page contains the `[blackfin_all_reviews]` shortcode. Signed-out Chrome checks followed the collection link from each template and verified all 27 original Google links. Reorder the [shared WordPress review pattern](https://dev.blackfincon.com/wp-admin/post.php?post=291&action=edit) to choose the three featured reviews. The same pattern supplies About. Amanda can record her choices for the public launch in the [approval sheet](../ui-review/2026-12-01-google-reviews-for-approval.csv).

### Recent Instagram posts

Blackfin selected Instagram for all three homepages. On December 1, the signed-in staging dashboard showed the existing **blackfincon** user timeline as feed **1**. Smash Balloon reported API error 999 because the site could not decrypt the saved access token. Choose **Reconnect** for **blackfincon** under **Instagram Feed → Settings → Manage Sources**. Check that feed 1 shows recent posts, then enter **1** in **Settings → Reading → Blackfin Instagram feed** on version 1.6.0. Open each homepage signed out and compare the newest post with Blackfin’s profile. Verify a subsequent post appears after the feed refreshes. [Instagram settings on staging](https://dev.blackfincon.com/wp-admin/admin.php?page=sbi-settings)

If the Project Home template was previously customized in the Site Editor, check that its saved version includes a Shortcode block containing `[blackfin_home_feed]` after the reviews. WordPress gives that saved version precedence over the template supplied by the theme.

### December service copy and launch decisions

On staging, the WordPress editor was used to replace one matching stock phrase on Home (ID 19), three on Residential (ID 128) and four on Commercial (ID 107). Each saved page was reopened and checked against its full original markup with only the intended substitutions. All three hosted homepages exposed the four service links and both audience links. Each Remodeling quote link opened the corresponding contact form with “Remodeling” prefilled. Inbox delivery still requires a mail-enabled test.

For another installation, the [service copy update](../blackfin-content/update-service-copy.php) applies the same exact-text replacements using the adjacent [pages.json](../blackfin-content/pages.json). Run `wp eval-file /path/to/blackfin-content/update-service-copy.php --user=ADMIN_LOGIN` using an account that can edit those pages.

Amanda’s outstanding decisions are which ground-up projects Blackfin accepts, which service descriptions to approve, and which parts of the old coverage still apply. The old site names Pinellas, Hillsborough, Manatee, Pasco and Sarasota counties. Its commercial examples include associations, condominium and apartment complexes, churches, hospitals, hotels and warehouses. Add the confirmed counties beside the 12 cities on About and the confirmed property types on Commercial. If Blackfin chooses Template 2, carry over the four one-line descriptions from Template 1’s service cards. [Old service area](https://blackfincon.com/residential/) · [Old commercial examples](https://blackfincon.com/)

After a design is approved, remove preview labels from the selected design, update the Privacy Policy domain and test the old public URLs and their redirects. Test quote delivery to the intended inbox in a mail-enabled environment. Compare mobile speed on the public homepage and the selected preview under the same conditions with the real Instagram feed enabled.

The December 1 local check installed the 1.6.0 ZIP and exercised all three homepages in Chrome at 320, 390, 768, 1,100 and 1,440 px. Test reviews included a duplicate and a long entry. Controls wrapped through the three distinct, attributed entries and respected hover, focus, manual pause, swipe and reduced motion. A test feed and phone link verified placement across the designs. All four service pages per design linked to the corresponding quote form. The local mobile form validated, accepted a test enquiry and reset with outgoing mail suppressed. Both hosted domains returned HTTP 403 to the test client.

### November 29 staging handoff

The November 29 handoff recorded Blackfin 1.1.1 on dev. That deployment migrated nine rebuilt pages, imported the project photos, assigned the block navigation, and reused Ninja Forms form 2. The existing homepage, residential, commercial, and contact records retained their IDs and revision history. The privacy policy kept its original address. At that point the customer-facing phone number was hidden pending owner confirmation. The December revision brief records that Niko subsequently updated it. [Dev homepage](https://dev.blackfincon.com/)

The dev package is generated from the local WordPress database with `python blackfin-content/build-dev-package.py`. Its installer runs only through a signed-in dev WordPress admin request and records completion in `blackfin_dev_deployed`. The standard theme ZIP excludes the dev installer and its content snapshot.

#### Dev inventory from November 29, 2026

The signed-in dev dashboard showed WordPress 7.1.5, the parent Flatsome 3.20.13 theme, eight active regular plugins and one must-use plugin. The three inactive themes were Twenty Twenty-Five, Twenty Twenty-Four and Twenty Twenty-Three. The Blackfin 1.1.0 ZIP contains the theme and its block patterns. It installs zero plugins. [Dev plugins](https://dev.blackfincon.com/wp-admin/plugins.php) · [Dev themes](https://dev.blackfincon.com/wp-admin/themes.php)

| Existing plugin | Handover decision |
| --- | --- |
| Ninja Forms 3.16.2 | Use the existing **Contact Me - 05152026** form, ID 2. The dev contact page renders required Name, Phone, Email and Subject fields plus an optional message. The theme embeds that record so the owner can keep managing fields, actions and submissions in Ninja Forms. |
| WP Mail SMTP Pro 4.10.4 | Retain the existing mail integration during migration. Verify the configured mailer, Ninja Forms notification recipient and a received message in an approved mail-enabled environment. Dev deliberately suppresses delivery. |
| Blackfin Development Mail Safeguard (must-use) | Retain on dev. Its admin description says it prevents WordPress from sending development email. Verify environment-specific installation during launch. |
| Wordfence Security 9.1.1 | Retain the existing site-level protection. Exercise anonymous form validation and submission with Wordfence active. |
| UpdraftPlus 2.26.16.1 | Retain for recovery. Its dashboard listed 67 backups with November 18 the newest displayed. Take a current complete backup and verify a restore on a disposable copy before switching themes. |
| LiteSpeed Cache 7.9.4 | Keep the existing host setup during staging tests. Verify guest caching, the mobile menu, form JavaScript and project-specific subject values with warm caches. Confirm the host's caching arrangement before choosing it for a fresh installation. |
| Smash Balloon Instagram Feed 6.17.1 | Optional. Feed 1 exists, the builder reported zero placements, the current contact page displayed an Instagram critical issue, and the dashboard reported stale posts for 724 days. The rebuild defaults to a profile link. Enable the timeline only after the owner wants it and reconnects it. |
| Smash Balloon Facebook Feed 4.16.0 | Omit from a fresh rebuild. All Feeds showed the first-feed setup screen. Check legacy shortcodes and widgets on a staging copy before removing an existing installation. |
| SeedProd Pro 6.20.13 | Omit from the new block layouts. Landing Pages showed zero pages and Coming Soon was inactive. Check Website Builder templates, display conditions and any planned maintenance use before retiring the existing installation. |

Contact Form 7 is a dependency of the original localhost seed. Dev already has the working Ninja Forms record. Installing the Blackfin theme on dev requires no Contact Form 7 setup. [Ninja Forms dashboard](https://dev.blackfincon.com/wp-admin/admin.php?page=ninja-forms)

#### Content migration and acceptance

1. Prepare the rebuilt pages and media on a staging copy first. Keep the dev database, plugin settings, licenses, form record and submissions in place. The local full-site staging ZIP and localhost seed target a different installation. The theme ZIP alone supplies templates and patterns. Existing Flatsome page bodies need conversion before activation for visitors.
2. Preserve the public routes and page identities. The dev site has Home Page (19) at `/`, Commercial (107) at `/commercial/`, Residential (128) at `/residential/`, Contact Us (83) at `/home-page/contact/`, Privacy Policy (3) at `/privacy-policy/`, and Sample Page (2) at `/sample-page/`. Reading Settings lists Sample Page as the posts page. Build the replacements as drafts, then transfer approved content to the appropriate existing records. Rebuild the three published UX Blocks named **Block 1**, **Service Area Block** and **Smaller Phone Number** wherever they are used. Portfolio showed zero items. Check menu locations, footer widgets and mobile navigation with Flatsome switched off on the copy.
3. Remap Media Library URLs and IDs, the site logo, navigation and synced pattern references to destination records. Assign the destination navigation and review pattern to `blackfin_navigation_id` and `blackfin_reviews_pattern_id` when using the imported layouts. Confirm the nested contact URL and the rebuild’s `/contact/` quote links reach the intended form. The theme redirects a missing contact route only when the other page is published.
4. On a rebuilt page, insert the **Blackfin quote form** pattern or use the existing synced quote section. Its shortcode selects the uniquely named dev form. If the owner renames it, edit the shortcode to `[blackfin_quote_form ninja_id="2"]` using the ID displayed in the destination’s Ninja Forms dashboard. Use one quote section per page. Check a service CTA, required-field errors, the success response and a recorded test submission with an agreed test identity. Keep the dev mail safeguard active. Confirm the intended recipient and actual inbox delivery separately before launch.
5. The dev contact page displays **(619) 987-3012** and the rebuild displays **(727) 330-6041**. The owner decision is pending. Apply the approved number to visible copy, click-to-call links, shared patterns and homepage business schema before publication. Review live social embeds and privacy text with the owner.
6. Test the approved page set as a signed-out visitor on mobile and desktop, including both contact paths, menus, media, redirects and form feedback. Check the sitemap and indexing on the destination. Deactivate optional plugins individually on the copy, repeat the affected tests, and verify rollback before removing any from the maintained site.

## Local commands

Run these from the workspace root in PowerShell. The workspace-local WordPress Studio CLI is pinned to 2.3.1. The package requires Node 22 or later.

~~~powershell
$studio = '.\.blackfin-runtime\node_modules\.bin\studio.cmd'
& $studio start --path .\wordpress --skip-browser
& $studio status --path .\wordpress
& $studio wp core version --path .\wordpress
& $studio wp post list --post_type=page --fields=ID,post_title,post_name,post_status --path .\wordpress
& $studio wp post list --post_type=attachment --post_status=inherit --fields=ID,post_title --path .\wordpress
& $studio stop --path .\wordpress
~~~

Studio status shows the local administrator login. For a CLI content or title edit, use `studio wp post update` with a page ID from the list and `--path .\wordpress`. For example, `& $studio wp post update 42 '--post_title=Contact Us' --path .\wordpress` updates page 42 when that ID belongs to the intended page.

### Bootstrap a fresh local instance

Keep a copy of the theme source before setting up an empty `wordpress/` directory. Use the [Studio CLI](https://wordpress.studio/docs/cli/) to create the instance, then place the theme source at `wordpress/wp-content/themes/blackfin/`. The existing workspace already has WordPress, the theme and seeded content.

~~~powershell
npm.cmd ci --prefix .blackfin-runtime
$studio = '.\.blackfin-runtime\node_modules\.bin\studio.cmd'
& $studio create --path .\wordpress --name 'Blackfin Local' --skip-browser
& $studio wp option get home --path .\wordpress
# After placing the theme source and verifying the local URL:
& $studio wp theme activate blackfin --path .\wordpress
& $studio wp plugin install contact-form-7 --version=6.2.6 --activate --path .\wordpress
& $studio wp plugin install instagram-feed --version=6.17.0 --activate --path .\wordpress
$seed = (Get-Item -LiteralPath '.\blackfin-content\seed.php').FullName
& $studio wp eval-file $seed --user=admin --path .\wordpress
~~~

The seed checks that the database belongs to the workspace’s localhost WordPress instance. It recognizes existing records by slug or source filename and preserves editor content on subsequent runs. Update the seed inputs as well when an edit needs to be reproducible on another fresh instance.

## Local quote delivery

The form sends to a reserved `example.test` inbox. WordPress Studio captures local mail as `.eml` files under the Email path shown by `studio status`. The on-screen success panel responds to Contact Form 7’s delivery event. The business email displayed in the contact card is the address from the design reference. The Privacy Policy copy comes from the earlier site capture and is ready for owner review. [Contact Form 7 events](https://contactform7.com/dom-events/) · [Archived privacy policy](https://web.archive.org/web/20260517083055/https://blackfincon.com/privacy-policy/)

## Original rebuild verification

The local site runs WordPress 7.1.5 in Studio. Headless Chrome loaded all four reference routes and compared them with Vercel at widths of 390, 768 and 1,440 px. The main sections differed in height by up to 10 px at 390 px and up to 2 px at the two wider sizes. The footer agreed within 1 px. All displayed images loaded and the pages fit their viewports. The carousel adds a pause control and respects reduced-motion preferences. [Measurements](../.blackfin-runtime/preview/comparison.json) · [Vercel reference](https://blackfin-taupe.vercel.app/)

All five pages opened in the block editor with valid blocks. A temporary WP-CLI edit and a temporary Gutenberg edit survived reseeding and a Studio restart. The original headings were restored. The mobile menu, slide controls, legacy contact redirect, privacy link, form validation, and local quote delivery passed.

## Expanded site verification

The expanded site opened in Chrome at 390, 768 and 1,440 px. The four homepage cards, Services submenu, quote links and service-area anchors worked. All ten local pages passed Gutenberg block validation. The homepage emits business structured data based on the name, telephone and service areas shown on the site. Local search indexing is disabled.

One cold-load Chrome run at 390 × 844 px, 2× device pixel ratio, 80 ms latency, 8 Mbps download and 4× CPU slowdown recorded largest contentful paint between 0.89 and 1.03 seconds on the five new pages. The homepage measured 1.32 seconds. Each recorded zero cumulative layout shift during the test window. Repeat the measurements on the intended host after connecting the social feed. [Local measurements](../.blackfin-runtime/preview/service-speed.json)

