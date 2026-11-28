# Kite Snow: IS101 Personal Website kit

Everything needed to build Kite's self-hosted WordPress site against the 180-point rubric.

1. **See it:** open `preview/index.html` in a browser. It's the real theme stylesheet with the
   real page content; yellow boxes mark what Kite still has to fill in.
2. **Build it:** follow `BUILD-GUIDE.md`, step by step.
3. **Check it:** `RUBRIC-CHECKLIST.md`, then `FACTS-TO-VERIFY.md` before publishing.

## What's in here

```
BUILD-GUIDE.md            the 14 steps, in order, with the points each one earns
RUBRIC-CHECKLIST.md       every rubric line as a checkbox
FACTS-TO-VERIFY.md        what was inferred, what's blank, what Kite must write himself

build/kite-snow.zip       the theme, ready to upload
build/ks-excel-gpt.zip    the Excel Helper chatbot plugin, ready to upload
theme/kite-snow/          theme source
logo/                     name logo: 6 PNGs + _logo.html source
content/                  paste-ready page HTML + guides for the blog and comments
resume/                   original resume (HTML + draft PDF), refined-resume starter, AI workflow
chatbot/                  plugin source + Custom GPT upgrade kit for Lab #3
gallery/                  where Kite's photos go, and which ones
preview/                  offline preview of the whole site
build/                    render scripts and screenshots
```

## The design

Navy and sky, one warm ember accent, and a kite motif from his nickname. The kite's diamond
doubles as a ball field (six years as an umpire). The home page leads with a "box score": four real
numbers from his record (6 years umpiring, 2nd Team All-League, No. 1 in made threes, Class of 2030),
which also fits an accounting major. The brief says "simple and polished beats complicated," so
there's no animation beyond a gentle fade on scroll, and that switches off for visitors who turn
motion down.

## What only Kite can do

The assignment requires these to be his own, so the kit gives structure and instructions and
stops there:

- **The AI-refined resume and reflection:** `resume/AI-RESUME-WORKFLOW.md`
- **The blog story:** `content/blog-post-guide.md`
- **Photos, comments, replies, and the Lab #3 GPT link**

## Deadline

Custom GPTs stop running on **11 December 2026** (OpenAI help center). See BUILD-GUIDE Step 11.

## Rebuilding

```bash
cd "/Users/romansmac/Kite Snow IS project"
python3 build/make_preview.py                      # after editing content/ or theme CSS
build/logos.sh                                     # after editing logo/_logo.html
python3 build/render.py pdf "file://$PWD/resume/resume-original.html" "$PWD/resume/kite-snow-resume.pdf"
cd theme && zip -qr -X ../build/kite-snow.zip kite-snow -x '*.DS_Store'   # after theme edits
```
