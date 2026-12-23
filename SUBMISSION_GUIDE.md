# Submitting Utopia Value Business Valuation Calculator to WordPress.org

Plugin: **Utopia Value Business Valuation Calculator** (slug `utopia-value-calculator`), version 1.0.0
Upload file: `/workspace/utopia-wordpress-plugin/utopia-value-calculator-1.0.0.zip`

## Before you submit (recommended)

1. **Publish Terms and Privacy pages on utopiavalue.co.** The plugin's `readme.txt` "External services" section links to `https://utopiavalue.co/terms` and `https://utopiavalue.co/privacy`, and both currently return **404**. WordPress.org reviewers check that these links work. Either publish those two pages (they can reuse the Utopia Capital terms/privacy text) or tell us which live URLs to use and we will update the readme.
2. **Confirm the WordPress.org username** to list under `Contributors:` in `readme.txt`. It is currently `utopiacapital`, which is a placeholder. The username must belong to an existing WordPress.org account, otherwise the plugin page will not link to a profile.
3. Optional: run the free **Plugin Check** plugin on a test WordPress site (Plugins > Add New > "Plugin Check") for a final pre-submission scan.

## Step 1: Create or sign in to a WordPress.org account

1. Go to https://login.wordpress.org/register and create an account (free), or sign in if you already have one.
2. Use a company email address you monitor, because review feedback is sent by email.

## Step 2: Upload the plugin

1. Go to https://wordpress.org/plugins/developers/add/ while signed in.
2. Choose `utopia-value-calculator-1.0.0.zip` and click **Upload**.
3. WordPress.org runs an automated check. Fix anything it reports as an error (warnings are usually fine) and re-upload if asked.
4. You will receive an email confirming the plugin is queued for manual review. Review can take from a few days to a few weeks.

## Step 3: Respond to the Plugin Review Team

1. Reviewers email from a `@wordpress.org` or `@plugins.svn.wordpress.org` address. Reply to that email thread.
2. If they request changes, update the plugin, bump nothing yet (keep 1.0.0 until approved unless they ask), and reply with a link to the updated zip or attach it as instructed.
3. Common questions for this plugin and the answers:
   - *External service*: the plugin embeds `https://utopiavalue.co/embed` in an iframe; this is disclosed in the readme "External services" section.
   - *Credit link*: the plugin adds no "Powered by" link unless the site owner opts in (Settings > Utopia Value, or `show_attribution="yes"`). The embedded calculator shows its own small "Powered by Utopia Value" link inside the iframe, which is part of the Utopia Value widget itself.
   - *Tracking*: the plugin sends no data and has no telemetry.

## Step 4: After approval, publish via SVN

After approval you get an email with the SVN repository URL, e.g. `https://plugins.svn.wordpress.org/utopia-value-calculator/`.

```bash
svn co https://plugins.svn.wordpress.org/utopia-value-calculator/ uvc-svn
cd uvc-svn
# copy the plugin files (contents of the utopia-value-calculator folder) into trunk
unzip ../utopia-value-calculator-1.0.0.zip -d /tmp/uvc
cp -R /tmp/uvc/utopia-value-calculator/. trunk/
svn add trunk/* --force
svn ci -m "Initial release 1.0.0" --username <your-wporg-username>
# tag the release
svn cp trunk tags/1.0.0
svn ci -m "Tag 1.0.0" --username <your-wporg-username>
```

SVN asks for your WordPress.org password (or an account-specific SVN password if you set one). Within minutes to a few hours the plugin appears at https://wordpress.org/plugins/utopia-value-calculator/ and can be installed from any WordPress dashboard.

## Step 5 (optional): Banner, icon and screenshots

These go in the SVN `assets/` folder (next to `trunk/`, not inside the plugin zip):

- `assets/banner-772x250.png` and `assets/banner-1544x500.png`
- `assets/icon-128x128.png` and `assets/icon-256x256.png` (or `icon.svg`)
- `assets/screenshot-1.png`, `assets/screenshot-2.png` matching the `== Screenshots ==` section if you add one to `readme.txt`

Use only Utopia branding you own. Do not add third-party badges, ratings or customer counts.

## Releasing updates later

1. Update the plugin files and bump `Version:` in `utopia-value-calculator.php` and `Stable tag:` in `readme.txt` together.
2. Add a changelog entry.
3. Commit to `trunk/`, then `svn cp trunk tags/<new-version>` and commit.
