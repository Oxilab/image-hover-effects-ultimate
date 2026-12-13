# Tutorial videos (YouTube, "how to use")

Two kinds: the Image Hover Effects getting started tutorial (v3, 4:59, 2026-10-14, approved by Richard after three
rounds) and **one tutorial per doc** (Doc videos below). Read [video-common.md](video-common.md) first; for a doc
video go through [doc-pass-checklist.md](doc-pass-checklist.md) (V1 to V19). Pipeline of the getting started
tutorial: `/Users/richard/Local Sites/oxilab/image-hover-tutorial-video/` (cut `v3`, `IH_CUT=v3`, composition
`GuideV3`, script `content/v3/script.mjs`, shots `public/shots/v-*`, final files in `out/final/`).

## History (what Richard rejected, so it isn't repeated)

1. The long cut (12:35): too long, too slow, over-explained.
2. The quick start (2:47): fine pace, but the voice and the screen did not match, so users couldn't follow.
3. The guide (5:07): the "Effect types" chapter showed only cards, no demos; Richard wanted each type's demo.
4. v3 (4:59, current): rebuilt on the 9.12.1 redesign with the rules below. Approved.

## Richard's rules for every tutorial

1. **Follow a brand new user's order.** A new user has no styles yet, so never open on the Shortcode page. Start at
   the Dashboard, the Image Hover menu, the Image Hover page; create one; show where styles are kept at the end (the
   Shortcode page).
2. **Show everything that is said, first to last, nothing skipped.** Every item the voice names is shown on screen
   at that word, in the order it is said: tabs, settings lists, the item form. A list in the voice ("Content, Style
   and Advanced") means each item is clicked and its screen shown, one after the other, never only the first one. If
   a list is too long to show clearly, the voice names fewer items; it never names more than the screen shows. For
   each sentence ask: is the thing it names on screen at that word, with its real action? If not, add the action or
   drop the sentence.
3. **Click properly, hover properly, so it is clear.** The cursor travels to the real button, rests, presses (the
   click sound and the press animation), and the screen it opens stays long enough to be read (at least about 1 s)
   before the next move. A hover rests on the thing until its effect (the hover effect, tooltip, highlight, open
   menu) is visible. No jumps, no clicks the viewer can't follow.
4. **Hover is important.** Hover effects are what the plugin makes: scroll through designs and hover several items
   so viewers see the effects; show a live demo for every effect type, kept quick (the v3 Effect types chapter is
   about 60 s).
5. **Do it the way a user would.** Pick from lists by clicking, pick a color by dragging in the picker, never by
   typing a code; type at a human pace; use the real buttons. Copy the shortcode where the user is (the copy button
   above the editor's preview), not by detouring to another page.
6. **Mention every way to use the result, then show the main ones**: the Shortcode block, the Image Hover Effects
   block, then name Elementor, WPBakery, Divi and widgets.
7. **Professional and beginner friendly; not too long, not too slow, not over-explained.** A getting started guide is
   4 to 5 minutes in about 10 chapters; a quick start is 2 to 3 minutes. Skip what a beginner doesn't need (top menu
   bar, Settings, every card button).
8. End on a short "Thanks for watching", with no tail after it.

## STRICT: cursor on the word, click sound on the press

The most important rule for a tutorial (Richard, 2026-12-05).

1. Whatever the voice explains, the cursor moves to it, hovers it, and clicks it if it is a button, **while that word
   is said**: the action starts within 0.3 s after its word, never before the voice gets there. The build fails on
   any action later than 0.3 s and names the line; reword it (put a comma or full stop before the late word so a
   short pause can go there, or move the word later), never loosen the limit.
2. **The click sound is heard on the frame where the click is SEEN** (cursor fully down, the next screen cut in),
   never before it and never after it. The click sound file stays the one Richard chose; never change, trim or swap
   it. Its loud hit is 25 ms into the file, so the file starts 25 ms before the press frame. The cursor comes back up
   3 frames later. When a long cursor trip to a field fails the check, rest the cursor on the target at an earlier
   word.
3. **Proof on the delivered file**, every time: a click sync check on the final mp4 (each loud hit within 20 ms of
   its press frame, one per press, and in the mp4's own picture the biggest change around every click is on the
   frame of its sound). Never deliver a video that skipped it.
4. Every script line gets the same check before recording: for each thing it names, which act happens on which
   word, and is it a click or a hover? A button the voice explains is clicked (next rule); a field it names is typed
   in; a thing it only points at is hovered.
5. QA.md records the build lag line ("none") and the click sync line (presses, sounds, worst ms).

## STRICT: every button the voice explains is pressed, and its result is shown

A hover is NOT enough for a button the voice explains (Richard, 2026-12-05). Saying "Use this design opens the name
box" means it is clicked and the "Create a new style" dialog shows; "Create and edit" means it is pressed and the
editor opens; "Save" means it is pressed and the saved result shows in the editor's message; "Rename" means the new
name is typed and Rename pressed.

- **Forms too**: a dialog the voice explains (the item form, the name dialog, the Clone dialog) is filled in FULL
  (every field it has: image, title, description, link, button text) and its Submit, Create or Save button is
  pressed, then the new item is shown in the preview. Never fill a form and press Cancel or Close.
- **Modals and choice screens: never cancel** (Richard, 2026-12-10). Whatever opens (the Freemius opt-in, a confirm
  box, a dialog, a notice with two buttons), the video presses the button that goes forward (Allow & Continue, OK,
  Confirm, Save, Create), never Cancel, Skip, Close or No. Before the press the voice explains both choices in plain
  words: what happens if you press it, and what happens if you cancel or skip, each checked in the code and on screen.
  On the Freemius opt-in the "This will allow ... to" link is clicked so the list of what is shared opens while the
  voice explains it, then Allow & Continue is pressed. A forward press that writes or sends data is recorded only
  where that is safe: the throwaway Playground site, or test data on oxilab.test.
- **A drag the voice explains is a real drag** (Rearrange: the cursor carries the item and lets go), and a switch or
  option it names is set.
- **Settings too**: the switch or select the voice names is changed for real and the saved state is shown where it
  applies (the Settings page saves each change by itself and says so).
- **Files picked from the computer** (Import a JSON file, an image upload): show the file picker on the Downloads
  folder with only the file being used in it (every other file hidden: the real Downloads folder holds personal
  files), pick that file, then Open, so the viewer sees exactly where the file came from.
- **License keys**: activate only where the doc's main path does it. The key comes from
  `oxilab-mcp-server/.env` at capture time (never written to a file or log) and is masked on screen (dots), never
  readable in a frame or the thumbnail. That file holds no Image Hover license key (variable names checked
  2026-12-10): **Ask Richard** for one before a video that activates a license.
- If a button can't be pressed for real (it would charge money, email a real person, show a secret or delete real
  data, like Delete all data in the Danger zone), the voice does not explain that button; ask Richard instead of
  hovering.

## STRICT: everything shown is clicked if it can be clicked, hovered if it reacts to hover

So viewers see at once what each thing is and what it does (Richard, 2026-12-10). For Image Hover this matters most:
hover effects are the product, so **every effect the voice names is hovered and seen** playing in full.

1. **The action matches the thing.** Everything the video shows and names gets its real action: a button, tab, link,
   menu item, select box, switch, checkbox or color field is **clicked**, and what it opens or changes is shown; an
   image item, a design preview, a menu with a submenu or a tooltip is **hovered**, and its reaction (the hover
   effect, the submenu, the tip) is shown. The cursor only rests on something without an action when it truly does
   nothing.
2. **A select box the voice explains is clicked open**, every time: its list of options is shown (the native list
   is drawn from the select's own options, `vlib.openList()`), and when the voice names an option it is picked, so
   the viewer sees the choices and the result. A hover on a select is never enough. Not this: "Effects Direction sets
   where the effect comes from" with the cursor only hovering the Effects Direction field. The list must open.
3. **Hovers flow like a real person's hand, while the voice goes on.** After one item shows its effect, the cursor
   does not stop and park beside the items: it moves on to the next items in the row (and the next row), each one
   playing its effect, while the voice keeps talking. Not this: one item hovered, then the cursor parked in the margin
   until the next scroll. On a long page (a demo page, the template library): at each stop the cursor sweeps across
   two or three neighbouring items, then the page scrolls on under the cursor and the sweep continues. The cursor
   leaves the items only when there is a real reason (a click elsewhere).
4. **Script check before recording** (with rule 4 of "cursor on the word"): for every thing a line names, write its
   action in script.md (click, open the list and pick, hover sweep), and check the capture steps do exactly that. A
   line that names a select without opening it, or a row of items with one lone hover, is fixed before recording.

- A take that writes follows [00-general.md](00-general.md) rule 13: styles and items made on camera are named so
  they can be found, recorded in a state file and removed after the take by id and name; any real row the take
  changes is backed up first and checked identical after the restore; only Image Hover's own rows are touched.

## Sound

- **Never cut the voice inside a phrase.** A pause may only go before a line or after a comma or full stop, cut at
  the quietest moment of that gap; anywhere else the click or hover follows its word by up to 0.3 s instead. An
  action on a line's first word that needs time (scrolling back up, closing a dialog) goes at the end of the line
  before.
- **STRICT: no voice line may end mid word.** The voice service sometimes returns a file that stops while the last
  word still sounds. Every take is measured when it is made: a take whose last 30 ms is over -50 dB against its
  loudest 100 ms is asked for again (without the next line as context, then without either neighbour, then other
  seeds, up to 6 takes); if all are cut the run fails and the line's last words are changed. A sound gap check runs
  on the delivered mp4 and stops the delivery on a line that ends mid word, a pause cut inside a sound, or sound lost
  in the render; it lists any near silence of 1.5 s or more while the video talks.
- **Typing on screen is never a long silence**: the voice reads what is typed.
- **Voice over music**: under every spoken line the music drops hard (to about 7%), stays down between lines less
  than 1 s apart and comes back only in real pauses; the voice sits **15 dB or more above the music in every line**,
  measured before the render. Master to -14 LUFS.

## Doc videos: one tutorial per doc

Every doc that is written or checked gets its screenshots **and** a tutorial video in the same pass
([docs-publishing-seo.md](docs-publishing-seo.md), Workflow).

- **Folder per doc**, the same shape for every doc: `/Users/richard/Local Sites/oxilab/image-hover/<doc id>/`
  with `screenshots/` (the doc images) and `video/` (everything for YouTube, all at once):

  | File in `video/` | What |
  | --- | --- |
  | `<name>.mp4` | 1920 x 1080, H.264, AAC, -14 LUFS |
  | `<name>.srt` | Captions timed to the words |
  | `<name>.png` | The thumbnail, 1280 x 720 (see Thumbnail below) |
  | `youtube.md` | First line `# YouTube: <name>`; `## Title`, 2 alternatives, `## Description` with chapters and links (the doc first), `## Tags` 480 to 495 of 500 counted YouTube's way, `## Pinned comment` |
  | `QA.md` | What was checked: claims, privacy, clicks, sync, loudness, background, length, every write and its undo |

- **Project**: one Remotion project for all Image Hover doc videos,
  `/Users/richard/Local Sites/oxilab/image-hover-doc-videos/` (built 2026-12-12 from the Flipbox project; its
  `README.md` explains the pipeline): `scripts/run-capture.sh`, `capture.mjs`, the scan `ihcap.mjs`, `peek.mjs`,
  `probe.mjs`, `tts.mjs`, `build.mjs`, `check.mjs`, `audio-mix.mjs`, `click-sync.mjs`, `sound-gaps.mjs`,
  `master.mjs`, `render-deliver.sh`, `youtube.mjs`, `file-picker.mjs`, `doc-data.php` (list styles, remove a style
  or page a take made, by id and name, and `clone` a kept style the way the plugin's Clone does), `src/DocVideo.tsx`, `src/Thumbnail.tsx`, `src/Root.tsx`, `src/theme.ts`
  (plum backdrop, pink click ring, the logo pill from `public/brand/icon-256.png`). Each doc has `content/<doc id>/`
  (brief.md, script.md, `capture.mjs` with the browser steps, `script.mjs` with the voice lines and the act on each
  word, `youtube.mjs`); `peek.mjs` looks at a real screen read-only before a script is written.
- **Capture steps**: click, drag, hover, type, key, scroll, goto; `as: 'guest'` for a logged out visitor's page;
  `flip: true` on a hover records the hover effect frame by frame (animations paused and stepped per video frame),
  so the effect plays smoothly; `tour: { to, top, items, frames, dur }` is one stop on a long page: the page scrolls
  to `to` while the pointer rests where it is, the item that scrolled under the pointer plays its effect, then the
  pointer goes straight from item to item over `items`, each effect recorded frame by frame, never parked in the
  margin (built 2026-12-12). One word starts the stop and the next line goes on while it runs, so give each line one
  stop of about the line's length (two pictures after a 1.6 s scroll); two stops in one line made the voice wait.
  `take: '<name>'` on steps lets `IH_TAKE=<name>` recapture only those (the demo opening) into the same manifest.
  `skipEmpty: true` on a type step skips the frame before the first letter: when the field is already focused (a
  window that focuses its field, a search box) the press changes nothing else, and click-sync fails (doc 291 and 292,
  2026-12-12). `download: '<path>'` on a click saves the downloaded file there (Export), so a later step can pick it
  (Import): the result of a download is shown by using the file.
- **Capture site**: `https://oxilab.test` running the plugin's working tree, the latest version, like the doc screenshots
  ([screenshots-docs.md](screenshots-docs.md)). A visitor page is a temporary page from
  `image-hover-tutorial-video/scripts/docs/temp-page.php create` (the Wildlife gallery by default, `publish` for a
  logged out view), removed with `delete`.
- **Order**: brief and script first (every line checked on screen and in the current code), Richard approves the
  script, then record, voice, render. The first one is shown to Richard before the others are made. A script that
  was not approved before recording is written in QA.md.
- **Everything carries the doc's title**: the YouTube title is the doc's own title word for word, the thumbnail's big
  text is that title, and `<name>` of the mp4, srt and png is the title as a file name. The alternatives in
  youtube.md are only spare options.
- **Length**: the doc's topic only; the video follows the doc's order and says nothing the doc doesn't support. No
  fixed length, but at most 3 minutes unless the doc covers a very big feature; don't say a length in the video. If
  it runs over, cut words, not the showing. YouTube chapters must be at least 10 s, so short ones are joined.
- **A short problem line at the start**: a feature doc's video opens with one or two lines naming the site owner's
  pain (from the doc's own "why"), then shows the steps in the doc's order. A doc with no real problem (install,
  settings) starts straight with what the video shows.
- **Every doc video plays in a frame**: light screens melt into YouTube's white page, so the whole video (screens,
  cursor, end card) plays inside a macOS window (light title bar with the red, yellow and green dots, 14 px corners,
  soft shadow) on the plum backdrop of the doc screenshots (`frame.mjs`: `#2e0f44` to `#140620` with pink, magenta
  and coral glows), no grid. The 1920 x 1080 screen is scaled to 85% inside the window (1632 x 918 plus a 38 px
  title bar), centred. Never render a doc video without it. Marks and highlights in the video are amber `#ffb020`.
- **A zoom grows the window toward its side only, as much as needed**: the whole framed window scales up about a
  point on the far side, so it runs off the screen only on the side of the thing the voice names, while the
  backdrop stays visible on the other sides. Scale 1.2 to 1.45; the area stays at least 16 px inside the video; the
  backdrop never moves; push in and pull back are eased (pull back at least 0.6 s), never a one frame jump. Zooms are
  placed by hand on the things that matter, not at every step; check a still of every zoom before the render. Not
  this: automatic zooms at every click and hover (Richard rejected that style: "besi zoom effect").
- **Thumbnail**: the same plum backdrop as the doc screenshots and the video frame (never a different gradient, it
  looks out of place in the doc next to the screenshots). White title (the doc's title), the logo pill of the
  WordPress.org set (`scripts/wporg/frame.mjs`: a dark pill with the mark `.wordpress-org/icon-256x256.png`, "Image
  Hover" in white over "Effects Ultimate" in pink `#ff7aa2`), a short kicker pill above the title, one accent in
  amber `#ffb020` (the mark color), the real screen tilted on the right with an item hovered so its effect shows.
  Logo, kicker and title sit as one block a little above the middle, not at the top edge and not centred. No
  placeholder text in view. Readable at 320 x 180. No grid.
- **Showing what Image Hover makes: the live demo**: when a video shows what the effects look like (an overview, an
  effect type, the designs), it shows the live demo page of that type,
  `https://demos.oxilab.dev/imagehover/elements-extension/<type>/` (`general-effects`, `caption-effects`,
  `button-effects`, `square-effects`, `flipbox-effects`, `image-magnifier`, `image-comparison`, `image-lightbox`,
  `display-post`, `carousel-slider`, `filter-sorting`; all answer 200 and are linked from
  `https://demos.oxilab.dev/imagehover/demos/`, checked 2026-12-10), not a test page. General Effects shows Design 01
  to 08 with three items each. The page is scrolled from the top to the bottom, with a few stops (about five), never
  every design, and **the voice goes on** the whole time, never waiting for a scroll. At each stop the cursor sweeps
  across neighbouring items without stopping (see "everything shown is clicked if it can be clicked, hovered if it
  reacts to hover", rule 3). In the pipeline this is the `tour` step (one word per stop; the next line may start
  while it runs). The page is only viewed, never logged in.
  - The demo items carry the plugin's sample title "Image Hover Title" and the pages have a "Pricing" menu link:
    allowed per step in the scan, with the reason written.
  - Lightbox: show only the zoom icon hover (the demo popup caption is Lorem). Magnifier: film the zoom here, the
    editor preview clips it.
  - The hub's heading "Explore 500+ Hover Effects" is not a number counted in the code: never read it out or repeat
    it ([00-general.md](00-general.md) rule 3).
  - Each stop is checked by the scan and by eye (another company's logo, a made up person's name, placeholder copy
    beyond the item titles); a stop to avoid is written here. General Effects: design 03's second picture slides
    half out of its frame on hover (the demo page renders it so in a plain browser, checked 2026-12-12) and design 08
    sits next to the footer with another product's ad: both skipped; designs 01, 02, 05 and 06 are fine. The hero's
    purchase button at the top is scrolled away before the first frame (start at scroll 310).
- **Ending**: the guide line ("Every option is in the guide linked below") and "Thanks for watching", nothing after.
- **Saving a kept style**: a take that changes and saves settings works on its own copy of the kept style
  (`doc-data.php clone 50 "Wildlife"`, the copy's id passed to the capture as `IH_COPY`), never on #50 itself; the
  copy is removed after the take (doc 294).
- **A click must change the screen**: the Image Hover menu clicked while its own page is open reloads the same
  screen, so the click is not seen on its sound and click-sync fails. Start that scene on the WordPress Dashboard
  with its widgets and notices hidden (doc 294 `home` step), then click the menu.
- **Editor gotchas (doc 295)**: the Animation popover shows only Type until a type is picked (pick one to show
  Duration, Delay, Offset, Looping); a long select2 list is clicked by the pointer, so pick an option that is in view
  without scrolling the list (Bounce, not FadeIn); each module opens its own Style sections by default (Caption opens
  Width & Height, Heading and Description), so read the screen before writing "open" or "fold"; the Content, Style and
  Advanced tabs scroll away with the settings column, so scroll back up before clicking a tab; Caption's Effects Time is
  a plain number in seconds, General's is in ms with an MS and S switch.
- **Editor gotchas (doc 296)**: each Flipbox layout sets its own Front and Back sections (read the screen per layout);
  Flipbox 1's Back tab opens with Content Style unfolded, which pushes Button Style below the fold, so click it shut
  first and point at the headers in screen order; the Flipbox demo and the Templates page show Lorem Ipsum on the backs,
  so a Flipbox video runs on a temporary style made with temp-style.php and never opens them. Look at the preview's
  fonts on the contact sheet after every change: a serif fallback means the frame lost the style's font (a bug, fix
  it, never record around it).
- **Comparison takes (doc 298)**: a before and after slider needs two photos with the same framing; the take uses
  unedited looking copies of the tutorial photos (`content/298/media`, made with ffmpeg) added to the Media Library
  with `doc-data.php media` for the take and removed after with `doc-data.php media-delete`. Handles are real drags
  (`drag` with `toAt: [fx, fy]`, the drop at that spot of the photo) and Click To Move is shown with `clickAt`
  (the click at a spot, not the centre). The editor preview reloads after a loader switch (Overlay) and after Save and
  builds its sliders 2 s later (Public_Render's admin delay): the step waits until the sliders are built again, and
  Save is captured in the short time when the sliders are back and the Saved message is still in. The demo page's top
  banner ("Purchase Now") is hidden for the take.
- **Button takes (doc 299)**: the demo page shows each design with an entrance animation when it scrolls into view,
  so the take scrolls the page down once before it starts (otherwise lower designs are empty bands). Icons are picked
  for real: a click on the icon field opens the icon list, its filter box gets typed text, the icon is clicked. The
  list stays open and covers the middle of the Link field, so the Link field is clicked at its left end (`boxW`). A
  click in a Link field opens its options (New Window?, No Follow, CSS ID) under it; only the gear shuts them, so the
  script says "close the gear" and clicks it. The form is taller than the window: `scroll` with `el:
  "#oxi-addons-list-data-modal"`. Image Hover Rearrange is a real `drag` (`lift`) in its list, then its own Save.
- **Magnifier takes (doc 300)**: the magnifier preview starts its zoom 2 s after each reload (Submit, Save), so a
  hover waits until then and moves the pointer a hair once the zoom runs. Zoom and Magnifi Width Height have no live
  preview: they show only after Save, and the script says so. The Square Effects demo shows "Image Hover Title" sample
  text on hover (not used), and the Magnifier 2 lens shows a wrong or faint slice (not shown). A take with two styles
  passes the second id as `IH_COPY2`. Make `public/shots/<doc>/thumb.png` before `render-deliver.sh`: without it the
  thumbnail still fails and the delivery steps after it (youtube.md, the copy to `image-hover/<doc>/video/`) never run.
- **Settings takes (doc 301)**: every Settings change saves at once, so back the options up first
  (`scripts/doc-data.php settings-backup out/<doc>-settings-backup.json`) and put them back right after the capture
  (`settings-restore`, which also deletes options that were not set before). The capture checks the starting values
  and stops if one is off. Hide the License card (plan names, the key), the help card's version and plan line, the
  footer and the sentence "Your license stays active.". The native Who can edit list is drawn with
  `scripts/select-list.mjs`, keeping Administrator and Editor only (this site has other plugins' roles). Never open the
  Delete all data window: point at the button and let the doc describe it.
- **Fonts, icons and Custom CSS takes (doc 303)**: a control low in the left panel is off screen, so mark the panel
  scroller (`markPanel`, `[data-ih-panel]`) and add a scroll step; after a Save the panel can jump, so scroll back up
  before the next tab. The font list is fontselect (`.font-select > span` opens it, `.fs-search input`, `.fs-results
  li[data-value=..]`); wait for the preview's re-render before pointing at the new font. The icon picker:
  `.iconpicker-popover:visible .iconpicker-search` and the `.iconpicker-item` holding the icon. Custom CSS is printed
  before the style's own CSS and style.css resets `letter-spacing` and `line-height`, so pick an example property the
  style does not set (`text-transform`, `font-style`) or use `!important`. A rerun of the capture repeats its Saves:
  redo a take on a fresh clone.
- **Elementor takes (doc 304)**: start in the Elementor editor of an empty temporary page (temp-page.php create
  "<title>" /dev/null), as the Flipbox Elementor video does; make the take's copy of a kept style first and a second
  temporary style after it, so the widget's default (the newest) is not the one you pick and edit. Edit Shortcode opens
  a new tab: after Publish set its target to `_self` so the editor opens in the one window. The editor's Column Size
  (and other selects) are select2: click the shown box (`.select2-selection`) and an option in
  `.select2-container--open`, never the hidden native select (it measures 1 px). Hide Elementor's notification badge
  (`.MuiBadge-badge`) in videos and screenshots. Delete the page and styles after with doc-data.php, and their records
  in temp-pages.json and temp-styles.json (never temp-page.php delete, which also removes other kept pages).
- **WPBakery takes (doc 305)**: the same data as the Elementor takes (an empty temporary page, the take's copy, a newer
  temporary style). Record at 1920: at 1404 WPBakery's mobile menu item covers Add Element. A new empty page opens on
  "Select layout and start building"; click WordPress theme and wait for the editor to reload. The front-end editor
  posts the page to itself (`/?page_id=...`) to draw its canvas, so the capture's `writes` include `/^\/$/` as well as
  admin-ajax.php and post.php. Add Element lists WPBakery's own "Pricing table" element: allow `/pricing/i` on those two
  steps only. The element's settings panel opens past the right edge: move it in by its `left`. Select Image Hover
  Style is select2 (click `.select2-selection`, then the option). Save changes keeps the panel open ("Saved!"): close
  it with its header cross, a seen click (it has saved, nothing is undone). Hide the SEO check icon
  (`#vc_navbar li:has(.wpb-seo-wrapper)`, its red dot), the "More add-ons" tab and the theme's footer credit, in the
  video and the screenshots. Publish turns into Update with "Successfully updated." Use a fresh page for each take.
- **Widget area takes (doc 306)**: back up the widgets and user 1's editor preferences first
  (`scripts/doc-data.php widgets-backup out/<doc>-widgets-backup.json`) and restore them after every take
  (`widgets-restore`): Update writes `sidebars_widgets` and `widget_block`, and the Widgets screen's Settings button
  saves `wp_persisted_preferences` through `/wp/v2/users/me` (so a probe that opens Settings changes them too). The
  capture's `writes` are batch/v1, wp/v2/widgets and sidebars, users/me and admin-ajax.php. A resumed take needs
  `IH_RESUME=<path>`, or every step runs again on the saved widgets. Start on Image Hover's style list, not the
  Dashboard (another plugin's "Go Pro" widget). Hide the Main Sidebar's sample blocks (search, recent posts, recent
  comments with a real name, archives, categories) in the Widgets screen and on the page. Astra shows no sidebar by
  default: give the take's page the meta `site-sidebar-layout=right-sidebar`. Items with an entrance animation stay
  hidden until scrolled to: refresh the waypoints and fire a resize and a scroll after the page loads. Use Col 1 in a
  sidebar: at Col 2 the captions did not fit.
- **Editor list takes (doc 307)**: an editor select2 list shows about seven rows and the rest sits clipped inside
  it, so a click on a lower option (Weight 800) lands on nothing and the value stays. Check the picked value in the
  frame after the pick; for a lower option type in the list's search box (say it) or scroll the panel first. Before
  showing a setting, prove its effect on screen: Weight shows no change with a Google Font (only the regular weight
  is loaded), so it was left out of the video. To see the free plan, a temporary mu-plugin can turn
  `oxi-image-hover-plugin-version` off for one browser only (a test cookie); remove it right after.
- **Color picker takes (doc 308)**: the Background box opens the plugin's picker (Solid Color, Gradient Color, a text
  box, a cross that clears, a tick that applies). Type values with `chunk: 3` (a full rgba typed letter by letter left
  a 3 s pause), click each gradient stop (`.ui-slider-handle`) before typing its color, press the tick every time,
  never the cross. A transparent stop shows white with General Effect 6 (the photo is not under the layer): use solid
  colors or check the effect first. The preview's own background box resets to white when the preview reloads.
- **Animation takes (doc 309)**: the editor's preview frame re-renders on an animation change and plays the gallery's
  entrance animation once, which the instant style ends at once: a click or type step with
  `replay: '.oxi-image-hover-style.sa-data-animation'` (capture.mjs) starts each item's own CSS animation again
  (`getAnimations()`, back to 0, play) and saves it frame by frame; build.mjs shows those frames in place of the step's
  screen. Taking a class off and on does not restart it (the name stays) and only sets off the children's
  Effects Time transitions. recordAnimations leaves finished animations alone, so a hover after an entrance
  animation does not replay it. Wait in the step's `do` until the frame carries the new value (`.bounceInUp`,
  `[sa-data-animation-duration="1500ms"]`) before the replay. An endless animation (Looping) cannot be saved frame by
  frame: leave it out of the voice and explain it in the doc. The left panel scrolls inside itself once a popover is
  open: scroll it back to the top before a tab click (the tabs scroll away), and scroll a low section's heading and
  fields into view before clicking them (a heading under the Save bar takes no click). The Wildlife items have a
  heading and a description but no button: show text timing with those two. On the page, the gallery must start
  below the screen (a draft page with a tall spacer above and below, `temp-page.php create`, removed after with
  `doc-data.php page` and its row taken out of out/docs/temp-pages.json by hand, since `temp-page.php delete` would
  also remove the kept page 149884), then `scroll: { reveal: true }` plays the entrance on the scroll.
- **Device takes (doc 310)**: click the device buttons above the preview
  (`button.oxi-device-btn.wpte-form-responsive-switcher-{desktop,tablet,mobile}`): the preview goes to 768 or 360 px
  and every responsive field switches with it, so a field picked with `.shortcode-form-control:visible` is the current
  device's copy. Column Size and Height change the preview at once (a class swap, a live CSS rule); no page is needed.
  Show a change on one device, then the desktop button so the viewer sees the desktop kept its own value. Never say
  tablet or phone "Default" copies the desktop column: it maps it (Page/Public_Render.php tab_column_render,
  mob_column_render). A tiny target whose click hardly changes the screen (a unit label like %): add
  `{ at: '<earlier word>', rest: '<its step>' }` so the cursor is on it well before the press; otherwise the cursor's
  arrival is the biggest change and render-deliver's click-sync check fails (first render, 2026-12-12).
  The same goes for a search box (doc 312: 268 ms). The rest needs its own word after the previous screen has
  faded in: a page opened only one or two words before the rest is still fading and build.mjs reports the rest late,
  so open the page on an earlier word and end that phrase with a full stop ("Next, open the Shortcode page. Search
  for your style.": page at open, rest at page., search at Search).
- **Link options in the item form (doc 314)**: typing in a Link field opens its options (New Window?, No Follow, CSS
  ID). Look at the switches before a take: on the Wildlife items New Window? and No Follow are already Yes, so a click
  turns them off. Point at a switch that is already right and say so. The options cover the form's Submit: click the
  gear next to the Link to shut them before Submit (nothing else shuts them).
- **Carousel takes (doc 328)**: turn Autoplay off in the take (and say why) so the slides only move when pressed; an
  autoplaying carousel changes every frame and no click can be judged. A press that starts a motion (a carousel
  arrow) gets `anim: true` in capture.mjs: the click is recorded frame by frame, build.mjs marks it, and click-sync
  judges it only up to the press frame (the motion peaks after the press). To drag a Swiper slide, drag the front
  slide (`.swiper-slide-active:not(.swiper-slide-duplicate)`) to `.swiper-slide-prev` (a loop copy, so no duplicate
  filter) with `toX: true`, then hover the new front slide. A rerun from a later step (`run-capture.sh <doc> <step>`)
  skips nothing without `IH_RESUME=<path>`: it runs the whole take again, makes a second style and pastes a second
  shortcode in the page. Delete those and do a clean take, or set IH_RESUME. Page shots hide the theme header and footer (`#masthead, #colophon, .site-header, .site-footer`):
  they carry the site credits.
- **Mixer shift (doc 329, 2026-12-12)**: the old split fade (areverse,afade,areverse) made ffmpeg start the whole mix
  at the first piece's delay whenever l01 had a pause, so voice and clicks played 0.7 s before the picture; the
  clicks-only check (click-sync) could not see it, and a line under 15 dB was the only sign. audio-mix.mjs now fades
  out at the piece's known length and stops when the music, mix or voice track is not exactly the video's length
  (every track is padded to it, so a shifted one comes out short; doc 429). Docs 297,
  327 and 328 were mixed and rendered again. A line under 15 dB is never fixed by rewording before this check passes.
- **No zoom right before a click (doc 429, 2026-12-12)**: a `cam` act on the word just before a press keeps the picture
  moving at the press, so click-sync sees the change frames before the click sound and the render fails. Start the
  zoom at least a sentence earlier (429: moved from "Click" in l02 to "block" in l01).
- **The render can hang after its checks**: once (doc 296) `sound-gaps.mjs` printed every line and then never
  exited, so render-deliver.sh stopped before the copy and the old video stayed delivered. After every render check
  that the delivered mp4's time is new; if a check printed all ✓ but the job still runs, stop it and run the rest of
  render-deliver.sh by hand (still, youtube.mjs, copy).
- **A plugin fix can change earlier takes**: a fix made during the pass that changes what the editor shows (9.12.5:
  sections whose condition is off are hidden again, so Heading Underline only shows with the underline on) means
  every earlier video and screenshot that showed the old screen is retaken, and its doc and QA.md say so. Run
  `security-tests/image-hover-effects-ultimate/editor-section-conditions.mjs` to see which sections a style shows.
- **Demo captions never hovered**: the scan reads text in view even when it only shows on hover. A demo item whose
  sample caption breaks a rule (Caption design 04: "Now Its Working Free") is never hovered, and its caption text is
  hidden for the take with a note in capture.mjs.
- **No unbuilt feature**: never show or name a feature that does not exist in the plugin's code.
- **Empty screens get real data first**: a screen the voice names must show what the feature does; missing data is
  added with a script that uses the plugin's own functions (`temp-style.php` creates a style the way "Use this
  design" does, with real content), kept only as rule 13 of [00-general.md](00-general.md) allows.
- **Recording an install or first run**: oxilab.test is never uninstalled or reset for a video. A doc that needs a
  fresh site (Install Now, the first run, the Freemius opt-in) is recorded on a throwaway WordPress Playground site
  (`@wp-playground/cli`) with WordPress only, started clean for each take. On the Freemius opt-in, Allow & Continue
  is pressed (never cancel, above); it sends only the throwaway site's made-up user (Site Owner) to Freemius.
- **YouTube**: upload only on Richard's word per video, with
  `node /Users/richard/Local Sites/oxilab/tools/youtube/yt.mjs check|upload <video dir>` (title, description, tags,
  thumbnail, captions, playlist; it writes `youtube-upload.json` so a video is never posted twice). The tool adds a
  video to one playlist named in `oxilab-mcp-server/.env`, and there is no Image Hover playlist there (checked
  2026-12-10): **Ask Richard** which playlist the Image Hover doc videos go in, and set it for the tool before the
  first Image Hover upload. Then embed the video in the live doc ([docs-publishing-seo.md](docs-publishing-seo.md),
  House HTML).

## The v3 story (use it as the template)

| Time | Chapter | On screen |
| --- | --- | --- |
| 0:00 | Hook and introduction | The result first, then three bullets: find the plugin and its effect types; create a gallery and design it; add it to a page ([video-common.md](video-common.md), Hook) |
| 0:15 | Find the plugin | Dashboard, the Image Hover menu (only the Image Hover and Shortcode items named), the Image Hover page |
| 0:26 | Effect types | Each type with a short live demo (Templates pages for the 8 Image Effects, demo site pages for the 3 Extensions, whose Templates pages have no preview) |
| 1:20 | Pick a design | General Effects templates, hover several designs |
| 1:39 | Create | "Use this design", type a name in the "Create a new style" dialog, "Create and edit", the editor opens |
| 1:54 | Add images | Content tab, add an image with title, description and an image from the Media Library; four in a row; open an item's Edit from the preview toolbar |
| 2:50 | Style and Advanced | Style tab: change the overlay color by dragging; Advanced tab briefly |
| 3:22 | Add it to a page | Copy the shortcode above the preview; a page with the Shortcode block; the Image Hover Effects block (pick the style, live preview); name Elementor, WPBakery, Divi and widgets; the live page with hovers |
| 4:30 | Your galleries | Shortcode page: every style and its shortcode |
| 4:47 | Wrap up | Short thanks |

Verified facts to use (true on 2026-10-16, check again before a new script):
- Shortcode `[iheu_ultimate_oxi id="N"]`; the editor shows it above the preview with a copy button.
- Block: "Image Hover Effects" (`iheu/image-hover`, Media category) with a style picker and a server-side preview.
- Elementor widget: "Image Hover" (General category) with a "Shortcode" select and an "Edit Shortcode" button.
- WPBakery element: "Image Hover Ultimate" (Content category). Widget: "Image Hover Effects Ultimate" with a
  "Style ID" field.
- The naming dialog is "Create a new style" with a Name field and "Create and edit".
- Use a **free** design for the walkthrough: General 1 to 10 are free (each type's `pre_active` list in
  [../code/modules.md](../code/modules.md)); the local site runs Pro, so check the code, never the screen. Don't say
  which designs are free (no Free/Pro in videos).

## Pacing and sync (the values that worked)

`gap 0.4`, `clickHold 0.9`, `hoverHold 0.35`, moves 0.65 to 0.95 s, camera 0.85 s, chapter card 1.9 s, typing
0.05 s per character, scroll 800 px/s. Voice Jerry B. at 1.0 speaks fast (160 to 200 words per minute), so the calm
pace comes from gaps and holds, not from a slower voice. v3 shipped with a worst lag of 0.58 s, which was accepted
then; every new tutorial and doc video keeps the 0.3 s limit of "cursor on the word" above and no silent tails over
2 s. Build labelled still sheets (`sync-sheet.mjs`) for review.

## Image Hover capture gotchas

- Create New lists every design; free ones are each type's `pre_active` list.
- The Magnifier preview card clips its zoom window: film the zoom on the demo site page.
- The Create New Lightbox preview has `noLightbox`, and the demo site popup caption is Lorem: show only the zoom icon
  hover for Lightbox.
- The Media Library holds personal photos and Flipbox photos: wait for the tutorial item, never the first `li`.
- Headless Chrome needs clipboard permission, or Copy shows "Press Ctrl+C".
- The color field is a coloring-pick popup closed by its check button (`.col_select_btn`); the cross clears colors.
- Square 2 Effects Direction has only Top and Bottom.
- Native select lists don't render headless: `vlib.openList()` draws the real options under the field.
- A hover caption at rest and a turned-away Flipbox Effects back face are hidden text; the scan in `lib.mjs` skips
  them (opacity and hit tests).
- WordPress autosave hides "Save draft" (set `autosaveInterval` high); the block editor Page tab shows the author name
  and Astra's "Upgrade Now" (hide them); the inserter's block directory shows "Pro" text (hide that panel).
- The Astra header shows the site title with "Premium": frame below y 81 on front-end pages.
- Lower Flipbox Effects layouts carry Lorem, WooCommerce and "Buy Now" copy: avoid or crop.
- Returning to the Image Hover page after a demo needs `cam: 'full'`, or the old zoom carries over.
- The front end must be filmed on Astra (narrow themes clip the hover text).

## Existing videos

| Video | Where |
| --- | --- |
| Getting started tutorial (v3, 4:59) | `out/final/image-hover-effects-tutorial.mp4`, `.srt`, thumbnail, `youtube.md`, `QA.md`. The plugin's Getting Started page and the readme embed `youtu.be/9nqUpIjAFdA` |
| Older cuts | `out/guide/` (5:07), `out/short/` (2:47), `out/long/` (12:35); keep, don't publish |
| Doc videos | None yet |

Suggested next, not made yet: an SEO demo video ("11 Image Hover Effects for WordPress (Live Demo)") plus a Short.

## Deliverables

Getting started tutorial (`image-hover-tutorial-video/out/final/`): `image-hover-effects-tutorial.mp4`, `.srt`,
`image-hover-effects-thumbnail.png`, `youtube.md` (title, 2 alternatives, description with chapters, links, tags),
`QA.md`. Doc videos: the five files in `<doc id>/video/` above.
