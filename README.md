# Anywhere Festival – deployment test

A tiny site for checking that deployments to the Enhance hosting (via Webcentral) work.
It needs no build step, no Node and no database: the files in this repository are the site.

## What the page checks

Open the site's domain in a browser. The page shows three checks:

1. **Static files**: if you can see the styled page, the web server is serving files from this repo.
2. **Deployed version**: reads `version.json`. This is how you confirm a new deploy has arrived.
3. **PHP**: calls `status.php`, which reports the PHP version, server time, and the folder the
   files were deployed to (`script_path`). That folder tells you where Enhance put the code.

4. **Database**: calls `notes.php`, which stores test notes in a MySQL database. Each note records
   the site version it was written under, so you can see notes surviving later deploys.

You can also open `/status.php` directly to see the raw JSON.

## Testing a deploy

1. Edit `version.json`: change `"version"` (for example `"1"` to `"2"`) and the message.
2. Commit and push to the branch Enhance is set to deploy.
3. Trigger the deploy in Enhance if it doesn't deploy automatically.
4. Reload the site. If it shows the new version, the deployment worked.

## Setting up the database

Deploys only replace the website's files, so a database is never touched by them. The one thing
to get right is the **connection details** (including the password): they must not be in this
repository, and they must not sit inside the folder a deploy replaces. They go in a config file
in the website's home folder instead.

1. **Create a database in Enhance.** Open the website, go to Databases, and create a database and
   a database user with access to it. Note the database name, user, password and host
   (the host is often `localhost`).
2. **Create the config file.** In Enhance's File manager (or over SFTP), go to the website's
   **home folder**: the one that contains `public_html` (and `deploys`, for Git deploys).
   Create a file there named `anywhere-db-config.php`, copy in the contents of
   `anywhere-db-config.example.php` from this repo, and fill in your details.
   Do **not** put it inside `public_html` or a deploy folder.
3. **Deploy** and open the site. Check 4 should say it connected. It creates its own table
   (`deploy_test_notes`) the first time.
4. **Add a note**, then change `version.json`, push and deploy again. The note should still be
   listed, marked with the earlier version.

If check 4 says the config file wasn't found, it lists the folders it looked in. Put the file in
one of those (the home folder is one of them), or tell `notes.php` exactly where it is by setting
an `ANYWHERE_DB_CONFIG` environment variable to the file's full path.

## If something fails

- **404 or the default Enhance/Webcentral page**: the files went to a different folder from the
  site's document root (usually `public_html`). Check the deploy path in Enhance.
- **The PHP check fails with "PHP is not being executed"**: the server is sending `.php` files as
  plain text. Check the site's PHP settings in Enhance.
- **Check 4 shows "Access denied"**: the user or password in `anywhere-db-config.php` is wrong,
  or the user hasn't been given access to the database.
- **The old version still shows**: the deploy didn't run, or it pulled a different branch.
