# Changelog

All notable changes to the `ohauthcat/ohauthcat-php` package are recorded here.
The package follows [Semantic Versioning](https://semver.org/).

## 0.0.5 (2026-12-17)

Re-pinned to ohauthcat-core 522c0ad4.

### Added

- `EndUserCreate::setPassword()`: an optional, write-only initial password on
  user create. The API never returns it.
- `id_token_signed_response_alg` (`ES256` or `RS256`) on OAuth clients and the
  user-management settings, plus the new error catalogue entries.

### Changed

- `var_dump()` and `print_r()` of a model list only its field names, never the
  values.
- New error codes: `saml_authn_statement_missing`,
  `saml_subject_confirmation_missing`, `saml_encrypted_nameid_unsupported`,
  `method_not_allowed` and `unsupported_media_type`.

### Deprecated

- `BillingPlan` `checkout_open`: always true; paid checkout can no longer be
  paused.

### Documentation

- Billing operation docs name the payment gateway generically.

## 0.0.4 (2026-12-02)

Documentation and packaging only: the Packagist README no longer has the
pre-release install-from-source section. No API or behaviour changes.
