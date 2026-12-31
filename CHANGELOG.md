# Changelog

All notable changes to the `ohauthcat/ohauthcat-php` package are recorded here.
The package follows [Semantic Versioning](https://semver.org/).

## 1.0.3 (2026-12-31)

### Fixed

- An ID of `.` or `..` is refused with `request_invalid` before anything is sent, like an empty ID.
  Before, such an ID could address the parent resource.

## 1.0.1 (2026-12-31)

### Fixed

- Events whose data holds an empty (`null`) value, such as `user.created` for a user without an
  external ID, no longer fail with "The response does not match the API schema".

## 1.0.0 (2026-12-28)

### Removed

- 31 error codes that only our own internal tools use. The public API never sends them, so
  no program can have received one.
- `Standby`, `Route` and the methods marked `@internal` are not part of the public API and can change
  in any version. That includes the constructors of the results, such as `PasskeySession`.

### Added

- The answer of a sign-in names it: `getSignInId()`. An `sso.logout` event lists the ended
  sign-ins in `sign_in_ids`, so you can end exactly those sessions.
- Sign-ins can have the new result `cancelled`, which is not a failure.
- Directories of the provider `csv`: upload tokens, SFTP keys, the column mapping with a
  preview, and confirming or rejecting a file that would remove many people.
- Changing a log stream in place.
- 27 new error codes, among them the ones of these operations.

### Changed

- A wrong or missing setting is an `OhAuthCatException` with the code `configuration_invalid`: in the constructor of the
  client, and in a call that needs a client ID or a secret API key the client doesn't have. The
  constructor threw an `InvalidArgumentException`, and those calls had the code `request_invalid`.
- `exchangeTrustedTokenForAccess()` without an access token in the answer has the code `response_invalid`; it was
  `access_token_missing`.
- Auto-pagination that can't go on has the code `pagination_invalid`, and more pages than the limit
  of the client `pagination_limit`; both were `invalid_pagination`. An operation that doesn't exist
  or has no pages, and a `before` cursor, have the code `request_invalid`; they were
  `unknown_operation` and `invalid_pagination`.
- Every error that the SDK itself makes has a documentation link, network errors and unreadable
  answers included.
- `var_dump()` and `print_r()` of the client, a `PasskeySession` or a `TrustedTokenAccess` no
  longer show the API key or the tokens.
- An answer with a token of another type than `Bearer` is refused. `Bearer` is accepted in upper
  or lower case, as OAuth 2.0 asks.
- Network errors and HTTP 520, 522 and 524 are now retried on the primary hosts
  with default settings. Before, these retries ran only with `standby: false`.
- The client switches to the standby hosts only after they answer a health
  check. A standby that does not resolve or answer never receives a request,
  uses up a retry or replaces the primary's error. If it stops answering after a
  switch, the request goes back to the primary.
- `timeout` now limits the whole call, retries and waits included. Before, every
  try had its own timeout. A `Retry-After` that does not fit ends the call with
  `request_timeout`.

## 0.0.5 (2026-12-17)

Follows the current API.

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
