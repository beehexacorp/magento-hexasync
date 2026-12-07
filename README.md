# HexaSync — Magento 2 connector module

[![Latest Stable Version](https://img.shields.io/packagist/v/beehexacorp/module-hexasync.svg)](https://packagist.org/packages/beehexacorp/module-hexasync)
[![Total Downloads](https://img.shields.io/packagist/dt/beehexacorp/module-hexasync.svg)](https://packagist.org/packages/beehexacorp/module-hexasync)
[![PHP Version](https://img.shields.io/packagist/php-v/beehexacorp/module-hexasync.svg)](https://packagist.org/packages/beehexacorp/module-hexasync)
[![License](https://img.shields.io/github/license/beehexacorp/magento-hexasync.svg)](LICENSE)

Connect your Magento 2 store to the **[HexaSync integration platform](https://www.beehexa.com/)** from the Magento admin.
HexaSync is a managed middleware that keeps Magento 2 in sync with your ERP, CRM, POS, accounting and marketplace
systems. This module does no syncing itself: it registers your store and runs Magento's OAuth 1.0a handshake with
HexaSync for you, so there is no need to create a Magento integration by hand, and it gives you a Sync Log in the
Magento admin.

- **Website:** https://www.beehexa.com/
- **Docs:** https://www.beehexa.com/resources/open-source/magento-hexasync/

## Requirements

| | Supported |
|---|---|
| Magento | 2.4 (`magento/framework >= 102`) |
| PHP | 8.1 or later (`composer.json`: `>=8.1\|\|~8.4`) |
| Depends on | [`beehexacorp/magento-base`](https://packagist.org/packages/beehexacorp/magento-base) `>=2` (installed automatically with Composer) |

## Installation

> In production add the `--keep-generated` option to `setup:upgrade`.

### Composer (recommended)

```bash
composer require beehexacorp/module-hexasync
php bin/magento module:enable Beehexa_HexaSync
php bin/magento setup:upgrade
php bin/magento cache:flush
```

### Manual (zip)

1. Install [`beehexacorp/magento-base`](https://github.com/beehexacorp/magento-base) first (into `app/code/Beehexa/Base`).
2. Unzip this module into `app/code/Beehexa/HexaSync`.
3. `php bin/magento module:enable Beehexa_Base Beehexa_HexaSync`
4. `php bin/magento setup:upgrade`
5. `php bin/magento cache:flush`

## Configuration

`Stores > Configuration > Beehexa > Beehexa Corp > HexaSync Integration`

1. Check the **Service Endpoint** (default `https://app.hexasync.com`).
2. Click **Register Store** and confirm.
3. Sign in to HexaSync in the window that opens.

When the window closes the page reloads; once HexaSync has saved the connection, the section shows the registered
store. The handshake contract is described in
[`docs/hexasync-oauth-handshake.md`](docs/hexasync-oauth-handshake.md).

Optional, under `Notifications` in the same section: **Enable Email Notifications** and **Notification Emails**
(comma-separated) to be emailed when new sync log entries arrive.

## Usage

What the module adds:

- **Register Store**: uses the Magento integration the module creates at install ("HexaSync Integration User") and
  runs the OAuth 1.0a handshake with HexaSync, which then uses Magento's REST API to sync orders, products, customers
  and inventory.
- **Sync Log** admin page (ACL `Beehexa_HexaSync::log_view`) with the log entries HexaSync writes through the REST API
  (`/V1/hexasync/log`).
- A cron job (`beehexa_hexasync_check_new_logs`, every 12 hours) that adds an admin inbox message, and sends the
  notification email when enabled, if new log entries arrived.

## More from Beehexa

| Module | Purpose |
|---|---|
| [beehexacorp/magento-base](https://github.com/beehexacorp/magento-base) | Shared foundation (required) |
| [beehexacorp/module-webhook](https://github.com/beehexacorp/magento2-webhook) | Push Magento events to any webhook endpoint |
| [beehexacorp/module-hexasync-metrics](https://github.com/beehexacorp/module-hexasync-metrics) | HexaSync health dashboard and reports |

Part of [Beehexa's open-source work](https://www.beehexa.com/resources/open-source/magento-hexasync/).

## License

[MIT](LICENSE)
