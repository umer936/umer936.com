# Content Style Guide
Projects live in `content/content_catalog.php`. Blog posts and media entries are markdown files with frontmatter; there is no separate catalog entry for them.
## Purpose
- `projects`: portfolio highlights (what was built and why it matters)
- `blog/posts/*.md`: your authored writeups
- `blog/medias/*.md`: external coverage, talks, interviews, or press
## Required Conventions
- Date format is always `MM/DD/YYYY`.
- Project years are always `YYYY-YYYY` (use same year twice if needed).
- Keep one source of truth for long-form details (usually a blog post).
- Keep card text short and specific; avoid repeating full post copy.
- Use one primary call-to-action link per card.
## Posts and media (`blog/posts/*.md`, `blog/medias/*.md`)
The filename (without `.md`) is the permanent slug and public URL: `/blog/posts/<slug>` or `/blog/medias/<slug>`. Use kebab-case and don't rename after publishing.
A file is listed only if it starts with a frontmatter block. Files without one are drafts.
```markdown
---
title: 10-Keyless RGB Keyboard
date: 07/17/2026
img: https://cdn.jsdelivr.net/gh/twitter/twemoji@14.0.2/assets/svg/2328.svg
categories: hardware, software, education
summary: UT Austin ECE EE445L final project: custom 10-keyless keyboard with RGB backlighting, USB interface, and onboard macro recording.
---
# 10-Keyless RGB Keyboard
```
- `title`, `date`, `categories`, `summary`: required. One value per line.
- `summary`: 1-2 sentences (target 120-220 chars); used on cards and for link previews.
- `categories`: comma-separated values from `ContentCategory` (e.g. `software`, `php`, `hardware`).
- `img`: icon or image URL/path. Use a jpg/png/webp for a good social preview; SVG icons fall back to the site default image. `./medias/images/x.jpg` is relative to `/blog/`.
- `imgClasses`: optional image class overrides.
- In the body, `./images/x.jpg` resolves to the entry's own directory.
Recommended body structure:
1. `# Title`
2. context line (`Course`, `Dates`, or `Project`)
3. `## Team` (if applicable)
4. `## Overview`
5. `## What We Built`
6. `## Results` or `## Why It Matters`
7. `## Demo` / references
Keep sections skimmable and use bullet points for technical details.
## Projects (`content/content_catalog.php`)
Each project should have:
- `title`: short project name
- `text`: concise summary (1-2 sentences)
- `years`: `YYYY-YYYY`
- `categories`: use `ProjectCategory::...` constants
Optional:
- `link`: one primary CTA, e.g. blog post, demo, repo, or talk
- `img`: optional project image path/URL shown on the card
```php
[
    'title' => '10-Keyless RGB Keyboard (EE445L Final Project)',
    'text' => 'UT Austin ECE EE445L Spring 2020 final project with custom hardware, individually addressable RGB backlighting, USB interface, and onboard macro recording.',
    'years' => '2020-2020',
    'categories' => [ProjectCategory::COLLEGE, ProjectCategory::SOFTWARE, ProjectCategory::HARDWARE, ProjectCategory::COMPLETED],
    'link' => ['title' => 'Full Blog Post', 'link' => '/blog/posts/ee445l-10-keyless-rgb-keyboard'],
],
```
## Quick Publish Checklist
- [ ] Frontmatter present with all required fields
- [ ] Date format is `MM/DD/YYYY`
- [ ] Project years format is `YYYY-YYYY`
- [ ] Summary is concise and not duplicated across sections
- [ ] Link points to canonical long-form source
- [ ] Filename is kebab-case and final
