# Jum-Pawn-It — Promotional Campaign Landing Page

A high-converting, multi-location promotional landing page built for **Jum-Pawn-It (Jewelry and Loan)** using **Astro**, **Tailwind CSS**, and **Alpine.js**, backed by a lightweight server-side **PHP** lead-capture endpoint (`public/api/subscribe.php`) and a unified **Web Google Tag Manager (GTM)** attribution stack.

Designed for fast static deployment on cPanel and rapid cloning across seasonal or event-specific subdomains (e.g., `campaign.jumpawnit.com`, `nye.jumpawnit.com`).

---

## Tech Stack

* **Frontend Framework:** [Astro](https://astro.build/) (Static Site Generation outputting to `./dist/`)
* **Styling:** [Tailwind CSS](https://tailwindcss.com/)
* **Client-Side Interactivity:** [Alpine.js](https://alpinejs.dev/) (form state, validation, tier filtering, and `dataLayer` event triggers)
* **Backend Lead Capture:** PHP 8+ (`public/api/subscribe.php`) integrating directly with the **Mailercloud REST API** (`/v1/contacts/upsert`)
* **Tag Orchestration & Attribution:** Web Google Tag Manager (GA4, Google Ads Conversion Tracking + Enhanced Conversions, Reddit Pixel + Advanced Matching, GroundTruth Pixel)

---

## Project Structure

```text
/
├── public/
│   ├── api/
│   │   └── subscribe.php           # Server-side Mailercloud contact upsert handler
│   ├── images/                     # Static promotional assets & store photography
│   └── favicon.svg
├── src/
│   ├── components/
│   │   ├── Calendar.astro          # Interactive promotional schedule / tier filter grid
│   │   ├── StoreLocations.astro    # Multi-store directory (directions & click-to-call hooks)
│   │   └── VipSignup.astro         # VIP lead form with E.164 phone normalization & GTM push
│   ├── layouts/
│   │   └── Layout.astro            # Document shell, SEO/OG metadata, canonical URL, GTM container
│   ├── pages/
│   │   └── index.astro             # Primary promotional landing page
│   └── styles/
│       └── global.css              # Tailwind CSS entry point and custom design tokens
├── astro.config.mjs                # Astro build configuration
├── package.json
└── README.md