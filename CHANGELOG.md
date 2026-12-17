# Changelog

All notable changes to `ssl-certificate` will be documented in this file

## 2.8.2 - 2026-12-17

### What changed

- Match equivalent IPv6 addresses in certificate subject alternative names, including compressed, expanded, mixed-case and bracketed URL forms, by @codemaster844 in https://github.com/spatie/ssl-certificate/pull/204.
- Keep hostname and IPv4 matching unchanged. Brackets are removed only around valid IPv6 addresses, and IPv4-mapped IPv6 addresses remain distinct from IPv4 addresses.
- Add regression coverage for mismatched addresses, partial matches and URL host boundaries through both `appliesToUrl()` and `isValid()`.

**Full changelog**: https://github.com/spatie/ssl-certificate/compare/2.8.1...2.8.2

## 2.8.1 - 2026-12-16

### What changed

- Fix internationalized domain names by converting only the URL host to ASCII, by @mokshupadhyay in https://github.com/spatie/ssl-certificate/pull/203. URLs such as `https://münchen.de/path` now use the correct `xn--mnchen-3ya.de` host.
- Normalize hosts in long URLs while preserving custom ports, IPv6 literals, and hosts that cannot be converted.
- Expand URL regression tests and restore Carbon 2 compatibility CI with CI-only exceptions for three known advisories. Consumer dependency settings remain unchanged.

**Full changelog**: https://github.com/spatie/ssl-certificate/compare/2.8.0...2.8.1

## 2.8.0 - 2026-11-30

### What changed

- Add `Downloader::withCaPath(?string $caPath): self` to verify certificates using a hashed CA certificate directory, by @mattiasgeniar in https://github.com/spatie/ssl-certificate/pull/202.
- The option can be combined with `withCaFile()`. Leaving it unset, or calling `withCaPath(null)`, preserves the existing default trust behavior.

**Full changelog**: https://github.com/spatie/ssl-certificate/compare/2.7.1...2.8.0

## 2.7.1 - 2026-11-23

### What's Changed

* Test on PHP 8.6 alongside PHP 8.5 by @freekmurze in https://github.com/spatie/ssl-certificate/pull/200
* Add withCaFile to verify the peer against a custom CA bundle by @mattiasgeniar in https://github.com/spatie/ssl-certificate/pull/201

**Full Changelog**: https://github.com/spatie/ssl-certificate/compare/2.7.0...2.7.1

## 2.7.0 - 2026-06-05

### What's Changed

* Update test case files & README.md  by @JoeHorn in https://github.com/spatie/ssl-certificate/pull/195
* Update issue template by @AlexVanderbist in https://github.com/spatie/ssl-certificate/pull/198
* Add getSubjectOrganization and modernise the tooling by @freekmurze in https://github.com/spatie/ssl-certificate/pull/199

### New Contributors

* @AlexVanderbist made their first contribution in https://github.com/spatie/ssl-certificate/pull/198

**Full Changelog**: https://github.com/spatie/ssl-certificate/compare/2.6.10...2.7.0

## 2.6.10 - 2025-04-25

### What's Changed

* A wildcard certificate does not cover the root domain by @styxit in https://github.com/spatie/ssl-certificate/pull/194

### New Contributors

* @styxit made their first contribution in https://github.com/spatie/ssl-certificate/pull/194

**Full Changelog**: https://github.com/spatie/ssl-certificate/compare/2.6.9...2.6.10

## 2.6.9 - 2025-01-31

### What's Changed

* Fix PHP 8.4 implicitly marking parameter deprecation by @jdecool in https://github.com/spatie/ssl-certificate/pull/193

### New Contributors

* @jdecool made their first contribution in https://github.com/spatie/ssl-certificate/pull/193

**Full Changelog**: https://github.com/spatie/ssl-certificate/compare/2.6.8...2.6.9

## 2.6.8 - 2024-09-20

### What's Changed

* Implicit conversion from float to int Warning by @cord in https://github.com/spatie/ssl-certificate/pull/192

### New Contributors

* @cord made their first contribution in https://github.com/spatie/ssl-certificate/pull/192

**Full Changelog**: https://github.com/spatie/ssl-certificate/compare/2.6.7...2.6.8

## 2.6.7 - 2024-06-28

### What's Changed

* Base64 encode serialized publicKeyDetail by @jszobody in https://github.com/spatie/ssl-certificate/pull/190

### New Contributors

* @jszobody made their first contribution in https://github.com/spatie/ssl-certificate/pull/190

**Full Changelog**: https://github.com/spatie/ssl-certificate/compare/2.6.6...2.6.7

## 2.6.6 - 2024-06-07

### What's Changed

* Update README.md by @JoeHorn in https://github.com/spatie/ssl-certificate/pull/188
* Make days diff negative when using Carbon v2 by @kylekatarnls in https://github.com/spatie/ssl-certificate/pull/189

### New Contributors

* @kylekatarnls made their first contribution in https://github.com/spatie/ssl-certificate/pull/189

**Full Changelog**: https://github.com/spatie/ssl-certificate/compare/2.6.5...2.6.6

## 2.6.5 - 2024-03-25

### What's Changed

* Add PHP 8.3 on test by @lloricode in https://github.com/spatie/ssl-certificate/pull/186
* Fix deprecated calls in test by @lloricode in https://github.com/spatie/ssl-certificate/pull/187
* Allow Carbon v3 by @lloricode in https://github.com/spatie/ssl-certificate/pull/185

### New Contributors

* @lloricode made their first contribution in https://github.com/spatie/ssl-certificate/pull/186

**Full Changelog**: https://github.com/spatie/ssl-certificate/compare/2.6.4...2.6.5

## 2.6.4 - 2024-02-20

- fix errors

## 2.6.3 - 2024-02-17

### What's Changed

* Suppress `stream_socket_client` warnings by @mbardelmeijer in https://github.com/spatie/ssl-certificate/pull/184

### New Contributors

* @mbardelmeijer made their first contribution in https://github.com/spatie/ssl-certificate/pull/184

**Full Changelog**: https://github.com/spatie/ssl-certificate/compare/2.6.2...2.6.3

## 2.6.2 - 2023-10-17

### What's Changed

- Use stream_socket_client() exception for better message by @rudiedirkx in https://github.com/spatie/ssl-certificate/pull/183

**Full Changelog**: https://github.com/spatie/ssl-certificate/compare/2.6.1...2.6.2

## 2.6.1 - 2023-09-29

- improve bc

## 2.6.0 - 2023-09-04

### What's Changed

- Introduce SslCertificate::getPublicKeyAlgorithm() and SslCertificate::getPublicKeySize() by @JoeHorn in https://github.com/spatie/ssl-certificate/pull/182

**Full Changelog**: https://github.com/spatie/ssl-certificate/compare/2.5.0...2.6.0

## 2.5.0 - 2023-08-10

### What's Changed

- Display connecting port in error message by @JoeHorn in https://github.com/spatie/ssl-certificate/pull/181

### New Contributors

- @JoeHorn made their first contribution in https://github.com/spatie/ssl-certificate/pull/181

**Full Changelog**: https://github.com/spatie/ssl-certificate/compare/2.4.1...2.5.0

## 2.4.1 - 2023-08-07

### What's Changed

- Missing type by @roquie in https://github.com/spatie/ssl-certificate/pull/178
- Convert all tests to pest by @alexmanase in https://github.com/spatie/ssl-certificate/pull/180

### New Contributors

- @roquie made their first contribution in https://github.com/spatie/ssl-certificate/pull/178
- @alexmanase made their first contribution in https://github.com/spatie/ssl-certificate/pull/180

**Full Changelog**: https://github.com/spatie/ssl-certificate/compare/2.4.0...2.4.1

## 2.4.0 - 2022-10-28

### What's Changed

- add the ability to load from file a DER based certificate by @marco-introini in https://github.com/spatie/ssl-certificate/pull/177

### New Contributors

- @marco-introini made their first contribution in https://github.com/spatie/ssl-certificate/pull/177

**Full Changelog**: https://github.com/spatie/ssl-certificate/compare/2.3.0...2.4.0

## 2.3.0 - 2022-09-07

### What's Changed

- Add getSerialNumber() by @hexathos in https://github.com/spatie/ssl-certificate/pull/176

### New Contributors

- @hexathos made their first contribution in https://github.com/spatie/ssl-certificate/pull/176

**Full Changelog**: https://github.com/spatie/ssl-certificate/compare/2.2.0...2.3.0

## 2.2.0 - 2022-06-16

### What's Changed

- Update .gitattributes by @angeljqv in https://github.com/spatie/ssl-certificate/pull/171
- add IPv6 Support by @LordSimal in https://github.com/spatie/ssl-certificate/pull/174

### New Contributors

- @angeljqv made their first contribution in https://github.com/spatie/ssl-certificate/pull/171
- @LordSimal made their first contribution in https://github.com/spatie/ssl-certificate/pull/174

**Full Changelog**: https://github.com/spatie/ssl-certificate/compare/2.1.3...2.2.0

## 2.1.3 - 2022-06-06

### What's Changed

- Keep original unknown error message by @rudiedirkx in https://github.com/spatie/ssl-certificate/pull/170

### New Contributors

- @rudiedirkx made their first contribution in https://github.com/spatie/ssl-certificate/pull/170

**Full Changelog**: https://github.com/spatie/ssl-certificate/compare/2.1.2...2.1.3

## 2.1.2 - 2021-11-17

- Make compatible with PHP 8.2

**Full Changelog**: https://github.com/spatie/ssl-certificate/compare/2.1.1...2.1.2

## 2.1.1 - 2021-10-03

- improve URL validation

## 2.1.0 - 2021-08-10

- add `toArray` and `createFromArray`

## 2.0.3 - 2021-07-08

- add support for custom ports (#143)

## 2.0.2 - 2021-07-04

- support spatie/macroable v2(#142)

## 2.0.1 - 2021-03-30

- fix edge case when using serialized certificates

## 2.0.0 - 2021-03-30

- require PHP 8+
- drop support for PHP 7.x
- use PHP 8 syntax where possible

## 1.22.1 - 2021-02-15

- fix `getOrganization` method which always returned an empty result (#139)

## 1.22.0 - 2020-11-09

- allow set followLocation to be set to zero, ignoring redirect (#134)

## 1.21.1 - 2020-11-04

- add support for PHP 8.0
- drop support for PHP 7.3 and below

## 1.21.0 - 2020-10-19

- add option to disable certificate validation in createForHostName (#132)

## 1.20.0 - 2020-10-07

- add `withSocketContextOptions`

## 1.19.1 - 2020-04-01

- `createFromFile` static method bugfix #127

## 1.19.0 - 2020-03-21

- add lifespan in days

## 1.18.0 - 2020-03-18

- get details from a certificate from string (#123)

## 1.17.2 - 2020-01-26

- throw exception instead of displaying warning when download fails

## 1.17.1 - 2020-01-26

- add missing exception for invalid IP address (#121)

## 1.17.0 - 2020-01-26

- add function to get certificate for hostname from IP address (#119)

## 1.16.1 - 2019-11-18

- set SSL option param 'peer_name' with hostname value (#113)

## 1.16.0 - 2019-09-30

- expose the remote address that served the certificates in the downloader (#110)

## 1.15.0 - 2019-07-22

- internals cleanup
- drop support for PHP 7.1 and below

## 1.14.1 - 2019-07-22

- add check for missing 'INTL_IDNA_VARIANT_UTS46' constant

## 1.14.0 - 2019-07-04

- add fingerprint sha256

## 1.13.1 - 2019-05-23

- Fix SSL check for IP addresses that serve a valid SSL, i.e. 1.1.1.1

## 1.13.0 - 2019-02-19

- add specific exceptions

## 1.12.11 - 2018-12-06

- add support for detecting pre-certificates

## 1.12.10 - 2018-12-03

- take into account that IDN functions in PHP are limited to 61 characters

## 1.12.9 - 2018-10-18

- allow Carbon v2

## 1.12.8 - 2018-06-24

- `idn_to_ascii` is not required anymore

## 1.12.7 - 2018-05-11

- use port 443 by default

## 1.12.6 - 2018-04-30

- normalize all hostnames to lowercase when checking validity

## 1.12.5 - 2018-04-24

- fix `appliesToUrl`

## 1.12.4 - 2018-03-02

- add `ext-intl` dep to `composer.json`

## 1.12.3 - 2018-02-26

- convert IDN to ASCII before attempting to validate

## 1.12.2 - 2018-02-05

- fix bug where wildcard matching could be wrong

## 1.12.1 - 2018-02-02

- close socket connection in `Downloader::fetchCertificates()`

## 1.12.0 - 2017-12-28

- add `getFingerprint()`

## 1.11.7 - 2017-11-08

- fixes for `containsDomain`: add literal and wildcard match for domains

## 1.11.6 - 2017-11-01

- fix `getDomains`

## 1.11.5 - 2017-10-30

- fix `getDomains`

## 1.11.4 - 2017-10-30

- fix `getDomain`

## 1.11.3 - 2017-10-25

- fix keys of array with all domain names

## 1.11.2 - 2017-10-25

- only return unique domain names

## 1.11.1 - 2017-10-23

- fix dependencies

## 1.11.0 - 2017-09-16

- make `SslCertificate` macroable

## 1.10.0 - 2017-09-15

- add `containsDomain`

## 1.9.1 - 2017-09-04

- avoid error when issuer is empty

## 1.9.0 - 2017-08-25

- add `usesSha1Hash`

## 1.8.0 - 2017-08-25

- add `isSelfSigned`

## 1.7.0 - 2017-08-25

- add `getDaysUntilExpirationDate`

## 1.6.0 - 2017-08-23

- add `getDomains`

## 1.5.0 - 2017-08-11

- add `withVerifyPeer` and `withVerifyPeerName` methods on Downloader.
- add `getRawCertificateFieldsJson`, `getHash` and `__toString` methods on `SslCertificate`
- fixes bug where a peer certificate appears twice in a chain

## 1.4.0 - 2017-08-10

- add `getCertificates`, `usingSni`, `withFullChain` methods on Downloader.

## 1.3.2 - 2017-07-18

- fix wildcard matching

## 1.3.1 - 2017-03-08

- fix `isValidUntil`

## 1.3.0 - 2016-12-17

- add fluent interface to download certificates

## 1.2.1 - 2016-11-15

- lower required version of Carbon

## 1.2.0 - 2016-08-20

- added `getSignatureAlgorithm`

## 1.1.0 - 2016-07-29

- added `isValidUntil`

## 1.0.0 - 2016-07-28

- initial release
