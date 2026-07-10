# coqui-toolkit-backstory-formats

Optional [Coqui](https://github.com/carmelosantana/coqui) mod that adds backstory
extractors for dependency-heavy formats: **Word** (`.docx`, `.docm`), **PDF** (`.pdf`),
and **HTML** (`.html`, `.htm`).

Core Coqui ships extractors for all dependency-free formats (text, markdown, JSON,
YAML, CSV, code, SQL, XML, RTF, and the ext-zip office formats). This mod carries the
three Composer dependencies those three formats need — `phpoffice/phpword`,
`smalot/pdfparser`, and `league/html-to-markdown` — so they stay out of core.

## Install

```bash
/mods install coquibot/coqui-toolkit-backstory-formats
```

The extractors self-register with Coqui's backstory generator via
`extra.php-agents.backstoryExtractors`. No configuration needed.
