#!/usr/bin/env python3
"""Build the WordPress import payload from the local ai.ugm archive.

The WordPress importer (migration/import-content.php) downloads featured and
inline images from ai.ugm.ac.id, so this file only carries URLs and HTML.
"""
from __future__ import annotations

import html
import json
import re
from pathlib import Path

ROOT = Path(__file__).resolve().parents[1]
ARCHIVE = ROOT.parent / "app" / "content" / "ai-ugm" / "api"
OUT = ROOT / "migration"
BASE = "https://ai.ugm.ac.id"

GENERIC = {"Berita terbaru", "Uncategorized", "post slider", "Network"}

CATEGORY_LABELS = {
    "Berita terbaru": "Programme news",
    "Uncategorized": "Programme news",
    "post slider": "Programme news",
    "Event": "Events",
    "Network": "Partnerships",
    "AITF KOMDIGI dan UGM": "AITF Komdigi × UGM",
    "AI Joint Center UGM-IOH-NVIDIA": "NVIDIA AI Center",
    "UGM TELKOM AI CoE": "Telkom AI Center",
    "UGM Microsoft AI Center": "Microsoft AI Center",
    "UGM Gemini": "Google Gemini",
    "AI4Policy-Ethics-Law": "AI4Policy",
}

SDG_LABELS = {
    "3": "Good health and well-being",
    "4": "Quality education",
    "8": "Decent work and economic growth",
    "9": "Industry, innovation and infrastructure",
    "10": "Reduced inequalities",
    "11": "Sustainable cities and communities",
    "17": "Partnerships for the goals",
}

DOMAIN_LABELS = {
    "AI4Health": "Health",
    "AI4Disaster": "Disaster",
    "AI4SmartAgriculture": "Smart agriculture",
    "AI4Humanity": "Humanity",
    "AI4Energy": "Energy",
    "AI4Policy-Ethics-Law": "Policy & ethics",
    "AI for Healthcare": "Health",
    "Healthcare": "Health",
    "AI for Food & Agriculture": "Smart agriculture",
    "AI for Climate": "Climate",
    "AI for Society & Policy": "Policy & society",
    "AI for Industry & Business": "Industry",
    "AI for Industry and Business": "Industry",
}

TECH_LABELS = {
    "AI",
    "Deep Learning",
    "Machine Learning",
    "Natural Language Processing (NLP)",
    "Computer Vision",
    "Robotics",
    "IoT",
    "Internet of Things",
}


def read(name: str):
    return json.loads((ARCHIVE / name).read_text())


posts = read("posts.json")
media = {item["id"]: item for item in read("media.json")}
categories = {item["id"]: item for item in read("categories.json")}
tags = {item["id"]: item for item in read("tags.json")}


def plain(value: str) -> str:
    value = re.sub(r"<[^>]+>", " ", value or "")
    value = html.unescape(value).replace("\u200b", "")
    value = re.sub(r"\s+", " ", value).strip()
    return re.sub(r"\s*\[\s*…\s*\]\s*$", "", value).strip()


def slugify(value: str) -> str:
    value = value.lower()
    value = re.sub(r"[^a-z0-9]+", "-", value)
    return re.sub(r"(^-|-$)", "", value)


def category_for(post):
    names = [categories.get(item, {}).get("name") for item in post.get("categories", [])]
    names = [name for name in names if name]
    raw = next((name for name in names if name not in GENERIC), names[0] if names else "Programme news")
    name = CATEGORY_LABELS.get(raw, raw) or "Programme news"
    return {"name": name, "slug": slugify(name)}


def tags_for(post):
    found = {}

    def add(group, name, slug_value=None):
        name = plain(name)
        slug_value = slug_value or name
        slug = f"{group}-{slugify(slug_value)}"
        found.setdefault(slug, {"group": group, "name": name, "slug": slug})

    for tag_id in post.get("tags", []):
        raw = tags.get(tag_id, {})
        name = plain(raw.get("name", ""))
        if not name:
            continue
        sdg = re.match(r"^SDG\s*[:\-]?\s*(\d+)", name, re.I)
        if sdg:
            number = sdg.group(1)
            label = SDG_LABELS.get(number)
            add("sdg", f"SDG {number} · {label}" if label else f"SDG {number}", number)
            continue
        prefix = re.match(r"^AI\s*Domain\s*[:\-]\s*(.+)$", name, re.I)
        if prefix:
            add("domain", prefix.group(1))
            continue
        prefix = re.match(r"^Technology\s*[:\-]\s*(.+)$", name, re.I)
        if prefix:
            add("tech", prefix.group(1))
            continue
        if name in DOMAIN_LABELS:
            add("domain", DOMAIN_LABELS[name])
        elif name in TECH_LABELS:
            add("tech", name)

    for category_id in post.get("categories", []):
        name = categories.get(category_id, {}).get("name")
        if name in DOMAIN_LABELS:
            add("domain", DOMAIN_LABELS[name])

    order = {"sdg": 0, "domain": 1, "tech": 2}
    return sorted(found.values(), key=lambda item: (order[item["group"]], item["name"].lower()))


def content_for(post):
    value = post.get("content", {}).get("rendered", "")
    value = re.sub(r"<script[\s\S]*?</script>", "", value, flags=re.I)
    value = re.sub(r"<style[\s\S]*?</style>", "", value, flags=re.I)
    value = re.sub(r"<iframe[\s\S]*?</iframe>", "", value, flags=re.I)
    value = re.sub(r"\son[a-z]+=([\"']).*?\1", "", value, flags=re.I)
    value = re.sub(r"\s(srcset|sizes)=([\"']).*?\2", "", value, flags=re.I)
    value = re.sub(r"<!--[\s\S]*?-->", "", value)
    value = re.sub(r"(src|href)=([\"'])/(?!/)", rf"\1=\2{BASE}/", value, flags=re.I)
    return value.strip()


def reading_time(value):
    words = len(plain(value).split())
    return max(2, round(words / 200))


items = []
for post in sorted(posts, key=lambda item: item.get("date", ""), reverse=True):
    media_item = media.get(post.get("featured_media"), {})
    image = media_item.get("source_url", "")
    if image.startswith("http://"):
        image = "https://" + image[7:]
    title = plain(post.get("title", {}).get("rendered", ""))
    summary = plain(post.get("excerpt", {}).get("rendered", ""))
    content = content_for(post)
    if not summary:
        summary = plain(content)[:190].rstrip() + ("…" if len(plain(content)) > 190 else "")
    items.append({
        "slug": post.get("slug", ""),
        "title": title,
        "date": post.get("date", "").replace("T", " "),
        "excerpt": summary,
        "content": content,
        "category": category_for(post),
        "tags": tags_for(post),
        "featured_image": image,
        "image_alt": plain(media_item.get("alt_text") or title),
        "source_url": post.get("link", ""),
        "reading_time": reading_time(content),
    })

OUT.mkdir(parents=True, exist_ok=True)
(OUT / "news.json").write_text(json.dumps(items, ensure_ascii=False, indent=2) + "\n")
print(f"wrote {len(items)} posts to {OUT / 'news.json'}")
print("featured images:", sum(1 for item in items if item["featured_image"]))
print("tags:", len({tag['slug'] for item in items for tag in item['tags']}))
print("categories:", sorted({item['category']['name'] for item in items}))
