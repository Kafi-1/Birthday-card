# BirthdayBox — GitHub Pages setup

Files: `index.html` (home + QR), `card.html` (card maker + player), `config.js` (settings).

## 1. imgbb key (ছবির জন্য)
1. https://api.imgbb.com/ → "Get API key" (free).
2. `config.js` খুলে `imgbbKey: ''` এর ভেতরে key বসান, save/commit করুন.
3. এই প্যাকেজে key আগে থেকেই `config.js`-এ বসানো আছে (browser-এ দেখা যায়, তাই free key রাখুন)।
4. key না দিলেও কাজ করে, কিন্তু ছবি লিংকের ভেতরে ঢোকে → লিংক অনেক লম্বা হয়।

## 2. GitHub Pages
Repo → Settings → Pages → Source: `Deploy from a branch` → `main` / `(root)` → Save.

## 3. Custom domain
- Settings → Pages → Custom domain-এ আপনার domain লিখে Save (repo-তে `CNAME` ফাইল তৈরি হবে)।
- Domain provider-এ DNS: subdomain হলে `CNAME` → `<username>.github.io`; root domain হলে `A` record: 185.199.108.153 / 185.199.109.153 / 185.199.110.153 / 185.199.111.153.
- DNS check হলে "Enforce HTTPS" টিক দিন (https ছাড়া কার্ড লক/আনলক হয় না).

কার্ডের লিংক হবে `https://আপনার-domain/card.html#c=...` — মানে শেয়ার লিংক আপনার domain থেকেই বের হবে।
