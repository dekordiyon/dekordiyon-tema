/* Dekordiyon hesaplama araçları. Sayfada satır içi basılır: form ilk boyamadan önce hazır olur, kayma olmaz.
   Ayarlar (P) panelden gelir: window.DKD_HS = {arac:'perde', P:{...}} */
(()=>{
const C=window.DKD_HS||{},P=Object.assign({boyaVerim:10,astarVerim:12,kovalar:'2.5, 7.5, 15',boyaFire:10,fayansFire:10,caprazFire:15,kutuM2:1.44,yapistirici:5,ruloEn:53,ruloBoy:10.05,yanPay:10,altUstPay:20,kumasEni:300},C.P||{});
const T={
perde:{ad:'Perde Hesaplama',kisa:'Kumaş metresi ve pile',spot:'Korniş genişliğini ve perde boyunu girin; pile sıklığına göre kaç metre kumaş almanız gerektiğini anında görün.',
 f:[['en','Korniş genişliği','cm',240],['boy','Perde boyu (korniş–yer)','cm',260],['pile','Pile sıklığı','seg',[['Seyrek','1.5'],['Standart','2'],['Dolgun','2.5'],['Çok dolgun','3']],'2'],['kanat','Kanat sayısı','seg',[['Tek','1'],['Çift','2']],'2'],['tip','Ürün','seg',[['Tül','tul'],['Fon','fon'],['Stor','stor']],'tul']],
 calc(v){if(v.tip==='stor'){const m2=(v.en+10)*(v.boy+15)/1e4;return{n:m2.toFixed(2).replace('.',','),u:'m²',l:'Stor perde ölçüsü',r:[['Kesim eni',(v.en+10)+' cm'],['Kesim boyu',(v.boy+15)+' cm'],['Pile','Stor perdede pile yok']]}}
  const k=+v.kanat,pile=+v.pile,kum=v.en*pile+k*2*P.yanPay,kesimBoy=v.boy+ +P.altUstPay,m=kum/100,r=[['Toplam kumaş eni',fmt(kum)+' cm'],['Kanat başı',fmt(kum/k)+' cm'],['Kesim boyu',kesimBoy+' cm'],['Kanca / halka',Math.ceil(v.en*pile/10)+' adet (10 cm arayla)']],w=[];
  if(kesimBoy>P.kumasEni)w.push('Kesim boyu '+kesimBoy+' cm, kumaş top eni '+P.kumasEni+' cm. Boydan kullanım yetmez; kumaşı enine kullanıp ek yapmanız gerekir.');
  return{n:fmt(Math.ceil(m*10)/10),u:'metre',l:'Alınacak '+(v.tip==='fon'?'fon':'tül')+' kumaş',r,w}},},
boya:{ad:'Boya Hesaplama',kisa:'Litre ve kova sayısı',spot:'Odanızın ölçülerini girin; kapı ve pencereler düşülerek kaç litre boya ve kaç kova gerektiği hesaplansın.',
 f:[['oen','Oda eni','m',4],['oboy','Oda boyu','m',5],['yuk','Tavan yüksekliği','m',2.7],['kapi','Kapı sayısı','sayi',1],['pen','Pencere sayısı','sayi',2],['kat','Kat sayısı','seg',[['1 kat','1'],['2 kat','2'],['3 kat','3']],'2'],['tavan','Tavanı da boyayacağım','chk',false],['astar','Astar da hesapla','chk',true]],
 calc(v){let a=2*(v.oen+v.oboy)*v.yuk-v.kapi*1.9-v.pen*1.5;if(v.tavan)a+=v.oen*v.oboy;a=Math.max(a,0);const lt=a*+v.kat/P.boyaVerim*(1+P.boyaFire/100),r=[['Boyanacak alan',fmt(a)+' m²'],['Önerilen kova',kova(lt)]];if(v.astar)r.push(['Astar',fmt(Math.ceil(a/P.astarVerim*10)/10)+' lt (tek kat)']);return{n:fmt(Math.ceil(lt*10)/10),u:'litre',l:'Gereken boya',r,w:[]}},},
fayans:{ad:'Fayans Hesaplama',kisa:'Adet, kutu ve yapıştırıcı',spot:'Döşenecek alanı ve karo ölçüsünü girin; fire payı eklenmiş adet, kutu, yapıştırıcı ve derz dolgusu miktarını görün.',
 f:[['aen','Alan eni','m',3],['aboy','Alan boyu','m',2.4],['karo','Karo ölçüsü','sel',[['30×60 cm','30x60'],['60×60 cm','60x60'],['60×120 cm','60x120'],['20×20 cm','20x20'],['45×45 cm','45x45']],'60x60'],['des','Döşeme şekli','seg',[['Düz','duz'],['Çapraz','capraz']],'duz'],['derz','Derz aralığı','mm',3]],
 calc(v){const[a,b]=v.karo.split('x').map(Number),net=v.aen*v.aboy,fire=v.des==='capraz'?P.caprazFire:P.fayansFire,top=net*(1+fire/100),adet=Math.ceil(top/(a*b/1e4)),kutu=Math.ceil(top/P.kutuM2),derzKg=net*((a*10+b*10)/(a*10*b*10))*v.derz*9*1.6;
  return{n:kutu,u:'kutu',l:'Alınacak fayans',r:[['Net alan',fmt(net)+' m²'],['Fire dahil (%'+fire+')',fmt(top)+' m²'],['Karo adedi',adet+' adet'],['Yapıştırıcı',Math.ceil(net*P.yapistirici/25)+' torba (25 kg)'],['Derz dolgusu',fmt(Math.ceil(derzKg*10)/10)+' kg']],w:[]}},},
duvar:{ad:'Duvar Kağıdı Hesaplama',kisa:'Rulo sayısı',spot:'Duvar genişliğini, yüksekliğini ve desen tekrarını girin; kaç rulo duvar kağıdı almanız gerektiğini öğrenin.',
 f:[['gen','Toplam duvar genişliği','m',4.2],['yuk','Duvar yüksekliği','m',2.6],['tekrar','Desen tekrarı (düzse 0)','cm',53],['en','Rulo eni','seg',[['53 cm','53'],['106 cm','106']],'53']],
 calc(v){const en=+v.en/100,serit=Math.ceil(v.gen/en),uz=v.yuk+v.tekrar/100+.1,ruloBasi=Math.floor(P.ruloBoy/uz),w=[];if(ruloBasi<1){w.push('Duvar yüksekliği rulo boyunu aşıyor.');return{n:'–',u:'',l:'Hesaplanamadı',r:[],w}}
  const rulo=Math.ceil(serit/ruloBasi);return{n:rulo,u:'rulo',l:'Alınacak duvar kağıdı',r:[['Şerit sayısı',serit+' şerit'],['Bir rulodan çıkan',ruloBasi+' şerit'],['Şerit kesim boyu',fmt(uz*100)+' cm'],['Yedek önerisi','+1 rulo (aynı parti numarası)']],w}},}};
const fmt=n=>(Math.round(n*100)/100).toLocaleString('tr-TR');
function kova(lt){const k=String(P.kovalar).split(',').map(s=>parseFloat(s.replace(',','.'))).filter(x=>x>0).sort((a,b)=>b-a);if(!k.length)return'–';let r=lt,out=[];for(const s of k){const c=Math.floor(r/s);if(c){out.push(c+' × '+fmt(s)+' lt');r-=c*s}}if(r>0.05){const sm=k.at(-1),c=Math.ceil(r/sm);out.push(c+' × '+fmt(sm)+' lt')}return out.join(' + ')||'1 × '+fmt(k.at(-1))+' lt'}

const cur=C.arac in T?C.arac:'perde',t=T[cur];
let store={};try{store=JSON.parse(localStorage.getItem('dkdArac')||'{}')}catch(e){}
const save=()=>{try{localStorage.setItem('dkdArac',JSON.stringify(store))}catch(e){}};
const $=id=>document.getElementById(id);
const esc=s=>String(s).replace(/[&<>"']/g,c=>({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'})[c]);
function vals(){const s=store[cur]||{},o={};for(const f of t.f){const d=f[2]==='seg'||f[2]==='sel'?f[4]:f[3];o[f[0]]=s[f[0]]??d}return o}
function form(){const v=vals();
 $('hs-frm').innerHTML=t.f.map(f=>{const[id,lab,u]=f,fid='f-'+id;
  if(u==='seg')return`<div class="f w"><span class="lab" id="l-${id}">${lab}</span><div class="seg" role="group" aria-labelledby="l-${id}" data-k="${id}">${f[3].map(o=>`<button type="button" data-v="${o[1]}" aria-pressed="${String(v[id])===o[1]}" class="${String(v[id])===o[1]?'on':''}">${o[0]}</button>`).join('')}</div></div>`;
  if(u==='sel')return`<div class="f w"><label for="${fid}">${lab}</label><select id="${fid}" data-k="${id}">${f[3].map(o=>`<option value="${o[1]}" ${v[id]===o[1]?'selected':''}>${o[0]}</option>`).join('')}</select></div>`;
  if(u==='chk')return`<div class="f w"><label class="chk"><input type="checkbox" id="${fid}" data-k="${id}" ${v[id]?'checked':''}>${lab}</label></div>`;
  return`<div class="f"><label for="${fid}">${lab}</label><div class="u"><input id="${fid}" data-k="${id}" type="number" inputmode="decimal" step="any" min="0" value="${v[id]}">${u==='sayi'?'':`<i>${u}</i>`}</div></div>`}).join('')}
function oku(){const o=vals(),fr=$('hs-frm');
 fr.querySelectorAll('input[type=number]').forEach(i=>{const n=parseFloat(String(i.value).replace(',','.'));o[i.dataset.k]=isFinite(n)?n:0});
 fr.querySelectorAll('input[type=checkbox]').forEach(i=>o[i.dataset.k]=i.checked);
 fr.querySelectorAll('select').forEach(i=>o[i.dataset.k]=i.value);
 fr.querySelectorAll('.seg').forEach(s=>{const b=s.querySelector('.on');if(b)o[s.dataset.k]=b.dataset.v});
 store[cur]=o;save();return o}
function sonuc(){const r=t.calc(oku());
 $('hs-res').innerHTML=`<div class="rl">${esc(r.l)}</div><div class="hbig">${esc(r.n)}<small>${esc(r.u)}</small></div><div class="rows">${r.r.map(x=>`<div><span>${esc(x[0])}</span><b>${esc(x[1])}</b></div>`).join('')}</div>${(r.w||[]).map(w=>`<div class="warn">${esc(w)}</div>`).join('')}<div class="btns"><button class="btn p" type="button" id="hs-cp">Sonucu kopyala</button><button class="btn" type="button" id="hs-rs">Sıfırla</button></div><span class="note" id="hs-m" role="status"></span>`;
 $('hs-cp').onclick=()=>{const txt=t.ad+': '+r.n+' '+r.u+'\n'+r.r.map(x=>x[0]+': '+x[1]).join('\n')+'\n'+location.href;navigator.clipboard&&navigator.clipboard.writeText(txt).then(()=>$('hs-m').textContent='Kopyalandı.',()=>$('hs-m').textContent='Kopyalanamadı.')};
 $('hs-rs').onclick=()=>{delete store[cur];save();form();sonuc()}}
const fr=$('hs-frm');if(!fr)return;
fr.addEventListener('input',sonuc);fr.addEventListener('change',sonuc);
fr.addEventListener('click',e=>{const b=e.target.closest('.seg button');if(!b)return;b.parentNode.querySelectorAll('button').forEach(x=>{x.classList.toggle('on',x===b);x.setAttribute('aria-pressed',String(x===b))});sonuc()});
fr.addEventListener('submit',e=>e.preventDefault());
form();sonuc();
})();
