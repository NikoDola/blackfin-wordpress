# Blackfin WordPress changes completed

**November 29, 2026**

I built a quote repair for the existing website and a separate **Project Home** template for the Blackfin WordPress theme. I tested them on local copies of WordPress 7.1.5. The current scope is development review. The preview shows a sample number in the navigation and simulates successful mail delivery so the team can try the full quote flow with test details. [Local Project Home preview](http://127.0.0.1:8896/project-home-preview/) · [Original audit](2026-11-29-blackfin-wordpress-audit.md)

## What I fixed on the existing quote path

- **I repaired the visible form code on Residential and Commercial.** When the old Contact Form 7 form 82 is missing, the repair displays a “Request a project quote” link to Blackfin’s published Contact page. It handles the typographic quotes seen on the old website. If the correct form is installed and published, the form still opens in place. I packaged this repair as a small plugin that can be installed while the existing theme is active. [Legacy quote repair ZIP](2026-11-29-blackfin-legacy-quote-links.zip)
- **I carried the selected service into the enquiry.** In the rebuild, links from individual services open the quote section and fill an editable project type. On the old site the plugin supports Residential and Commercial subjects on the published Contact page. I kept existing field values and made both the old and new contact addresses resolve to the published page. [Quote routing](../wordpress/wp-content/themes/blackfin/quote.php) · [Standalone repair](../wordpress/wp-content/themes/blackfin/legacy-quote.php)
- **I fixed form feedback and removed a sitewide script dependency.** The theme fills the Ninja Forms subject when the field appears and takes keyboard focus to a visible invalid field. It no longer requests jQuery on every page for subject selection. Contact Form 7 retains its sending, error, success and reset states. Individual plugins can still load their own dependencies. [Form interactions](../wordpress/wp-content/themes/blackfin/assets/site.js)
- **I restored the phone number in the development navigation.** The project had conflicting business numbers, so the first preview hid the phone link. Theme 1.2.1 shows **(727) 555-0142** as a demo tap-to-call link in the desktop navigation and the open mobile menu while the real number is pending. The demo number stays out of the business information supplied to search engines. [Theme settings](../wordpress/wp-content/themes/blackfin/functions.php) · [Navigation styles](../wordpress/wp-content/themes/blackfin/assets/site.css)

## What I changed in the design

- **I built one additional WordPress homepage template.** Project Home opens with a single finished kitchen and a direct quote button. Bathroom, exterior and commercial project photos follow, ahead of the four service links. Homeowners and commercial customers have separate routes to the work that applies to them. The previous homepage is still available. [Desktop preview](2026-11-29-project-home-desktop.png) · [Mobile preview](2026-11-29-project-home-mobile.png)
- **I used Blackfin’s own project photography.** The template uses images from the WordPress Media Library when available. Four optimized WebP copies travel with the theme so a fresh install can display the same work. Each photo has an editable caption and description. [Homepage pattern](../wordpress/wp-content/themes/blackfin/patterns/project-home.php) · [Packaged photos](../wordpress/wp-content/themes/blackfin/assets/projects/)
- **I removed the repeated bathroom photo on Residential.** The previous layout placed it four times. It now appears once, alongside its gallery caption. The two opening slides show a house exterior and a finished kitchen, and the approach section shows surface preparation. I tested the update on existing content, including an editor-modified version, and checked that rerunning it preserves the result. [Residential content](../blackfin-content/pages.json) · [Photo update](../blackfin-content/residential-photos.php)
- **I made project navigation work under the fixed header.** The project jump now uses the header’s actual height. This corrected a tablet case where the menu wrapped and obscured the section heading. I also fixed the reviews section so it hides when empty and displays saved reviews when populated. [Homepage styles](../wordpress/wp-content/themes/blackfin/assets/project-home.css)
- **I reduced unnecessary image and scroll work.** Project Home prioritizes one lead photo and lazy-loads its gallery. On Residential and Commercial, the first slide has high priority and subsequent slides are lazy-loaded. The parallax script limits scroll work to visible sections and respects reduced motion. [Theme image loading](../wordpress/wp-content/themes/blackfin/functions.php) · [Scroll behavior](../wordpress/wp-content/themes/blackfin/assets/site.js)

## What I verified

| Check | Local result |
| --- | --- |
| Phone, tablet and desktop | At 320, 390, 768 and 1,440 px, the page fit the screen, all four photos loaded, the project jump kept its heading visible, and the mobile menu opened and closed with the keyboard. All four service links, both audience links and the dedicated quote destination opened. At 390 px, the first photo began 414 px from the top and Selected work began at 719 px. |
| A customer requesting a remodeling quote | In mobile Chrome the Remodeling button opened Contact with “Remodeling” already filled in. The first field was visible 214 px from the top. Submitting an empty form focused Name. A valid local submission displayed success, focused “Send Another” and reset correctly. Outgoing mail was suppressed on this isolated install. |
| WordPress editing and missing media | WordPress’s block editor parsed all 29 blocks in the new homepage pattern without a validation error. An independent render with the original Media Library photos unavailable selected all four packaged images. I also checked the reviews section with an empty record and with a populated test record. |
| Legacy compatibility | On a separate WordPress database I checked both plugin and theme load orders, activation with the updated theme already active, an unavailable form 82, a working form 82 and unrelated shortcodes. I also tested the plugin under a standard WordPress theme using the legacy nested Contact address. Staging still needs a test with Blackfin’s actual Flatsome and Ninja Forms configuration. |
| Installable files | I installed the standalone repair from its ZIP with the Blackfin theme active, then installed the final theme ZIP. WordPress reported plugin 1.0.0 and theme 1.2.0 active, and the new template opened successfully. |

### Local speed comparison

Both homepages ran on the same local server. Each figure below is the median of three cold Chrome loads per device. The phone used 80 ms latency, 8 Mbps download and 4× CPU slowdown. Desktop used 20 ms latency, 40 Mbps and normal CPU speed.

| Measure | Previous local homepage | Project Home |
| --- | ---: | ---: |
| Mobile largest contentful paint | 1.56 s | **1.40 s** |
| Desktop largest contentful paint | 0.81 s | **0.75 s** |
| Mobile layout shift | 0 | **0** |
| Desktop layout shift | 0.012 | **0** |
| Lead image transfer including response overhead | 120,828 bytes | **93,660 bytes** |

The load times varied across runs. These figures describe the local comparison. The November 23 figure in the original audit came from an earlier build and a separate test.

## Packages for development review

- **For the old website**, the team can install the standalone plugin on staging and check Residential and Commercial while Flatsome remains active. It uses the existing Contact page and form. [Legacy quote repair ZIP](2026-11-29-blackfin-legacy-quote-links.zip)
- **For the redesigned website**, the Blackfin theme includes the same repair. On a staging copy with the rebuilt pages, open a blank page and select **Project Home** in the Template setting to preview it. Edit its photos, headings and links in **Appearance → Editor → Templates → Project Home**. Activating this theme on a Flatsome-only site also requires the existing content migration described in the project handoff. [Blackfin theme 1.2.1 ZIP](2026-11-29-blackfin-theme-1.2.1.zip) · [Migration handoff](../wordpress/README.md)
- **For an existing rebuilt Residential page**, its photos are stored in the WordPress database. I added a targeted update that reuses the imported media and preserves editor changes. Extract the photo update ZIP or use the project checkout. From the directory containing `blackfin-content`, run `wp --path=/path/to/staging --user=ADMIN_LOGIN eval-file blackfin-content/update-residential-photos.php`, substituting the staging path and admin login. Fresh installs receive the revised photos through the normal seed. [Photo update for WP-CLI](2026-11-29-blackfin-residential-photo-update.zip)
- **To review the quote flow**, open Remodeling, select “Request a free quote,” and submit with test details such as `review@example.test`. The local form validates the fields and shows its success message with outgoing email disabled. A public phone number and delivery inbox are only relevant if the owner later chooses to launch.
