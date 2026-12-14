# Cookie consent lab

[Interactive simulator](https://vivekp088.github.io/#consent) · [Decision engine](policy.mjs) · [Policy tests](policy.test.mjs)

My WordPress project used PHP and JavaScript for a consent banner, classification and an administrator review workflow. This standalone reconstruction tests how the decision changes when someone withdraws consent. It uses fictional entries, writes no cookies and contains no tracking scripts.

| Category | Initial decision | After analytics opt-in |
| --- | --- | --- |
| Essential | Allow | Allow |
| Analytics | Block | Allow |
| Marketing | Block | Block |
| Unknown | Hold for review | Hold for review |

A single accept flag can mistakenly enable unrelated categories. The engine checks the requested purpose on every decision and requires a literal boolean. A review result means the item stays on hold.

Run `node --test policy.test.mjs` with Node 22. The tests include withdrawal, inherited preferences and unrecognized purposes. Real deployment would also require script enforcement, an inventory review and integration testing. This demo makes no compliance determination.
