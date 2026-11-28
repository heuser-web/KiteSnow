#!/usr/bin/env python3
"""Build preview/*.html: the whole site, offline, using the real theme stylesheet.

It mirrors what the PHP templates print with their default Customizer values, so the
preview shows what WordPress will show. Shortcodes and photo markers get stand-ins:
  ((MEDIA URL: x.jpg))   -> gallery/x.jpg, or a labelled placeholder if it is missing
  [pdf-embedder url=...] -> the draft PDF in an iframe (or a "not made yet" box)
  gallery shortcode      -> the photos in GALLERY, as simple tiles
  any other ((...))      -> a yellow highlighted marker, as a reminder
Run:  python3 build/make_preview.py
"""
import html, os, re, shutil

ROOT = os.path.dirname(os.path.dirname(os.path.abspath(__file__)))
THEME = os.path.join(ROOT, "theme", "kite-snow")
OUT = os.path.join(ROOT, "preview")
PLUG = os.path.join(ROOT, "chatbot", "ks-excel-gpt")

PAGES = [("Home", "index.html"), ("About Me", "about-me.html"), ("Resume", "resume.html"),
         ("Gallery", "gallery.html"), ("Blog", "blog.html"), ("Excel Helper", "excel-helper.html")]
LINKS = {"/about-me/": "about-me.html", "/resume/": "resume.html", "/gallery/": "gallery.html",
         "/blog/": "blog.html", "/": "index.html", "/excel-helper/": "excel-helper.html"}


def read(*p):
    with open(os.path.join(*p), encoding="utf-8") as f:
        return f.read()


def defaults():
    """Pull the default values out of inc/customizer.php so the preview never drifts."""
    src = read(THEME, "inc", "customizer.php")
    out = {}
    for m in re.finditer(r"'(ks_[a-z0-9_]+)'\s*=>\s*array\(\s*(['\"])(.*?)(?<!\\)\2\s*,", src, re.S):
        val = m.group(3)
        if m.group(2) == '"':
            val = val.replace("\\n", "\n")
        out[m.group(1)] = val.replace("\\'", "'")
    return out


OPT = defaults()


def placeholder(label, w=800, h=600):
    label = html.escape(label)
    svg = (f"<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 {w} {h}'>"
           f"<rect width='100%' height='100%' fill='#e8f1f9'/>"
           f"<path d='M{w/2} {h*0.22} L{w*0.62} {h*0.42} L{w/2} {h*0.7} L{w*0.38} {h*0.42}Z' fill='#c9dced'/>"
           f"<text x='50%' y='83%' text-anchor='middle' font-family='Inter,Arial' font-size='{w/30:.0f}' fill='#2f6fa3'>"
           f"Kite&#8217;s photo: {label}</text></svg>")
    from urllib.parse import quote
    return "data:image/svg+xml;utf8," + quote(svg)


# Same order as the captions in content/gallery.html.
GALLERY = [("senior-night.jpg", "Senior night with my parents", "50% 50%"),
           ("basketball.jpg", "Jump shot", "50% 0"),
           ("golf.jpg", "On the golf course", "50% 100%"),
           ("mt-rose.jpg", "Sunrise from Mt. Rose", "50% 60%")]


def photo(name):
    """The real photo from gallery/ if it is there, otherwise a labelled placeholder."""
    if os.path.exists(os.path.join(ROOT, "gallery", name)):
        return "../gallery/" + name
    return placeholder(os.path.splitext(name)[0].replace("-", " "))


def fix_links(s):
    def rep(m):
        url = m.group(1)
        return 'href="%s"' % LINKS.get(url, url)
    return re.sub(r'href="(/[^"]*)"', rep, s)


def fill(content):
    content = re.sub(r"<!--.*?-->", "", content, flags=re.S)
    content = re.sub(r"\(\(MEDIA URL: ([^)]+?\.(?:jpe?g|png))\)\)", lambda m: photo(m.group(1)), content)

    def pdf(m):
        url = m.group(1)
        if "ai-refined" in url:
            return ('<div style="padding:3rem 1.5rem;text-align:center;color:#56637a">'
                    '<strong style="color:#13294b">The AI-refined PDF goes here.</strong><br>'
                    'Kite makes it himself: see resume/AI-RESUME-WORKFLOW.md.</div>')
        return '<iframe src="../resume/kite-snow-resume-DRAFT.pdf" style="width:100%;height:760px;display:block"></iframe>'
    content = re.sub(r'\[pdf-embedder url="([^"]+)"[^\]]*\]', pdf, content)
    content = re.sub(r'href="\(\(MEDIA URL: [^)]*?\.pdf\)\)"', 'href="../resume/kite-snow-resume-DRAFT.pdf"', content)
    tiles = "".join(
        f'<figure class="ks-photo ks-photo--tall"><img src="{photo(f)}" alt="{a}" style="object-position:{pos}"></figure>'
        for f, a, pos in GALLERY)
    content = re.sub(r"\(\(GALLERY SHORTCODE[^)]*\)\)\)?",
                     '<div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(260px,1fr));gap:1rem">'
                     + tiles + '</div>', content)
    content = re.sub(r"\(\(LAB 3 GPT LINK\)\)", "#", content)
    content = re.sub(r"\(\(([^()]*(?:\([^()]*\)[^()]*)*)\)\)", r'<mark class="ks-todo">((\1))</mark>', content)
    return fix_links(content)


def header(active):
    items = "".join(
        f'<li class="menu-item{" current-menu-item" if t == active else ""}"><a href="{f}">{t}</a></li>'
        for t, f in PAGES)
    return f"""<!doctype html><html lang="en"><head><meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>{html.escape(active)} | Kite Snow (preview)</title>
<link rel="icon" href="assets/site-icon.png">
<link rel="preconnect" href="https://fonts.googleapis.com"><link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Archivo:wdth,wght@62..125,500..900&family=Inter:wght@400;500;600;700&display=swap">
<link rel="stylesheet" href="assets/style.css">
</head><body class="no-js">
<a class="skip-link screen-reader-text" href="#ks-main">Skip to content</a>
<header class="ks-header" id="ks-header"><div class="ks-edge ks-header__inner">
<a class="ks-brand" href="index.html" rel="home"><img class="custom-logo" src="assets/logo-header.png" alt="Kite Snow" width="1674" height="384"></a>
<button class="ks-burger" id="ks-burger" aria-expanded="false" aria-controls="ks-nav" aria-label="Open menu"><span></span></button>
<nav class="ks-nav" id="ks-nav" aria-label="Primary"><ul id="ks-primary-menu">{items}</ul></nav>
</div></header>
<main id="ks-main">"""


def footer():
    items = "".join(f'<li class="menu-item"><a href="{f}">{t}</a></li>' for t, f in PAGES)
    social = ('<ul style="display:flex;gap:.6rem;margin-top:.4rem" aria-label="Social">'
              '<li><a href="#" style="display:grid;place-items:center;width:38px;height:38px;border-radius:50%;background:#0a66c2" aria-label="LinkedIn">in</a></li>'
              '<li><a href="#" style="display:grid;place-items:center;width:38px;height:38px;border-radius:50%;background:#c13584" aria-label="Instagram">IG</a></li></ul>'
              '<p style="font-size:.75rem;color:#8b99ad;margin-top:.5rem">(Preview stand-in for the WPZOOM Social Icons widget.)</p>')
    return f"""</main>
<footer class="ks-footer"><div class="ks-edge"><div class="ks-footer__grid">
<div><img class="ks-footer__logo" src="assets/logo-footer.png" alt="Kite Snow" width="1674" height="384"><p>{OPT['ks_footer_blurb']}</p>{social}</div>
<div><h2 class="widget-title">Explore</h2><ul>{items}</ul></div>
<div><h2 class="widget-title">Find me</h2><ul><li>Reno, Nevada</li><li>University of Nevada, Reno</li><li>Accounting, Class of 2030</li></ul></div>
</div><div class="ks-footer__bar"><span>&copy; 2026 Kite Snow</span><span>{OPT['ks_footer_note']}</span></div></div></footer>
<script src="assets/theme.js"></script>
</body></html>"""


def pagehead(title, lede=""):
    lede = f'<p class="ks-lede">{lede}</p>' if lede else ""
    return (f'<header class="ks-sky ks-pagehead"><div class="ks-edge"><p class="ks-eyebrow">Kite Snow</p>'
            f'<h1>{title}</h1>{lede}</div></header>')


def page(title, body):
    return header(title) + pagehead(title) + \
        f'<article class="ks-section"><div class="ks-edge"><div class="ks-article">{body}</div></div></article>' + footer()


def home():
    stats = ""
    for i in range(1, 5):
        v, _, l = OPT[f"ks_stat_{i}"].partition("|")
        stats += f'<div class="ks-stat"><span class="ks-stat__value">{v}</span><span class="ks-stat__label">{l}</span></div>'
    cards = [("About Me", "Where I&rsquo;m from, why accounting, and what six years of umpiring taught me.", "Read my story"),
             ("Resume", "My resume, plus a second version I tailored for a specific accounting role.", "See both versions"),
             ("Gallery", "A few photos from the court, the course and the places I love.", "Open the gallery"),
             ("Blog", "A scam I came across, how it worked, and how to spot the next one.", "Read the post"),
             ("Excel Helper", "Ask an Excel question, paste a formula to check, or quiz yourself.", "Ask the chatbot")]
    # Keep the preview's card copy identical to front-page.php.
    fp = read(THEME, "front-page.php")
    for t, d, _ in cards:
        assert d in fp, "card text drifted from front-page.php: " + t
    card_html = "".join(
        f'<a class="ks-card ks-reveal" href="{dict(PAGES)[t] if t in dict(PAGES) else "#"}">'
        f'<span class="ks-card__num">{i+1:02d}</span><h3>{t}</h3><p>{d}</p>'
        f'<span class="ks-card__go">{g} <span aria-hidden="true">&rarr;</span></span></a>'
        for i, (t, d, g) in enumerate(cards))
    vals = ""
    for line in OPT["ks_values"].split("\n"):
        t, _, d = line.partition("|")
        vals += f'<div class="ks-value ks-reveal"><h3>{t}</h3><p>{d}</p></div>'
    return header("Home") + f"""
<section class="ks-sky ks-hero"><div class="ks-edge ks-hero__grid"><div>
<p class="ks-eyebrow">{OPT['ks_hero_eyebrow']}</p><h1>{OPT['ks_hero_title']}</h1>
<p class="ks-hero__sub">{OPT['ks_hero_sub']}</p>
<div class="ks-hero__ctas"><a class="ks-btn ks-btn--primary" href="about-me.html">{OPT['ks_hero_cta1_txt']} <span class="ks-arrow" aria-hidden="true">&rarr;</span></a>
<a class="ks-btn ks-btn--ghost" href="resume.html">{OPT['ks_hero_cta2_txt']}</a></div></div>
<div class="ks-kiteframe" aria-hidden="true"><div class="ks-kiteframe__shape"><div class="ks-kiteframe__mark"><img src="assets/kite-mark.png" alt=""></div></div>
<svg class="ks-kiteframe__spar" viewBox="0 0 100 118" preserveAspectRatio="none" aria-hidden="true"><polygon points="50,0.6 99.4,40 50,117.4 0.6,40" fill="none" stroke="#8cc0e6" stroke-width=".6" vector-effect="non-scaling-stroke"/></svg></div>
</div></section>
<section class="ks-boxscore" aria-label="At a glance"><div class="ks-edge"><div class="ks-boxscore__card">{stats}</div>
<p class="ks-boxscore__caption">{OPT['ks_stat_caption']}</p></div></section>
<section class="ks-section"><div class="ks-edge ks-welcome"><div class="ks-reveal"><p class="ks-eyebrow">Welcome</p><h2>{OPT['ks_welcome_title']}</h2></div>
<div class="ks-welcome__body ks-reveal">{fix_links(OPT['ks_welcome_body'])}</div></div></section>
<section class="ks-section ks-section--alt"><div class="ks-edge"><p class="ks-eyebrow ks-reveal">Look around</p><h2 class="ks-reveal">Where to next?</h2>
<div class="ks-cards">{card_html}</div></div></section>
<section class="ks-section"><div class="ks-edge"><p class="ks-eyebrow ks-reveal">What I&rsquo;m about</p><h2 class="ks-reveal">The things I won&rsquo;t compromise on</h2>
<div class="ks-values">{vals}</div></div></section>
<section class="ks-sky ks-cta"><div class="ks-edge"><h2>{OPT['ks_cta_title']}</h2><p class="ks-lede">{OPT['ks_cta_sub']}</p>
<div class="ks-hero__ctas"><a class="ks-btn ks-btn--primary" href="resume.html">View my resume <span class="ks-arrow" aria-hidden="true">&rarr;</span></a>
<a class="ks-btn ks-btn--ghost" href="blog.html">Read the blog</a></div></div></section>""" + footer()


def blog():
    card = ('<div class="ks-posts"><article class="ks-post-card"><div class="ks-post-card__body">'
            '<p class="ks-meta"><span>((Publish date))</span><span>4 min read</span><span>4 comments</span></p>'
            '<h2><a href="blog-post.html">((Your post title))</a></h2>'
            '<p>((The first lines of your post show here as the excerpt.))</p>'
            '<span class="ks-card__go">Read the post <span aria-hidden="true">&rarr;</span></span></div></article></div>')
    return header("Blog") + pagehead("Blog", "Thoughts on digital media, ethics, and staying a step ahead of the scammers.") + \
        f'<section class="ks-section ks-section--alt"><div class="ks-edge">{fill(card)}</div></section>' + footer()


def post():
    body = fill(read(ROOT, "content", "blog-post.html"))
    thread = """<section class="ks-comments"><p class="ks-comments__count">8 comments</p><ol class="comment-list">"""
    for n in range(1, 5):
        thread += (f'<li class="ks-comment"><article class="comment-body"><footer class="comment-meta">'
                   f'<img src="{placeholder("", 80, 80)}" alt=""><div><b class="fn">Commenter {n}</b>'
                   f'<div class="comment-metadata">Preview layout only</div></div></footer>'
                   f'<div class="comment-content"><p><mark class="ks-todo">((A real comment from person {n}))</mark></p></div>'
                   f'<div class="reply"><a href="#">Reply</a></div></article>'
                   f'<ol class="children"><li class="ks-comment bypostauthor"><article class="comment-body"><footer class="comment-meta">'
                   f'<img src="assets/site-icon.png" alt=""><div><b class="fn">Kite Snow</b><span class="ks-author-badge">Author</span>'
                   f'<div class="comment-metadata">Preview layout only</div></div></footer>'
                   f'<div class="comment-content"><p><mark class="ks-todo">((Your reply to person {n}))</mark></p></div></article></li></ol></li>')
    thread += "</ol></section>"
    head = ('<header class="ks-sky ks-pagehead"><div class="ks-edge"><p class="ks-eyebrow">Blog</p>'
            '<h1><mark class="ks-todo">((Your post title))</mark></h1><p class="ks-meta"><span>Kite Snow</span><span>((Date))</span><span>4 min read</span></p></div></header>')
    return header("Blog") + head + \
        f'<article class="ks-section"><div class="ks-edge"><div class="ks-article">{body}{thread}</div></div></article>' + footer()


def excel():
    body = fill(read(ROOT, "content", "excel-helper.html"))
    helper = read(PLUG, "views", "helper.html")
    return header("Excel Helper") + pagehead("Excel Helper") + \
        f'<article class="ks-section"><div class="ks-edge"><div class="ks-article">{body}{helper}</div></div></article>' + \
        '<script src="assets/excel-brain.js"></script>' + footer()


def main():
    os.makedirs(os.path.join(OUT, "assets"), exist_ok=True)
    shutil.copy(os.path.join(THEME, "style.css"), os.path.join(OUT, "assets", "style.css"))
    shutil.copy(os.path.join(THEME, "assets", "js", "theme.js"), os.path.join(OUT, "assets", "theme.js"))
    for img in ["logo-header.png", "logo-footer.png", "kite-mark.png", "site-icon.png"]:
        shutil.copy(os.path.join(THEME, "assets", "img", img), os.path.join(OUT, "assets", img))
    shutil.copy(os.path.join(PLUG, "assets", "excel-brain.js"), os.path.join(OUT, "assets", "excel-brain.js"))
    files = {
        "index.html": home(),
        "about-me.html": page("About Me", fill(read(ROOT, "content", "about-me.html"))),
        "resume.html": page("Resume", fill(read(ROOT, "content", "resume.html"))),
        "gallery.html": page("Gallery", fill(read(ROOT, "content", "gallery.html"))),
        "blog.html": blog(),
        "blog-post.html": post(),
        "excel-helper.html": excel(),
    }
    for name, doc in files.items():
        with open(os.path.join(OUT, name), "w", encoding="utf-8") as f:
            f.write(doc)
        print("wrote preview/" + name)


if __name__ == "__main__":
    main()
