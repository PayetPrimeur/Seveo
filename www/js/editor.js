(function(){
var S=document.currentScript,CSRF=S.getAttribute("data-csrf"),root=document.documentElement;
function lang(){return root.lang==="en"?"en":"fr"}
function el(tag,cls,txt){var e=document.createElement(tag);if(cls)e.className=cls;if(txt!=null)e.textContent=txt;return e}

[].forEach.call(document.querySelectorAll("a[href]"),function(a){
var h=a.getAttribute("href");
if(!h||h.charAt(0)!=="/"||h.charAt(1)==="/"||/^\/(admin|uploads|assets)\b/.test(h)||/\.(jpe?g|png|webp|mp4|xml|txt)(\?|#|$)/i.test(h))return;
var p=h.split("#");
a.setAttribute("href",p[0]+(p[0].indexOf("?")>-1?"&":"?")+"edit=1"+(p[1]?"#"+p[1]:""))});
document.addEventListener("submit",function(e){e.preventDefault()},true);

if(window.top===window){var pill=el("a","ve-pill","Mode édition · Terminer");pill.href="/admin/editeur.php";document.body.appendChild(pill)}

var toastT;
function toast(msg,bad){
var t=document.querySelector(".ve-toast");if(!t){t=el("div","ve-toast");t.setAttribute("role","status");document.body.appendChild(t)}
t.textContent=msg;t.className="ve-toast show"+(bad?" bad":"");clearTimeout(toastT);toastT=setTimeout(function(){t.className="ve-toast"},bad?4200:2000)}

function post(fd){
fd.append("_csrf",CSRF);
return fetch("/admin/edit-save.php",{method:"POST",body:fd,credentials:"same-origin"}).then(function(r){
return r.text().then(function(t){var j;try{j=JSON.parse(t)}catch(e){j=null}
if(!j)throw new Error(r.status===403?"Session expirée : rechargez la page.":"Réponse inattendue du serveur.");
if(!r.ok||j.error)throw new Error(j.error||"Erreur.");return j})})}

var openMod=null;
function closeMod(){if(openMod){openMod.remove();openMod=null;document.removeEventListener("keydown",onKey,true)}}
function onKey(e){if(e.key==="Escape"){e.preventDefault();closeMod()}}
function shell(title){
closeMod();
var ov=el("div","ve-ov"),m=el("div","ve-modal");m.setAttribute("role","dialog");m.setAttribute("aria-modal","true");
m.appendChild(el("h2",null,title));ov.appendChild(m);
ov.addEventListener("mousedown",function(e){if(e.target===ov)closeMod()});
document.body.appendChild(ov);openMod=ov;document.addEventListener("keydown",onKey,true);return m}

function count(s){return s.replace(/[\r\n*]/g,"").length}

function openText(target){
var slot=target.getAttribute("data-slot"),seo=target.getAttribute("data-seo")==="1";
var max=parseInt(target.getAttribute("data-max"),10)||200,min=parseInt(target.getAttribute("data-min"),10)||0;
var long=seo||target.getAttribute("data-long")==="1";
var m=shell(target.getAttribute("data-label")||"Texte");
var last=null,fields=[];
if(!seo||true){
var bar=el("div","ve-fmt");
var bg=el("button",null,"G");bg.type="button";bg.title="Mettre en gras";bg.className="ve-b";
var bd=el("button",null,"Doré");bd.type="button";bd.title="Mettre en doré";bd.className="ve-d";
function wrap(mark){if(!last)return;var a=last.selectionStart,b=last.selectionEnd;if(a===b){last.focus();return}
var v=last.value;last.value=v.slice(0,a)+mark+v.slice(a,b)+mark+v.slice(b);last.focus();last.setSelectionRange(a+mark.length,b+mark.length);last.dispatchEvent(new Event("input"))}
bg.addEventListener("mousedown",function(e){e.preventDefault()});bd.addEventListener("mousedown",function(e){e.preventDefault()});
bg.addEventListener("click",function(){wrap("**")});bd.addEventListener("click",function(){wrap("*")});
bar.appendChild(bg);bar.appendChild(bd);bar.appendChild(el("span","ve-fmt-h","Sélectionnez des mots puis cliquez."));m.appendChild(bar)}
function field(lab,val){
var w=el("label","ve-f");w.appendChild(el("span",null,lab));
var ta=el("textarea");ta.value=val;ta.rows=seo?14:(long?5:2);w.appendChild(ta);
var c=el("small","ve-c");w.appendChild(c);
function upd(){var n=count(ta.value);c.textContent=n+" caractères"+(seo?" (entre "+min+" et "+max+")":" sur "+max+" maximum");c.className="ve-c"+((n>max||(seo&&n<min))?" over":"")}
ta.addEventListener("input",upd);ta.addEventListener("focus",function(){last=ta});upd();m.appendChild(w);fields.push(ta);return ta}
var fr=field(seo?"Texte":"Français",target.getAttribute("data-raw-fr")||"");
var en=seo?null:field("English",target.getAttribute("data-raw-en")||"");
if(!seo&&lang()==="en"&&en)last=en;else last=fr;
var err=el("p","ve-err");err.setAttribute("role","alert");m.appendChild(err);
var row=el("div","ve-act");
var save=el("button","ve-save","Enregistrer");save.type="button";
var cancel=el("button","ve-cancel","Annuler");cancel.type="button";
row.appendChild(save);row.appendChild(cancel);m.appendChild(row);
cancel.addEventListener("click",closeMod);
function doSave(){
err.textContent="";save.disabled=true;save.textContent="Enregistrement…";
var fd=new FormData();fd.append("do","text");fd.append("slot",slot);fd.append("fr",fr.value);fd.append("en",en?en.value:"");
post(fd).then(function(j){
[].forEach.call(document.querySelectorAll('[data-slot="'+slot+'"]'),function(n){
if(seo){n.innerHTML=j.html;n.setAttribute("data-raw-fr",j.rawFr)}
else{n.setAttribute("data-fr",j.fr);n.setAttribute("data-en",j.en);n.setAttribute("data-raw-fr",j.rawFr);n.setAttribute("data-raw-en",j.rawEn);n.innerHTML=j[lang()]}});
closeMod();toast("Enregistré")
}).catch(function(e){err.textContent=e.message;save.disabled=false;save.textContent="Enregistrer"})}
save.addEventListener("click",doSave);
m.addEventListener("keydown",function(e){if((e.ctrlKey||e.metaKey)&&e.key==="Enter"){e.preventDefault();doSave()}});
setTimeout(function(){(last||fr).focus()},30)}

var ICONS=null;try{ICONS=JSON.parse(document.getElementById("ve-icons").textContent)}catch(e){ICONS={}}
function openIcon(n){
var slot=n.getAttribute("data-icon-slot");
var m=shell(n.getAttribute("data-icon-label")||"Icône");
m.appendChild(el("p","ve-hint","Envoyez l’image de votre choix (PNG, WebP ou JPG, de préférence carrée et sur fond transparent). Elle garde ses couleurs."));
var err=el("p","ve-err");err.setAttribute("role","alert");
var inp=el("input");inp.type="file";inp.accept="image/png,image/webp,image/jpeg";inp.hidden=true;m.appendChild(inp);
function done(j,msg){[].forEach.call(document.querySelectorAll('[data-icon-slot="'+slot+'"]'),function(x){x.innerHTML=j.html});closeMod();toast(msg)}
var up=el("div","ve-act"),ch=el("button","ve-save","Envoyer mon image");ch.type="button";
var rs=el("button","ve-cancel","Icône d’origine");rs.type="button";
up.appendChild(ch);up.appendChild(rs);m.appendChild(up);
ch.addEventListener("click",function(){inp.click()});
inp.addEventListener("change",function(){if(!inp.files.length)return;err.textContent="";ch.disabled=true;ch.textContent="Envoi…";
var fd=new FormData();fd.append("do","icon_upload");fd.append("slot",slot);fd.append("photo",inp.files[0]);
post(fd).then(function(j){done(j,"Image enregistrée")}).catch(function(e){err.textContent=e.message;ch.disabled=false;ch.textContent="Envoyer mon image"})});
rs.addEventListener("click",function(){err.textContent="";var fd=new FormData();fd.append("do","icon_reset");fd.append("slot",slot);
post(fd).then(function(j){done(j,"Icône d’origine rétablie")}).catch(function(e){err.textContent=e.message})});
m.appendChild(el("p","ve-hint","Ou choisissez un pictogramme prêt à l’emploi :"));
var g=el("div","ve-icons");
Object.keys(ICONS).forEach(function(k){
var b=el("button","ve-ic");b.type="button";b.title=ICONS[k].label;b.setAttribute("aria-label",ICONS[k].label);b.innerHTML=ICONS[k].svg;
b.appendChild(el("span",null,ICONS[k].label));
b.addEventListener("click",function(){err.textContent="";var fd=new FormData();fd.append("do","icon");fd.append("slot",slot);fd.append("icon",k);
post(fd).then(function(j){done(j,"Icône enregistrée")}).catch(function(e){err.textContent=e.message})});
g.appendChild(b)});
m.appendChild(g);m.appendChild(err);
var row=el("div","ve-act"),cl=el("button","ve-cancel","Fermer");cl.type="button";cl.addEventListener("click",closeMod);row.appendChild(cl);m.appendChild(row)}

function setImg(slot,url){
[].forEach.call(document.querySelectorAll('img[data-img-slot="'+slot+'"]'),function(i){i.src=url})}
function openImg(img){
var slot=img.getAttribute("data-img-slot");
var m=shell(img.getAttribute("data-img-label")||"Photo");
var pv=el("img","ve-prev");pv.src=img.currentSrc||img.src;pv.alt="";m.appendChild(pv);
m.appendChild(el("p","ve-hint","JPG, PNG ou WebP, 8 Mo maximum. Une photo horizontale, assez grande, donne le meilleur rendu."));
var err=el("p","ve-err");err.setAttribute("role","alert");m.appendChild(err);
var inp=el("input");inp.type="file";inp.accept="image/jpeg,image/png,image/webp";inp.hidden=true;m.appendChild(inp);
var row=el("div","ve-act");
var ch=el("button","ve-save","Choisir une photo");ch.type="button";
var rs=el("button","ve-cancel","Photo d’origine");rs.type="button";
var cl=el("button","ve-cancel","Fermer");cl.type="button";
row.appendChild(ch);row.appendChild(rs);row.appendChild(cl);m.appendChild(row);
cl.addEventListener("click",closeMod);
ch.addEventListener("click",function(){inp.click()});
function busy(b){ch.disabled=b;rs.disabled=b;ch.textContent=b?"Envoi…":"Choisir une photo"}
inp.addEventListener("change",function(){
if(!inp.files.length)return;err.textContent="";busy(true);
var fd=new FormData();fd.append("do","image");fd.append("slot",slot);fd.append("photo",inp.files[0]);
post(fd).then(function(j){setImg(slot,j.url);closeMod();toast("Photo enregistrée")}).catch(function(e){err.textContent=e.message;busy(false)})});
rs.addEventListener("click",function(){
if(!confirm("Remettre la photo d’origine ?"))return;
busy(true);var fd=new FormData();fd.append("do","image_reset");fd.append("slot",slot);
post(fd).then(function(j){setImg(slot,j.url);closeMod();toast("Photo d’origine rétablie")}).catch(function(e){err.textContent=e.message;busy(false)})})}

function addImgButtons(){
[].forEach.call(document.querySelectorAll("img[data-img-slot]"),function(img){
if(img._ve)return;img._ve=true;
var p=img.parentNode;if(getComputedStyle(p).position==="static")p.style.position="relative";
var b=el("button","ve-imgbtn","Photo");b.type="button";b.title="Changer la photo";b._img=img;p.appendChild(b);
function place(){var small=img.clientWidth<200;b.className="ve-imgbtn"+(small?" sm":"");
b.style.top=small?(img.offsetTop+4)+"px":(img.offsetTop+(img.clientHeight>500?100:12))+"px";
b.style.left=small?(img.offsetLeft+4)+"px":"auto";b.style.right=small?"auto":"14px"}
place();img.addEventListener("load",place);window.addEventListener("resize",place)})}
addImgButtons();window.addEventListener("load",addImgButtons);

document.addEventListener("click",function(e){
var t=e.target;if(!t.closest)return;
if(t.closest(".ve-modal,.ve-ov,.ve-pill"))return;
var ib=t.closest(".ve-imgbtn");
if(ib){e.preventDefault();e.stopPropagation();openImg(ib._img);return}
var ic=t.closest("[data-icon-slot]");
if(ic){e.preventDefault();e.stopPropagation();openIcon(ic);return}
var n=t.closest("[data-slot]");
if(!n){var c=t.closest("a,button");if(c)n=c.querySelector("[data-slot]")}
if(n){e.preventDefault();e.stopPropagation();openText(n)}
},true);
})();
