#!/usr/bin/env python3
"""Extrait les valeurs par défaut depuis les pages HTML statiques.

Produit inc/defaults.php. Rien n'est retapé à la main : toute correction
dans le HTML source se répercute en relançant ce script.

Usage : python3 wp-theme/build-defaults.py   (depuis la racine du dépôt)
"""
import html
import re
import sys

# Attention : « <p[^>]*> » attrape aussi les <path> des SVG.
# D'où « <p(?:\\s[^>]*)?> » partout ci-dessous.
from pathlib import Path

ROOT = Path(__file__).resolve().parent.parent
OUT = ROOT / "wp-theme" / "vgn-concept" / "inc" / "defaults.php"

PAGES = {
    "home": "index.html",
    "agriculture": "service-agriculture.html",
    "scan3d": "service-scan-3d.html",
    "audiovisuel": "service-audiovisuel.html",
}

src = {k: (ROOT / v).read_text(encoding="utf-8") for k, v in PAGES.items()}
manquants = []


def norm_ws(t):
    """Espaces normalisés et entités décodées (esc_html() les réencodera)."""
    return html.unescape(re.sub(r"\s+", " ", t)).strip()


def plain(t):
    """Texte nu, sans balises."""
    return norm_ws(re.sub(r"<[^>]+>", "", t))


def rich(t):
    """Paragraphe : garde <strong> et <em>, sans attributs en ligne."""
    t = re.sub(r"<(strong|em)\b[^>]*>", r"<\1>", t)
    t = re.sub(r"<(?!/?(?:strong|em)\b)[^>]+>", "", t)
    return norm_ws(t)


def inline(t):
    """Garde <br> et <em>, en normalisant leurs attributs."""
    # Deux variantes dans la source : <em class="italic" style="color:var(--accent)">
    # pour le mot en jaune, <em class="italic"> pour l'italique simple. Le style
    # en ligne part dans assets/vgn-wp.css, la distinction reste via une classe.
    t = re.sub(r"<em\b[^>]*color:var\(--accent\)[^>]*>", '<em class="jaune">', t)
    t = re.sub(r'<em(?! class="jaune")\b[^>]*>', "<em>", t)
    t = re.sub(r"<br\s*/?>", "<br>", t)
    t = re.sub(r"</?(span|strong|b|i)\b[^>]*>", "", t)
    t = re.sub(r"<(?!/?(?:em|br)\b)[^>]+>", "", t)
    t = norm_ws(t)
    return re.sub(r"<br>\s+", "<br>", t)


def grab(page, pattern, how=plain, group=1, flags=re.S, key=""):
    m = re.search(pattern, src[page], flags)
    if not m:
        manquants.append(key or pattern[:48])
        return ""
    return how(m.group(group))


def cadres(txt):
    """Grille de cadres <image-slot> : texte du cadre et légende."""
    return [
        {"image": "", "cadre": html.unescape(c), "legende": plain(l)}
        for c, l in re.findall(
            r'<image-slot[^>]*placeholder="([^"]*)"[^>]*></image-slot>\s*'
            r'<div class="absolute left-5 bottom-4 z-10 label"[^>]*>([^<]+)</div>',
            txt, re.S)
    ]


D = {}

# ───────────────────────────── Réglages généraux ─────────────────────────────
D["logo"] = ""  # choisi dans la médiathèque ; repli sur le fichier du thème
D["nom"] = grab("home", r'<span class="serif text-\[23px\]">([^<]+)</span>', key="nom")
D["baseline"] = grab("home", r'letter-spacing:\.3em">([^<]+)</span>', key="baseline")
D["tel"] = grab("home", r'href="tel:([^"]+)"', key="tel")
D["tel_affiche"] = grab("home", r'href="tel:[^"]+"[^>]*>([^<]+)</a>', key="tel_affiche")
D["whatsapp"] = grab("home", r'href="(https://wa\.me/[^"]+)"', key="whatsapp")
D["linktree"] = grab("home", r'href="(https://linktr\.ee/[^"]+)"', key="linktree")
D["copyright"] = grab("home", r"<span>(©[^<]+)</span>", key="copyright")
D["email"] = grab("home", r'href="mailto:([^"]+)"', key="email")
D["instagram"] = grab("home", r'<a href="#">(Instagram[^<]+)</a>', key="instagram")
D["instagram_url"] = ""  # le HTML statique pointait sur « # »
D["facebook"] = grab("home", r'<a href="#">(Facebook[^<]+)</a>', key="facebook")
D["facebook_url"] = ""  # idem
D["footer_desc"] = grab("home", r'max-width:32ch">(.*?)</p>', key="footer_desc")
D["footer_cta_titre"] = grab(
    "home", r"<!-- bandeau d'appel -->.*?<h2[^>]*>(.*?)</h2>", inline,
    key="footer_cta_titre")
D["footer_badges"] = "\n".join(
    re.findall(
        r"<span>([^<]+)</span>",
        grab("home", r'(mt-8 label" style="font-size:9\.5px">.*?</div>)', norm_ws,
             key="footer_badges"),
    )
)

# ───────────────────────────────── Accueil ───────────────────────────────────
D["home_hero_eyebrow"] = grab(
    "home", r'<div class="label mb-7" style="color:var\(--accent\)">([^<]+)</div>',
    key="home_hero_eyebrow")
D["home_hero_titre"] = grab("home", r"<h1[^>]*>(.*?)</h1>", inline, key="home_hero_titre")
D["home_hero_texte"] = grab(
    "home", r'max-width:34ch">(.*?)</p>', key="home_hero_texte")
D["home_hero_cta"] = grab("home", r'class="pill pill-solid">([^<]+)</a>', key="home_hero_cta")
D["home_hero_lien2"] = grab("home", r'href="#chapitres" class="label ul">([^<]+)</a>', key="home_hero_lien2")
D["home_hero_video"] = ""  # complété plus bas depuis l'identifiant du lecteur
D["home_hero_surtitre_play"] = grab(
    "home", r'bottom-\[132px\].*?<div class="label" style="font-size:9\.5px">([^<]+)</div>',
    key="home_hero_surtitre_play")
D["home_hero_titre_play"] = grab(
    "home", r'bottom-\[132px\].*?<div class="serif text-\[19px\][^"]*">([^<]+)</div>',
    key="home_hero_titre_play")

def yt_url(vid, start=None):
    """URL YouTube complète ; le timecode d'entrée part en &t=, comme le
    lien « Copier le lien à partir de… » que propose YouTube."""
    if not vid:
        return ""
    u = f"https://www.youtube.com/watch?v={vid}"
    return f"{u}&t={start}" if start else u


hero_vid = grab("home", r'id="heroPlayer"[^>]*?/embed/([A-Za-z0-9_-]{11})', norm_ws, key="home_hero_video")
hero_start = re.search(r'id="heroPlayer"[^>]*?data-start="(\d+)"', src["home"])
D["home_hero_video"] = yt_url(hero_vid, hero_start.group(1) if hero_start else None)

ch = re.search(r'id="chapitres".*?</div>\s*</div>', src["home"], re.S)
chtxt = ch.group(0) if ch else ""
D["home_ch_eyebrow"] = plain(re.search(r'<div class="label mb-7">([^<]+)</div>', chtxt).group(1)) if re.search(r'<div class="label mb-7">([^<]+)</div>', chtxt) else ""
D["home_ch_titre"] = inline(re.search(r"<h2[^>]*>(.*?)</h2>", chtxt, re.S).group(1)) if re.search(r"<h2[^>]*>(.*?)</h2>", chtxt, re.S) else ""
D["home_ch_texte"] = plain(re.search(r"<p(?:\s[^>]*)?>(.*?)</p>", chtxt, re.S).group(1)) if re.search(r"<p(?:\s[^>]*)?>(.*?)</p>", chtxt, re.S) else ""

D["home_citation"] = grab(
    "home", r"CITATION.*?<h2[^>]*>(.*?)</h2>", inline, key="home_citation")

st = re.search(r"STUDIO ═+ -->(.*?)<!--", src["home"], re.S)
sttxt = st.group(1) if st else ""
D["home_studio_eyebrow"] = plain(re.search(r'<div class="label[^"]*"[^>]*>([^<]+)</div>', sttxt).group(1)) if re.search(r'<div class="label[^"]*"[^>]*>([^<]+)</div>', sttxt) else ""
D["home_studio_titre"] = inline(re.search(r"<h2[^>]*>(.*?)</h2>", sttxt, re.S).group(1)) if re.search(r"<h2[^>]*>(.*?)</h2>", sttxt, re.S) else ""
D["home_studio_texte"] = plain(re.search(r"<p(?:\s[^>]*)?>(.*?)</p>", sttxt, re.S).group(1)) if re.search(r"<p(?:\s[^>]*)?>(.*?)</p>", sttxt, re.S) else ""

ct = re.search(r"CONTACT ═+ -->(.*?)<!--", src["home"], re.S)
cttxt = ct.group(1) if ct else ""
D["home_contact_eyebrow"] = plain(re.search(r'<div class="label[^"]*"[^>]*>([^<]+)</div>', cttxt).group(1)) if re.search(r'<div class="label[^"]*"[^>]*>([^<]+)</div>', cttxt) else ""
D["home_contact_titre"] = inline(re.search(r"<h2[^>]*>(.*?)</h2>", cttxt, re.S).group(1)) if re.search(r"<h2[^>]*>(.*?)</h2>", cttxt, re.S) else ""
D["home_contact_texte"] = plain(re.search(r"<p(?:\s[^>]*)?>(.*?)</p>", cttxt, re.S).group(1)) if re.search(r"<p(?:\s[^>]*)?>(.*?)</p>", cttxt, re.S) else ""

# ── Chapitres I à III ────────────────────────────────────────────────────────
_chsec = re.search(r'id="chapitres".*?</section>', src["home"], re.S)
for n, art in enumerate(
        re.findall(r"<article\b.*?</article>", _chsec.group(0) if _chsec else "", re.S),
        start=1):
    m = re.search(r"<h3[^>]*>(.*?)</h3>", art, re.S)
    D[f"home_ch{n}_titre"] = inline(m.group(1)) if m else ""
    m = re.search(r"<p(?:\s[^>]*)?>(.*?)</p>", art, re.S)
    D[f"home_ch{n}_texte"] = plain(m.group(1)) if m else ""
    m = re.search(r'gap-y-3 label">(.*?)</div>', art, re.S)
    D[f"home_ch{n}_tags"] = "\n".join(re.findall(r"<span>([^<]+)</span>", m.group(1))) if m else ""
    m = re.search(r'data-yt="([A-Za-z0-9_-]{11})"(?:\s+data-yt-start="(\d+)")?', art)
    D[f"home_ch{n}_video"] = yt_url(m.group(1), m.group(2)) if m else ""
    m = re.search(r'bottom-5 z-10 label"[^>]*>([^<]+)</div>', art)
    D[f"home_ch{n}_legende"] = plain(m.group(1)) if m else ""
    m = re.search(r'mt-9 label ul"[^>]*>([^<]+)</a>', art)
    D[f"home_ch{n}_lien"] = plain(m.group(1)) if m else ""

# ── Citation ─────────────────────────────────────────────────────────────────
D["home_citation_sous"] = grab(
    "home", r'CITATION.*?<div class="label mt-10"[^>]*>([^<]+)</div>',
    key="home_citation_sous")

# ── Photogrammes ─────────────────────────────────────────────────────────────
ph = re.search(r'id="photogrammes".*?</section>', src["home"], re.S)
phtxt = ph.group(0) if ph else ""
D["home_photo_eyebrow"] = plain(re.search(r'<div class="label mb-6">([^<]+)</div>', phtxt).group(1)) if re.search(r'<div class="label mb-6">([^<]+)</div>', phtxt) else ""
m = re.search(r"<h2[^>]*>(.*?)</h2>", phtxt, re.S)
D["home_photo_titre"] = inline(m.group(1)) if m else ""
m = re.search(r'class="label ul">([^<]+)</a>', phtxt)
D["home_photo_lien"] = plain(m.group(1)) if m else ""
m = re.search(r'data-yt="([A-Za-z0-9_-]{11})"(?:\s+data-yt-start="(\d+)")?', phtxt)
D["home_photo_video"] = yt_url(m.group(1), m.group(2)) if m else ""
m = re.search(r'bottom-6 right-6 z-10">\s*<div class="label"[^>]*>([^<]+)</div>\s*<div class="serif[^"]*"[^>]*>([^<]+)</div>', phtxt, re.S)
D["home_photo_video_surtitre"] = plain(m.group(1)) if m else ""
D["home_photo_video_titre"] = plain(m.group(2)) if m else ""

# Les cinq cadres vides : pas d'image à reprendre, seulement leurs légendes.
legendes = re.findall(r'bottom-4 z-10 label"[^>]*>([^<]+)</div>', phtxt)
for n in range(1, 6):
    D[f"home_photo{n}_image"] = ""
    D[f"home_photo{n}_legende"] = plain(legendes[n - 1]) if len(legendes) >= n else ""

# ── Studio : mentions et chiffres ────────────────────────────────────────────
m = re.search(r'gap-y-4 label">(.*?)</div>', sttxt, re.S)
D["home_studio_badges"] = "\n".join(re.findall(r"<span>([^<]+)</span>", m.group(1))) if m else ""

stats = re.findall(
    r'<div class="serif text-\[64px\][^"]*">(.*?)</div><div class="rule my-4"></div><div class="label">([^<]+)</div>',
    sttxt, re.S)
for n in range(1, 5):
    if len(stats) >= n:
        valeur = re.sub(r'<span[^>]*color:var\(--accent\)[^>]*>', '<span class="jaune">', stats[n - 1][0])
        D[f"home_stat{n}_valeur"] = norm_ws(valeur)
        D[f"home_stat{n}_label"] = plain(stats[n - 1][1])
    else:
        D[f"home_stat{n}_valeur"] = ""
        D[f"home_stat{n}_label"] = ""

# ── Processus ────────────────────────────────────────────────────────────────
pr = re.search(r"PROCESSUS.*?-->(.*?)<!--", src["home"], re.S)
prtxt = pr.group(1) if pr else ""
D["home_proc_eyebrow"] = plain(re.search(r'<div class="label mb-7">([^<]+)</div>', prtxt).group(1)) if re.search(r'<div class="label mb-7">([^<]+)</div>', prtxt) else ""
m = re.search(r"<h2[^>]*>(.*?)</h2>", prtxt, re.S)
D["home_proc_titre"] = inline(m.group(1)) if m else ""

etapes = re.findall(
    r'<h3 class="serif text-\[26px\][^"]*">([^<]+)</h3>\s*<p(?:\s[^>]*)?>(.*?)</p>\s*<div class="label mt-6"[^>]*>([^<]+)</div>',
    prtxt, re.S)
for n in range(1, 5):
    if len(etapes) >= n:
        D[f"home_etape{n}_titre"] = plain(etapes[n - 1][0])
        D[f"home_etape{n}_texte"] = plain(etapes[n - 1][1])
        D[f"home_etape{n}_delai"] = plain(etapes[n - 1][2])
    else:
        D[f"home_etape{n}_titre"] = ""
        D[f"home_etape{n}_texte"] = ""
        D[f"home_etape{n}_delai"] = ""

# ── Contact : libellés du formulaire ─────────────────────────────────────────
m = re.search(r'class="label ul" style="color:var\(--accent\)">([^<]+)</a>', cttxt)
D["home_contact_wa"] = plain(m.group(1)) if m else ""
m = re.search(r'justify-between gap-6 mt-12">\s*<span class="label"[^>]*>([^<]+)</span>', cttxt, re.S)
D["home_contact_note"] = plain(m.group(1)) if m else ""
m = re.search(r'<button type="submit"[^>]*>([^<]+)</button>', cttxt)
D["home_contact_bouton"] = plain(m.group(1)) if m else ""
m = re.search(r'id="sent"[^>]*>([^<]+)</p>', cttxt)
D["home_contact_merci"] = plain(m.group(1)) if m else ""

# ─────────────────────────────── Pages service ───────────────────────────────
for slug in ("agriculture", "scan3d", "audiovisuel"):
    s = src[slug]
    hero_end = s.find("<!-- ═══ INTRO")
    if hero_end < 0:
        hero_end = s.find("<!-- ═══ CHIFFRES")
    hero = s[:hero_end] if hero_end > 0 else s[:7000]

    D[f"{slug}_hero_titre"] = inline(re.search(r"<h1[^>]*>(.*?)</h1>", hero, re.S).group(1))
    D[f"{slug}_hero_texte"] = plain(re.search(r'<p class="text-\[15px\][^"]*"[^>]*>(.*?)</p>', hero, re.S).group(1))
    vid = re.search(r"/embed/([A-Za-z0-9_-]{11})", hero)
    start = re.search(r'id="heroPlayer"[^>]*?data-start="(\d+)"', hero)
    D[f"{slug}_hero_video"] = yt_url(
        vid.group(1) if vid else "", start.group(1) if start else None)
    m = re.search(r'<div class="label" style="font-size:9\.5px">([^<]+)</div>', hero)
    D[f"{slug}_hero_surtitre_play"] = plain(m.group(1)) if m else ""
    m = re.search(r'<div class="serif text-\[19px\][^"]*">([^<]+)</div>', hero)
    D[f"{slug}_hero_titre_play"] = plain(m.group(1)) if m else ""

    it = re.search(r"INTRO ═+ -->(.*?)<!--", s, re.S)
    ittxt = it.group(1) if it else ""
    m = re.search(r'<div class="label mb-7">([^<]+)</div>', ittxt)
    D[f"{slug}_intro_eyebrow"] = plain(m.group(1)) if m else ""
    m = re.search(r"<h2[^>]*>(.*?)</h2>", ittxt, re.S)
    D[f"{slug}_intro_titre"] = inline(m.group(1)) if m else ""
    ps = re.findall(r'<p class="mt-[58] text-\[15px\][^"]*"[^>]*>(.*?)</p>', ittxt, re.S)
    for n in (1, 2, 3):
        D[f"{slug}_intro_p{n}"] = rich(ps[n - 1]) if len(ps) >= n else ""

    # Fil d'Ariane : « Accueil / Agriculture » → on ne garde que le dernier cran.
    m = re.search(r'<div class="crumb[^"]*">(.*?)</div>', hero, re.S)
    D[f"{slug}_hero_fil"] = plain(m.group(1)).split("/")[-1].strip() if m else ""

    # Colonne de droite de l'introduction : photos pour la 3D, points
    # saillants ailleurs (la taille de caractère diffère d'une page à l'autre).
    if slug == "scan3d":
        D["scan3d_intro_images"] = cadres(ittxt)
    else:
        D[f"{slug}_intro_specs"] = [
            {"titre": plain(t), "texte": plain(x)}
            for t, x in re.findall(
                r'<div class="serif text-\[(?:52|46)px\][^"]*">(.*?)</div>\s*'
                r'<p(?:\s[^>]*)?>(.*?)</p>', ittxt, re.S)
        ]

    # ── Prestations ───────────────────────────────────────────────────────
    pr = re.search(r"PRESTATIONS ═+ -->(.*?)<!--", s, re.S)
    prtxt = pr.group(1) if pr else ""
    m = re.search(r'<div class="label mb-6">([^<]+)</div>', prtxt)
    D[f"{slug}_presta_eyebrow"] = plain(m.group(1)) if m else ""
    m = re.search(r"<h2[^>]*>(.*?)</h2>", prtxt, re.S)
    D[f"{slug}_presta_titre"] = inline(m.group(1)) if m else ""
    D[f"{slug}_presta_liste"] = []
    for art in re.findall(r"<article\b.*?</article>", prtxt, re.S):
        titre = re.search(r"<h3[^>]*>(.*?)</h3>", art, re.S)
        texte = re.search(r"<p(?:\s[^>]*)?>(.*?)</p>", art, re.S)
        D[f"{slug}_presta_liste"].append({
            "titre": plain(titre.group(1)) if titre else "",
            "texte": plain(texte.group(1)) if texte else "",
            "chips": ", ".join(re.findall(r'<span class="chip">([^<]+)</span>', art)),
        })
    D[f"{slug}_presta_liste"] = [
        {k: html.unescape(v) for k, v in row.items()} for row in D[f"{slug}_presta_liste"]
    ]

    # ── Livrables ─────────────────────────────────────────────────────────
    lv = re.search(r"LIVRABLES[^-]*═+ -->(.*?)<!--", s, re.S)
    lvtxt = lv.group(1) if lv else ""
    m = re.search(r'<div class="label mb-7">([^<]+)</div>', lvtxt)
    D[f"{slug}_livr_eyebrow"] = plain(m.group(1)) if m else ""
    m = re.search(r"<h2[^>]*>(.*?)</h2>", lvtxt, re.S)
    D[f"{slug}_livr_titre"] = inline(m.group(1)) if m else ""
    if slug == "agriculture":
        D["agriculture_livr_liste"] = [
            {"texte": plain(t)}
            for t in re.findall(
                r'<div class="flex gap-4"><span[^>]*>→</span>(.*?)</div>', lvtxt, re.S)
        ]
        D["agriculture_livr_images"] = cadres(lvtxt)
    else:
        m = re.search(r"<p(?:\s[^>]*)?>(.*?)</p>", lvtxt, re.S)
        D[f"{slug}_livr_texte"] = plain(m.group(1)) if m else ""
        D[f"{slug}_livr_formats"] = [
            {"titre": plain(t), "texte": plain(x)}
            for t, x in re.findall(
                r'<div class="spec"><div class="serif text-\[24px\]">(.*?)</div>'
                r'<p(?:\s[^>]*)?>(.*?)</p></div>', lvtxt, re.S)
        ]

    # ── FAQ ───────────────────────────────────────────────────────────────
    fq = re.search(r"FAQ ═+ -->(.*?)<!--", s, re.S)
    fqtxt = fq.group(1) if fq else ""
    m = re.search(r'<div class="label mb-7">([^<]+)</div>', fqtxt)
    D[f"{slug}_faq_eyebrow"] = plain(m.group(1)) if m else ""
    m = re.search(r"<h2[^>]*>(.*?)</h2>", fqtxt, re.S)
    D[f"{slug}_faq_titre"] = inline(m.group(1)) if m else ""
    m = re.search(r"<p(?:\s[^>]*)?>(.*?)</p>", fqtxt, re.S)
    D[f"{slug}_faq_texte"] = plain(m.group(1)) if m else ""
    D[f"{slug}_faq_liste"] = [
        {"question": plain(q), "reponse": plain(a)}
        for q, a in re.findall(
            r'<summary><span[^>]*>(.*?)</span></summary>\s*<div class="a">(.*?)</div>',
            fqtxt, re.S)
    ]

    # ── Déroulé (agriculture et audiovisuel) ──────────────────────────────
    de = re.search(r"DÉROULÉ ═+ -->(.*?)<!--", s, re.S)
    if de:
        detxt = de.group(1)
        m = re.search(r'<div class="label mb-6">([^<]+)</div>', detxt)
        D[f"{slug}_der_eyebrow"] = plain(m.group(1)) if m else ""
        m = re.search(r"<h2[^>]*>(.*?)</h2>", detxt, re.S)
        D[f"{slug}_der_titre"] = inline(m.group(1)) if m else ""
        D[f"{slug}_der_etapes"] = [
            {"titre": plain(t), "texte": plain(x)}
            for t, x in re.findall(
                r'<h3 class="serif text-\[2[35]px\][^"]*"[^>]*>(.*?)</h3>\s*'
                r'<p(?:\s[^>]*)?>(.*?)</p>', detxt, re.S)
        ]

    # ── Choix du menu « Prestation » du formulaire ────────────────────────
    cta_pre = re.search(r"CTA / DEVIS ═+ -->(.*?)<!--", s, re.S)
    ctatxt_pre = cta_pre.group(1) if cta_pre else ""
    opts = re.findall(r"<option>([^<]+)</option>", ctatxt_pre)
    D[f"{slug}_cta_presta"] = [{"libelle": html.unescape(o)} for o in opts]
    m = re.search(
        r'<span class="label"[^>]*>([^<]+)</span><textarea[^>]*placeholder="([^"]*)"',
        ctatxt_pre)
    D[f"{slug}_cta_champ"] = html.unescape(m.group(1)) if m else ""
    D[f"{slug}_cta_exemple"] = html.unescape(m.group(2)) if m else ""

    m = re.search(r'<span class="label"[^>]*>([^<]+)</span>\s*<select', ctatxt_pre, re.S)
    D[f"{slug}_cta_select"] = html.unescape(m.group(1)) if m else "Prestation"

    # Champs courts, hors « Nom » : intitulé, exemple, et type d'après l'exemple.
    champs = re.findall(
        r'<span class="label"[^>]*>([^<]+)</span><input[^>]*placeholder="([^"]*)"',
        ctatxt_pre)
    D[f"{slug}_cta_champs"] = []
    for libelle, exemple in champs:
        libelle = html.unescape(libelle)
        if libelle == "Nom":
            continue
        D[f"{slug}_cta_champs"].append({
            "libelle": libelle,
            "exemple": html.unescape(exemple),
            "type": "tel" if "069" in exemple else "text",
        })

    # Le formulaire 3D ne demandait ni téléphone ni e-mail : une demande
    # envoyée depuis cette page était donc sans réponse possible.
    if not any(c["type"] == "tel" for c in D[f"{slug}_cta_champs"]):
        D[f"{slug}_cta_champs"].append({
            "libelle": "E-mail",
            "exemple": "vous@exemple.re",
            "type": "email",
        })

    cta = re.search(r"CTA / DEVIS ═+ -->(.*?)<!--", s, re.S)
    ctatxt = cta.group(1) if cta else ""
    m = re.search(r"<h2[^>]*>(.*?)</h2>", ctatxt, re.S)
    D[f"{slug}_cta_titre"] = inline(m.group(1)) if m else ""
    ps = re.findall(r"<p(?:\s[^>]*)?>(.*?)</p>", ctatxt, re.S)
    D[f"{slug}_cta_texte"] = plain(ps[0]) if ps else ""

# ── Sections propres à une page ──────────────────────────────────────────────
ch3d = re.search(r"CHIFFRES CLÉS ═+ -->(.*?)<!--", src["scan3d"], re.S)
D["scan3d_chiffres"] = [
    {"valeur": norm_ws(re.sub(r'<span[^>]*color:var\(--accent\)[^>]*>', '<span class="jaune">', v)),
     "label": plain(l)}
    for v, l in re.findall(
        r'<div class="serif text-\[56px\][^"]*">(.*?)</div>\s*'
        r'<div class="rule my-5"></div>\s*<div class="label">([^<]+)</div>',
        ch3d.group(1) if ch3d else "", re.S)
]

se3d = re.search(r"SECTEURS ═+ -->(.*?)<!--", src["scan3d"], re.S)
setxt = se3d.group(1) if se3d else ""
m = re.search(r'<div class="label mb-10[^"]*">([^<]+)</div>', setxt)
D["scan3d_secteurs_eyebrow"] = plain(m.group(1)) if m else ""
D["scan3d_secteurs"] = [
    {"libelle": html.unescape(c)} for c in re.findall(r'<span class="chip">([^<]+)</span>', setxt)
]

ga = re.search(r"GALERIE ═+ -->(.*?)<!--", src["audiovisuel"], re.S)
gatxt = ga.group(1) if ga else ""
m = re.search(r'<div class="label mb-6">([^<]+)</div>', gatxt)
D["audiovisuel_gal_eyebrow"] = plain(m.group(1)) if m else ""
m = re.search(r"<h2[^>]*>(.*?)</h2>", gatxt, re.S)
D["audiovisuel_gal_titre"] = inline(m.group(1)) if m else ""
m = re.search(r'class="label ul">([^<]+)</a>', gatxt)
D["audiovisuel_gal_lien"] = plain(m.group(1)) if m else ""

vids = re.findall(r'data-yt="([A-Za-z0-9_-]{11})"(?:\s+data-yt-start="(\d+)")?', gatxt)
D["audiovisuel_gal_video1"] = yt_url(*vids[0]) if len(vids) > 0 else ""
D["audiovisuel_gal_video2"] = yt_url(*vids[1]) if len(vids) > 1 else ""
m = re.search(r'bottom-6 z-10">\s*<div class="label"[^>]*>([^<]+)</div>\s*<div class="serif[^"]*"[^>]*>([^<]+)</div>', gatxt, re.S)
D["audiovisuel_gal_v1_surtitre"] = plain(m.group(1)) if m else ""
D["audiovisuel_gal_v1_titre"] = plain(m.group(2)) if m else ""
m = re.search(r'lg:h-full relative">.*?<div class="absolute left-5 bottom-4 z-10 label"[^>]*>([^<]+)</div>', gatxt, re.S)
D["audiovisuel_gal_v2_legende"] = plain(m.group(1)) if m else ""
D["audiovisuel_gal_images"] = cadres(gatxt)

# ──────────────────────────────── Écriture ───────────────────────────────────
# Champs légitimement vides : le logo se choisit dans la médiathèque, et les
# réseaux sociaux n'avaient pas d'URL dans le HTML statique (href="#").
TOLERE_VIDE = (
    {"logo", "instagram_url", "facebook_url"}
    # Ces deux pages n'ont pas de paragraphe sous le titre de la FAQ.
    | {"scan3d_faq_texte", "audiovisuel_faq_texte", "agriculture_intro_p3"}
    | {f"home_photo{n}_image" for n in range(1, 6)}
)
vides = [k for k, v in D.items()
         if (v == "" or v == []) and k not in TOLERE_VIDE]

def php_str(s):
    return "'" + s.replace("\\", "\\\\").replace("'", "\\'") + "'"


def php_val(v, indent=2):
    """Valeur PHP : chaîne, ou tableau imbriqué pour les listes répétables."""
    tab = "\t" * indent
    if isinstance(v, list):
        if not v:
            return "array()"
        lignes = ["array("]
        for row in v:
            lignes.append(f"{tab}\tarray(")
            for k, val in row.items():
                lignes.append(f"{tab}\t\t{php_str(k)} => {php_str(val)},")
            lignes.append(f"{tab}\t),")
        lignes.append(f"{tab})")
        return "\n".join(lignes)
    return php_str(v)

lignes = [
    "<?php",
    "/**",
    " * Valeurs par défaut du contenu — FICHIER GÉNÉRÉ, NE PAS MODIFIER À LA MAIN.",
    " *",
    " * Produit par wp-theme/build-defaults.py depuis les pages HTML statiques.",
    " * Ce sont les textes affichés tant que le client n'a rien saisi.",
    " *",
    " * @package VGN_Concept",
    " */",
    "",
    "defined( 'ABSPATH' ) || exit;",
    "",
    "/** @return array<string,string|int> */",
    "function vgn_defaults() {",
    "\treturn array(",
]
for k, v in D.items():
    lignes.append(f"\t\t{php_str(k)} => {php_val(v)},")
lignes += ["\t);", "}", ""]

OUT.parent.mkdir(parents=True, exist_ok=True)
OUT.write_text("\n".join(lignes), encoding="utf-8")

print(f"{len(D)} valeurs écrites dans {OUT.relative_to(ROOT)}")
if manquants:
    print("  non trouvées :", ", ".join(manquants))
if vides:
    print("  VIDES :", ", ".join(vides))
    sys.exit(1)
print("  toutes renseignées")
