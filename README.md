# Swasti Homoeo website

## Hostinger file layout

The repository has this layout:

```text
project-root/
├── .env
├── app/
├── config/
├── database/
├── storage/
├── views/
└── public_html/   # the site's document root
```

Hostinger already creates a `public_html` directory for the domain. Avoid
uploading the whole repository *inside* that directory, which creates
`public_html/public_html` and makes the site files appear one level too deep.

For the intended layout, place the repository's root files and private
directories (`.env`, `app`, `config`, `database`, `storage`, and `views`) in the
domain's parent directory, alongside Hostinger's `public_html`. Put the
contents of this repository's `public_html/` in Hostinger's `public_html/`.
The resulting server layout should look like:

```text
domains/swastihomoeo.com/
├── .env
├── app/
├── config/
├── database/
├── storage/
├── views/
└── public_html/   # Hostinger document root; contains index.html and index.php
```

If you only have access to Hostinger's `public_html` directory, upload the
contents of this repository's `public_html/` there. The PHP application also
needs its sibling directories outside the document root, so configure
Hostinger's document root to this repository's `public_html/` directory or
place those sibling directories in the domain's parent directory. Do not put
`.env` in the public document root.

The top-level `.htaccess` is a compatibility fallback for archives extracted
inside Hostinger's `public_html`; it forwards requests to the nested site
folder. It is not needed in the intended layout above. The site-specific
`public_html/.htaccess` belongs in Hostinger's document root.
