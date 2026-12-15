# VP Cookie Preferences · WordPress plugin

[Interactive policy example](https://vivekp088.github.io/#consent) · [PHP integration](cookie-consent-lab.php) · [Decision tests](policy.test.mjs)

This implementation includes an administrator inventory, an opt-in banner and a JavaScript API for features you control. The portfolio hosts an independent simulator. The plugin saves browser preferences in local storage.

## Installation and verification

1. Download the repository ZIP and upload it under Plugins → Add New → Upload Plugin in a staging copy of WordPress 6.5+ with PHP 8.0+. Activate VP Cookie Preferences.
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
