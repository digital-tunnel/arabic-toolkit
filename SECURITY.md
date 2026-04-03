# Security Policy

## Reporting a Vulnerability

If you discover a security vulnerability within Arabic Toolkit, please report it responsibly.

**Do not open a public GitHub issue.**

Instead, send an email to:

**hey@digitaltunnel.net**

Please include:

- A description of the vulnerability
- Steps to reproduce the issue
- The potential impact
- Any suggested fix (optional)

We will acknowledge your report within **48 hours** and aim to release a patch within **7 days** of confirmation.

## Supported Versions

| Version | Supported |
|---|---|
| 1.x | Yes |

## Security Best Practices

When using this package:

- **Never expose raw user input** directly to the transliteration engine without sanitization -- the package handles Arabic text normalization, but input should still be validated at the application level
- **Validate search input** before passing to `normalizeForSearch()` -- normalize for matching, but don't trust normalized output as safe for SQL queries (always use parameterized queries)
- **Slugs are not sanitized for XSS** -- the `slug()` method preserves Arabic characters for URLs. If rendering slugs in HTML, ensure proper output escaping (Blade's `{{ }}` handles this automatically)
- **Hijri date conversion** uses a mathematical algorithm (Kuwaiti algorithm) which may differ by ±1 day from official calendars in some countries. For legal/official documents, verify against the local authority's calendar
- **Gender detection is probabilistic** -- it uses dictionary lookup and morphological rules but is not 100% accurate. Do not use it as the sole source for gender-sensitive decisions without user confirmation
- **Keyboard layout conversion** maps characters 1-to-1 based on standard QWERTY ↔ Arabic keyboard layout. Custom or regional keyboard layouts may produce incorrect results

## Data Handling

- The package does **not** store, transmit, or log any data
- The name dictionary (1,200+ names) is embedded as a PHP constant -- no external API calls or database queries are made during transliteration
- All processing is done in-memory with no side effects
- No cookies, sessions, or caching mechanisms are used by the package itself
