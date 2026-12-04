# EventHub: notes for Claude Code

Group project, Web Application & Internet, IUB. Team: Irtesham Hossain, Maliha Rahman, Md. Noman Paloan.
PHP 8 + MySQL + JavaScript (fetch) + Bootstrap on XAMPP, no framework.

- Read README.md (features, API list) and docs/TEAM.md (who owns which file) first.
- Processing lives in includes/features/*.php, one file per feature. Pages and api/ endpoints only call functions.
- api/ endpoints answer JSON only, start with api_start([...methods], [...roles]), check ownership,
  and return proper status codes. POST/PUT/DELETE need the X-CSRF-Token header (assets/js/api.js adds it).
- Front end: build DOM with h() from assets/js/ui.js; never innerHTML with data. Styles in assets/css/app.css
  (Option I "Bento Live": cobalt #2541F4, ink #0D0D0D, mint #B6F0CF, orange only for small live/suggested markers).
- Prepared statements only. No e-commerce wording or columns (no price, fee, payment, ticket, sponsor).
- database/eventhub.sql is generated with relative dates; keep SQL portable (no MySQL-only functions in runtime queries).
