Firmware Download Task
======================

Overview
--------
This project has been reimplemented as a Symfony application.

It includes:
- a customer-facing firmware lookup page
- a JSON API compatible with the existing endpoint behavior
- an admin panel to add, edit, and delete firmware entries
- the full legacy firmware dataset, preloaded from `softwareversions.json`

Routes
------
- Customer page: `/carplay/software-download`
- API endpoint: `/api2/carplay/software/version`
- Admin panel: `/admin/software-versions`

System Requirements
-------------------
- Linux machine
- PHP 8.2+
- Composer 2+

Install
-------
1. Open a terminal in the project directory.
2. Run:

   composer install

3. Start the local server:

   php -S 127.0.0.1:8000 -t public

4. Open:

   http://127.0.0.1:8000/carplay/software-download

Important Data Files
--------------------
- `softwareversions.json`
  This is the shipped seed dataset from the legacy implementation.
- `var/data/softwareversions.json`
  This is the live writable dataset used by the app.

On first install, the command below copies the seed data into the writable file and creates the session directory:

   php bin/console app:storage:init

That command is also run automatically after `composer install`.

Admin Usage
-----------
Open `/admin/software-versions`.

From there your team can:
- review all existing firmware rows
- add a new row
- edit an existing row
- delete an existing row

Admin tips:
- `System version` should contain the full legacy value, for example `v3.3.7.mmipri.b`
- `System version alt` is usually the same value without the leading `v`
- if you leave `System version alt` blank while typing, the form helps fill it from `System version`
- if `Latest` is checked, the API returns `Your system is upto date!` and no download links, matching the legacy behavior
- use the exact product naming pattern already present in the dataset, especially for `LCI`, `CIC`, `NBT`, and `EVO`

Behavior Notes
--------------
The lookup logic matches the legacy PHP controller behavior:
- missing `version` returns `Version is required`
- missing `hwVersion` returns `HW Version is required`
- invalid or unknown matches return `There was a problem identifying your software. Contact us for help.`
- standard hardware returns `v3.3.7` as the latest message target
- LCI hardware returns `v3.4.4` as the latest message target
- ST and GD links are returned exactly according to the same legacy hardware pattern rules

Technical Notes
---------------
- The customer page is server-rendered Twig with a small JavaScript fetch call to the API.
- The admin panel writes directly to the live JSON dataset to keep setup simple and avoid requiring a database.
- IDs are added internally when the seed data is first copied into `var/data/softwareversions.json`.
- No authentication layer has been added because the brief did not provide any user/account requirements.
  If you want, this can be extended later with Symfony Security or HTTP basic auth.

Verification Performed
----------------------
The following checks were run locally in this workspace:
- `php bin/console lint:container`
- `php bin/console debug:router`
- direct kernel smoke tests for:
  - required field errors
  - standard firmware lookup
  - LCI latest-version lookup
  - homepage rendering
