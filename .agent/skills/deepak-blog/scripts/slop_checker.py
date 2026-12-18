import json
import re

# Banned AI slop words from audit-blog.mjs to avoid
SLOP_WORDS = [
    "in today's fast-paced world", "in today's digital landscape", "in today's fast-paced digital world",
    "in today's modern world", "in the fast-evolving world of", "in the ever-evolving landscape",
    "in the realm of", "in this blog post", "in this article, we will", "in this guide, we will",
    "let's dive in", "let's dive into", "let us dive into", "have you ever wondered",
    "as an ai language model", "the world of ai is constantly changing", "imagine a world where",
    "gone are the days when", "fast-forward to today", "fast forward to today", "without further ado",
    "it goes without saying", "needless to say", "first and foremost", "delve into", "delving into", "delves into",
    "unlock the power", "unlocking the power", "unlock the potential", "unlocking the potential",
    "game-changer", "game changer", "game-changing", "revolutionize", "revolutionizing",
    "skyrocket your", "tapestry", "rich tapestry", "nestled", "plethora", "embark on a journey",
    "embarking on a journey", "cutting-edge solution", "cutting edge solution", "cutting-edge",
    "leverage the power", "harness the power of", "harnessing the power", "testament to", "a testament to",
    "beacon of", "beacon of hope", "pivotal role", "plays a pivotal role", "pivotal in", "navigating the landscape",
    "a double-edged sword", "brimming with", "treasure trove", "demystifying", "demystify", "look no further",
    "revolutionary approach", "take a deep dive", "unleash the potential", "unleash the power",
    "a holistic approach", "holistic approach", "seamless integration", "seamlessly integrate",
    "seamlessly integrates", "seamlessly integrated", "paradigm shift", "supercharge your", "supercharge",
    "unrivaled", "second to none", "groundbreaking solution", "unparalleled", "powerhouse of",
    "multifaceted", "paramount", "myriad of", "an array of", "shines bright", "stands out as a shining example",
    "pushes the boundaries", "at the forefront of innovation", "at the forefront", "state-of-the-art solution",
    "it's important to remember", "it is important to remember", "it is worth noting", "it's worth noting",
    "at its core", "in essence", "moreover,", "furthermore,", "in conclusion", "to sum up", "all in all",
    "to wrap things up", "to wrap up", "in summary", "final thoughts", "with that being said", "that being said",
    "on the other hand,", "last but not least"
]

def check_slop(text):
    hits = []
    for s in SLOP_WORDS:
        pattern = r'\b' + re.escape(s) + r'\b'
        if re.search(pattern, text, re.IGNORECASE):
            hits.append(s)
    return hits

print("Slop checker initialized with", len(SLOP_WORDS), "phrases")
