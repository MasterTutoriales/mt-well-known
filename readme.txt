=== MT Well-Known ===
Tags: security.txt, well-known, humans.txt, robots.txt, ads.txt
Requires at least: 6.0
Tested up to: 7.1
Requires PHP: 7.4
Stable tag: 1.1.1
License: GPL-3.0-or-later
License URI: https://www.gnu.org/licenses/gpl-3.0.html

Serves security.txt, humans.txt, ads.txt and other well-known files from WordPress. All off by default.

== Description ==

MT Well-Known serves the small standard files that browsers, crawlers, password managers and other services look for on every website. Each file has its own switch and its own content box, and every file is disabled until you turn it on.

Files with a dedicated form and validation:

* Security: /.well-known/security.txt (RFC 9116, also PGP-signed; /security.txt redirects to it) and /.well-known/change-password.
* Search engines and AI: /robots.txt (including the Content-Signal line), /llms.txt, /ai.txt and /.well-known/tdmrep.json (W3C TDMRep, optional tdm-reservation and tdm-policy HTTP headers).
* Privacy: /.well-known/gpc.json (Global Privacy Control).
* Identity: /.well-known/atproto-did (Bluesky), /.well-known/nostr.json (NIP-05), /.well-known/discord, /.well-known/did.json and /pgp-key.txt.
* Apps and payments: assetlinks.json, apple-app-site-association and the Apple Pay domain verification file.
* Advertising: /ads.txt, /app-ads.txt, /sellers.json and /.well-known/pubvendors.json.
* Site information: /humans.txt (adds a rel="author" link to every page) and /carbon.txt (also at /.well-known/carbon.txt).
* Performance: /.well-known/traffic-advice for Chrome's private prefetch proxy.

Custom files: up to 30 extra files under /.well-known/ or as .txt and .json files in the site root, served as text, JSON, Markdown or XML. The certificate validation paths /.well-known/acme-challenge/ and /.well-known/pki-validation/ are reserved.

Safety checks:

* A file is only published when its content is valid: JSON is parsed, security.txt needs Contact and a future Expires, DIDs, Nostr keys and Discord lines are checked.
* Templates contain the word EJEMPLO and are never published until you edit them.
* Content that looks like a private key is always rejected.
* If another plugin (Ads.txt Manager, MT Anuncios, Security.txt Manager, Rank Math) or a real file on the server already serves the same address, MT Well-Known leaves it alone and tells you why.
* A dashboard notice warns 30 days before the Expires date of security.txt.
* Responses use the right Content-Type, X-Content-Type-Options: nosniff, X-Robots-Tag: noindex and a sandboxed Content-Security-Policy, so a served file can never run scripts in a browser. Access-Control-Allow-Origin: * is only sent where the standard needs it (nostr.json, atproto-did, did.json).

== External services ==

This plugin does not connect to any external service. The "Importar el archivo publicado ahora" button only reads the same address on your own site, to copy the content currently served by another plugin.

== Installation ==

1. Plugins > Add New > Upload Plugin > choose mt-well-known.zip > Activate.
2. Settings > MT Well-Known: turn on the files you need, complete their content and save.

== Uninstall ==

By default, deleting the plugin keeps its settings. To delete every trace, tick "Al eliminar el plugin, borrar todos sus datos" at the end of the settings page and save before deleting the plugin. Deactivating or updating the plugin never deletes data.

== Changelog ==

= 1.1.1 =
* LICENSE file (GPL-3.0 text) included in the zip again, as in 1.0.2. No code changes.

= 1.1.0 =
* Export and import settings as a JSON file (Ajustes › MT Well-Known › Exportar e importar ajustes). Imported values go through the same validation as the settings form. Every file is validated again on import and anything that looks like a private key is discarded.

= 1.0.2 =
* GitHub links (Plugin URI, settings header and plugin list) now point to the shared repository: https://github.com/MasterTutoriales/mt-plugins

= 1.0.1 =
* Every served file now has a sandboxed Content-Security-Policy (default-src 'none'; frame-ancestors 'none'; sandbox).
* Custom files cannot use /.well-known/acme-challenge/ or /.well-known/pki-validation/, reserved for HTTPS certificate validation.
* Shorter readme short description (Plugin Check).
* The Update URI header is kept on purpose: it stops a WordPress.org plugin with the same slug from replacing this one.

= 1.0.0 =
* First version.
