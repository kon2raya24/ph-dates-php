# phdevutils/dates

[![Packagist version](https://img.shields.io/packagist/v/phdevutils/dates?label=Packagist&color=f28d1a&logo=packagist&logoColor=white)](https://packagist.org/packages/phdevutils/dates)
[![npm version](https://img.shields.io/npm/v/@ph-dev-utils/dates?label=npm&color=cb3837&logo=npm)](https://www.npmjs.com/package/@ph-dev-utils/dates)
[![License: MIT](https://img.shields.io/badge/license-MIT-blue.svg)](https://github.com/kon2raya24/ph-dates/blob/main/LICENSE)
[![Made in PH](https://img.shields.io/badge/made%20in-🇵🇭%20Philippines-0038A8)](https://github.com/kon2raya24)

**Philippine date utilities for PHP + JS** — business-day arithmetic (PH holiday-aware) and Filipino (Tagalog) date formatting. Companion to [phdevutils/core](https://github.com/kon2raya24/ph-dev-utils) (uses its bundled 2025–2026 PH holiday calendar).

```bash
composer require phdevutils/dates
```

## Why

Every PH HR / leave / cutoff / accounting / SLA app hits the same problem: "what date is N business days from today, skipping weekends *and* the PH holiday calendar?" — and the late-December gauntlet (Christmas Eve, Christmas, Rizal Day, New Year's Eve all in one stretch) is where naive implementations break. This package gets that right out of the box.

## PHP usage

```php
use PhDevUtils\Dates\{BusinessDays, Format};

BusinessDays::isBusinessDay('2026-05-25');                 // true  (Monday)
BusinessDays::isBusinessDay('2026-12-25');                 // false (Christmas)
BusinessDays::addBusinessDays('2026-12-23', 1);            // '2026-12-28' (skips Christmas Eve + Christmas + weekend)
BusinessDays::businessDaysBetween('2026-12-21', '2026-12-31'); // 5

Format::filipino('2026-05-25');                            // 'Lunes, 25 ng Mayo 2026'
Format::filipino('2026-05-25', ['style' => 'short']);      // 'Lun, 25 Mayo 2026'
Format::month(5);                                          // 'Mayo'
Format::day(1);                                            // 'Lunes'
```

## JS usage

A parity JavaScript/TypeScript package is published as [`@ph-dev-utils/dates`](https://www.npmjs.com/package/@ph-dev-utils/dates):

```ts
import { isBusinessDay, addBusinessDays, businessDaysBetween, formatFilipino } from '@ph-dev-utils/dates';

addBusinessDays('2026-12-23', 1);                  // '2026-12-28'
businessDaysBetween('2026-12-21', '2026-12-31');   // 5
formatFilipino('2026-05-25');                      // 'Lunes, 25 ng Mayo 2026'
```

## Options for business-day functions

- `saturdayIsBusinessDay` / `sundayIsBusinessDay` — for 6- or 7-day workweeks (default false)
- `extraNonBusinessDates` — company-specific shutdown days
- `excludeSpecialWorking` — also exclude "special working" proclaimed days (NOT excluded by default — those are normal work days at 100% pay)

## Date type handling

Public APIs accept either ISO `YYYY-MM-DD` strings or native `DateTimeInterface`. Internally everything is normalized to ISO strings to avoid timezone foot-guns. Functions return ISO strings — wrap them in your call site if you need richer types.

## ⚠️ "Special working" days

PH proclaims some days as "special working" (work proceeds at 100% pay, no premium) — e.g. Holy Saturday some years, or specific local holidays. They ARE business days by default. Set `excludeSpecialWorking: true` if your business actually closes on them.

## License

MIT
