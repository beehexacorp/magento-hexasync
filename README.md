# HexaSync Magento 2 connector module

Operating your business while having to deal with disconnected systems can be quite time-consuming and costly. Our
HexaSync Integration Platform, acting as a middleware, will help your businesses automate your operations seamlessly by
connecting perfectly to both your legacy systems and modern SaaS applications.

Connecting data between Magento 2 eCommerce Websites with ERP, CRM, POS, ACCOUNTING, and MARKETPLACES systems takes a
lot of time, and money and involves spending numerous resources. Streamline your Magento 2 eCommerce operations with our
fully managed middleware platform. Our HexaSync stays between Magento 2 and any other systems that help automate the
data-sharing process and reduce the possibility of human error so that your company could focus on effectiveness and
revenue.

Through HexaSync, businesses save a lot of time and resources as business processes run seamlessly and efficiently:
Faster and more accurate customer management process

- Automated inventory management
- Sales process updated and automated in real time
- This is core modules for HexaSync's modules. Which adding Menu, Configuration section.

#### Website: https://www.beehexa.com/

``beehexacorp/module-hexasync``

- [Main Functionalities](#markdown-header-main-functionalities)
- [Installation](#markdown-header-installation)
- [Configuration](#markdown-header-configuration)
- [Specifications](#markdown-header-specifications)

## Main Functionalities

This is core modules for HexaSync's modules.

- The connector on the Magento application. Which add Menu and configuration section.
- Support to create an integration account on Magento and a connection to HexaSync platform.

## Installation

\* = in production please use the `--keep-generated` option

### Type 1: Zip file

- Unzip the zip file in `app/code/Beehexa`
- Enable the module by running `php bin/magento module:enable Beehexa_HexaSync`
- Apply database updates by running `php bin/magento setup:upgrade`\*
- Flush the cache by running `php bin/magento cache:flush`

### Type 2: Composer

- Install the module composer by running `composer require beehexacorp/module-hexasync`
- enable the module by running `php bin/magento module:enable Beehexa_HexaSync`
- apply database updates by running `php bin/magento setup:upgrade`\*
- Flush the cache by running `php bin/magento cache:flush`

## Configuration

Stores -> Configuration -> Beehexa Corp -> HexaSync Integration

1. Check the **Service Endpoint** (default `https://app.hexasync.com`).
2. Click **Register Store** and confirm.
3. Sign in to HexaSync in the window that opens.

The module creates the Magento integration and runs Magento's OAuth 1.0a handshake with HexaSync for you; there
is no need to open System -> Integrations. When the window closes, the page reloads and shows the registered
account. The handshake contract is described in [docs/hexasync-oauth-handshake.md](docs/hexasync-oauth-handshake.md).

## Specifications

- Cronjob
    - beehexa_base_fetching_news

## More from Beehexa

Part of Beehexa's open-source work:
[HexaSync for Magento 2 on beehexa.com](https://www.beehexa.com/resources/open-source/magento-hexasync/)
