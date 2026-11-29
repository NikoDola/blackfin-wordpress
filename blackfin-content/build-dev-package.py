"""Package the rebuilt WordPress content and theme for the Blackfin dev site."""

import re
import sqlite3
from pathlib import Path
from zipfile import ZIP_DEFLATED, ZipFile
import json


root = Path(__file__).resolve().parent.parent
theme = root / "wordpress/wp-content/themes/blackfin"
uploads = root / "blackfin-reference/public/images"
output = root / ".blackfin-runtime/blackfin-dev-deploy.zip"
database = root / "wordpress/wp-content/database/.ht.sqlite"

with sqlite3.connect(database.as_uri() + "?mode=ro", uri=True) as source:
    source.row_factory = sqlite3.Row
    options = dict(source.execute("SELECT option_name, option_value FROM wp_options"))
    post_rows = source.execute(
        """SELECT p.ID, p.post_type, p.post_name, p.post_title, p.post_content,
                  (SELECT meta_value FROM wp_postmeta WHERE post_id = p.ID
                   AND meta_key = '_blackfin_description' LIMIT 1) AS description
           FROM wp_posts p
           WHERE post_status = 'publish' AND
                 ((post_type = 'page' AND post_name != 'privacy-policy')
                  OR (post_type = 'wp_block' AND post_name IN
                      ('blackfin-quote-section', 'blackfin-google-reviews'))
                  OR (post_type = 'wp_navigation' AND post_name = 'blackfin-main'))
           ORDER BY ID"""
    )
    snapshot = {
        "origin": options["home"],
        "logo": int(options["site_logo"]),
        "posts": [dict(row) for row in post_rows],
        "photos": [
            dict(row)
            for row in source.execute(
                """SELECT p.ID, p.post_title, f.meta_value AS filename,
                          (SELECT meta_value FROM wp_postmeta WHERE post_id = p.ID
                           AND meta_key = '_wp_attachment_image_alt' LIMIT 1) AS alt
                   FROM wp_posts p JOIN wp_postmeta f ON p.ID = f.post_id
                   WHERE p.post_type = 'attachment' AND f.meta_key = '_blackfin_source_filename'
                   ORDER BY p.ID"""
            )
        ],
    }

assert sum(p["post_type"] == "page" for p in snapshot["posts"]) == 9
assert len(snapshot["photos"]) == 25
for post in snapshot["posts"]:
    # The client has left the customer-facing number pending.
    post["post_content"] = re.sub(
        r'<!-- wp:paragraph \{"className":"bf-quote-intro"\} -->.*?<!-- /wp:paragraph -->\s*',
        "",
        post["post_content"],
        flags=re.S,
    )

with ZipFile(output, "w", ZIP_DEFLATED) as archive:
    for path in sorted(theme.rglob("*")):
        if not path.is_file():
            continue
        archive_name = path.relative_to(theme.parent).as_posix()
        if path.name == "functions.php":
            archive.writestr(
                archive_name,
                path.read_text(encoding="utf-8")
                + "\nif ( is_admin() && isset( $_GET['blackfin_deploy'] ) ) {\n"
                + "\trequire __DIR__ . '/deploy/install.php';\n}\n",
            )
        else:
            archive.write(path, archive_name)
    archive.write(Path(__file__).with_name("stage-deploy.php"), "blackfin/deploy/install.php")
    archive.writestr("blackfin/deploy/content.json", json.dumps(snapshot, ensure_ascii=False))
    for photo in snapshot["photos"]:
        filename = photo["filename"]
        archive.write(uploads / filename, "blackfin/deploy/images/" + filename)

with ZipFile(output) as archive:
    assert archive.testzip() is None
print(output)
