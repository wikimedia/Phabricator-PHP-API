# Changelog

## 3.0.0 (2026-12-17)

### Breaking changes

- Require PHP 7.1 or later.
- Remove the `buildr/foundation` dependency. Errors now throw
  `\Phabricator\Exception\RuntimeException`, which extends `\RuntimeException`.
- `\Phabricator\Exception\UnimplementedEndpointException` now extends `\Exception`.

### Fixes

- Fix deprecations on PHP 8.4 and 8.5 ([T435368](https://phabricator.wikimedia.org/T435368)).
- `CurlRequest::setOption()` throws `RuntimeException` for an unknown option on PHP 8,
  not `ValueError`.

## 2.0.3 (2025-09-25)

First release as `wikimedia/phabricator-php-api`. The code is the same as
`zolli/phabricator-php-api` 2.0.3.
