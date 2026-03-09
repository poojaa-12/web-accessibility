## Web Accessibility Demo (WordPress + React)

This repository is a **teaching/demo project** for improving web accessibility using **Google Lighthouse** on a stack of **WordPress (PHP)** and **React**.

It contains:

- A minimal, semantic, and accessibility-focused **WordPress theme** in `theme/accessible-wp-theme`.
- A small **React demo app** in `react-app` with accessible UI patterns.
- A **Lighthouse-first workflow** you can follow to audit and improve your own projects.

---

## 1. Project Structure

- `theme/accessible-wp-theme` – WordPress theme with:
  - Semantic layout (`header`, `nav`, `main`, `footer`).
  - Clean heading hierarchy.
  - Accessible navigation and basic page templates.
- `react-app` – Standalone Vite + React app demonstrating:
  - Accessible buttons, forms, and modals.
  - Keyboard and screen-reader friendly patterns.

You can use the theme and React app together or independently.

---

## 2. Using the WordPress Theme

1. **Copy the theme into a WordPress install**
   - From this repo, copy the `theme/accessible-wp-theme` folder into your WordPress installation at:
     - `wp-content/themes/accessible-wp-theme`
2. **Activate the theme**
   - In the WordPress admin:
     - Go to **Appearance → Themes**.
     - Activate **Accessible WP Theme**.
3. **Create a few sample pages**
   - Add pages like **Home**, **About**, **Contact**, and a couple of blog posts so you have content to audit.

---

## 3. Using the React Demo App

The React app is a separate demo that shows accessible UI patterns. It does **not** require WordPress to run.

1. **Install dependencies**

   ```bash
   cd react-app
   npm install
   ```

2. **Run the dev server**

   ```bash
   npm run dev
   ```

3. **Open the app**
   - Visit the URL shown in the terminal (usually `http://localhost:5173`).
   - Interact with the example components (buttons, forms, modal) using **keyboard only** and verify behavior.

You can later integrate similar React components into your WordPress theme or plugins.

---

## 4. Lighthouse‑Based Accessibility Workflow

Use **Google Lighthouse** (in Chrome DevTools) as your main automated accessibility checker.

### 4.1 Choose key pages

For the WordPress theme and any React pages, pick 8–15 key URLs, for example:

- Home page
- Typical content page (e.g. About)
- Blog archive
- Single blog post
- Contact form page
- Any React-powered dashboard or widget view

### 4.2 Run Lighthouse

For each key URL:

1. Open the page in **Chrome**.
2. Open **DevTools → Lighthouse**.
3. Select **Accessibility** (you can uncheck the other categories).
4. Choose **Desktop** as the device.
5. Click **Analyze page load**.

Record for each page:

- URL and short description (e.g. `Home`, `Blog post`).
- **Accessibility score** (0–100).
- List of **Failed audits** (copy the issue titles).

### 4.3 Create a simple backlog

Use a spreadsheet or a document with columns like:

- `ID` – e.g. `A11Y-001`
- `Page / URL`
- `File / Component` (PHP template or React component if known)
- `Issue` (from Lighthouse failed audit)
- `Severity` – High / Medium / Low
- `Status` – Open / In progress / Fixed
- `Before score` / `After score`

Fix the most common and severe issues first (headings, landmarks, labels for forms, color contrast, focus visibility).

### 4.4 Re‑run Lighthouse after fixes

After each round of fixes:

- Re‑run Lighthouse on the same page.
- Confirm the failed audits are gone and the score improves.
- Update your backlog `Status` and `After score`.

Aim for **Accessibility ≥ 90** on all key pages.

---

## 5. Minimal Manual Checks

Lighthouse is powerful but not perfect. Pair it with two lightweight manual checks:

- **Keyboard‑only navigation**
  - Use `Tab`, `Shift+Tab`, `Enter`, `Space`, arrow keys, and `Escape` to:
    - Reach all interactive elements.
    - Avoid focus traps (especially in menus and modals).
    - See a clear, high‑contrast focus indicator.

- **Quick screen reader sanity pass**
  - On a couple of key flows, use a screen reader (e.g. VoiceOver on macOS) to confirm:
    - There is one main heading and logical heading hierarchy.
    - Regions like navigation, main content, and footer are announced.
    - Modals and important messages are announced when they appear.

---

## 6. GitHub & Contribution Notes

- This project is meant as a **starting point** for building more accessible WordPress + React experiences.
- You can:
  - Extend the WordPress theme with your own templates and components.
  - Reuse the React patterns inside your plugins or theme scripts.
  - Evolve the Lighthouse backlog into a full accessibility improvement plan for your own sites.

If you open this repository in an IDE like Cursor, you can iterate on the theme and React components while regularly running Lighthouse to validate improvements.

