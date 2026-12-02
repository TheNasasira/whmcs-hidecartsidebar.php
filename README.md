# WHMCS Hide Cart Sidebar Hook

Hides the cart sidebar (Categories + Actions panels), the "Shopping Cart" page title and the breadcrumb on desktop and mobile. The cart content is made full width.

## Installation

1. Connect to your server by FTP, SFTP or your hosting file manager.
2. Go to your WHMCS install folder, then open `includes/hooks/`.
3. Upload the file `hidecartsidebar.php` into that folder.
4. If you created an older version of this hook, delete or replace it so they do not conflict.

## Clear the cache

1. Empty the `templates_c/` folder in your WHMCS folder (or in the admin area go to Utilities > System > Cache).
2. If you use Cloudflare or another CDN, purge its cache.
3. Reload the cart in a private or incognito tab (also test on your phone).

## What the hook does

- Adds CSS in the page head to hide the sidebar panels, title and breadcrumb.
- Adds a small JavaScript fallback that finds the "Categories" and "Actions" panels by their heading text and hides them. This catches the mobile layout.
- Stretches the main cart content to full width.

## Limit it to the cart only (optional)

By default the hook applies to every client area page. To affect only the cart, add this as the first line inside both hook functions:

```php
if ($vars['filename'] !== 'cart') { return ''; }
```

## Troubleshooting

- **Nothing changed:** check the file is at `includes/hooks/hidecartsidebar.php` and that you cleared `templates_c/` and any CDN cache.
- **Something still shows:** open the page in desktop Chrome, press F12, right-click the leftover element, choose Inspect, and copy its class or ID. Add that selector to the CSS block in the hook.
- **Hide something else:** add its selector to the `display: none !important;` list in the CSS section.

## Remove the hook

Delete `includes/hooks/hidecartsidebar.php` and clear the cache. Everything returns to normal.
