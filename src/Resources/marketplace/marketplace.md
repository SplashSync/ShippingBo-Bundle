# ShippingBo Marketplace — Splash Sync Application

Source data for the ShippingBo developer dashboard, ready to copy / paste.

- Dashboard: https://dev.shippingbo.com/applications/1278
- Validation checklist: https://developer.shippingbo.com/#doc/public-use
- Application ID: `1278`

---

## Settings tab

### Redirect URI *

> Space separated, **ONE single line** (otherwise ShippingBo rejects it).
> Dev tunnel = Cloudflare `shippingbo-dev.badpixxel.com` (replaces the old ngrok
> `lemur-touching-anchovy.ngrok-free.app`).

```text
https://shippingbo-dev.badpixxel.com/ws/shippingbo https://shippingbo-dev.badpixxel.com/ws/3.0@shippingbo https://app.splashsync.com/ws/shippingbo https://eu-01.splashsync.com/ws/shippingbo https://eu-02.splashsync.com/ws/shippingbo https://eu-03.splashsync.com/ws/shippingbo https://eu-04.splashsync.com/ws/shippingbo https://eu-99.splashsync.com/ws/shippingbo
```

### Scopes *

```text
Order, Product, Stock, Supply Capsule, Webhook
```

### Description *

```text
Connect your Splash Sync ecosystem with ShippingBo and synchronize Orders, Products, Stocks and Receptions.
```

### Revoke connection URL

> Validation rule: "support of the revocation webhook is mandatory".
> **Not implemented in the connector yet** — leave empty until we have an endpoint.

```text

```

### Service redirection URL

> Optional. Page where ShippingBo sends the user to "open" the service.

```text
https://www.splashsync.com/integrations/shippingbo
```

### Logo personnalisé *

> PNG mandatory. Splash Sync logo, not the ShippingBo one.
> Available source: `Sf-Splash-Server/public/bundles/splash/splash-logo.png` (1491 × 400, RGBA).
> A square version is probably better for the marketplace tiles (to be prepared).

### Liste blanche IP des jetons

> Leave empty (all IPs allowed): tokens are requested from every Splash node.

---

## Information tab — Details

### Est-ce que votre application propose Shippingbo comme un service payant ?

```text
Oui — the connector requires a Splash Sync subscription (Premium account).
```

### Description en français *

```text
Splash Sync connecte ShippingBo à vos autres applications : boutiques e-commerce, marketplaces, ERP et logiciels de gestion. Les commandes clients sont envoyées automatiquement vers ShippingBo pour préparation, puis leur statut et leur suivi colis reviennent en temps réel vers vos autres outils grâce aux webhooks. Le connecteur synchronise aussi le catalogue produits, les stocks et les commandes fournisseur (réapprovisionnements). Aucun module à installer : la connexion se fait en quelques clics depuis votre compte Splash Sync.
```

### Description en anglais *

```text
Splash Sync connects ShippingBo with your other applications: e-commerce stores, marketplaces, ERPs and back-office software. Customer orders are automatically sent to ShippingBo for fulfilment, then their status and parcel tracking flow back to your other tools in real time thanks to webhooks. The connector also synchronizes your product catalog, stocks and supplier orders (replenishments). Nothing to install: connect your account in a few clicks from your Splash Sync dashboard.
```

### URL du site web *

```text
https://www.splashsync.com/integrations/shippingbo
```

### URL du support *

```text
https://www.splashsync.com/contact
```

### URL des CGU *

```text
https://www.splashsync.com/legal/terms-of-service
```

### URL de la politique de confidentialité *

```text
https://www.splashsync.com/legal/privacy
```

### URL de la politique de gestion des données *

> No dedicated page: the privacy policy is the "User Data Privacy Policy".

```text
https://www.splashsync.com/legal/privacy
```

### URL de la page de statut

> Optional (recommended). No public status page known — leave empty.

```text

```

### Contact technique *

```text
contact@splashsync.com
```

### Contact marketing *

```text
contact@splashsync.com
```

---

## Before "Soumettre à validation"

From the ShippingBo validation checklist:

- [ ] Name matches `^[A-Z][a-zA-Z0-9 ]*$` — `Splash Sync` ✔
- [ ] PNG logo uploaded
- [ ] FR + EN descriptions, no unjustified superlatives
- [ ] Website, support, terms & privacy links filled
- [ ] Paid service question answered
- [ ] Technical & marketing contacts filled
- [ ] At least one functional API call per scope (Order, Product, Stock, Supply Capsule, Webhook)
- [ ] Webhooks preferred over polling ✔
- [ ] **Revocation webhook supported** — to do
- [ ] Working OAuth 2.0 authentication ✔ (3.0 branch)
