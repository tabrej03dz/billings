/* ===== IDs YAHAN BHARIYE (sab tool pages ke liye ek hi jagah) ===== */
const CONFIG={
  GA4_ID:'G-YR266T6QYC',
  GOOGLE_ADS_ID:'',
  GOOGLE_ADS_LEAD_LABEL:'',
  META_PIXEL_ID:'',
  REGISTER_URL:location.origin+'/ad?open_register=1',
  TRIAL_DAYS:0,   // app mein trial chalu hone ke baad 7
  LEAD_ENDPOINT:'/website-lead',  // admin panel ke Demo Requests me jaata hai
  WHATSAPP:'917753800444',
  LIVE_HOST:'myvictory.in'
};
{
const $=i=>document.getElementById(i),esc=s=>String(s).replace(/[&<>"']/g,c=>'&#'+c.charCodeAt(0)+';');
const rs=n=>'₹'+n.toLocaleString('en-IN',{maximumFractionDigits:2,minimumFractionDigits:Number.isInteger(n)?0:2});
const r2=n=>Math.round((n+Number.EPSILON)*100)/100,num=v=>{const n=parseFloat(String(v).replace(/[^\d.]/g,''));return isFinite(n)?n:0};
const tool=document.body.dataset.tool,live=location.hostname===CONFIG.LIVE_HOST||location.hostname.endsWith('.'+CONFIG.LIVE_HOST);

/* tracking: sirf live domain par. Koi naam, number ya bill ki jaankari nahi bheji jaati. */
if(live){const js=u=>{const s=document.createElement('script');s.async=true;s.src=u;document.head.append(s)},g=CONFIG.GA4_ID||CONFIG.GOOGLE_ADS_ID;
  if(g){window.dataLayer=window.dataLayer||[];window.gtag=function(){dataLayer.push(arguments)};gtag('js',new Date());for(const i of[CONFIG.GA4_ID,CONFIG.GOOGLE_ADS_ID])if(i)gtag('config',i);js('https://www.googletagmanager.com/gtag/js?id='+g)}
  if(CONFIG.META_PIXEL_ID){const n=window.fbq=function(){n.callMethod?n.callMethod.apply(n,arguments):n.queue.push(arguments)};window._fbq=n;n.push=n;n.loaded=true;n.version='2.0';n.queue=[];js('https://connect.facebook.net/en_US/fbevents.js');fbq('init',CONFIG.META_PIXEL_ID);fbq('track','PageView')}}
const track=(n,p={})=>{if(window.gtag)gtag('event',n,p);if(window.fbq)fbq('trackCustom',n,p)};
let used=0;const use=()=>{if(!used){used=1;track('tool_used',{tool})}};

let src={};try{src=JSON.parse(sessionStorage.mv_src||'{}')}catch(e){}
{const q=new URLSearchParams(location.search);for(const k of['utm_source','utm_medium','utm_campaign','utm_content','utm_term','gclid','fbclid'])if(q.get(k))src[k]=q.get(k).slice(0,300);if(!src.utm_source&&!src.gclid&&!src.fbclid)src.utm_source=tool==='shop'?'shop_page':'free_tool_'+tool;try{sessionStorage.mv_src=JSON.stringify(src)}catch(e){}}
document.querySelectorAll('[data-start]').forEach(a=>{const u=new URL(CONFIG.REGISTER_URL);for(const k in src)u.searchParams.set(k,src[k]);a.href=u.href;if(CONFIG.TRIAL_DAYS)a.textContent=CONFIG.TRIAL_DAYS+' din free chalaiye';a.addEventListener('click',()=>track('start_click',{button:'page_'+tool}))});

let tt;const toast=m=>{let t=document.querySelector('.toast');if(!t){t=document.createElement('div');t.className='toast';t.setAttribute('role','status');document.body.append(t)}t.textContent=m;clearTimeout(tt);tt=setTimeout(()=>t.remove(),4200)};
const framed=!live&&self!==top;
const print_=()=>{nudge();track('tool_print',{tool});framed?toast('Preview mein print band hai. Live site par chalega.'):window.print()};
const save_=(cv,name)=>{nudge();track('tool_download',{tool});if(framed)return toast('Preview mein download band hai. Live site par chalega.');cv.toBlob(b=>{const a=document.createElement('a');a.href=URL.createObjectURL(b);a.download=name;a.click();setTimeout(()=>URL.revokeObjectURL(a.href),4000)})};

/* Bhari hui jaankari isi browser mein yaad rehti hai, server par nahi jaati. */
const KEY='mv_tool_'+tool,F=()=>[...document.querySelectorAll('.tool .keep [id]')].filter(e=>/^(INPUT|SELECT|TEXTAREA)$/.test(e.tagName));
let extra=()=>({}),load=()=>{};
const store=()=>{const o={};F().forEach(e=>o[e.id]=/radio|checkbox/.test(e.type)?e.checked:e.value);try{localStorage[KEY]=JSON.stringify({f:o,x:extra()})}catch(e){}};
const restore=()=>{try{const d=JSON.parse(localStorage[KEY]||'null');if(!d)return;load(d.x||{});F().forEach(e=>{if(e.id in d.f)/radio|checkbox/.test(e.type)?e.checked=d.f[e.id]:e.value=d.f[e.id]})}catch(e){}};
const go=f=>{restore();f();document.querySelector('.tool').addEventListener('input',()=>{f();store();use()})};
const clr=$('clear');if(clr)clr.onclick=()=>{try{localStorage.removeItem(KEY)}catch(e){}location.reload()};
const val=n=>document.querySelector(`[name=${n}]:checked`).value,line=(a,b,c='')=>`<div class="${c}"><span>${a}</span><span>${b}</span></div>`;
const today=(d=new Date())=>`${d.getFullYear()}-${String(d.getMonth()+1).padStart(2,'0')}-${String(d.getDate()).padStart(2,'0')}`;
const nice=v=>{const [y,m,d]=v.split('-').map(Number);return y?new Date(y,m-1,d).toLocaleDateString('en-IN',{day:'numeric',month:'short',year:'numeric'}):''};

/* tool istemaal karne ke baad ek baar dikhne wala sujhav */
const NG={bill:'Agla bill dobara type nahi karna? App mein customer aur item yaad rehte hain, aur purane bill bhi mil jaate hain.',upi:'QR taiyaar hai. Kis bill ka payment aaya aur kiska baaki hai, yeh app mein dekhiye.',barcode:'Label taiyaar hain. Advanced plan mein inhi barcode ko scan karke bill banta hai aur stock ghatta hai.',reminder:'Har customer ka baaki khud yaad rakhne ki zaroorat nahi. App mein har bill par mila aur baaki dikhta hai.'};
const nudge=()=>{if(!NG[tool]||$('nudge'))return;const d=document.createElement('div');d.id='nudge';d.className='box noprint';d.style.marginTop='22px';d.innerHTML=`<h2>${NG[tool]}</h2><div class="row"><a class="btn b" href="${document.querySelector('[data-start]').href}">${CONFIG.TRIAL_DAYS?CONFIG.TRIAL_DAYS+' din free chalaiye':'Free account banaiye'}</a><a class="btn o" target="_blank" rel="noopener" href="${waQ()}">WhatsApp par poochein</a></div>`;d.onclick=e=>{const a=e.target.closest('a');if(a)track(a.classList.contains('b')?'start_click':'whatsapp_click',{button:'nudge_'+tool})};document.querySelector('.tool').after(d)};
const waQ=()=>`https://wa.me/${CONFIG.WHATSAPP}?text=${encodeURIComponent('Namaste, mujhe MyVictory Billing ke baare mein jaankari chahiye. ('+document.querySelector('h1').textContent+')')}`;
document.querySelectorAll('[data-wa]').forEach(a=>{a.href=waQ();a.onclick=()=>{track('whatsapp_click',{button:'page_'+tool});if(window.fbq)fbq('track','Contact')}});
document.querySelectorAll('form[data-cb]').forEach(f=>f.onsubmit=async e=>{e.preventDefault();const i=f.querySelector('input'),m=f.querySelector('[role=status]');let p=i.value.replace(/\D/g,'');if(p.length>10)p=p.replace(/^(91|0)/,'');
  if(!/^[6-9]\d{9}$/.test(p)){m.textContent='10 ank ka sahi mobile number likhiye.';i.focus();return}
  const type=document.body.dataset.shop||'',link=`https://wa.me/${CONFIG.WHATSAPP}?text=${encodeURIComponent(`Namaste, mujhe MyVictory Billing ke baare mein call chahiye.\nMobile: ${p}${type?`\nDukaan: ${type}`:''}`)}`;let ok=false;
  if(CONFIG.LEAD_ENDPOINT){try{const r=await fetch(CONFIG.LEAD_ENDPOINT,{method:'POST',body:JSON.stringify({phone:p,type,form:'callback_'+location.pathname.split('/').pop(),page:location.origin+location.pathname,language:'Hinglish',...src}),signal:AbortSignal.timeout(12000)});ok=(await r.json()).ok===true}catch(x){}}else window.open(link,'_blank','noopener');
  track('generate_lead',{form:'callback',shop_type:type});if(window.fbq)fbq('track','Lead');if(window.gtag&&CONFIG.GOOGLE_ADS_ID&&CONFIG.GOOGLE_ADS_LEAD_LABEL)gtag('event','conversion',{send_to:CONFIG.GOOGLE_ADS_ID+'/'+CONFIG.GOOGLE_ADS_LEAD_LABEL});
  f.innerHTML=ok?`<p>Aapki request mil gayi. Team ${p} par sampark karegi.</p>`:`<p>WhatsApp par taiyaar message mein Send dabaiye. Uske baad hi request team tak pahunchegi.</p><a class="btn" target="_blank" rel="noopener" href="${link}">WhatsApp kholein</a>`});

const T={
shop(){const I=JSON.parse($('items').textContent),c=I.map((x,i)=>i<2?1:0);
  const draw=()=>{$('tiles').innerHTML=I.map((x,i)=>`<button type="button" data-i="${i}"><svg viewBox="0 0 48 48" aria-hidden="true">${x[3]}</svg>${x[0]}<span>${rs(x[1])}</span>${c[i]?`<i>${c[i]}</i>`:''}</button>`).join('');
    const g=$('gst').checked;let sub=0,h=0;I.forEach((x,i)=>{const a=x[1]*c[i];sub+=a;if(g)h+=a*x[2]/200});h=r2(h);const raw=r2(sub+2*h),tot=Math.round(raw),off=r2(tot-raw);
    $('bill').innerHTML=`<h2 style="text-align:center;overflow-wrap:anywhere">${esc($('sname').value.trim()||'Aapki Dukaan')}</h2><div class="res" style="margin-top:10px">${I.map((x,i)=>c[i]?`<div><span>${x[0]} x ${c[i]}</span><span><button type="button" class="less" data-l="${i}" aria-label="${x[0]} ek kam karein">&minus;</button> ${rs(x[1]*c[i])}</span></div>`:'').join('')||'<p>Kisi item par tap kariye.</p>'}${g&&tot?line('CGST',rs(h))+line('SGST',rs(h)):''}${off?line('Round off',(off>0?'+':'−')+rs(Math.abs(off))):''}${line('Total',rs(tot),'tot')}</div>`};
  $('tiles').onclick=e=>{const b=e.target.closest('button');if(b){const i=+b.dataset.i;c[i]=Math.min(99,c[i]+1);draw();use();$('tiles').children[i].focus({preventScroll:true})}};
  $('bill').onclick=e=>{const b=e.target.closest('[data-l]');if(b){c[+b.dataset.l]--;draw()}};$('sname').oninput=$('gst').onchange=draw;draw()},
gst(){go(()=>{const a=num($('amt').value),r=val('rate')==='x'?Math.min(100,num($('own').value)):+val('rate'),inc=val('mode')==='inc',ig=val('st')==='out';$('ownw').hidden=val('rate')!=='x';
  const base0=inc?a/(1+r/100):a,tax=ig?r2(base0*r/100):r2(base0*r/200)*2,tot=inc?r2(a):r2(r2(a)+tax),base=r2(tot-tax);
  $('out').innerHTML=line('Bina GST rakam',rs(base))+(ig?line(`IGST ${r}%`,rs(tax)):line(`CGST ${r/2}%`,rs(r2(tax/2)))+line(`SGST ${r/2}%`,rs(r2(tax/2))))+line('Kul GST',rs(r2(tax)))+line('Total',rs(tot),'tot')})},

margin(){go(()=>{const c=num($('cost').value)+num($('exp').value),p=num($('pct').value),mk=val('mode')==='markup',g=+$('gst').value,o=$('out');
  if(!mk&&p>=100){o.innerHTML='<p class="err">Margin 100% se kam hona chahiye.</p>';return}
  const sp=mk?c*(1+p/100):c/(1-p/100),pr=sp-c;
  o.innerHTML=line('Aapki kul laagat',rs(r2(c)))+line('Ek item par munafa',rs(r2(pr)))+line('Margin (bikri par)',(sp?r2(pr/sp*100):0)+'%')+line('Markup (laagat par)',(c?r2(pr/c*100):0)+'%')+(g?line('Bina GST daam',rs(r2(sp)))+line(`GST ${g}%`,rs(r2(sp*g/100))):'')+line('Bechne ka daam',rs(r2(sp*(1+g/100))),'tot')})},

discount(){go(()=>{const m=num($('mrp').value),a=Math.min(100,num($('d1').value)),b=Math.min(100,num($('d2').value)),q=val('kind')==='bogo';$('pc').hidden=q;$('bg').hidden=!q;
  if(q){const x=Math.max(1,Math.floor(num($('bx').value))),y=Math.floor(num($('gy').value)),n=x+y;$('out').innerHTML=line(`${n} piece ka MRP`,rs(r2(m*n)))+line('Customer dega',rs(r2(m*x)))+line('Asli discount',r2(y/n*100)+'%')+line('Ek piece pada',rs(r2(m*x/n)),'tot');return}
  const s=m*(1-a/100),f=s*(1-b/100);$('out').innerHTML=line('MRP',rs(r2(m)))+line(`Pehla discount ${a}%`,'−'+rs(r2(m-s)))+(b?line(`Doosra discount ${b}%`,'−'+rs(r2(s-f))):'')+line('Asli kul discount',(m?r2((m-f)/m*100):0)+'%')+line('Customer ki bachat',rs(r2(m-f)))+line('Dene hain',rs(r2(f)),'tot')})},

upi(){const cv=$('qr');const draw=()=>{const pa=$('vpa').value.trim(),nm=$('shop').value.trim(),am=r2(num($('amt').value)),nt=$('nt').value.trim(),ok=/^[a-z0-9._-]{2,}@[a-z][a-z0-9.]+$/i.test(pa);
  $('ve').hidden=ok||!pa;$('dl').disabled=$('pr').disabled=!ok;$('dl').style.opacity=$('pr').style.opacity=ok?1:.5;
  const c=cv.getContext('2d'),W=900,H=1200;cv.width=W;cv.height=H;c.fillStyle='#fff';c.fillRect(0,0,W,H);c.fillStyle='#2624cc';c.fillRect(0,0,W,210);c.fillStyle='#ffe14d';c.fillRect(0,210,W,14);
  c.textAlign='center';c.fillStyle='#fff';let z=78;const fam='"Baloo 2","Noto Sans",sans-serif',t=nm||'Aapki Dukaan';do{c.font=`800 ${z}px ${fam}`;z-=4}while(c.measureText(t).width>W-80&&z>28);c.fillText(t,W/2,135);
  c.fillStyle='#121333';c.font=`600 42px ${fam}`;c.fillText(am?`${rs(am)} ka UPI payment`:'Scan karke UPI se payment kariye',W/2,300);
  if(ok){const q=qrcode(0,'M');q.addData(`upi://pay?pa=${pa}&pn=${encodeURIComponent(nm||pa)}&cu=INR${am?`&am=${am.toFixed(2)}`:''}${nt?`&tn=${encodeURIComponent(nt)}`:''}`);q.make();
    const n=q.getModuleCount(),s=Math.floor(780/(n+8)),o=(W-s*n)/2,y=345+(690-s*n)/2;for(let i=0;i<n;i++)for(let j=0;j<n;j++)if(q.isDark(i,j))c.fillRect(o+j*s,y+i*s,s,s)}
  else{c.strokeStyle='#a9abc9';c.setLineDash([16,12]);c.lineWidth=4;c.strokeRect(170,390,560,560);c.font=`600 36px ${fam}`;c.fillStyle='#4b4d72';c.fillText('UPI ID likhiye',W/2,680)}
  c.fillStyle='#121333';z=38;do{c.font=`600 ${z}px ${fam}`;z-=2}while(c.measureText(pa).width>W-80&&z>18);c.fillText(ok?pa:'',W/2,1085);c.font=`400 26px ${fam}`;c.fillStyle='#4b4d72';c.fillText('myvictory.in/tools par free banaya',W/2,1150)};
  go(draw);document.fonts?.load('800 40px "Baloo 2"').then(draw,()=>{});$('dl').onclick=()=>save_(cv,'upi-qr.png');$('pr').onclick=print_},

barcode(){let last;const draw=()=>{const e13=val('fmt')==='EAN13',v=$('code').value.trim(),n=Math.max(1,Math.min(90,Math.floor(num($('cnt').value))||1)),box=$('labels');let good=true;
  const s=document.createElementNS('http://www.w3.org/2000/svg','svg');try{JsBarcode(s,v,{format:e13?'EAN13':'CODE128',height:56,width:2,fontSize:17,margin:6,valid:x=>good=x})}catch(e){good=false}
  if(!v)good=false;$('ce').hidden=good;$('ce').textContent=e13?'EAN-13 ke liye 12 ank likhiye (13va ank apne aap banta hai), ya sahi 13 ank.':'Sirf English akshar, ank aur - . / jaise nishaan likhiye.';
  last=good?{v,e13}:null;$('dl').disabled=$('pr').disabled=!good;if(!good){box.innerHTML='';return}
  const nm=$('pn').value.trim(),m=num($('mrp').value),p=num($('pr1').value);
  const h=`<div class="lab">${nm?`<b>${esc(nm)}</b>`:''}${m&&p&&m>p?`MRP <s>${rs(m)}</s> <b style="display:inline">${rs(p)}</b>`:p||m?`<b style="display:inline">${rs(p||m)}</b>`:''}${s.outerHTML}</div>`;box.innerHTML=h.repeat(n)};
  go(draw);$('auto').onclick=()=>{$('f1').checked=true;$('code').value='MV'+String(Date.now()).slice(-8);draw();store();use()};$('pr').onclick=print_;
  $('dl').onclick=()=>{if(!last)return;const c=document.createElement('canvas');JsBarcode(c,last.v,{format:last.e13?'EAN13':'CODE128',height:140,width:4,fontSize:34,margin:20});save_(c,'barcode.png')}},

reminder(){const M={
  hx:[(n,a,d,s)=>`Namaste ${n} ji,\n\n${s} ki taraf se chhoti si yaad: ${a} ka payment${d?` ${d} se`:''} baaki hai. Jab suvidha ho, bhej dijiyega.\n\nDhanyavaad.`,(n,a,d,s)=>`Namaste ${n} ji,\n\n${s} mein aapka ${a}${d?` ${d} se`:''} baaki hai. Kripya is hafte payment kar dijiye. Payment ho gaya ho to bata dijiye.\n\nDhanyavaad.`,(n,a,d,s)=>`Namaste ${n} ji,\n\nAapka ${a}${d?` ${d} se`:''} baaki hai aur hum pehle bhi yaad dila chuke hain. Kripya bataiye ki payment kis din karenge, ya aaj call par baat kar lijiye.\n\n${s}`],
  hi:[(n,a,d,s)=>`नमस्ते ${n} जी,\n\n${s} की तरफ से छोटी सी याद: ${a} का पेमेंट${d?` ${d} से`:''} बाकी है। जब सुविधा हो, भेज दीजिएगा।\n\nधन्यवाद।`,(n,a,d,s)=>`नमस्ते ${n} जी,\n\n${s} में आपका ${a}${d?` ${d} से`:''} बाकी है। कृपया इस हफ्ते पेमेंट कर दीजिए। पेमेंट हो गया हो तो बता दीजिए।\n\nधन्यवाद।`,(n,a,d,s)=>`नमस्ते ${n} जी,\n\nआपका ${a}${d?` ${d} से`:''} बाकी है और हम पहले भी याद दिला चुके हैं। कृपया बताइए कि पेमेंट किस दिन करेंगे, या आज कॉल पर बात कर लीजिए।\n\n${s}`],
  en:[(n,a,d,s)=>`Hello ${n},\n\nA gentle reminder from ${s}: a payment of ${a} is pending${d?` since ${d}`:''}. Please send it when convenient.\n\nThank you.`,(n,a,d,s)=>`Hello ${n},\n\nYour payment of ${a} to ${s} is pending${d?` since ${d}`:''}. Please pay it this week. If you have already paid, do let us know.\n\nThank you.`,(n,a,d,s)=>`Hello ${n},\n\nYour payment of ${a} is still pending${d?` since ${d}`:''}, and we have reminded you earlier. Please tell us which day you will pay, or call us today to talk it over.\n\n${s}`]};
  const text=()=>M[$('lg').value][+val('tone')]($('nm').value.trim()||'Ramesh',rs(r2(num($('amt').value))),nice($('dt').value),$('shop').value.trim()||'Gupta General Store')+($('vpa').value.trim()?`\n\nUPI: ${$('vpa').value.trim()}`:'');
  go(()=>{$('msg').textContent=text();let p=$('ph').value.replace(/\D/g,'');if(p.length>10)p=p.replace(/^(91|0)/,'');const ok=/^[6-9]\d{9}$/.test(p);$('pe').hidden=ok||!p;$('wa').href=`https://wa.me/${ok?'91'+p:''}?text=${encodeURIComponent(text())}`});
  $('cp').onclick=()=>navigator.clipboard.writeText(text()).then(()=>{toast('Message copy ho gaya');nudge()},()=>toast('Copy nahi hua. Message ko daba kar copy kariye.'));$('wa').onclick=()=>{track('reminder_whatsapp');nudge()}},

bill(){let it=[{n:'Shirt',h:'6205',q:'2',r:'799',d:'0',g:'5'},{n:'Mobile cover',h:'3926',q:'1',r:'199',d:'0',g:'18'}];
  extra=()=>({it});load=x=>{if(Array.isArray(x.it)&&x.it.length)it=x.it};
  const G=['0','3','5','18','40'];
  const rows=()=>{$('items').innerHTML=it.map((x,i)=>`<div class="it" data-i="${i}"><label class="n">Item<input data-k="n" value="${esc(x.n)}" maxlength="80"></label><button type="button" data-del aria-label="${esc(x.n||'Item')} hataiye">Hataiye</button><label>Qty<input data-k="q" inputmode="decimal" value="${esc(x.q)}"></label><label>Rate ₹<input data-k="r" inputmode="decimal" value="${esc(x.r)}"></label><label>Discount %<input data-k="d" inputmode="decimal" value="${esc(x.d)}"></label><label class="tx">GST<select data-k="g">${G.map(g=>`<option value="${g}"${g===x.g?' selected':''}>${g}%</option>`).join('')}</select></label><label class="tx">HSN/SAC<input data-k="h" value="${esc(x.h)}" maxlength="8"></label></div>`).join('')};
  const W=n=>{const a=['','One','Two','Three','Four','Five','Six','Seven','Eight','Nine','Ten','Eleven','Twelve','Thirteen','Fourteen','Fifteen','Sixteen','Seventeen','Eighteen','Nineteen'],b=['','','Twenty','Thirty','Forty','Fifty','Sixty','Seventy','Eighty','Ninety'],t=x=>x<20?a[x]:b[x/10|0]+(x%10?' '+a[x%10]:''),h=x=>x>99?a[x/100|0]+' Hundred'+(x%100?' '+t(x%100):''):t(x);if(!n)return'Zero';let o=[];for(const[v,w]of[[1e7,'Crore'],[1e5,'Lakh'],[1e3,'Thousand']]){const q=Math.floor(n/v);if(q){o.push((q>99?W(q):t(q))+' '+w);n%=v}}if(n)o.push(h(n));return o.join(' ')};
  let shareText='';
  const draw=()=>{const ty=$('ty').value,tax=ty==='Tax Invoice'||(ty==='Estimate'||ty==='Quotation')&&!!$('sg').value.trim(),out=val('st')==='out';document.querySelectorAll('.tx').forEach(e=>e.hidden=!tax);$('stw').hidden=!tax;
    const gs=$('sg').value.trim().toUpperCase(),okG=/^\d{2}[A-Z]{5}\d{4}[A-Z][A-Z\d]Z[A-Z\d]$/;$('w1').hidden=!(ty==='Tax Invoice'&&!okG.test(gs)&&(gs||$('sn').value.trim()));
    let sub=0,tx=0,by={};const L=it.map(x=>{const a=r2(num(x.q)*num(x.r)*(1-Math.min(100,num(x.d))/100)),g=tax?+x.g:0,t=out?r2(a*g/100):r2(a*g/200)*2;sub+=a;tx+=t;if(g)by[g]=(by[g]||0)+t;return{...x,a,g}});
    const raw=r2(sub+tx),tot=Math.round(raw),off=r2(tot-raw),v=i=>esc($(i).value.trim());
    $('paper').innerHTML=`<div class="hd"><div><h2>${v('sn')||'Aapki Dukaan'}</h2><p>${v('sa')}${v('sp')?`<br>Phone: ${v('sp')}`:''}${gs&&tax?`<br>GSTIN: ${esc(gs)}`:''}</p></div><div style="text-align:right"><b>${ty}</b><p>No. ${v('no')}<br>${nice($('dt').value)}</p></div></div>
    <div class="hd" style="margin-top:12px;border-top:1.5px dashed #a9abc9;padding-top:10px"><p><b>${v('cn')||'Customer'}</b>${v('ca')?`<br>${v('ca')}`:''}${v('cp')?`<br>Phone: ${v('cp')}`:''}${tax&&v('cg')?`<br>GSTIN: ${v('cg').toUpperCase()}`:''}</p>${tax&&v('pos')?`<p style="text-align:right">Place of supply<br>${v('pos')}</p>`:''}</div>
    <table><thead><tr><th>Item</th><th>Qty</th><th>Rate</th>${tax?'<th>GST</th>':''}<th>Amount</th></tr></thead><tbody>${L.map(x=>`<tr><td>${esc(x.n)||'Item'}${tax&&x.h?`<br><small>HSN ${esc(x.h)}</small>`:''}${num(x.d)?`<br><small>${num(x.d)}% discount</small>`:''}</td><td>${num(x.q)}</td><td>${rs(num(x.r))}</td>${tax?`<td>${x.g}%</td>`:''}<td>${rs(x.a)}</td></tr>`).join('')}</tbody></table>
    <div class="sum"><div><span>${tax?'Taxable amount':'Subtotal'}</span><span>${rs(r2(sub))}</span></div>${Object.keys(by).map(g=>out?`<div><span>IGST ${g}%</span><span>${rs(r2(by[g]))}</span></div>`:`<div><span>CGST ${g/2}%</span><span>${rs(r2(by[g]/2))}</span></div><div><span>SGST ${g/2}%</span><span>${rs(r2(by[g]/2))}</span></div>`).join('')}${off?`<div><span>Round off</span><span>${off>0?'+':'−'}${rs(Math.abs(off))}</span></div>`:''}<div class="tot"><span>Total</span><span>${rs(tot)}</span></div></div>
    <p style="font-size:15px">${W(tot)} Rupees Only</p>${ty==='Bill of Supply'?'<p style="font-size:14px">Composition taxable person, not eligible to collect tax on supplies</p>':''}${v('nt')?`<p style="font-size:15px;white-space:pre-wrap">${v('nt')}</p>`:''}<p style="text-align:right;margin:44px 0 0 auto;font-size:15px">Signature</p>${$('ad').checked?'<p style="font-size:13px;color:#4b4d72;text-align:center;max-width:none">myvictory.in/tools par free banaya</p>':''}`;
    shareText=`*${$('sn').value.trim()||'Aapki Dukaan'}*\n${ty} No. ${$('no').value.trim()}\n${L.map(x=>`${x.n} x ${num(x.q)} = ${rs(x.a)}`).join('\n')}\n${tx?`GST: ${rs(r2(tx))}\n`:''}*Total: ${rs(tot)}*`;
    let p=$('cp').value.replace(/\D/g,'');if(p.length>10)p=p.replace(/^(91|0)/,'');$('wa').href=`https://wa.me/${/^[6-9]\d{9}$/.test(p)?'91'+p:''}?text=${encodeURIComponent(shareText)}`};
  $('dt').value=today();$('items').addEventListener('input',e=>{const k=e.target.dataset.k;if(k)it[e.target.closest('.it').dataset.i][k]=e.target.value});
  rows();restore();rows();go(draw);
  const re=()=>{rows();draw();store()};
  $('items').onclick=e=>{if(e.target.closest('[data-del]')){it.splice(+e.target.closest('.it').dataset.i,1);if(!it.length)it.push({n:'',h:'',q:'1',r:'',d:'0',g:'5'});re()}};
  $('add').onclick=()=>{it.push({n:'',h:'',q:'1',r:'',d:'0',g:it.at(-1).g});re();$('items').lastElementChild.querySelector('input').focus()};
  $('new').onclick=()=>{$('no').value=$('no').value.replace(/(\d+)(?!.*\d)/,m=>String(+m+1).padStart(m.length,'0'));for(const i of['cn','ca','cp','cg'])$(i).value='';$('dt').value=today();it=[{n:'',h:'',q:'1',r:'',d:'0',g:it[0].g}];re();$('cn').focus()};
  $('pr').onclick=print_;$('wa').onclick=()=>{track('bill_whatsapp');nudge()}}
};
T[tool]?.();
}
