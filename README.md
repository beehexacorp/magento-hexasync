# HexaSync — Magento 2 connector module

[![Latest Stable Version](https://img.shields.io/packagist/v/beehexacorp/module-hexasync.svg)](https://packagist.org/packages/beehexacorp/module-hexasync)
[![Total Downloads](https://img.shields.io/packagist/dt/beehexacorp/module-hexasync.svg)](https://packagist.org/packages/beehexacorp/module-hexasync)
[![PHP Version](https://img.shields.io/packagist/php-v/beehexacorp/module-hexasync.svg)](https://packagist.org/packages/beehexacorp/module-hexasync)
[![License](https://img.shields.io/packagist/l/beehexacorp/module-hexasync.svg)](https://github.com/beehexacorp/magento-hexasync/blob/master/LICENSE)

Connect your Magento 2 store to the **[HexaSync integration platform](https://www.beehexa.com/)** in one click.
HexaSync is a managed middleware that keeps Magento 2 in sync with your ERP, CRM, POS, accounting and marketplace
systems — automating inventory, orders and customer data so you cut manual work and human error.

This module handles store registration and the OAuth 1.0a handshake with HexaSync for you — no need to create a
Magento integration by hand.

- **Website:** https://www.beehexa.com/
- **Docs:** https://www.beehexa.com/resources/open-source/magento-hexasync/

## Requirements

| | Supported |
|---|---|
| Magento | 2.4 (`magento/framework >= 102`) |
| PHP | 8.1 – 8.4 |
| Depends on | [`beehexacorp/magento-base`](https://packagist.org/packages/beehexacorp/magento-base) (installed automatically) |

## What it does

- Adds the HexaSync connector under the Beehexa admin menu.
- One-click **Register Store**: creates the Magento integration and runs Magento's OAuth 1.0a handshake with HexaSync automatically.
- Establishes the connection used to sync orders, products, customers and inventory.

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

1. Unzip into `app/code/Beehexa/HexaSync`.
2. `php bin/magento module:enable Beehexa_HexaSync`
3. `php bin/magento setup:upgrade`
4. `php bin/magento cache:flush`

## Configuration

`Stores > Configuration > Beehexa Corp > HexaSync Integration`

1. Check the **Service Endpoint** (default `https://app.hexasync.com`).
2. Click **Register Store** and confirm.
3. Sign in to HexaSync in the window that opens.

When the window closes the page reloads and shows the registered account. The handshake contract is described in
[`docs/hexasync-oauth-handshake.md`](docs/hexasync-oauth-handshake.md).

## More from Beehexa

| Module | Purpose |
|---|---|
| [beehexacorp/magento-base](https://github.com/beehexacorp/magento-base) | Shared foundation (required) |
| [beehexacorp/module-webhook](https://github.com/beehexacorp/magento2-webhook) | Push Magento events to any webhook endpoint |
| [beehexacorp/module-hexasync-metrics](https://github.com/beehexacorp/module-hexasync-metrics) | HexaSync health dashboard and reports |

Part of [Beehexa's open-source work](https://www.beehexa.com/resources/open-source/magento-hexasync/).

## License

OSL-3.0 / AFL-3.0
