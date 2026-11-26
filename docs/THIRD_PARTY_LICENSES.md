# FlowIQ Technologies — Third-Party Dependency & Licensing Inventory

This inventory tracks all production and build-time dependencies, self-hosted fonts, and referenced external platforms for **FlowIQ Technologies**.

## 1. Installed Production & Frontend Dependencies

| Software Name | Installed Version | License | Official Source | Commercial Usage Conditions | Attribution Requirements |
| :--- | :--- | :--- | :--- | :--- | :--- |
| **Laravel Framework** (`laravel/framework`) | `12.74.0` | MIT | https://github.com/laravel/framework | Unrestricted commercial use permitted. | Retain copyright notice in `vendor/` and licensing documentation. |
| **Three.js** (`three`) | `0.187.0` | MIT | https://github.com/mrdoob/three.js | Unrestricted commercial use permitted. | Retain MIT copyright notice in source/licensing documentation. |
| **GSAP** (`gsap`) | `3.15.1` | **GSAP Standard "No Charge" License (Webflow 100% Free Commercial Terms)** | https://gsap.com/standard-license | Following Webflow's acquisition of GSAP, the entire GSAP library and all bonus plugins are **100% free for commercial use** (including commercial websites, client projects, and SaaS applications), provided GSAP is not redistributed inside a competing visual no-code web/animation builder tool. | Do not strip copyright headers from GSAP files; include license reference in Software Licensing documentation. |
| **Lucide Icons** (`lucide`) | `1.81.0` | ISC | https://github.com/lucide-icons/lucide | Official vanilla JavaScript package (`lucide`). Unrestricted commercial use permitted. | Retain ISC copyright notice in Software Licensing documentation. |
| **Tailwind CSS** (`tailwindcss` & `@tailwindcss/vite`) | `4.3.5` | MIT | https://github.com/tailwindlabs/tailwindcss | Unrestricted commercial use permitted. | Retain MIT copyright notice. |
| **Space Grotesk Variable** (`@fontsource-variable/space-grotesk`) | `5.3.0` | SIL Open Font License 1.1 (`OFL-1.1`) | https://github.com/floriankarsten/space-grotesk | Free for commercial bundling and web embedding; font files may not be sold standalone by themselves. | Retain copyright (`Copyright 2020 The Space Grotesk Project Authors`) and OFL-1.1 license text (retained in `public/fonts/OFL-LICENSES.txt`). |
| **Inter Variable** (`@fontsource-variable/inter`) | `5.3.0` | SIL Open Font License 1.1 (`OFL-1.1`) | https://github.com/rsms/inter | Free for commercial bundling and web embedding; font files may not be sold standalone by themselves. | Retain copyright (`Copyright 2016 The Inter Project Authors`) and OFL-1.1 license text (retained in `public/fonts/OFL-LICENSES.txt`). |
| **Axios** (`axios`) | `1.21.1` | MIT | https://github.com/axios/axios | Unrestricted commercial use permitted. | Retain MIT copyright notice. |
| **Vite** (`vite`) | `7.3.8` | MIT | https://github.com/vitejs/vite | Build-time bundler; commercial use permitted. | None in compiled output. |
| **Laravel Vite Plugin** (`laravel-vite-plugin`) | `2.1.0` | MIT | https://github.com/laravel/vite-plugin | Build-time integration; commercial use permitted. | None in compiled output. |

## 2. External Ecosystem Platforms (Referenced Capabilities)

| Software Name | License | Official Source | Commercial Usage & Resale Restrictions |
| :--- | :--- | :--- | :--- |
| **n8n** | **Sustainable Use License (SUL)** (Fair-Code) | https://docs.n8n.io/sustainable-use-license/ | Permitted for internal company automation and consulting/implementation services where the end-client hosts and operates their own instance. **Restricted**: Cannot be hosted as a multi-tenant managed service for clients, embedded into a commercial product where external users pay for access to n8n functionality, or white-labeled without a separate commercial n8n Embed/Enterprise agreement. |
