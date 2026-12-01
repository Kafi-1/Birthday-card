# কী কী সমস্যা পাওয়া গেছে ও ঠিক করা হয়েছে

## Bug / problem
1. **(Critical) পুরো card page-এর JS বন্ধ ছিল** — `replace( ///g, '_')` লাইনে `//` comment হয়ে গিয়ে syntax error; কোনো button কাজ করত না।
2. **আরও ৩টা ভাঙা regex** (`https:/ / [ ^ \s ...`) — ছবি/ভয়েস/ভিডিও link validation-এ syntax error। Code formatter regex ভেঙে দিয়েছিল।
3. **ভয়েস reject হতো** — Chrome-এর `audio/webm;codecs=opus` regex-এ মিলত না ("ভয়েস পড়া যায়নি")।
4. **ভয়েস চুপচাপ বাদ পড়ত** — ৬০KB-এর বেশি হলে কোনো message ছাড়াই বাদ; আবার default recorder (~128kbps) দিয়ে ৬০KB = মাত্র ~৪ সেকেন্ড। এখন 16kbps, সর্বোচ্চ ২০ সেকেন্ড, বড় হলে পরিষ্কার message।
5. **ছবি quality parameter কাজ করত না** (`smallData(file,dim,q)`-এর `q` ignore) — ছবি বড় হয়ে লিংক শত KB হতো। এখন imgbb; key না থাকলে ৩৬০px/০.৬২ quality।
6. **Race condition** — ছবি upload চলার সময় "তৈরি করুন" চাপলে ছবি বাদ/ভুল হতো; পুরনো upload নতুন ছবির ওপর বসে যেত। এখন upload শেষ হওয়ার জন্য অপেক্ষা করে।
7. **Blogger parent-এর ওপর নির্ভরতা** (`parent.CARD_SETTINGS`, `__bdayPreview`, `__copyText`, `srcdoc` iframe, `__HASH`) — Blogger-এর বাইরে (GitHub Pages) ভেঙে যেত। এখন standalone।
8. **Cloudinary cloud name + unsigned upload preset, bKash/Nagad নম্বর, WhatsApp নম্বর** পাবলিক পেজের source-এ ছিল — যে কেউ আপনার Cloudinary-তে upload করতে পারত। সব বাদ।
9. **ইংরেজি-only card + Bangla font নেই** (Caveat/Fredoka/Playfair-এ বাংলা glyph নেই) — fallback font যোগ, card এখন বাংলা/English।
10. Landing page: footer-এ "Clone of myqrcodbd system", zoom বন্ধ (`user-scalable=no`) — ঠিক করা হয়েছে।
11. Blogger export পেজে বিজ্ঞাপন script (`profitableratecpm`) ও tracking-এর বাড়তি ঝামেলা ছিল — নতুন সাইটে নেই।
12. একই লিংকে hash বদলালে page reload হতো না — এখন হয়।

## Payment সরানো হয়েছে
`PREVIEW — PAYMENT REQUIRED` watermark, `p9` paywall screen, bKash/Nagad/India UPI flow, order ID, price, WhatsApp-এ টাকার message — সব বাদ। এখন "কার্ড তৈরি" চাপলেই লিংক + PIN পাওয়া যায়।
⚠️ পুরনো `#k=` (Cloudinary) লিংক আর খুলবে না। নতুন লিংক `#c=` — পুরো card এনক্রিপ্ট হয়ে লিংকের ভেতরেই থাকে।

## নতুন
- বাংলা / English switch (UI + card-এর ভেতরের লেখা), নাম/চিঠি দুই ভাষায়ই লেখা যায়
- Live preview (টাইপ করলেই ওপরে বদলায়) + "পুরো প্রিভিউ" (আসল animation)
- ছবি → imgbb (`config.js`-এ key)
- Share: কপি, WhatsApp, Share, কার্ড খুলে দেখা, (লিংক ছোট হলে) QR
- লিংক নিজের domain থেকেই বের হয় (`https://আপনার-domain/card.html#c=...`)

## জেনে রাখুন
- imgbb ছবি public URL; PIN কার্ডের লেখা/লিংক এনক্রিপ্ট করে, ছবির ফাইল নয়।
- imgbb key `config.js`-এ থাকে (browser-এ দেখা যায়) — free key হলে সমস্যা নেই, কিন্তু আলাদা key রাখুন।
- "Made by Rumel Ahmed" credit `config.js`-এ (`creditName`) — ফাঁকা রাখলে লুকিয়ে যায়। কার কাজ, সেটা আপনি ঠিক করুন।


---
## v2 আপডেট
- **Bug fix (Critical):** balloon screen-এ `P` নামের array অনুবাদ function `P()`-কে ঢেকে দিচ্ছিল (`P is not a function`) — কারণ লেখা খালি থাকলে কার্ড আটকে যেত। এখন `BP` নামে আলাদা।
- Instagram link/icon ও আগের creditor-এর ছবি (base64) সব সরানো হয়েছে।
- Developer info যোগ: **Abdullah Al Kafi** — https://kafi.dev.bd (`config.js` থেকে বদলানো যায়, home page-এ developer card + footer, card-এ ছোট badge)।
- imgbb API key `config.js`-এ বসানো হয়েছে।
- Home page নতুন ডিজাইন: sticky header, animated hero, "কীভাবে কাজ করে" ৩ ধাপ, feature cards, floating emoji, mobile-friendly।
- Card maker: নতুন Live preview card (নম্বর দেওয়া কারণ, ছবির grid, কাগজের মতো চিঠি), উন্নত form box ও focus style।

## v3
- নতুন "গান" অপশন (card maker): 🎂 Happy Birthday গান / 💌 love letter গান / কোনো গান না। "গান শুনে দেখুন" বাটনও আছে। গানের লিংক `config.js`-এর `songs`-এ।
- কার্ডের ভেতরে (builder ও finale) developer-এর কোনো info নেই; শুধু home page-এ ছোট developer badge।

## v4 — ছোট লিংক
- লিংক এখন `card.html#c=a8Kx92` (৬ অক্ষর)। এনক্রিপ্ট করা কার্ডের লেখা `api.php` দিয়ে সার্ভারের `cards/` ফোল্ডারে জমা হয়; PIN সার্ভারে যায় না।
- **আপলোড করতে হবে:** `api.php` কার্ডের একই ফোল্ডারে (PHP hosting লাগবে)। `cards/` ফোল্ডার নিজে তৈরি হবে (না হলে হাতে বানিয়ে write permission দিন)।
- `api.php` কাজ না করলে আগের মতো লম্বা লিংক দেয় — কার্ড নষ্ট হয় না। `config.js`-এ `shortApi: ''` দিলে সবসময় লম্বা লিংক।

## v5
- GitHub Pages-এর জন্য ছোট লিংক: `config.js`-এ `firebaseUrl` (Firebase Realtime Database REST)। `api.php` শুধু PHP hosting-এর জন্য, আলাদা অপশন।
