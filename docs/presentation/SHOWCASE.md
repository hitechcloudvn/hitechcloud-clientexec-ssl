<p align="center"><img src="images/banner-en.png" alt="HiTechCloud SSL Certificates for ClientExec"></p>

# HiTechCloud SSL Certificates for ClientExec: showcase

**English** · [Tiếng Việt](SHOWCASE.vi.md) · [Back to README](../../README.md)

ClientExec server plugin that sells HiTechCloud SSL Certificates from your own store.

Download: [PowerPoint](hitechcloud-clientexec-ssl-en.pptx) · [PDF](hitechcloud-clientexec-ssl-en.pdf)

## Certificates sold, renewed and billed in one place

| Before | With this project |
| --- | --- |
| Certificates are ordered by hand and renewals are forgotten | Create places the order and pays it from your credit |
| A failed payment can turn into a second order | The service ID is stored first; PayUpstreamInvoice settles it later |
| Trying a new integration means paying for real services | A yes/no switch sends every call to the OTE sandbox |

## What the ClientExec plugin does

<img src="images/features-en.png" alt="Create from ClientExec; What you can sell; Renewal by action; Pay an open invoice; Explicit suspension; Upgrade and delete">

## From paid invoice to a certificate order

<img src="images/flow-en.png" alt="Create → Order and store ID → Credit payment → Later renewals">

## What the plugin is made of

| Part | What it does |
| --- | --- |
| PluginHitechcloudssl.php | Plugin class of the SSL Certificates group |
| Server settings | Encrypted API token, OTE sandbox switch, pay with credit, test connection |
| Package settings | HiTechCloud product id, billing cycle, config options JSON, suspension mode |
| hitechcloud-clientexec-core | BaseServerPlugin with all the logic, bundled in vendor/ |

## Install on ClientExec

1. Extract the release zip into plugins/server/
2. Add a server with this plugin, token and OTE sandbox on
3. Set the HiTechCloud product id and cycle in each product

```bash
cd /path/to/clientexec
unzip hitechcloud-clientexec-ssl-vX.Y.Z.zip \
  -d plugins/server/

# Settings > Products > Servers > add server
#   plugin: HiTechCloud SSL Certificates
#   API token: hbuat_...
#   OTE sandbox: yes
```

## Check these before you sell

- **Not run in a real ClientExec yet.** No licence was available. API calls ran on OTE; the ClientExec side has unit tests with stubs. Try staging first
- **Renewal is not automatic.** ClientExec has no renewal hook for server plugins: run RenewUpstream or automate it
- **No product import.** Products are created by hand: ClientExec documents no API for that. Needs ClientExec 6.x and PHP 8.1+
- **Issuance happens on the portal.** The CSR and domain validation are handled on my.hitechcloud.vn after the order

## Deck preview

[<img src="images/deck-en.png" alt="Deck preview">](hitechcloud-clientexec-ssl-en.pdf)
