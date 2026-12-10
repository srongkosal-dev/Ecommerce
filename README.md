# KHMER SPOT SHOP

A standalone football retail storefront built with HTML, CSS, and vanilla JavaScript.

## Project layout

```text
site/
  index.html
  cart.html
  categories/       Seven category pages
  assets/
    css/site.css
    js/site.js
    images/         Store and product artwork
  favicon.ico
legacy-data/        Private backup of the former Laravel SQLite database
```

The private `legacy-data/` folder is outside the website root. The local `.env` file is retained at the project root and is not used by the site.

## Run locally

Serve the `site` folder from one local origin so the browser can save a shared cart across pages. From the project root, run:

```powershell
py -m http.server 8000 --directory site
```

Then open `http://localhost:8000`. You can also open `site/index.html` directly for browsing, but a local server is recommended for the cart's browser storage.

## Frontend behavior

The brand dropdown, hero slideshow, wishlist toggles, category filters, sorting, load more buttons, and newsletter feedback run in the browser. Add to Cart saves sample selections in browser local storage, and the cart page supports quantity changes, item removal, and subtotal display. Checkout and payment remain demo-only; no order is sent.