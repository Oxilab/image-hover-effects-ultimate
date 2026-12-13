# Doc pass checklist: the doc, its screenshots and its video

Every rule for making or checking an Image Hover doc, its screenshots and its tutorial video, on one page. Go through
it for **every** doc, top to bottom; nothing is skipped. The full text of each rule is in the file named in brackets:
[docs-publishing-seo.md](docs-publishing-seo.md), [screenshots-docs.md](screenshots-docs.md),
[video-tutorial.md](video-tutorial.md), [video-common.md](video-common.md), [00-general.md](00-general.md).

## Order of work

- [ ] **W1** One doc at a time: finish its doc, screenshots and video, show Richard, then the next one. Once he gives a
  go for a list, do the whole list, one doc after another (docs-publishing-seo, Workflow).
- [ ] **W2** Nothing goes live without Richard's word: no R2 upload, no live doc edit, no SEO write, no YouTube upload
  before he says so for that doc (his go may name a whole list). The standing go for fixing docs (no brief, no YES)
  does not cover going live. **His go for the screenshots (R2) is also the go for that doc's text and SEO**: publish
  them in the same step, so the live doc never shows new pictures beside old text (Richard, 2026-12-13).
- [ ] **W3** Everything for a doc sits in one folder named by its post id:
  `/Users/richard/Local Sites/oxilab/image-hover/<doc id>/` with `screenshots/` and `video/` inside (doc.html and
  seo.md beside them).

## The doc

- [ ] **D1** Check against the **latest** version: the plugin's working tree on oxilab.test, unreleased changes
  included (Richard, 2026-12-12: never wait for a release, a doc or video made on an old version would have to be
  remade right after it). Never a tag checkout, never an old release.
- [ ] **D2** List every claim (step, button, menu path, field, default, unit, limit, Free or Pro label, number) and
  prove each one in the current code **and** on the real screen; a claim that can't be proven is removed. Numbers
  only as counted in the code (11 effect types, 140 effects, 406 designs), never the readme's 500+ or 1500+.
- [ ] **D3** Look for what is missing: every button, field, tab, message and permission on the screens the doc covers
  (Image Hover page, template library, editor tabs Content, Style and Advanced, item form, Shortcode page, Settings)
  is explained or linked.
- [ ] **D4** Names letter for letter as on screen ("Use this design", "Create and edit", "Save", "Rename"); defaults
  from a fresh install (`Classes/Installation.php`, the option defaults in the code, the layout JSON files), never
  from a site's saved settings.
- [ ] **D5** "(Pro)" exactly where the code locks it: layouts outside each type's `pre_active` list, the three
  Extensions (Display Post, Carousel, Filter), the "Pro Only" color and gradient fields, dynamic content.
- [ ] **D6** Beginners' English: short paragraphs, numbered steps, exact menu path and button labels, "Before You
  Start" ✅ list. No dashes. No wrong information. A choice screen or modal (the opt-in, a confirm box): the step
  presses the forward button (Allow & Continue, OK), and the doc says what happens with each choice, Skip or Cancel
  included, checked in the code.
- [ ] **D7** House HTML (Gutenberg blocks); never paste a table of contents (the theme builds it).
- [ ] **D8** "Prefer to watch?" paragraph plus the YouTube embed block right after the intro, added once the video is
  on YouTube; check the live page shows the player.
- [ ] **D9** Links: absolute, every slug checked in `https://oxilab.dev/docs-sitemap.xml`, never a link to a draft;
  never change the slug of a doc the plugin links to (`Classes/Docs.php`, the cards' `doc` keys in
  `Includes/Admin/Pages/Admin.php`).
- [ ] **D10** SEO recipe: focus keyword picked by Claude without keyword research (2 or 3 words, not used by another
  doc), SEO title up to 60 characters, meta description up to 158, keyword in 3 to 5 H2s (pure renames), in one
  honest alt, 5+ internal links and 1 external authority link, density just over 1.0%, no padding; `update_doc` then
  `update_seo`; never raise a score by writing to what it measures.
- [ ] **D11** Merge two docs only when clearly better for the reader, proposed with the reason and done only on
  Richard's yes; trash and 301 only on his word.
- [ ] **D12** Write what was checked and what changed in the progress table (docs-publishing-seo, Doc checks).
- [ ] **D13** Tools: the `wordpress` MCP and `doc-edit.mjs` only; never upload doc images to the Media Library.

## The screenshots

- [ ] **S1** House shape: whole screen 1404 x 862 at 2x, macOS window (46 px bar, three dots, no title, 14 px
  corners), 90 px backdrop in Image Hover plum with magenta, pink and coral glows (`frame.mjs`), final 3168 x 2176,
  WebP plus a PNG copy. No grid, squares, lines or dots.
- [ ] **S2** The mark matches the text exactly: a box covers every element the paragraph names (their union).
- [ ] **S3** The right kind of mark, placed perfectly: **box** for an area (panel, card, dialog, group of fields),
  **arrow** for one small control (button, icon, tab, link, one menu item) from empty space, never crossing other UI;
  never both on one thing; box 10 px outside on every side, nothing cut off; look at every image at full size.
- [ ] **S4** No mark beats a wrong mark: an overview has no mark.
- [ ] **S5** Current UI of the latest version (the working tree), light mode; when the step is about how a design looks, an item is
  hovered so the effect shows, on a style with real content (Wildlife or a temporary style), never a template library
  design; the Magnifier zoom is shown on the demo page.
- [ ] **S6** Privacy and real data: no emails, names, keys (not even masked), placeholder copy, version numbers,
  notices or count badges; the capture scan passes or each hit is allowed with a written reason.
- [ ] **S7** File names `ihe-<topic>-<step>.webp`, keep the name when replacing; alt text says what the image shows.
- [ ] **S8** R2: `cdn.oxilab.dev/imagehover/docs/<file>.webp`, uploaded by Claude only on Richard's word, then purge
  and check the CDN copy; a new image block goes into the live doc only after its file is on R2, and after an upload
  every new image missing from the live doc is added without asking.

## The video

- [ ] **V1** Brief and script first, every line checked on screen and in the current code; the first video of a set
  is shown to Richard before the others; a script not approved before recording is written in QA.md.
- [ ] **V2** Everything carries the doc's title (YouTube title, thumbnail text, file names).
- [ ] **V3** Follows the doc's order, says nothing the doc doesn't support, at most 3 minutes unless the doc is very
  big; a feature doc opens with one short problem line.
- [ ] **V4** Show everything that is said, in order, at its word: the action starts within 0.3 s after its word (the
  build fails beyond that; reword, never loosen the limit).
- [ ] **V5** Every button the voice explains is **pressed** and its result shown; forms filled in full and saved, never
  Cancel; drags are real drags; settings changed for real. **Modals and choice screens are never cancelled**: the
  forward button is pressed (Allow & Continue on the opt-in, OK, Confirm), never Cancel, Skip or Close, and the voice
  first says what happens with each choice (video-tutorial.md).
- [ ] **V6** **Click what can be clicked, hover what reacts to hover**: buttons, tabs, links, menu items, switches,
  color fields are clicked; image items, design previews, menus and tooltips are hovered, and the reaction shown.
  Hover effects are the product: **every effect the voice names is hovered and seen** playing in full.
- [ ] **V7** **Every select box the voice explains is clicked open** with its options shown, and the named option picked.
  A hover on a select is never enough.
- [ ] **V8** **Hovers flow while the voice talks**: the cursor sweeps from item to item (two or three neighbours,
  each effect playing), never one hover and then parked in the margin.
- [ ] **V9** Script check before recording: script.md names the action of every thing each line names (click, open
  the list and pick, hover sweep), and the capture steps match it.
- [ ] **V10** Showing what Image Hover makes: the live demo page of the effect type,
  `https://demos.oxilab.dev/imagehover/elements-extension/<type>/` (all types linked from
  `https://demos.oxilab.dev/imagehover/demos/`), scrolled top to bottom, a few stops with hover sweeps, the voice never
  waiting for a scroll; Lightbox shows only the zoom icon hover; the hub's "500+" heading is never read out.
- [ ] **V11** The click sound is heard on the frame where the click is seen; Richard's click sound is never changed;
  click sync is proven on the delivered mp4.
- [ ] **V12** Voice: never cut inside a phrase, no line ending mid word (tail check and retries), typed text is read
  aloud, no long silence while the video talks.
- [ ] **V13** Voice at least 15 dB over the music in every line; master -14 LUFS.
- [ ] **V14** Frame: the whole video in a macOS window on the plum backdrop of the doc screenshots, screen at 85%;
  zooms only by hand, 1.2 to 1.45, toward their side, eased.
- [ ] **V15** Privacy scan on every captured screen; no Free/Pro, plans, prices or versions in voice, captions or
  screen; writes only what the doc names, only in Image Hover's own rows, backed up and put back; no unbuilt feature;
  never reset oxilab.test (a fresh site is a WordPress Playground).
- [ ] **V16** Thumbnail on the plum backdrop: white title (the doc's title), the logo pill of the WordPress.org set,
  kicker pill, one amber `#ffb020` accent, the real screen tilted on the right with an item hovered, no placeholder
  text in view, readable at 320 x 180.
- [ ] **V17** Ending: the guide line, then "Thanks for watching", nothing after.
- [ ] **V18** Deliver to `<doc id>/video/`: mp4, srt, png, youtube.md (title, 2 alternatives, description with
  chapters and links, tags 480 to 495 of 500 counted YouTube's way, pinned comment), QA.md (claims, privacy, clicks,
  sync, loudness, background, length, every write and its undo).
- [ ] **V19** YouTube upload only on Richard's word, with `tools/youtube/yt.mjs`; then embed it in the live doc (D8).

## After Richard's go

- [ ] **P1** R2 upload and purge (S8), `update_doc` and `update_seo` (D10), YouTube (V19), embed (D8), check the live
  page: images load, video plays, links work, SEO fields set.
- [ ] **P2** Remove temporary site data made for the doc (temporary styles, pages and posts from `temp-style.php`,
  `temp-page.php`, `temp-posts.php`, test items) and say what was removed.
- [ ] **P3** When Richard corrects something, update the matching rule file **and** this checklist in the same session.
