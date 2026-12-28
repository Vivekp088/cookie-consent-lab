# Consent Studio

[Consent withdrawal · regression guide](CONTRIBUTING.md)

[Try the banner](https://vivekp088.github.io/apps/consent/) · [Download the WordPress plugin](https://vivekp088.github.io/apps/consent/vp-cookie-preferences.zip) · [Inventory CSV](web/inventory.csv)

Rehearse a visitor's choices, compare expected and observed behavior, then move a reviewed policy into WordPress.

## First review

1. In the browser preview, check Analytics and save. Only session_id and view_count should be allowed. Reject optional features and verify that only session_id remains allowed.
2. Review legacy. In this exercise it counts page views. Assign Analytics and note why. Unreviewed names block policy export.
3. Record an active view_count observation after rejecting optional features. Find the mismatch in Evidence and download the review for follow-up.
4. Export the WordPress policy under Files. See the staging instructions below. The preview uses a fictional site and never reads your cookies.

Open web/index.html for an offline preview. Import cookie names and purposes only. Keep visitor identifiers and values out of the workspace.

Use the table headers to sort, filter the results and export the current selection as CSV. Save a JSON workspace to preserve the full event history. Restoring a workspace replaces the current records after validation. A rejected import leaves the existing records unchanged.

The browser workspace operates independently of the native tools below. Data stays in the local browser profile, without encryption or multi-user controls. File URL persistence varies by browser. Use a single tab and keep backups. The workspace accepts up to 10,000 operations.

Run `node --test web/test.cjs` with Node 22 to verify the browser model and import rules.

---


[Interactive policy example](https://vivekp088.github.io/#consent) · [PHP integration](cookie-consent-lab.php) · [Decision tests](policy.test.mjs)

This implementation includes an administrator inventory, an opt-in banner and a JavaScript API for features you control. The portfolio hosts an independent simulator. The plugin saves browser preferences in local storage.

## Installation and verification

1. Download the [plugin ZIP](https://vivekp088.github.io/apps/consent/vp-cookie-preferences.zip) and upload it under Plugins → Add New → Upload Plugin in a staging copy of WordPress 6.5+ with PHP 8.0+. Activate VP Cookie Preferences.
2. In Settings → Cookie preferences, enter one record per line. For example, use `session_id|essential`, `view_count|analytics` and `campaign|marketing`. Unlisted entries, duplicate names and unknown purposes stay blocked. Use names only, never values.
3. Integrate your optional code with the decision API. Check before each use and handle withdrawal. The theme must include the standard WordPress footer.
4. Test in a fresh browser. Allow analytics alone, reload, then choose Cookie settings and reject optional features. Check that the integrated functionality stops.

```js
function updateViewCount() {
  if (window.vpCookieAllowed?.('view_count')) {
    // Start the site's optional measurement here.
  } else {
    // Stop measurement and remove any stored data your integration owns.
  }
}
window.addEventListener('vpcl:change', updateViewCount);
updateViewCount();
```

Run `node --test policy.test.mjs` with Node 22. Tests cover independent categories, withdrawal and unexpected inputs. The plugin does not intercept arbitrary third-party scripts, delete existing cookies or guarantee legal compliance. Integrators must implement those lifecycle actions. Test your caching configuration and browser storage settings before deployment.

### Verification

The plugin was activated in WordPress Playground with PHP 8.3. The integration check saved a category in the admin screen, confirmed the default denial, granted analytics, reloaded the page and withdrew the grant. CI also packages the four runtime files as a ZIP inside the downloadable workflow artifact.
