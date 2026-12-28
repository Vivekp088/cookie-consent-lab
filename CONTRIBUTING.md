# Contributing to Consent Studio

[Setup](README.md) · [Browser checks](web/test.cjs) · [Security](.github/SECURITY.md)

## Consent withdrawal

Grant analytics while leaving marketing off. Then reject optional purposes.

**Expected result** — The essential entry stays available. Analytics and marketing must both be blocked after withdrawal.

**Regression to try** — Exercise a null preference and a duplicate inventory name. Preserve the previous valid workspace when an import fails.

## Reproduce the checks

Run from the repository root after following the setup in the README.

```sh
node --test web/test.cjs policy.test.mjs
```

On December 28, 2026, at [48aa4ee](https://github.com/Vivekp088/cookie-consent-lab/tree/48aa4ee86338bb8e97035e8cd99f0f15b21a5996), Node 24.24.0 passed 13 checks with no skips in the browser model and policy suites.

The browser model cannot stop an unrelated WordPress script. Verify that the staging integration stops measurements and clears storage it owns.

## Submit a change

Include the smallest synthetic input that demonstrates the problem, the expected and actual outcomes, and a regression test. Record the runtime version and any skipped checks. For UI changes, include a keyboard walkthrough and check the narrow layout. Identify the tested commit separately from the public demo, which may be pinned to an earlier revision.
