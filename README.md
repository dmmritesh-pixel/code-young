# CodeYoung Learning — EdTech Homepage (PHP)

Approved wireframe design ke hisab se banayi gayi production-ready PHP website.
Koi database ya Composer dependency nahi — plain PHP, Plesk pe direct chalti hai.

## File structure

```
index.php              ← Homepage (saare sections)
book-trial.php         ← Free trial booking form (email + CSV backup)
includes/
  config.php           ← Site name, email, phone, courses, FAQs — saara content yahin edit karein
  header.php           ← Topbar + sticky nav + mobile menu
  footer.php           ← Footer
assets/
  css/style.css        ← Poori styling
  js/main.js           ← Mobile hamburger menu
leads/
  .htaccess            ← Lead CSV folder (browser se blocked)
.htaccess              ← includes/ folder protection
```

## Plesk pe deploy kaise karein

1. Plesk → **Files** → `httpdocs/` kholen.
2. Is repo ki saari files/folders `httpdocs/` me upload karein
   (ya Plesk → **Git** se is repo ko `httpdocs` me deploy karein).
3. Bas — `https://aapka-domain.com` pe site live hai. Koi build step nahi chahiye.

> PHP 7.4 se 8.4 tak — koi bhi version chalega (Plesk → PHP Settings).

## Pehle ye 3 cheezein edit karein (`includes/config.php`)

| Setting | Kya karein |
|---|---|
| `SITE_EMAIL` | Apna email daalein — trial form ki leads isi pe aayengi |
| `SITE_PHONE` / `SITE_CITY` | Apna contact number aur city |
| `BASE_URL` | Root (`httpdocs`) me daal rahe hain to `''` hi rehne dein; subfolder me ho to `'/foldername'` |

Courses, prices, testimonials, FAQs — sab `config.php` ki arrays me hain, wahin se badal sakte hain.

## Trial form leads

- Form submit hone par lead **email** se `SITE_EMAIL` pe jaati hai (PHP `mail()` —
  Plesk pe by default kaam karta hai; Plesk → Mail settings me sendmail on hona chahiye).
- Saath hi har lead `leads/leads.csv` me bhi save hoti hai (backup) — is file ko
  Plesk File Manager se download kar sakte hain. Browser se ye folder blocked hai.
