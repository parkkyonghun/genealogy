---
gap_closure: true
phase: 02-enhancement-polish
---

# Phase 02 Plan: Enhancement & Polish — Font Size Button Fix

## Goal
Fix the font size button crash caused by missing `Alpine.start()` call in `resources/js/app.js`.

## Requirements
CUST-02

## Root Cause
`resources/js/app.js` registers the fontSize store inside an `alpine:init` event listener, but `Alpine.start()` is never called. The `alpine:init` event never fires, so `$store.fontSize` is `undefined` when buttons reference it, causing a runtime error.

## Fix
Add `Alpine.start()` at the end of `resources/js/app.js` after the fontSize store registration block.

---

## Wave 1: Start Alpine.js Runtime
**depends_on:** none
**files_modified:** `resources/js/app.js`
**autonomous:** true

<task id="1.1" requirements="CUST-02">
<read_first>resources/js/app.js</read_first>
<action>Add `Alpine.start();` at the end of `resources/js/app.js` after the closing `});` of the `alpine:init` event listener block. The file should end with:

```javascript
});

Alpine.start();
```</action>
<acceptance_criteria>
- `resources/js/app.js` ends with `Alpine.start();` call
- `resources/js/app.js` contains `Alpine.start();` after the `alpine:init` listener
</acceptance_criteria>
</task>

---

## Verification Criteria
1. Open the app in a browser
2. Click A- or A+ buttons in the navigation header — buttons are clickable, not disabled
3. Font size changes immediately when clicking buttons
4. Percentage display updates (e.g., 90%)
