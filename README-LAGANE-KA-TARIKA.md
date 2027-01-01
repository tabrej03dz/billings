# MyVictory Billing: kya badla aur live kaise lagayein

Ye aapke billings.zip ki sudhari hui copy hai. Live website par maine kuch nahi badla.

## Sabse pehle, aaj hi

1. Mobile app ki login API (`app/Http/Controllers/Api/UserController.php`) me do phone number ke liye ek pakka OTP code ke andar likha tha. Live par yahi code hai to us OTP se koi bhi un khaton me ghus sakta hai. Naya code lagne tak live file se wo hissa turant hatwaiye.
2. SMS company (Kutility) ki key code me aur `storage/logs/laravel.log` me khuli padi thi. Kutility se nayi key lijiye aur purani band karwaiye. Nayi key sirf `.env` me daaliye.
3. Live `.env` me `APP_ENV=production` aur `APP_DEBUG=false` hona chahiye.

## Live lagane ke kadam

Pehle ek test copy (staging) par lagaiye, phir live par.

1. Database aur poori website folder, dono ka backup lijiye.
2. Zip ki files purani files ke upar copy kariye. Live ki `.env`, `storage/` aur uploads **mat hataiye**.
3. `.env` me ye jodiye:

```
APP_NAME="MyVictory Billing"
KUTILITY_URL=https://kutility.org/app/smsapi/index.php
KUTILITY_KEY=nayi-key
RAZORPAY_KEY=live-key
RAZORPAY_SECRET=live-secret
TRIAL_DAYS=7
INTEGRATION_TOKEN=ek-lamba-random-shabd
API_REQUIRE_PAYMENT=false
PLAN_EXPIRY_ENFORCE=false
```

`KUTILITY_KEY` khaali rahi to OTP nahi jayega aur login band ho jayega.

4. Phir ye chalaiye:

```
composer install --no-dev --optimize-autoloader
php artisan migrate --force
php artisan optimize:clear
php artisan config:cache
```

CSS pehle se bani hui hai, `npm` chalane ki zaroorat nahi.

5. Cron: agar server browser URL se reminder chalata hai, to `INTEGRATION_TOKEN` daalte hi un URL ke end me `?token=wahi-shabd` lagana hoga: `birthday-wishes/run`, `installment-reminders/run`, `drive-scan-pdf/run`, `send-uploaded-invoice/run`. `/api/items1` par bhi yahi token chahiye.
6. `/api/bill-requests/index/api` token ke bina ab band hai. Jo doosra software ise use karta hai, usme `X-Integration-Token` header lagwaiye.

**Chetavni:** `php artisan test` live database par kabhi na chalaiye. Wo database poora khaali kar deta hai.

Gadbad ho to step 1 ka backup wapas rakh dijiye. Dono nayi migration purana data nahi hatati.

## Live lagne ke baad 10 minute ki jaanch

- OTP se login, ek bill, uska PDF aur WhatsApp link.
- Homepage ka call form, phir admin panel me Demo Requests.
- `/ad` se ek naya khata. 7 din ka trial dikhna chahiye.
- Sabse saste plan ka ek asli payment.
- Mobile app me login, bill aur plan page.
- Ek staff user se login karke dekhiye ki uske kaam ke page khul rahe hain.
- Google Search Console me `https://myvictory.in/sitemap.xml` submit kariye.

## Naya frontend

- `/` naya homepage. Basic, Smart aur Advanced ke daam admin panel ke Plans se aate hain. Plan ka naam bilkul yahi hona chahiye, warna purana likha daam dikhega.
- 32 blog, 7 free tools, 5 dukaan ke alag page, sitemap aur robots.txt.
- `/pricing`, `/contact-us`, `/about-us` aur policy page usi design me. Policy ki baatein wahi hain, bas "Last updated" ab pakki date hai. Pehle har din apne aap badalti thi.
- Saare form admin panel ke **Demo Requests** me jaate hain. Mail na jaaye tab bhi lead save rehti hai.
- Admin panel ki CSS dobara bani hai. Purani build me kai class gayab thi, isliye button aur box tedhe dikhte the.

## Kya kami thi aur kya theek hua

| Kami | Ab |
|---|---|
| App API me pakka OTP | Hata diya. App review ke liye `.env` se, admin khate par kabhi nahi |
| OTP kitni bhi baar guess ho sakta tha | Limit lagi |
| Koi bhi login user roles, plans, recycle aur demo requests jaise admin page khol sakta tha | Permission ke bina band |
| Registration list bina login ke badli ya hatayi ja sakti thi | Login aur permission zaroori |
| Ek dukaan ka user doosri dukaan ke user ka password badal sakta tha | Sirf apni dukaan |
| App API se koi khud ko super admin bana sakta tha | Band |
| Number badalkar kisi ka bhi bill dikh jaata tha | Login ya signed link. Pehle bheje purane link ab login maangenge |
| Do dukaan ka bill number same ho to PDF ek doosre par chadh jaati thi | Har bill ki alag file |
| Saste plan ki payment se mehnga plan, ya bina payment plan chalu | Rakam, plan aur status Razorpay se pakka hota hai |
| Trial me poora saal milta tha | 7 din, ek baar |
| Payment ke baad logout hone par plan kho sakta tha | Payment khate se judi rehti hai |
| `plan_payments` table ki migration nahi thi | Jodi |
| Email khaali chhodne par registration fail | Theek |
| Permissions page error deta tha | Theek |
| Band plan bhi "active" dikhta tha | Theek |

## Aapko faisla karna hai

1. **Khatam plan:** aaj plan ki date nikalne par bhi software chalta rehta hai. `php artisan app:expire-plans` sirf list dikhata hai. List dekhkar `PLAN_EXPIRY_ENFORCE=true` kariye, tab roz raat band honge. Grahakon ko pehle bata dijiye.
2. **App ka daam:** website plan par 18% GST jodti hai, app API nahi jodti. Dono ek jaise karne honge.
3. **App me bina payment plan:** abhi sirf log hota hai. App ka naya version jaanchkar `API_REQUIRE_PAYMENT=true` kariye.
4. **Plan ke feature:** kai feature menu se chhupte hain, par seedha link kholne par chal jaate hain.

## Baad me sudharne layak

- Kuch controller 5,000 line ke hain aur purana comment kiya code bahut hai. Chhote hisson me baantna chahiye.
- Role ke naam teen tarah se likhe hain: `super admin`, `super_admin`, `superadmin`. Ek rakhna chahiye.
- Dukaan ka data alag rakhne wala niyam (`BelongsToBusiness`) kuch hi model par hai, sab par hona chahiye.
- Code Git me rakhiye aur roz ka database backup lagaiye.

## Jaanch

`tests/Feature/SurakshaTest.php` me 76 test hain aur sab pass hain. Baaki suite me Laravel ke 4 purane test fail hote hain. Wo aapke original code par bhi fail the, kyunki wo email-password login maante hain.

Jaanch nakli data par hui. Razorpay aur SMS ke jawab nakli the. Aapka asli data, live server aur mobile app maine nahi chalaya.
