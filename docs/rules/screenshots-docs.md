# Screenshots for docs (oxilab.dev)

Screenshots inside the Image Hover docs at `oxilab.dev/docs/image-hover-effects/`. Every Oxilab plugin's doc images
share one shape (a whole screen in a macOS window on a branded backdrop), each in its own plugin's colors (Richard,
2026-10-18). Go through [doc-pass-checklist.md](doc-pass-checklist.md) (S1 to S8) for every doc.

## The rules

1. **The mark matches the text exactly.** A highlight box covers every element the paragraph names, built as the
   union of their boxes, not just the first one. If the text covers Title, Description and Image, all three are
   inside the box.
2. **No mark beats a wrong mark.** A screenshot that shows a whole screen for an overview has no mark at all.
3. **Every mark is perfect, and it is the right kind** (Richard, 2026-12-10: "screenshot e mark gulo perfectly
   korba. jodi arrow dorkar hoi tahole arrow diba. R jodi squer type er dorkar hoi tahole seta diba"):
   - **Box** (the amber rounded square) for an **area**: a panel, a card, a dialog, a menu with its items, a row or
     group of fields, or several elements the paragraph names together (one box around their union).
   - **Arrow** for **one small control** the reader has to click or find: a button, an icon, a tab, a link, one menu
     item. It points at the control from the side with empty space, never crosses text or other controls, and its tip
     stops just outside the control.
   - Never both on the same element, and never a mark the paragraph doesn't ask for. Two things far apart get two
     marks, each of its own kind.
   - "Perfect" means: the box sits 10 px outside the elements on every side, nothing it should hold is cut off,
     it doesn't run into neighbouring UI, and it is not clipped by the screen edge; the arrow's tip is on the right
     control. Look at every marked image at full size before saving it; a mark that is off by a few pixels is
     redone.
4. **The screenshot proves the UI, the code proves the behaviour.** Check both before writing the step
   ([00-general.md](00-general.md) rule 3). If the screen doesn't show what the sentence says, one of them is wrong:
   fix it before publishing.
5. **Current UI only**, of the latest version (the working tree, unreleased changes included), light mode. A doc that is checked or rewritten
   gets new screenshots of the current screens.
6. **Show the effect.** When the step is about how a design looks, hover one item so the hover effect is visible
   (the hover rule Richard set for screenshots on 2026-10-14), on a style with real content (see Pipeline). Magnifier:
   show the zoom on the demo site page, the preview card clips it.
7. **Privacy and real data** exactly as in [00-general.md](00-general.md) rules 9 and 10. No license key, not even
   masked. No placeholder copy (Lorem Ipsum captions, "Image Hover Title") in view.
8. **No dashes** in alt text, captions or marks.
9. **No version numbers** on screen ([00-general.md](00-general.md) rule 18).
10. **Look at every image** next to its paragraph before saving it: right screen, right mark, nothing personal,
    nothing cut off.

## The house style, in Image Hover colors

Richard, 2026-10-18: every doc image has the same shape, in this plugin's colors. (The first version of this file
said "element crop, no gradient stage": that was wrong, and the first images of docs 289 to 295 were made that way
and had to be redone.)

| Part | Spec |
| --- | --- |
| Capture | Playwright, viewport **1404 x 862** at device scale 2, light mode, logged in with `auth-cookies.php`, wp-admin cleaned like the WordPress.org pipeline (no admin bar, no notices, no other plugins' menus, no count badges) |
| What is in view | The whole screen, never a tight crop; the step is shown by the amber mark, and the page is scrolled so the marked part is in view. The wp-admin sidebar is hidden, except for "find the menu" steps. A dialog is shown over its page |
| Frame | A macOS window: 46 px light title bar with the three dots (red, yellow, green) and no title text, 14 px corners, soft shadow, on a 90 px backdrop. Final size **3168 x 2176** |
| Backdrop | Image Hover plum: `linear-gradient(148deg,#2e0f44 0%,#1f0a33 45%,#140620 100%)` with soft glows in brand pink `rgba(238,50,110,.55)` bottom right, magenta `rgba(214,40,160,.45)` top left and coral `rgba(255,128,64,.38)` at the bottom (`frame.mjs`). Gradients and glows only (see Background below). The doc videos and their thumbnails use this same backdrop |
| Code | `image-hover-tutorial-video/scripts/docs/frame.mjs` (frame) and `docs.mjs` (capture, mark, scan, frame, WebP) |
| Mark | Box: amber ring `#ffb020`, 4 px, 10 px outside the elements, 12 px corners, light glow (`ring` or `rings` in the shot list). Arrow: the same amber, a curved 5 px line with a head. See rule 3 for which one (amber stands out from the pink UI; same choice as the WordPress.org set). When the marked elements are far apart (a button and a form), draw one ring per element instead of one ring that crosses unrelated UI |
| Output | WebP, sharp at 2x, plus a PNG copy to look at |
| File | Lower case, named `ihe-<topic>-<step>.webp` for new images (example `ihe-lightbox-3.webp`); when a doc's existing image is replaced, keep its old file name |
| Alt text | What the image shows, in plain words; the doc's focus keyword in at least one alt |
| Caption | Optional; when used, it says what to look at, in one short sentence |

## Where the images go: Cloudflare R2

Doc images live on **Cloudflare R2** and load from the CDN, never from the WordPress Media Library. The live Image
Hover docs already do this.

| Part | Rule |
| --- | --- |
| Public URL | `https://cdn.oxilab.dev/imagehover/docs/<file>.webp` (R2 bucket `oxilab`, key `imagehover/docs/<file>.webp`; the folder the live docs use, for example `https://cdn.oxilab.dev/imagehover/docs/general-effects.webp`). Every file goes straight into `imagehover/docs/`, so the image URL has no doc id in it |
| Capture site | `https://oxilab.test` running the plugin's **working tree, the latest version** (Richard, 2026-12-12: never wait for a release and never capture an old release or a tag checkout; the release comes anyway and a doc or video made on the old version would have to be remade). The tag worktree and cookie switch tried on 2026-12-12 were removed the same day |
| Local folder | One folder per doc, named by the doc's post id: `/Users/richard/Local Sites/oxilab/image-hover/<doc id>/screenshots/` (the doc's tutorial video goes in `<doc id>/video/` beside it, see [video-tutorial.md](video-tutorial.md), Doc videos). Files keep the R2 file name. An image used by two docs sits in the folder of the first doc. The images of the 2026-10 pass stay in `/Users/richard/Local Sites/oxilab/r2-uploads/imagehover/docs/<doc id>/` |
| Only what is needed | A doc's folder holds only that doc's current images (the WebP and its PNG copy). Old versions and drafts are deleted, and no other copy is kept anywhere else (Richard, 2026-10-18: "j gulo lagbe na sei gulo remove kore dao") |
| Who uploads | **Claude, when Richard says so** for that set: `node /Users/richard/Local Sites/oxilab/tools/r2/r2.mjs put <file> imagehover/docs/<file>.webp`, then `r2.mjs purge <cdn url>` for every changed URL, then check the CDN copy against the file (size or md5). Keys come from `oxilab-mcp-server/.env` at run time, never printed. Never before his word |
| Replace an image | Save it under the **same** file name; the doc already points at that CDN name, so no doc edit is needed after the upload and purge |
| New image | Its image block goes into the live doc only **after** the file is on R2, so the live doc never shows a missing image. After an upload, add every new image that is not in the live doc yet, without asking again |
| Never | Upload doc images with `upload_media` or any other way into WP Media |

## Pipeline

`/Users/richard/Local Sites/oxilab/image-hover-tutorial-video/scripts/docs/` (built 2026-10-18). Keep it in that
project, never only in the scratchpad.

| File | Does |
| --- | --- |
| `docs.mjs <doc-slug> [file ...]` | Runs a doc's shot list: opens the page, acts, scans the visible text (emails, admin identity, keys, version numbers, placeholder copy, dashes), draws the amber marks, frames, writes the WebP and its PNG copy into `image-hover/<doc id>/screenshots/` (the `DOC_IDS` map; since 2026-12-12). The version it refuses on screen is the working tree's |
| `shots/<doc-slug>.mjs` | The shot list of one doc (file name, address, steps, marks) |
| `h.mjs` | Helpers: element boxes, set columns in the preview, hover a preview item without the editor toolbar, open the item form |
| `frame.mjs` | The window frame and the plum backdrop, no grid |
| `identity.php`, `../db/auth-cookies.php` | The identity list and login cookies (write both outside the project) |
| `temp-style.php`, `temp-page.php`, `temp-posts.php` | Temporary styles with real Wildlife content, a draft page with a shortcode and temporary posts, recorded in `out/docs/temp-*.json` and deleted afterwards ([00-general.md](00-general.md) rule 13) |
| `check.mjs <doc.html> "<keyword>"` | Words, keyword density band, keyword in H2s and alts, link and image status |

- Reuse the capture code of `scripts/rec/` (logged-in context, admin cleanup, the privacy scan in `lib.mjs`
  `visibleText()`, which skips a hover caption at rest and a turned-away Flipbox Effects back face, and
  `vlib.openList()` for native select lists).
- Marks in `docs.mjs` (since 2026-12-12): `ring` alone draws the box; `ring` with `arrow: true` draws an arrow
  **alone** (no box) whose tip stops just outside the control, from the side with more room, or from where
  `arrowFrom: [dx, dy]` says (viewport px from the tip; dx below 0 from the left, dy below 0 from above) when the
  automatic side would cross other UI.
- The layout designs hover with placeholder copy ("Image Hover Title", "Add Your Description..."), so a hovered
  example always uses a style with real content (the Wildlife style, id 50, or a temporary style), never a design in
  the template library.
- Gotchas: a native select list opens scrolled to its current value, so scroll it before the shot; after scrolling a
  settings page pin the WordPress menu, or WordPress moves it down. More capture gotchas in
  [video-tutorial.md](video-tutorial.md) (Image Hover capture gotchas).
- A popover low in the editor's left panel (Column & Effects' Animation, doc 309) runs under the Reload and Save bar
  when it is scrolled to the centre: scroll its row to the top of the panel (`scrollIntoView({ block: 'start' })`), so
  every field shows and the ring stays off the bar. Check the last field of the popover is in the picture.
- A box around one editor control: box what the control shows (title, field, help text), not the
  `.shortcode-form-control` element itself. Its bottom padding plus the ring's 10 px runs the box into the next
  field (doc 327, Post Style over Post Per Page). The `tight()` helper in `shots/display-post-...mjs` takes the union
  of the visible children.

## Checklist per doc

1. List the steps of the doc and decide which ones need a picture (one per step where the screen changes).
2. Capture, mark, export; look at every image next to its paragraph.
3. Show Richard the set with the doc draft.
4. Put the CDN URLs and alt text in the doc (new image blocks only after the upload), give Richard the list of files,
   and upload to R2 when he says so.

## Builder search shots: show the gallery too (Richard, 2026-10-20)

A doc picture of a builder search (block inserter, Widgets, Elementor, WPBakery Add Element) shows the search with the
plugin's item ringed **and a Wildlife gallery already on the page or sidebar behind it**, like the WordPress.org
"Works With" shots. For the block editor and Elementor, open a TEMP page that already holds the gallery
(`temp-page.php`); for Widgets, add the block with Wildlife (#50) in the editor first, never click Update, then search.
Since 9.12.2 the classic widget "Image Hover Effects Ultimate" is listed next to the block in Widgets (Elementor hides
it, so it shows only "Image Hover" there), so locate the block by its exact name (`/^\s*Image Hover Effects\s*$/`),
never by a loose "Image Hover Effects" match. Hide other plugins' editor buttons by selector (WPBakery:
`.composer-switch, #wpb-gutenberg-btn`), never by matching text, which can hide the whole toolbar.

## Background: no grid, no squares (Richard, 2026-10-17)

The stage, frame or canvas behind a screenshot is a plain color or a smooth gradient with soft glows only: **no grid,
squares, lines, dots or any repeated pattern**, not even faint. The same rule covers videos, thumbnails and blog
images. Never copy a grid layer from an older pipeline into a new one. The grid layer is gone from
`image-hover-tutorial-video/scripts/wporg/frame.mjs` (checked 2026-12-10); the installed WordPress.org set of
2026-10-14 was made before that, so check it for a grid before it is reused.

- **No version numbers** (Richard, 2026-10-17): hide every plugin and WordPress version on screen and never say one;
  see [00-general.md](00-general.md) rule 18.
