# FlowIQ Technologies — Third-Party Dependency & Licensing Inventory

This inventory tracks all production and build-time dependencies, self-hosted fonts, and referenced external platforms for **FlowIQ Technologies**.

## 1. Installed Production & Frontend Dependencies

| Software Name | Configured / Installed Version | License | Official Source | Commercial Usage Conditions | Attribution Requirements |
| :--- | :--- | :--- | :--- | :--- | :--- |
| **Laravel Framework** (`laravel/framework`) | `^12.0` (`12.74.0`) | MIT | https://github.com/laravel/framework | Unrestricted commercial use permitted. | Retain copyright notice in `vendor/` and licensing documentation. |
| **Three.js** (`three`) | `^0.187.0` | MIT | https://github.com/mrdoob/three.js | Unrestricted commercial use permitted. | Retain MIT copyright notice in source/licensing documentation. |
| **GSAP** (`gsap`) | `^3.15.1` | **GSAP Standard "No Charge" License (Webflow 100% Free Commercial Terms)** | https://gsap.com/standard-license | Free for commercial websites, client projects, and SaaS applications, provided GSAP is not redistributed inside a competing visual no-code web/animation builder tool. | Retain copyright headers; reference in Software Licensing notices. |
| **Lucide Icons** (`lucide`) | `^1.81.0` | ISC | https://github.com/lucide-icons/lucide | Unrestricted commercial use permitted. | Retain ISC copyright notice in Software Licensing documentation. |
| **Tailwind CSS** (`tailwindcss` & `@tailwindcss/vite`) | `^4.0.0` (`4.3.5`) | MIT | https://github.com/tailwindlabs/tailwindcss | Unrestricted commercial use permitted. | Retain MIT copyright notice. |
| **Space Grotesk Variable** (`@fontsource-variable/space-grotesk`) | `^5.3.0` | SIL Open Font License 1.1 (`OFL-1.1`) | https://github.com/floriankarsten/space-grotesk | Free for commercial bundling and web embedding; font files may not be sold standalone. | Retain copyright and OFL-1.1 text (`/public/fonts/OFL-LICENSES.txt`). |
| **Inter Variable** (`@fontsource-variable/inter`) | `^5.3.0` | SIL Open Font License 1.1 (`OFL-1.1`) | https://github.com/rsms/inter | Free for commercial bundling and web embedding; font files may not be sold standalone. | Retain copyright and OFL-1.1 text (`/public/fonts/OFL-LICENSES.txt`). |
| **Vite & Laravel Vite Plugin** | `^7.0.7` / `^2.0.0` | MIT | https://github.com/vitejs/vite | Build-time bundler; commercial use permitted. | None in compiled output. |

> **Bundle Hygiene Note**: `axios` (`^1.11.0`, MIT) remains in `devDependencies` from Laravel's default scaffold but is intentionally excluded from `resources/js/app.js` because all public preview forms are strictly non-transmitting.

---

## 2. External Ecosystem Platforms & Pre-Launch Commercial Verification Items

The following items require commercial/legal verification prior to launching live customer SaaS products (post-website):

| Platform / API | License / Terms | Commercial Verification Requirement Before Product Launch |
| :--- | :--- | :--- |
| **n8n** | **Sustainable Use License (SUL)** (Fair-Code) | Permitted for internal company automation and consulting where the end-client self-hosts their own instance. **Restriction**: Cannot be hosted as a multi-tenant managed service or embedded inside a paid commercial product for external users without a separate commercial n8n Embed/Enterprise agreement. |
| **Official WhatsApp Business Platform (Meta)** | Meta WhatsApp Business Terms & Messaging Policy | Requires Meta Business Verification, approved Cloud API or Business Solution Provider (BSP) onboarding, customer opt-in records, and approved message templates. Unofficial browser-scraping bots are strictly prohibited. |
| **OpenAI & Google Gemini APIs** | Paid Commercial API Terms | Customer deployments must use paid commercial API tiers (where API payloads are not used to train foundation models) and align with client data-residency and DPDP/GDPR agreements. |
| **Playwright** | Apache-2.0 | Open-source browser automation library; when used for client RPA, automated workflows must respect target systems' authorized access terms and never bypass access controls or CAPTCHAs. |
