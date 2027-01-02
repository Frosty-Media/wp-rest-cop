# Changelog

All notable changes to this project are documented in this file.

The format is based on [Keep a Changelog](https://keepachangelog.com/en/1.1.0/).

## Unreleased

### Added

- The plugin's icon, on the Updates and Plugins screens.

## 2.1.2 - 2026-12-23

**Before you update:**

- If your site is behind a proxy or load balancer other than Cloudflare, add it to the `thefrosty/wp_utilities/trusted_proxies` filter first. Otherwise all visitors share one rate limit.
- If the REST API is blocked for visitors, empty the Allow field in the settings. The old default (`127.0.0.1` and `::1`) stays saved after updating.

### Changed

- The default allowlist is empty. The old one blocked the REST API for everyone except localhost.

### Fixed

- A `WP_Error` from another plugin in `rest_pre_dispatch` no longer crashes the request.
- A route's IP rules only apply to that route, also in batch requests, and rules passed as an `IpRulesInterface` object work.
- `X-Rate-Limit-Remaining` is 0 once the limit is reached, instead of -1.
- The `wp restcop allow`, `deny`, `set` and `status` commands work again.

### Security

- Forwarded IP headers are only trusted from Cloudflare and the proxies you list. Any client could send one to get past the IP rules and the rate limit.

## 2.1.1 - 2026-12-21

### Changed

- Require `dwnload/wp-settings-api` `^4.3`.

## 2.1.0 - 2026-12-08

### Changed

- Require PHP 8.4, `thefrosty/wp-utilities` `^4.4` and `dwnload/wp-settings-api` `^4.2`.
- Use PHP-DI instead of Pimple.
- WordPress' update checks and automatic updates are only turned off for Composer installs.

## 2.0.1 - 2026-11-14

### Security

- Update dependencies with known vulnerabilities.

## 2.0.0 - 2025-05-20

Rewritten for PHP 8.3 and Composer autoloading.

### Added

- A settings page.

### Changed

- Request counts are stored in transients, so they last between requests without a persistent object cache.
- The response for a refused request is the same as WordPress' own, with a status that depends on whether the user is logged in.
