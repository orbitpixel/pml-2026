# Insights Instagram JPEG workflow

Install Python 3, Pillow and DejaVu Sans fonts (or specify --font-dir).

Generate: `python scripts/insights_media.py public/assets/insights/SLUG.jpg --headline "Article cover headline" --subtitle "Short description"`.

Validate: `python scripts/insights_media.py public/assets/insights/SLUG.jpg --validate`.

Visually inspect each cover for readability. Use GitHub Git Data create blob with base64 encoding, add its SHA to the tree at the exact path, commit on a dated branch, then fetch that file from the branch in base64 and decode to a separate local file. Run validation on the decoded file; compare SHA-256 with the original. Confirm the branch comparison includes the JPEG. Stop before opening a PR if any check fails. Keep the separate original website SVG in content/insight-images. Never merge or publish automatically. After manual merge the social workflow must verify deployment, canonical and public media before posting.
