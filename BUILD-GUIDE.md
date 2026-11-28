# Kite Snow: IS101 Personal Website, step by step

Budget about **3 hours** for the build, plus **30 minutes** for the AI resume and a few days
waiting on blog comments. Do the steps in order. Each one names the rubric points it earns.

> **Deadline you can't fix later:** the Custom GPT from Lab #3 **stops running on 11 December
> 2026** (OpenAI's retirement date). If the site is graded after that, the GPT link goes dead. Finish
> Step 11 early and ask your professor what they want after that date. Details in Step 11.

---

## Before you start

- [ ] Hosting is set up (Webtaculous, or GreenGeeks / InMotion / Bluehost). **Not GoDaddy.**
- [ ] You have the control-panel login and the WordPress admin login.
- [ ] You have your photos ready: see `gallery/README.md`.

## Step 1: WordPress, self-installed (pass/fail: a zero without it)

The site must be a standalone WordPress install on your host. Not Wix, Weebly, Squarespace,
Shopify, WordPress.com or GoDaddy's builder. If you're on Webtaculous it's already installed;
log in at `your-site-address/wp-admin`.

## Step 2: Settings (5 minutes)

**Settings > General**: Site Title `Kite Snow`, Tagline `Accounting student at UNR`, Timezone
`Los Angeles`.

**Settings > Permalinks**: choose **Post name**, Save. *Do this before anything else.* The links
between pages (`/about-me/`, `/resume/`) depend on it.

**Settings > Discussion** (this is what makes the blog grade possible):
- ☑ Allow people to submit comments on new posts
- ☑ Comment must be manually approved
- ☐ Users must be registered and logged in to comment: **off**, or nobody can comment
- ☑ Enable threaded (nested) comments

## Step 3: Install the Kite Snow theme (Professional Design, 15 pts)

**Appearance > Themes > Add New Theme > Upload Theme** > choose `build/kite-snow.zip` > Install
> **Activate**.

It's a custom theme built for this site, not a "Twenty" theme. If the upload is refused for size,
use the host's File Manager: upload the zip to `wp-content/themes/`, Extract, then Activate.

## Step 4: Logo and site icon (Logo, 20 pts)

**Appearance > Customize > Site Identity**
- **Logo:** upload `logo/kite-snow-logo-compact.png`, skip cropping.
- **Site Icon:** upload `logo/site-icon-512.png`.
- Publish.

The logo is a kite whose diamond doubles as a ball field, plus the name in navy and sky. All six PNG
versions are in `logo/`. The full lockup with the tagline (`kite-snow-logo.png`) is there if you
want it larger somewhere.

## Step 5: Create the pages (5 Pages, 15 pts)

**Pages > Add New Page**, one for each. Titles **exactly** as written:

| Title | What goes in it |
|---|---|
| `Home` | Leave it empty. The theme builds the home page. |
| `About Me` | A **Custom HTML** block with `content/about-me.html` |
| `Resume` | A **Custom HTML** block with `content/resume.html` (finish it in Step 9) |
| `Gallery` | A **Custom HTML** block with `content/gallery.html` (finish it in Step 10) |
| `Blog` | Optional: one sentence of intro. This theme shows it at the top of the blog. |
| `Excel Helper` | Step 11 |

To paste: click **+**, search **Custom HTML**, insert it, open the `.html` file in TextEdit,
copy everything, paste, **Publish**.

Then delete **Pages > Sample Page**.

**About Me photos:** upload your photos (**Media > Add New**), click each one, **Copy URL**, and
paste it over the matching `((MEDIA URL: ...))` in the About Me block. There are three:
senior-night, basketball and golf, all in the `gallery/` folder.

## Step 6: Reading settings

**Settings > Reading**: "Your homepage displays" **A static page**. Homepage **Home**, Posts page
**Blog**. Save.

## Step 7: The menu (Custom Menu in Order, 8 pts)

**Appearance > Menus** (or **Appearance > Editor > Navigation** if your WordPress shows that
instead).

1. Create a menu named `Primary`.
2. Add the pages, in **exactly** this order: **Home | About Me | Resume | Gallery | Blog**
3. Excel Helper, if you made it, goes **after** Blog.
4. Tick **Primary Menu** as the display location. Save.

## Step 8: Widgets (Website Relevant Widgets, 7 pts)

The theme has no sidebar, and it removes Recent Comments, Archives, Meta, Calendar, Tag Cloud and
RSS so they can't come back. The footer has three areas.

**Appearance > Widgets**
- **Footer: Social:** the Social Icons widget (Step 9b).
- **Footer: Column 2:** a **Navigation Menu** widget, menu `Primary`, title `Explore`.
- **Footer: Column 3:** a **Text** or **Paragraph** widget titled `Find me`, with Reno, NV,
  University of Nevada, Reno, and an email if you want one public.

Delete anything else sitting in a widget area. No Search, Recent Posts, Categories or Archives
anywhere.

## Step 9: The three plugins (3 Plug-Ins, 30 pts)

**Plugins > Add New Plugin**, search the name, **Install Now**, **Activate**. Use whatever your lab
covered if it was different; these are maintained, free, and match the theme's styling.

### 9a. PDF Embedder (for the Resume page)
1. Finish both resumes first: `resume/AI-RESUME-WORKFLOW.md`.
2. **Media > Add New**: upload `kite-snow-resume.pdf` and `kite-snow-resume-ai-refined.pdf`.
3. Copy each file's URL. On the Resume page, replace the four `((MEDIA URL: ...))` markers
   (two shortcodes, two download links).
4. Write your reflection in the same block (150 to 200 words).
5. If a `[pdf-embedder ...]` line shows as plain text, cut that line out of the Custom HTML block
   and put it in its own **Shortcode** block in the same position.

### 9b. Social Icons Widget & Block by WPZOOM
1. **Appearance > Widgets > Footer: Social** > add **Social Icons**.
2. Add your **LinkedIn** and **Instagram** URLs. Delete the default icons you don't use.
3. Save, then look at the footer on the live site.

### 9c. Modula Image Gallery (Step 10)

## Step 10: The gallery (part of the plugin points)

1. **Modula > Add New**, name it `Gallery`, upload **3 to 5** of your own photos (see
   `gallery/README.md` for which ones).
2. Publish. Copy the shortcode, e.g. `[modula id="123"]`.
3. On the Gallery page, replace `((GALLERY SHORTCODE ...))` with it. If it shows as text, use a
   separate **Shortcode** block.
4. Check the four captions under the gallery match your photos' order. Edit them if not.

## Step 11: Excel GPT chatbot (Embedded GPT ChatBot, 30 pts)

The rubric says: *"You must use the GPT Chatbot and prompts covered in Lab #3."* So the core of
this step is **your Lab #3 GPT**, embedded or linked the way the lab showed you.

1. **Keep your Lab #3 GPT exactly as the lab built it.** Optionally improve it with
   `chatbot/custom-gpt/SETUP.md` (keeps your Lab #3 prompt at the top). Copy its share link.
2. **Plugins > Add New Plugin > Upload Plugin** > `build/ks-excel-gpt.zip` > Install > Activate.
3. **Settings > Excel GPT**: paste the Lab #3 link.
4. **Pages > Add New Page**, title `Excel Helper`:
   - a **Custom HTML** block with `content/excel-helper.html`, with `((LAB 3 GPT LINK))` replaced;
   - under it, a **Shortcode** block with `[ks_excel_helper]`.
   - If your lab used an embed code, paste that too.
5. Publish, and add Excel Helper to the menu **after Blog**.

The on-page helper answers Excel questions, checks pasted formulas and runs a quiz with no API key
and no cost, so the page still works after 11 December. It is not a GPT by itself, which is why the
Lab #3 link matters. Optional: **Settings > Excel GPT** can make it a live model with an API key
(billed separately from ChatGPT Plus); paste your Lab #3 prompt at the top of the System prompt.

> **The 11 December problem.** OpenAI's help center lists **11 Dec 2026** as the date custom GPTs
> stop running. The plugin hides the "Open my Excel GPT" link that day so visitors don't hit a dead
> page. If grading happens after that, ask your professor now how they want it shown, and take a
> screenshot of your GPT working before then.

## Step 12: The blog post, comments and replies (Blog, 30 pts)

1. Read `content/blog-post-guide.md`. Pick a scam **you actually saw or experienced**.
2. **Posts > Add New Post**, paste `content/blog-post.html` into a Custom HTML block (or write
   in normal blocks) and replace every `((...))` with your writing.
3. **Discussion > Allow comments** on. **Publish.**
4. **Posts > All Posts**: trash **Hello world!**
5. Send the link to 4+ people: `content/comments-and-responses.md` has the message.
6. **Comments**: approve each one, then reply to each **while logged in**.

## Step 13: Make the home page yours

**Appearance > Customize > Kite Snow Theme Options**
- **Home: Hero:** upload your headshot as the **Hero photo**. It's cropped into the kite shape.
  Tweak the headline and subtitle if you want them in your voice.
- **Home: Box Score:** the four stats. Every one comes from your info sheet; change any that
  aren't exactly right.
- **Home: Welcome, Values, Closing:** the rest of the home page copy.
- **Footer:** the blurb.

## Step 14: Final check

Go through `RUBRIC-CHECKLIST.md`. Then, logged out in a private window and on your phone:

- [ ] Every menu item opens the right page, in the right order
- [ ] Both PDFs show on the Resume page, original first
- [ ] The gallery shows your photos
- [ ] The blog post shows 4 comments and 4 replies with Author badges
- [ ] The Excel Helper answers a question, and the GPT link opens your Lab #3 GPT
- [ ] **Search every page for `((`**: zero left
