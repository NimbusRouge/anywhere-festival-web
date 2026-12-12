# Anywhere Festival – deployment test

A tiny site for checking that deployments to the Enhance hosting (via Webcentral) work.
It needs no build step, no Node and no database: the files in this repository are the site.

## What the page checks

Open the site's domain in a browser. The page shows three checks:

1. **Static files**: if you can see the styled page, the web server is serving files from this repo.
2. **Deployed version**: reads `version.json`. This is how you confirm a new deploy has arrived.
3. **PHP**: calls `status.php`, which reports the PHP version, server time, and the folder the
   files were deployed to (`script_path`). That folder tells you where Enhance put the code.

You can also open `/status.php` directly to see the raw JSON.

## Testing a deploy

1. Edit `version.json`: change `"version"` (for example `"1"` to `"2"`) and the message.
2. Commit and push to the branch Enhance is set to deploy.
3. Trigger the deploy in Enhance if it doesn't deploy automatically.
4. Reload the site. If it shows the new version, the deployment worked.

## If something fails

- **404 or the default Enhance/Webcentral page**: the files went to a different folder from the
  site's document root (usually `public_html`). Check the deploy path in Enhance.
- **The PHP check fails with "PHP is not being executed"**: the server is sending `.php` files as
  plain text. Check the site's PHP settings in Enhance.
- **The old version still shows**: the deploy didn't run, or it pulled a different branch.
