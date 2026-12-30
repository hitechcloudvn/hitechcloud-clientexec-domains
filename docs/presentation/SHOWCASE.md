<p align="center"><img src="images/banner-en.png" alt="HiTechCloud Domain Registrar for ClientExec"></p>

# HiTechCloud Domain Registrar for ClientExec: showcase

**English** · [Tiếng Việt](SHOWCASE.vi.md) · [Back to README](../../README.md)

ClientExec registrar plugin that sells .vn and international domains.

Download: [PowerPoint](hitechcloud-clientexec-domains-en.pptx) · [PDF](hitechcloud-clientexec-domains-en.pdf)

## One registrar for .vn and .com

| Before | With this project |
| --- | --- |
| Domain orders are repeated by hand in the supplier portal | Register orders the name and pays it from your credit |
| Existing domains are missing in ClientExec | fetchDomains lists the domains of your account for import |
| Unsupported actions fail silently | Delete, TLD prices and DNS answer with a clear error |

## What the registrar plugin does

<img src="images/features-en.png" alt="Domain check; Register and transfer; Renewal; Nameservers and lock; Contacts and EPP code; Domain import">

## From order to registered domain

<img src="images/flow-en.png" alt="Register → Contact and lookup → Order → Payment">

## What the plugin is made of

| Part | What it does |
| --- | --- |
| hitechcloud/PluginHitechcloud.php | Registrar class that ClientExec loads |
| BaseRegistrarPlugin (core) | All registrar logic, bundled in vendor/ |
| Plugin settings | API token, OTE sandbox switch, pay with credit |

## Install on ClientExec

1. Extract the release zip into plugins/registrars/
2. Set token and OTE sandbox under Plugins, Registrars
3. Assign the registrar to your TLDs

```bash
cd /path/to/clientexec
unzip hitechcloud-clientexec-domains-vX.Y.Z.zip \
  -d plugins/registrars/

# Settings > Plugins > Registrars > HiTechCloud
#   API token: hbuat_...
#   OTE sandbox: yes
```

## Status and limits

- **Not run in a real ClientExec yet.** No licence was available. API calls ran on OTE, the ClientExec side has unit tests with stubs. Try staging first
- **Cancel only stops renewal.** Cancel turns auto-renew off; the domain stays until it expires
- **Prices are set by hand.** The plugin does not return TLD prices. Needs ClientExec 6.x and PHP 8.1+

## Deck preview

[<img src="images/deck-en.png" alt="Deck preview">](hitechcloud-clientexec-domains-en.pdf)
