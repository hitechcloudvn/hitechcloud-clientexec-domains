<p align="center"><img src="docs/presentation/images/banner-en.png" alt="HiTechCloud Domain Registrar for ClientExec: ClientExec registrar plugin that sells .vn and international domains"></p>

# HiTechCloud Domain Registrar for ClientExec

**English** · [Tiếng Việt](README.vi.md)

ClientExec registrar plugin **HiTechCloud**. It checks, registers, transfers and renews domains on your [my.hitechcloud.vn](https://my.hitechcloud.vn) reseller account through the public User API, and can import the domains you already hold there. The logic is in [hitechcloud-clientexec-core](https://github.com/hitechcloudvn/hitechcloud-clientexec-core), bundled in the release zip.

**Showcase**: [features, flow, components](docs/presentation/SHOWCASE.md) · **Overview deck**: [PowerPoint](docs/presentation/hitechcloud-clientexec-domains-en.pptx), [PDF](docs/presentation/hitechcloud-clientexec-domains-en.pdf)

<p align="center"><img src="docs/presentation/images/features-en.png" alt="What the registrar plugin does: Domain check; Register and transfer; Renewal; Nameservers and lock; Contacts and EPP code; Domain import"></p>

## How it works

<p align="center"><img src="docs/presentation/images/flow-en.png" alt="Register → Contact and lookup → Order → Payment"></p>

## Requirements

ClientExec 6.x, PHP 8.1+, a my.hitechcloud.vn account with a personal access token (`hbuat_…`) and enough account credit.

## Install

1. Download `hitechcloud-clientexec-domains-vX.Y.Z.zip` from [Releases](https://github.com/hitechcloudvn/hitechcloud-clientexec-domains/releases) and extract it into `plugins/registrars/` (you get `plugins/registrars/hitechcloud/` with dependencies in `vendor/`).
2. Settings → Plugins → Registrars → **HiTechCloud**: token, OTE sandbox first, pay with credit. Assign it to your TLDs.

## Function mapping

| ClientExec | HiTechCloud User API |
|---|---|
| checkDomain | `POST /domain/lookup` |
| Register / DomainTransferWithPopup | Optional registrant contact `POST /contact`, `POST /domain/lookup`, `POST /domain/order` (register / transfer + EPP), `POST /invoice/{id}/credit` |
| Renew | `POST /domain/{id}/renew` + credit payment |
| get/setNameServers | `GET` / `PUT /domain/{id}/ns` |
| get/setRegistrarLock | `GET` / `PUT /domain/{id}/reglock` |
| get/setContactInformation | `GET` / `PUT /domain/{id}/contact` |
| SendTransferKey | Shows the EPP code from `GET /domain/{id}/epp` |
| getGeneralInfo, fetchDomains (import) | `GET /domain/{id}`, `GET /domain` |
| Cancel | Turns auto-renew off |
| Delete, getTLDsAndPrices, DNS | Not offered → clear error |

## Limitations

Operations the User API does not offer **fail with a clear error** instead of pretending to succeed. The upstream service is billed to your HiTechCloud account when it is created.

## Tested

This plugin was **not** run inside a real ClientExec installation: ClientExec is commercial software and no licence was available for testing. What was verified: the HiTechCloud calls it makes, run on OTE (27/12/2026, sandbox account): domain lookup, register .vn with a registrant contact + credit payment, nameservers, lock, EPP code, renewal + credit payment; the ClientExec glue is covered by unit tests with ClientExec stubbed and a mock HTTP handler, in CI. Please try it on a staging ClientExec with the OTE sandbox first.

## License

MIT

## Project documents

[License](LICENSE) · [Security policy](SECURITY.md) · [Contributing](CONTRIBUTING.md) · [Code of conduct](CODE_OF_CONDUCT.md) · [Support](SUPPORT.md) · [Changelog](CHANGELOG.md)
