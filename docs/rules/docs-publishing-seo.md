# Docs: writing, publishing and SEO

Image Hover docs live on the live site `oxilab.dev` as the `docs` post type, under
`https://oxilab.dev/docs/image-hover-effects/<section>/<slug>/`. Richard set every rule below. Go through
[doc-pass-checklist.md](doc-pass-checklist.md) item by item for every doc.

## Workflow (strict, from Richard)

1. **Understand** the feature from the code and the real UI ([00-general.md](00-general.md) rule 3). Stop and report.
2. **Plan**: the list of docs (or the one doc) with section, title, focus keyword. Stop for approval.
3. **One doc at a time**: show the brief (title, slug, focus keyword, SEO title, meta description, outline,
   screenshots planned) and wait for a literal "YES".
4. Write the full doc, with screenshots ([screenshots-docs.md](screenshots-docs.md)) and its tutorial video
   ([video-tutorial.md](video-tutorial.md), Doc videos): one pass per doc makes all three.
5. **Publish only when Richard says so.** Then set the SEO fields and verify the live page.

Never skip ahead or batch several docs without his go. Once he has given a go for a list of docs, finish them one at
a time (finish one, then the next) and do the whole list.

Everything for a doc sits in one folder named by its post id: `/Users/richard/Local Sites/oxilab/image-hover/<doc id>/`
with `screenshots/` (the doc images, [screenshots-docs.md](screenshots-docs.md)) and `video/` (the YouTube files,
[video-tutorial.md](video-tutorial.md)) inside, and `doc.html` (the content sent to the site) and `seo.md` (focus
keyword, SEO title, meta description, checks) beside them.

## Fixing the existing docs (Richard, 2026-10-18)

Richard: "vul information dewa jabe na" (no wrong information may be given). For the docs that are already live:

- **Every fact matches the plugin.** Read every doc against the code and the real UI. When something doesn't match
  (a number, a menu path, a button label, a field, Free or Pro, a link, a screenshot), fix it. Leave out what can't
  be verified.
- **Remove what isn't needed** only through a merge (see "Merge only when it is clearly better" below): never remove
  a doc the plugin links to (see "Links into these docs from the plugin" below).
- **Modify the rest** in place: same id, same slug, current UI, house HTML, new screenshots and a video.
- For this kind of fix Richard gave a standing go: no brief and no "YES" per doc. A brand new doc still follows the
  workflow above. **Screenshots and the doc go live together** (Richard, 2026-12-13: "jokon screenshot make korba
  thokon tumi akbare doc o update korba"): once a doc's screenshots are on R2, publish its new text and SEO fields in
  the same step (`doc-edit.mjs push`, `update_seo`), never leave new pictures beside old text. The 2026-12-12 pass
  uploaded 83 shots first and left the old text live; the text went live the next day. Only the YouTube upload still
  waits for his word for that doc ([doc-pass-checklist.md](doc-pass-checklist.md) W2).
- **Still one doc at a time** (Richard, 2026-10-18: "ami chaiteci 1 ta 1ta kore doc update korte"): finish one doc,
  give Richard its id and link, and start the next only when the last one is done. Once he has given a go for a list,
  go through the whole list that way, one doc after another.

## Focus keywords for docs: no keyword research (Richard, 2026-10-18)

Docs don't go through Keyword Planner. Claude picks the focus keyword: the 2 or 3 word phrase a user would really
type to find that doc, which the doc uses naturally. One keyword per page (check the other docs' keywords in
`image-hover-tutorial-video/out/docs/STATUS.md` and the doc folders). The Keyword Planner workflow in
[keyword-research.md](keyword-research.md) is for blog posts only.

## Audience and voice

- Beginners: site owners and designers, not developers. Plain English, short paragraphs (under 120 words), numbered
  steps for anything done in order, the exact menu path and button labels as they appear on screen ("Use this
  design", "Create and edit", "Save", "Rename", "Reload", "Submit").
- Every claim verified in the code or the UI. Every screenshot matches its step.
- No dashes ([00-general.md](00-general.md) rule 4). Pro features are labelled "(Pro)" in the doc, following the
  code's split ([00-general.md](00-general.md) rule 12).
- Never write wrong information. A claim that can't be proven in the code and on screen is left out, never guessed.

## House HTML (Gutenberg block markup)

```
<p class="wp-block-paragraph">Intro with the <strong>focus keyword</strong> early.</p>
<h2 class="wp-block-heading">Before You Start</h2>
<ul class="wp-block-list"><li>✅ ...</li></ul>
<h2 class="wp-block-heading">Step 1: ...</h2>
<ol class="wp-block-list"><li>...</li></ol>
<figure class="wp-block-image size-large"><img src="https://cdn.oxilab.dev/imagehover/docs/..." alt="..."/></figure>
<blockquote class="wp-block-quote is-layout-flow wp-block-quote-is-layout-flow"><p><strong>Tip:</strong> ...</p></blockquote>
```

- Shape: intro paragraph with the bolded focus keyword, "Before You Start" checklist, H2 sections with numbered
  steps, a screenshot per step that changes the screen, Tip blockquotes.
- "Before You Start" is a ✅ list of what the reader needs first (Image Hover Effects Ultimate installed and active,
  a style made, a role allowed by Settings → Access "Who can edit", Pro where the doc needs it).
- The table of contents and the image lightbox are added by the theme (`themes/oxilab/inc/oxilab-docs/includes/`
  `class-toc.php` and `class-lightbox.php`); never paste a TOC into the content. (`templates/single.php` calls
  `the_content()` outside the loop: guard theme filters on `is_singular('docs')`, not `in_the_loop()`.)
- **The doc's video** sits right after the intro: one paragraph "Prefer to watch? This short video ..." that says
  what the video shows (only what it really shows), then a YouTube embed block:

  ```
  <!-- wp:embed {"url":"https://www.youtube.com/watch?v=ID","type":"video","providerNameSlug":"youtube","responsive":true,"className":"wp-embed-aspect-16-9 wp-has-aspect-ratio"} -->
  <figure class="wp-block-embed is-type-video is-provider-youtube wp-block-embed-youtube wp-embed-aspect-16-9 wp-has-aspect-ratio"><div class="wp-block-embed__wrapper">
  https://www.youtube.com/watch?v=ID
  </div></figure>
  <!-- /wp:embed -->
  ```

  Add it once the video is on YouTube, then check the live page shows the player.
- **YouTube upload** (only on Richard's word, one video at a time, in the checklist's "Next video to upload" order):
  `node /Users/richard/Local Sites/oxilab/tools/youtube/yt.mjs check|upload <oxilab/image-hover/<doc>/video>`. The
  folder puts it in the Image Hover Effects Ultimate playlist (`IMAGEHOVER_YOUTUBE_PLAYLIST` in
  oxilab-mcp-server/.env, set 2026-12-13); `youtube-upload.json` in the folder blocks a second upload. Then the embed
  above (pull the live doc and diff it with doc.html first, push, check the player on the live page), then tick
  "On YouTube" and "In the doc" with the video id on the checklist artifact
  https://claude.ai/artifact/Rcd4ZvufHMP75k8bcLSHet (edit_version on `"<doc>":{}` in `script#state`; never republish
  the local video-checklist.html, it would drop Richard's ticks). First: doc 289, 2026-12-13.

## Image Hover docs now (live, checked 2026-10-16; sitemap checked 2026-12-10)

Category ids (`docs_category`): parent **Image Hover Effects = 9**; Getting Started = 12, Effect Types = 13,
Settings & Configuration = 14, Page Builder Integration = 15, Customization = 16, Troubleshooting & FAQ = 17,
Extensions (Pro) = 18. Assign a doc to the parent **and** its section, for example `[9, 13]`.

| Section (slug) | Docs (slug) |
| --- | --- |
| ihe-getting-started | what-is-image-hover-effects-ultimate, how-to-install-activate-image-hover-effects-ultimate, creating-your-first-hover-effect (id 291), image-hover-effects-shortcode, free-vs-pro-whats-the-difference |
| effect-types | general-hover-effects, caption-hover-effects, flip-box-hover-effects, lightbox-gallery-effects, before-after-image-comparison-slider, button-overlay-hover-effects, square-image-magnifier-filter-gallery-carousel-effects |
| settings-configuration | general-plugin-settings-explained (id 301), google-fonts-font-awesome-custom-css (mobile-touch-device-behavior, id 302, removed 2026-10-18 and merged into 301) |
| page-builder-integration | how-to-use-image-hover-effects-with-elementor, how-to-use-with-wpbakery-visual-composer, using-as-a-wordpress-widget-in-gutenberg, using-the-native-gutenberg-block (id 429) |
| customization | typography-font-customization, colors-gradients-overlay-settings, animations-transition-effects, responsive-mobile-layout-settings, border-shadow-box-styling |
| troubleshooting-faq | hover-effects-not-working-how-to-fix (id 312), frequently-asked-questions-faq (plugin-conflicts-performance-optimization, id 313, removed 2026-10-18 and merged into 312) |
| extensions | display-post-show-wordpress-posts-with-hover-effects, carousel-slider-turn-hover-effects-into-a-sliding-carousel, filter-sorting-create-a-filterable-image-gallery |

28 live docs in the sitemap (2026-12-10), written 2026-03 (the Gutenberg block doc 2026-05) and fixed one by one on
2026-10-18 and 19 to match the plugin after the 9.12.0 and 9.12.1 redesign, with framed screenshots on R2
(`cdn.oxilab.dev/imagehover/docs/`). The doc ids and images of that pass are in
`/Users/richard/Local Sites/oxilab/image-hover-tutorial-video/out/docs/STATUS.md`. No doc has a video yet.

Plugin features with no doc of their own (checked against the sitemap): the Shortcode page actions (copy PHP code,
clone, export, import, delete), the Settings Danger zone and License card (9.12.0), the Getting Started page, the
"How to use?" menu, the Image Magnifier on its own (it shares a doc with Square), Rebuild and Rearrange in the editor,
the Affiliation page (9.12.4).

**Links into these docs from the plugin.** `Classes/Docs.php` (the "How to use?" menu and Getting Started) and the
cards on the Image Hover page (`Includes/Admin/Pages/Admin.php`, the `doc` keys) link to exact doc URLs. Never change
the slug of a linked doc; if it must change, add a redirect and update the plugin in the next release. Find every
link with `grep -rhoE "oxilab\.(dev|org)/docs/[^\"' ]+" <plugin folder>` (skip `docs/`).

Find a doc's id: the live page's body class `postid-<id>`. `get_docs` returns only the newest 100 docs (most Image
Hover docs are older), so use `get_doc` with the id. The authoritative URL list is
`https://oxilab.dev/docs-sitemap.xml`.

## Checking or updating a doc: check every feature thoroughly

The plugin changes from release to release, so every doc that is checked or rewritten goes through all of this, and
nothing may be missed or wrong:

1. **Check against the latest version.** The plugin's working tree on oxilab.test, unreleased changes included
   (Richard, 2026-12-12: "tumar release howar jonno wait korar dorkar nai ... old version niea video kinba doc make
   korle abar release howar por re-make kora lagbe"). Never a tag checkout and never an old release: the release
   comes anyway, and what was made on the old version would have to be remade.
2. **List every claim** in the doc (each step, button name, menu path, field, setting, default, unit, limit, Free or
   Pro label, number) and check each one in the current code **and** on the real screen. A claim that can't be
   proven is removed, never guessed.
3. **Look for what is missing**: open every screen the doc covers and read its source at the release tag (the admin
   page class in `Includes/Admin/Pages/`, the template library `Page/Create.php`, the effect's
   `Modules/<Type>/Admin/EffectsN.php` controls and `Modules/<Type>/Render/EffectsN.php` output, the AJAX handler in
   `Classes/ImageApi.php`). Every button, field, option, tab, message and permission there that a site owner would
   use and the doc doesn't explain is added, or linked to the doc that covers it.
4. **Check names letter for letter** against the screen (button labels, tab names, field labels, menu items). The
   screen wins over the code: a label in a module's code can be replaced when it renders (the item form's link field
   is declared as 'URL' but the shared URL control in `Helper/Sanitization.php` always shows "Link"; Caption layout
   8's options read "Drive" while their CSS classes say dive). Caught 2026-12-12 on docs 295 and 296.
5. **Check defaults on a fresh install** (`Classes/Installation.php`, the option defaults in the code, the ready
   designs in `Modules/<Type>/Layouts/`), never from a site's own saved settings.
6. **Check Free and Pro in the code** (each type's `pre_active` layouts, the Extensions, the "Pro Only" color and
   gradient fields, dynamic content; [../code/modules.md](../code/modules.md), Free and Pro); say "(Pro)" exactly
   where the code locks it. The local site runs Pro, so never judge it from the screen.
7. **Check what WordPress does around it** (requirements, notices, the Plugins screen, the block editor, page
   builders) on the real site, not from memory.
8. **Write what was checked and what changed** in the table below, so Richard sees it.
9. **Merge only when it is clearly better for the reader** (Richard, 2026-12-05: merge only when a doc really needs
   it for readers, never for the sake of merging). Merge when two docs cover the same screen or task and mostly
   repeat each other; keep docs that share a screen but answer different tasks. No planned merges and no merge menus:
   when a merge looks clearly better, say so in the report with the reason and leave both docs as they are until
   Richard says yes. Before a merge: which URL the plugin links (see above) and which docs link each one
   (`node oxilab-mcp-server/tools/doc-edit.mjs inbound <slugs>`); keep the URL with the plugin link or the most links.
   The merged-away doc goes to the trash only on Richard's word and needs a Rank Math 301 redirect
   (`doc-edit.mjs redirect`, then `doc-edit.mjs trash`).

## Doc checks

| Doc | Checked | What changed |
| --- | --- | --- |
| All 28 live docs (ids in `image-hover-tutorial-video/out/docs/STATUS.md`) | 2026-10-18 and 19, against the local plugin (9.12.1 plus the unreleased 9.12.2 changes) | Every doc fixed to match the plugin, new framed screenshots, 302 merged into 301 and 313 into 312 (set to draft). Not checked against 9.12.3 or 9.12.4 yet; no videos. The next pass of each doc follows the method above and adds a row here |
| 289 What Is Image Hover Effects Ultimate? | 2026-12-12, against v9.12.4 and the 9.12.5 working tree (no screen of this doc differs between them; the video was recorded on 9.12.4 before Richard's latest-version rule, the screenshots remade on the working tree the same day; he said not to remake the video now) | New section "Where Everything Is" (sidebar menu items, top bar), the cards' counts, links and badges, Your shortcodes; the Create a new style window with Name, Cancel and Create and edit; the item form's Submit and Close, Reload, the editor's top bar, the block's settings panel; layout counts on the Extensions; 4 screenshots remade in `image-hover/289/screenshots/` (one new: the create window, boxed); video 2:08 in `image-hover/289/video/`. Draft in `image-hover/289/doc.html` and `seo.md`; waiting for Richard's check, nothing live |
| 290 How to Install and Activate Image Hover Effects Ultimate | 2026-12-12, against the 9.12.5 working tree on a fresh WordPress Playground (Install Now handed the latest zip by a Playground-only mu-plugin, `image-hover-doc-videos/content/290/blueprint.json`) | Opt-in screen explained with its list and both choices, Affiliation menu item, Create your first effect, the Plugins row check and auto-updates, the second license link; focus keyword now "install Image Hover" (the brand name was 3.75%); 4 screenshots retaken on a fresh install (one new: the opt-in); video 1:45. Draft in `image-hover/290/`; nothing live |
| 291 Creating Your First Hover Effect | 2026-12-12, against the 9.12.5 working tree on oxilab.test | Choose Image window, Submit and Close, Item saved., the delete window, the save message, the copy check mark, Reload, Advanced holds the order, Cancel in the create window, the first tap setting named, example layout General 1, a WordPress.org link added; 9 screenshots retaken (same names); video 2:11 on a real new style (removed after). Found and fixed: the delete window never showed "Item deleted." (editors.js) |
| 292 Image Hover Effects Shortcode: Copy, Clone, Export and Import | 2026-12-12, against the 9.12.5 working tree on oxilab.test | A deleted shortcode now shows visitors nothing (the doc still had the pre 9.12.2 text), Copied, per page values, Create new, Cancel in each window, the import opens the new style in the editor, the delete window shows the shortcode; 5 screenshots retaken; video 1:44 (clone, export, import and delete done for real, undone after) |
| 293 Free vs Pro: What's the Difference? | 2026-12-12, against the 9.12.5 working tree | All numbers matched the code (49 of 134 layouts free); the Extensions' Pro badge made exact, the Get Pro button added. No video: the video rules forbid Free and Pro words, asked Richard |
| 294 General Hover Effects | 2026-12-12, against the 9.12.5 working tree on oxilab.test | Effects Time units and where to switch them, the Animation wrench with all five fields (type and offset were missing), Width & Height's Margin, the live preview before Save, an alt names the colored layer; 3 screenshots retaken (same names); video 2:15 (`image-hover/294/video/`, QA.md), on a take's own copy of Wildlife; retaken after the editor section fix (no Heading Underline unless it is on) |
| 295 Caption Hover Effects | 2026-12-12, against the 9.12.5 working tree on oxilab.test | Effects Time is in seconds (0 to 5) in Caption, so the 300 to 600 ms tip was wrong; Dive is Drive on screen; Column Size per device; the Animation wrench and its fields; normal and hover state, Box Shadow, Margin, the button's own animation; the live preview; Image Hover Rearrange; 3 screenshots retaken (same names); video 2:10 (`image-hover/295/video/`, QA.md) |
| 296 Flip Box Hover Effects | 2026-12-12, against the 9.12.5 working tree on oxilab.test | Effects Duration's MS and S switch; the Animation wrench and its fields; Width & Height's Margin; the Front and Back tabs rewritten per layout (Flipbox 1's real sections); the live preview; Image Hover Rearrange; 4 screenshots retaken (same names); video 1:56 (`image-hover/296/video/`, QA.md); found a 9.12.5 live preview font bug, fixed in PreviewFrame.php; back screenshot and video retaken after the editor section fix |
| 297 Lightbox Gallery Effects | 2026-12-12, against the 9.12.5 working tree on oxilab.test | No next or previous arrows (each thumbnail opens its own popup, closed with the X); Title and Description are Lightbox 1 only; sections named by the Show Clickable Box choice that shows them; Light Settings (Lightbox 1) vs Lightbox Settings (Lightbox 2); Heading & Details Style fields; Advanced is Custom CSS only; the live preview; Edit, Clone, Delete; 4 screenshots retaken (same names); video 1:59 (`image-hover/297/video/`, QA.md); found Lightbox 1 popup colours lost since 9.10.6, fixed in Render/Effects1.php |
| 298 Before and After Image Comparison Slider | 2026-12-12, against the 9.12.5 working tree on oxilab.test | Comparison 4 described backwards (the second photo shows at rest); Comparison 2's handle and labels; Comparison Offset label (was Coparison); Add New Comparison only in Comparison 1, Clone for the others; defaults; per-layout sections (Handle Setting, Overlay Settings, Button Settings, Height, Hover Devider, Hover Transition); phone tip limited to layouts 1 and 2; live preview; Edit, Clone, Delete; 4 screenshots retaken (same names); video 2:06 (`image-hover/298/video/`, QA.md); open for Richard: Comparison 2 design 1's after photo can come out narrower than its frame, and the editor preview builds sliders 2 s after each reload |
| 299 Button Hover Effects | 2026-12-12, against the 9.12.5 working tree on oxilab.test | Effects Time opens in ms; Feature Image shows only where the hover Background is transparent; Effects Direction in layouts 2 to 11; the link gear (New Window?, No Follow, CSS ID); Icon Settings Box Shadow and Margin; Width & Height Margin; Advanced has Image Hover Rearrange and Custom CSS; form title, Submit, Edit, Clone, Delete; tap tip (designs ship 40 px buttons, set about 44); 3 screenshots retaken (same names); video 2:28 (`image-hover/299/video/`, QA.md); open for Richard: a click in a Link field opens its options, which stay over the next field until the gear is clicked |
| 300 Square and Image Magnifier Effects | 2026-12-12, against the 9.12.5 working tree on oxilab.test | Square form (Link gear, Button Text only with a link); Effects Direction in all Square layouts but 1, 5 and 19; Effects Time in ms; Advanced is Custom CSS; magnifier tabs (Content & Style, Advanced); Magnifi Position default Right, Default zooms inside the photo, distance after save; Image Settings Border and Margin; Magnifier 2 Magnifier Settings and 200 px lens; Zoom and box size show after Save; 3 screenshots retaken (same names) + new ihe-magnifier-form; video 1:57 (`image-hover/300/video/`, QA.md); open for Richard: Magnifier 2 lens shows a wrong or faint slice (demo and oxilab.test), Square demo shows sample text on hover |
| 301 Image Hover Settings Explained | 2026-12-12, against the 9.12.5 working tree on oxilab.test | Who can edit offers only Administrator, Editor and roles that can edit others' posts (old text said Subscriber was possible); Editors see the page read only; an old lower role works as Editor; first tap moves to another image; Google Fonts off keeps the font name (fallback font); parent class saves a second after typing; Delete all data steps (DELETE, Delete everything); shared Flipbox options; Need a Hand card; 5 screenshots retaken (same names); video 1:49 (`image-hover/301/video/`, QA.md); settings backed up and restored around the take (`doc-data.php settings-backup/-restore`); open for Richard: Support message switch does nothing |
| 303 Google Fonts, Font Awesome and Custom CSS | 2026-12-12, against the 9.12.5 working tree on oxilab.test | Typography popup and font list (Search..., system fonts, 959 Google Fonts); Google Fonts off keeps the font name (fallback font); icons in Button Effects, Flip Box layouts, Lightbox and Carousel arrows, picker filter (heart, `fas fa-heart`); Custom CSS shows live and is printed before the style's CSS, so it needs `!important` (letter-spacing and line-height always, style.css resets them); old example (letter-spacing) never worked, now uppercase and italic; Important block: only `<` is refused since 9.12.2 (old text said style and script); 3 screenshots retaken (same names); video 1:28 (`image-hover/303/video/`, QA.md); two editor preview fixes in editors.js for 9.12.5 (CSS on several lines, a new Google Font shows at once), security tested |
| 304 How to Use Image Hover Effects with Elementor | 2026-12-12, against the 9.12.5 working tree with Elementor 4 on oxilab.test | Edit with Elementor path, Search Widget... field, General group; the Shortcode list runs oldest first (old text: newest first), a new widget starts with the newest style; hover plays in the canvas; Content and Advanced tabs only; Publish its own step; new Step 4 Change the Design (Edit Shortcode opens a new tab, Save, the page shows it, reload the Elementor tab); removed two unproven troubleshooting items (Font Awesome clash, Elementor Tools CSS); 2 screenshots retaken (same names, badge hidden); video 1:10 (`image-hover/304/video/`, QA.md); fix in Public_Render.php for 9.12.5 (Google Fonts in the Elementor canvas), security tested |
| 305 How to Use Image Hover Effects with WPBakery | 2026-12-12, against the 9.12.5 working tree with WPBakery 9.0.1 on oxilab.test | version notes (9.12.2 or newer) removed; Select layout step for a new page; the style list as steps (newest first, Save changes, Saved!, close the panel); the element bar's clone, copy and delete; Publish shows Successfully updated and turns to Update; Save draft; changing the design in Image Hover; keyword WPBakery element; 3 screenshots retaken (same names, SEO dot, More add-ons and footer credit hidden); video 1:14 (`image-hover/305/video/`, QA.md) |
| 306 Using Image Hover Effects in Widget Areas | 2026-12-12, against the 9.12.5 working tree on oxilab.test (Astra, block widgets) | Step 2 as numbered steps (Settings, the list, pick, Update); new Step 3 Fit the Gallery to the Sidebar (Edit Style, Col 1, Save); the classic widget (Style ID) as a third way; Tips: Col 1 not 1 or 2, the theme must show the sidebar; the square images tip removed (not proven); keyword widget area 1.47%; 2 screenshots retaken (same names); block preview font fix in Modules/Gutenberg.php; video 1:26 (`image-hover/306/video/`, QA.md) |
| 307 Typography and Font Customization | 2026-12-12, against the 9.12.5 working tree on oxilab.test | Size units (VM ignored by browsers), the Weight limit with Google Fonts (regular weight only), Default in every list, Text Align in most sections only, Line Height and Letter Spacing units, the screen icon as steps (empty field uses desktop), folding a section, Heading Underline opens its section, the Text Shadow color in the free plan note (free plan tested), a tip for uppercase headings; keyword typography 1.63%; 2 screenshots retaken (same names); Haading Underline label fixed in 5 files; video 1:24 (`image-hover/307/video/`, QA.md) |
| 308 Colors, Gradients and Hover Background | 2026-12-12, against the 9.12.5 working tree on oxilab.test | the tick and the cross; the gradient as steps (stops, Angle, Linear or Radial); the unproven per-type Background sentence replaced (Flipbox Front and Back tabs); a Preview Background section (white again on reload); opacity tips limited to effects that keep the photo under the layer; keyword hover background 1.65%; 2 screenshots retaken (same names); no plugin fix; video 1:24 (`image-hover/308/video/`, QA.md) |
| 309 Hover Animations and Transition Effects | 2026-12-12, against the 9.12.5 working tree on oxilab.test | Looping warning dropped (it works: repeats without end); three kinds in the intro; Effects Time (S) label, MS and S units, empty keeps the layout speed; the preview plays the entrance animation after every change; Type search box; Duration and Delay defaults; once per page view per image; without Waypoints it plays on load; delay times in seconds; first tap on phones; keyword hover animation 1.85%; 2 screenshots retaken (same names; the popover now shows whole, above the Save bar); no plugin fix; video 1:35 (`image-hover/309/video/`, QA.md); capture.mjs got `replay` and recordAnimations skips finished animations |
| 310 Responsive and Mobile Layout Settings | 2026-12-12, against the 9.12.5 working tree on oxilab.test | Column Size options per device; what Default does on tablet and mobile (it maps the desktop number, it does not copy it); the device icons; the tablet shot text now Col 2; Height's % unit click; border radius in the responsive list; a Save line with what an empty size field does (keeps the desktop value); a wider shape tip for phones; keyword responsive 1.29%; 2 screenshots retaken (same names; the tablet shot now shows Col 2, two per row); no plugin fix; video 1:01 (`image-hover/310/video/`, QA.md) |
| 311 Border, Box Shadow and Rounded Corners | 2026-12-12, against the 9.12.5 working tree on oxilab.test | what Normal and Hover style (the photo, the hover layer); the link icon; an empty Hover Border Radius keeps the corners; all sizes 0 draw nothing; the hover shadow as its own paragraph; Border Width units; text shadow color white by default; Pro Only widened to every Color field; a tip dropped; a Save line; keyword box shadow 2.47% in 3 H2s; 2 screenshots retaken (same names; the box shadow popover now shows whole above the Save bar); no plugin fix; video 1:13 (`image-hover/311/video/`, QA.md) |
| 312 Hover Effects Not Working: How to Fix | 2026-12-12, against the 9.12.5 working tree on oxilab.test | a missing style shows a red note to administrators and nothing to visitors (the old "Shortcode Deleted" line was wrong); paste the copied shortcode over the old one; curly quotes give "No Style ID provided"; plain text means an inactive plugin or a Code block; Custom parent class wording; keyword hover effects not working 2.10% in 3 H2s; SEO title and meta unchanged (still right); 1 screenshot retaken (same name); no plugin fix; video 1:16 (`image-hover/312/video/`, QA.md) |
| 314 Image Hover FAQ: Frequently Asked Questions | 2026-12-12, against the 9.12.5 working tree on oxilab.test | the plain text answer fixed (a Paragraph block runs the shortcode, a Code block shows it as text) with the curly quote note; the license answer says a Dynamic Content, Carousel or Load More style shows only its own items after the license ends; every count, name and requirement checked in the code; keyword image hover FAQ 1.11% in 3 H2s; SEO title and meta unchanged (still 22 questions); image unchanged (still matches the screen); no plugin fix; video 1:14 with three answers on screen (`image-hover/314/video/`, QA.md) |
| 327 Display Post: Show WordPress Posts with Hover Effects | 2026-12-12, against the 9.12.5 working tree on oxilab.test | the Load More section rewritten (it said the extra posts don't load; they do since 9.12.2): Button adds the next Post Per Page posts per click, Infinite loads on scroll, the template starts on Infinite, the Load More Button section; the Post Style list has no empty choice (the preview uses the first style once a field changes); the tip says Load More starts off; the shortcode example matches the picture; keyword display post 2.07% in 4 H2s; SEO title and meta unchanged; 2 screenshots retaken (same names; the box now hugs the control, it crossed Post Per Page before); no plugin fix; video 1:34 with Load More on a real page (`image-hover/327/video/`, QA.md) |
| 328 Carousel Slider: Turn Hover Effects into a Carousel | 2026-12-12, against the 9.12.5 working tree on oxilab.test | Step 2 rewritten (Carousel Style has a search box and no empty choice; the preview shows the slides at once, a page needs Save); Carousel 2 Spacing and On Touch Play? (Flipster touch) explained; Carousel 3 Autoplay Speed shows only while Autoplay is on, drag works with Grab Cursor on or off, its starting values; Carousel 1 starts with Arrows off and Dots on; the old "dots far below" tip removed (false); the shortcode example matches the picture; keyword carousel slider 1.21% in 3 H2s; SEO title and meta unchanged; all 3 screenshots retaken (same names; the box hugs the control, the page shot hides the theme header and footer); no plugin fix; video 1:40 with Coverflow, the arrow and a drag on a real page (`image-hover/328/video/`, QA.md) |
| 329 Filter and Sorting: Create a Filterable Image Gallery | 2026-12-12, against the 9.12.5 working tree on oxilab.test | Step 2 (seven sample categories and no items, the preview changes as you type, the trash deletes at once, a renamed or deleted parent: the list shows the first name while the old one is saved, pick and Save); Step 3 (Submit shows the item at once; Edit, Clone, Delete on the preview item); Step 4 starting values (4 or 3 items per row, Static or Dynamic buttons); the shortcode example matches the picture; keyword filterable gallery 1.47% in 3 H2s; SEO title and meta unchanged; all 3 screenshots retaken on the video's gallery (page shot hides the theme header and footer, item boxes hug the fields); no plugin fix; video 2:47 with three categories renamed, Save, Reload, Parent Category, three items and the buttons on a real page (`image-hover/329/video/`, QA.md); the mixer fix found here (0.7 s shift) re-rendered 297, 327 and 328 |
| 429 Using the Native Gutenberg Block | 2026-12-12, against the 9.12.5 working tree on oxilab.test | Step 2 names the Settings button; Step 3 adds "save the page first" before the reload; the Wide and Full Width section removed: the editor follows Align but the published page has no align class (render_block without get_block_wrapper_attributes; open item for Richard, the section comes back with the fix); keyword gutenberg block 1.68% in 3 H2s; SEO title unchanged, meta description to change (it promises wide and full width; new text in seo.md); both screenshots retaken (theme's Astra button hidden); no plugin fix; video 1:34 with the inserter, Select a Style, Save draft, Edit Style (Col 2), the reload, Publish and the page (`image-hover/429/video/`, QA.md) |

## Links

- **Always check a slug in `https://oxilab.dev/docs-sitemap.xml` before linking**: docs have been written with
  planned slugs that were never set, and those links were 404s. Write every link absolute
  (`https://oxilab.dev/docs/...`).
- **Never link a live doc to a draft**: it is a 404 for readers. Docs that link to each other are published together,
  then the links are added to the live docs that should point at them.

## Tools: the `wordpress` MCP only

Richard doesn't want permission popups during docs work: use the `mcp__wordpress__*` tools (server
`/Users/richard/Local Sites/oxilab/oxilab-mcp-server`, registered in `/Users/richard/Local Sites/oxilab/.mcp.json`),
never node or curl scripts that write, except the doc edit tool below.

| Tool | Use |
| --- | --- |
| `get_docs_categories` | Category ids |
| `get_doc` | One doc with raw content (needed before editing) |
| `create_doc` / `update_doc` | Content, title, status, slug, categories |
| `update_seo` | Rank Math focus keyword, SEO title, meta description, canonical, robots, slug (through `rankmath/v1/updateMeta`, because the docs post type exposes no meta over `wp/v2`) |
| `node oxilab-mcp-server/tools/doc-edit.mjs` | Small live edits without retyping a doc: `pull`, `show`, `replace <id> <pairs.json>` (each `from` must appear exactly once, else nothing is saved), `outline`, `find`, `inbound`, `redirect`, `trash` (trash only on Richard's word) |
| (no upload tool) | Doc images go to Cloudflare R2 ([screenshots-docs.md](screenshots-docs.md)), never the Media Library; the server's `upload_media` is not used for docs |
| `image-hover-tutorial-video/scripts/docs/r2-upload.mjs <doc id>...` | On Richard's word: puts each doc's `screenshots/*.webp` that its doc.html uses to `imagehover/docs/<name>.webp`, purges those cdn.oxilab.dev URLs (old copies of existing images too) and checks every plain URL's md5 against the local file. First run 2026-12-13: 83 files of the 2026-12-12 pass |

Blog posts use the post tools of the same server: [blog-posts.md](blog-posts.md).

Gotchas: the MCP sometimes answers "fetch failed"; retry, then check no duplicate was created. Don't fetch again a
doc you just wrote; what you sent is what is stored.

The **Rank Math MCP** (`rankmath`, `https://oxilab.dev/wp-json/mcp/mcp-oauth-server`) has write access to the live
site's SEO settings, schema, redirects and sitemap. Start with read-only audits; show the diff and get Richard's go
before any write. It is OAuth: if it needs authorizing, Richard does it in an interactive `/mcp` session. Rank Math is
the free tier: some tools may be Pro only.

## SEO recipe per doc (scores land around 80)

1. Focus keyword: Claude's pick, no keyword research (see "Focus keywords for docs" above), 2 or 3 words the doc
   uses naturally (4 word phrases can't reach 1% density without stuffing), not used by another doc. Examples:
   "image hover effects", "image comparison slider", "lightbox gallery".
2. SEO title up to 60 characters, keyword first; add a number and a power word only where both are true of the doc.
3. Meta description up to 158 characters, keyword early.
4. Keyword in 3 to 5 of the H2s, only as a pure rename; never reword a step or a fact for SEO.
5. Keyword in at least one image alt that describes the screenshot honestly.
6. 5 or more internal links (to other Image Hover docs, checked in the sitemap) and 1 external link to a real
   authority (for example a WordPress.org page).
7. Density: Rank Math scores by band: under 0.5% fails, 0.5 to 0.75% = 2, 0.76 to 1.0% = 3, **1.0 to 2.5% = 6**.
   Aim just over 1.0%; nothing is gained above that. Length bands: 600 to 999 words = 2, 1000 to 1499 = 3,
   1500 to 1999 = 4; don't pad.
8. `update_doc` then `update_seo`. The score only updates when the doc is opened and saved in the editor (Rank Math
   computes it in the browser); never write a score through the API.

Tests you leave alone, and say so:
- **Permalink length**: Rank Math wants the URL under 75 characters. `https://oxilab.dev/docs/image-hover-effects/`
  is 44 characters and the section adds 10 to 25 (`extensions/` to `page-builder-integration/`), leaving very
  little for the slug. Keep the keyword in the slug rather than chasing this test, and never rename a live slug
  without a redirect (and see the plugin links above).
- **Table of contents**: the theme builds it at render time; Rank Math's test reads only the editor content. A pasted
  TOC raises the score but is not what readers get, so the honest score is the one without it.
- **Content AI**: needs Rank Math Pro.

Never raise a score by writing to what the score measures ([00-general.md](00-general.md) rule 11).
