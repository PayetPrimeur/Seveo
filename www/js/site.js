(function(){
var COPY={fr:{copy:"Copier l'adresse",done:"Adresse copiée",select:"Sélectionnée, à copier"},en:{copy:"Copy address",done:"Address copied",select:"Selected, press copy"}};
var lang="fr";
function apply(n){lang=n;document.documentElement.lang=n;
document.querySelectorAll("[data-fr][data-en]").forEach(function(e){e.innerHTML=e.getAttribute("data-"+n)});
document.querySelectorAll("[data-fr-alt][data-en-alt]").forEach(function(e){e.alt=e.getAttribute("data-"+n+"-alt")});
document.querySelectorAll(".lang button").forEach(function(b){b.setAttribute("aria-pressed",String(b.dataset.lang===n))});
try{localStorage.setItem("seveo-lang",n)}catch(e){}}
try{if(localStorage.getItem("seveo-lang")==="en")apply("en")}catch(e){}
document.querySelectorAll(".lang button").forEach(function(b){b.addEventListener("click",function(){apply(b.dataset.lang)})});
document.querySelectorAll("[data-cslider]").forEach(function(cs){
var tr=cs.querySelector(".pgrid"),pv=cs.querySelector(".cs-prev"),nx=cs.querySelector(".cs-next");
function upd(){var max=tr.scrollWidth-tr.clientWidth,over=max>2;pv.hidden=nx.hidden=!over;if(over){pv.disabled=tr.scrollLeft<=2;nx.disabled=tr.scrollLeft>=max-2}}
function go(d){tr.scrollBy({left:d*tr.clientWidth,behavior:"smooth"})}
pv.addEventListener("click",function(){go(-1)});nx.addEventListener("click",function(){go(1)});
tr.addEventListener("scroll",upd,{passive:true});window.addEventListener("resize",upd);upd()});
document.querySelectorAll("[data-count]").forEach(function(el){
var end=parseInt(el.getAttribute("data-count"),10),sfx=el.textContent.trim().replace(/^\d+/,"");
if(window.matchMedia("(prefers-reduced-motion:reduce)").matches||!("IntersectionObserver" in window))return;
el.textContent="0"+sfx;
var io2=new IntersectionObserver(function(es){es.forEach(function(e){if(!e.isIntersecting)return;io2.disconnect();
var t0=null;function step(t){if(t0===null)t0=t;var k=Math.min(1,(t-t0)/1100);el.textContent=String(Math.round(end*(1-Math.pow(1-k,3))))+sfx;if(k<1)requestAnimationFrame(step)}
requestAnimationFrame(step)})},{threshold:.6});io2.observe(el)});
document.querySelectorAll(".hero-video").forEach(function(v){
var c=navigator.connection||{};
if(window.matchMedia("(prefers-reduced-motion:reduce)").matches||c.saveData||window.matchMedia("(max-width:760px)").matches||/^(slow-2g|2g|3g)$/.test(c.effectiveType||"")){v.removeAttribute("autoplay");v.pause();v.querySelectorAll("source").forEach(function(s){s.remove()});v.load();return}
var p=v.play();if(p&&p.catch)p.catch(function(){});
if("IntersectionObserver" in window)new IntersectionObserver(function(es){es.forEach(function(e){if(e.isIntersecting){var q=v.play();if(q&&q.catch)q.catch(function(){})}else v.pause()})}).observe(v)});
var nav=document.querySelector(".nav"),bg=document.querySelector(".burger");
if(nav&&bg){
function setMenu(o){nav.classList.toggle("open",o);document.documentElement.classList.toggle("menu-open",o);bg.setAttribute("aria-expanded",String(o))}
bg.addEventListener("click",function(){setMenu(!nav.classList.contains("open"))});
nav.querySelectorAll(".nav-links a").forEach(function(a){a.addEventListener("click",function(){setMenu(false)})});
document.addEventListener("keydown",function(e){if(e.key==="Escape")setMenu(false)});
window.matchMedia("(min-width:1201px)").addEventListener("change",function(e){if(e.matches)setMenu(false)});
}
var dd=document.querySelector(".dd"),db=document.querySelector(".dd-btn");
var pinned=false;
function setDD(o){dd.classList.toggle("open",o);db.setAttribute("aria-expanded",String(o));if(!o)pinned=false}

db.addEventListener("click",function(e){e.stopPropagation();
if(!dd.classList.contains("open")){setDD(true);pinned=true}
else if(pinned){setDD(false)}
else{pinned=true}});
document.addEventListener("click",function(e){if(!dd.contains(e.target))setDD(false)});
document.addEventListener("keydown",function(e){if(e.key==="Escape"){setDD(false);db.focus()}});
if(window.matchMedia("(hover:hover)").matches){dd.addEventListener("mouseenter",function(){setDD(true)});dd.addEventListener("mouseleave",function(){if(!pinned)setDD(false)})}
var btn=document.getElementById("copy-btn"),mail=document.getElementById("mail");
if(btn){var back=function(){setTimeout(function(){btn.textContent=COPY[lang].copy},2400)};
var sel=function(){var r=document.createRange();r.selectNodeContents(mail);var s=getSelection();s.removeAllRanges();s.addRange(r);btn.textContent=COPY[lang].select;back()};
btn.addEventListener("click",function(){try{navigator.clipboard.writeText(mail.textContent.trim()).then(function(){btn.textContent=COPY[lang].done;back()},sel)}catch(e){sel()}})}
document.querySelectorAll("[data-slider]").forEach(function(sl){
var track=sl.querySelector(".slides"),prev=sl.querySelector(".sl-prev"),next=sl.querySelector(".sl-next"),cnt=sl.querySelector(".sl-count"),n=track.children.length;
function idx(){return Math.round(track.scrollLeft/track.clientWidth)}
function upd(){var i=idx();prev.disabled=i<=0;next.disabled=i>=n-1;if(cnt)cnt.textContent=(i+1)+" / "+n}
function go(d){track.scrollTo({left:(idx()+d)*track.clientWidth,behavior:"smooth"})}
prev.addEventListener("click",function(){go(-1)});next.addEventListener("click",function(){go(1)});
track.addEventListener("scroll",function(){clearTimeout(track._t);track._t=setTimeout(upd,60)});
track.addEventListener("keydown",function(e){if(e.key==="ArrowLeft"){e.preventDefault();go(-1)}if(e.key==="ArrowRight"){e.preventDefault();go(1)}});
window.addEventListener("resize",upd);upd()});

var panels=document.querySelector("[data-panels]");
if(panels){var items=[].slice.call(panels.querySelectorAll(".panel"));
function act(p){items.forEach(function(x){x.classList.toggle("is-active",x===p)})}
act(items[0]);
items.forEach(function(p){
p.addEventListener("mouseenter",function(){act(p)});
p.addEventListener("focusin",function(){act(p)});
p.addEventListener("click",function(e){
if(window.matchMedia("(min-width:901px)").matches&&!p.classList.contains("is-active")){e.preventDefault();act(p)}})})}

var VE=document.documentElement.classList.contains("ve");
var TXT_OFF=VE||window.matchMedia("(prefers-reduced-motion:reduce)").matches||!("IntersectionObserver" in window);
if(!TXT_OFF){
var SKIP=".panel,.pcard,.pgrid,.slides,form,.resa,.nav,header,footer,.dd,.lang,.sheet-info,.sugg,.cfilter,.arch-n,[data-count],#mail,.lead-no";
var tt=[].slice.call(document.querySelectorAll("main h1,main h2,main h3")).filter(function(el){return !el.closest(SKIP)&&el.textContent.trim().length>1&&!el.querySelector("#mail")});
function splitNodes(root,mk){
var idx=0,total=0;
(function count(n){n.childNodes.forEach(function(c){if(c.nodeType===3)total+=c.nodeValue.replace(/\s+/g,"").length;else if(c.nodeType===1)count(c)})})(root);
var src=root.cloneNode(true);root.innerHTML="";
(function walk(node,parent){
node.childNodes.forEach(function(n){
if(n.nodeType===3){
n.nodeValue.split(/(\s+)/).forEach(function(w){
if(!w)return;
if(/^\s+$/.test(w)){parent.appendChild(document.createTextNode(" "));return}
idx=mk(w,parent,idx,total)})}
else if(n.nodeType===1){var c=n.cloneNode(false);parent.appendChild(c);walk(n,c)}})})(src,root);
}
function mkWord(w,parent,i,total){var s=document.createElement("span");s.className="tw";s.textContent=w;s.style.animationDelay=Math.round(i*Math.min(50,650/Math.max(total/6,1)))+"ms";parent.appendChild(s);return i+1}
function mkChar(w,parent,i,total){var wd=document.createElement("span");wd.className="tww";var step=Math.min(24,1150/total);
w.split("").forEach(function(ch){var s=document.createElement("span");s.className="tc";s.textContent=ch;s.style.animationDelay=Math.round(i*step)+"ms";wd.appendChild(s);i++});parent.appendChild(wd);return i}
function mkBlurWord(w,parent,i,total){var s=document.createElement("span");s.className="tc tcw";s.textContent=w;s.style.animationDelay=Math.round(i*Math.min(22,1050/Math.max(total/6,1)))+"ms";parent.appendChild(s);return i+1}
function play(el){
var title=/^H[1-3]$/.test(el.tagName);
var len=el.textContent.trim().length;
if(len<=140)splitNodes(el,mkChar);
else splitNodes(el,mkBlurWord);
el.classList.add("on");
}
var tio=new IntersectionObserver(function(es){es.forEach(function(e){if(e.isIntersecting){tio.unobserve(e.target);play(e.target)}})},{threshold:0,rootMargin:"0px 0px -8% 0px"});
tt.forEach(function(el){el.classList.add("ta");tio.observe(el)});
setTimeout(function(){tt.forEach(function(el){if(!el.classList.contains("on")){var r=el.getBoundingClientRect();if(r.top<innerHeight&&r.bottom>0){tio.unobserve(el);play(el)}}})},1500);
}
var RV=".pcta,.sec-head,.maison-head>*,.founder,.contact-in>*,.contact-top>*,.contact-box,.cta-in>*,.ci-item,.intro-copy>*,.crea-card,.profile,.iv,.end-in>*,.hist-in>*,.hist-stat,.seo-in>*,.seo-fig,.seo-contact-in>*,.seo-row,.opole,.offer>*,.cfilter,.panel,.qual,.sheet-media,.sheet-info>*,.resa-box,.sugg h2";
var rv=[].slice.call(document.querySelectorAll(RV)).filter(function(el){if(el.classList.contains("ta")){el.classList.add("in");return false}return true});
if(rv.length){
var calm=VE||window.matchMedia("(prefers-reduced-motion:reduce)").matches;
if(calm||!("IntersectionObserver" in window)){rv.forEach(function(el){el.classList.add("in")})}
else{
var seen=new Map();
rv.forEach(function(el){var k=el.parentNode;var n=seen.get(k)||0;seen.set(k,n+1);el.style.setProperty("--d",Math.min(n%4,3)*90+"ms")});
var io=new IntersectionObserver(function(es){es.forEach(function(e){if(e.isIntersecting){e.target.classList.add("in");io.unobserve(e.target)}})},{threshold:.12,rootMargin:"0px 0px -6% 0px"});
rv.forEach(function(el){io.observe(el);el.addEventListener("transitionend",function(e){if(e.target===el&&e.propertyName==="opacity")el.classList.add("done")})});
}}

(function(){var cv=document.querySelector(".particles");if(!cv||!cv.getContext)return;
var box=cv.parentNode,ctx=cv.getContext("2d"),calm=window.matchMedia("(prefers-reduced-motion:reduce)").matches;
var W=0,H=0,dpr=1,P=[],raf=0,last=0,vis=false,inView=false;
function build(){var r=box.getBoundingClientRect();W=Math.max(1,r.width);H=Math.max(1,r.height);dpr=Math.min(window.devicePixelRatio||1,2);
cv.width=W*dpr;cv.height=H*dpr;ctx.setTransform(dpr,0,0,dpr,0,0);
var n=Math.min(160,Math.round(W*H/6000));P=[];
for(var i=0;i<n;i++)P.push({x:Math.random()*W,y:Math.random()*H,r:.9+Math.random()*2,a:.3+Math.random()*.5,
vx:(Math.random()-.5)*10,vy:-2-Math.random()*8,ph:Math.random()*6.28,sp:.2+Math.random()*.5})}
function draw(t){ctx.clearRect(0,0,W,H);
for(var i=0;i<P.length;i++){var p=P[i],tw=.65+.35*Math.sin(t*.001*p.sp+p.ph);
ctx.beginPath();ctx.arc(p.x,p.y,p.r,0,6.283);ctx.fillStyle="rgba(200,169,106,"+(p.a*tw).toFixed(3)+")";ctx.fill()}}
function step(now){raf=0;if(!vis)return;var dt=Math.min((now-last)/1000,.05);last=now;
for(var i=0;i<P.length;i++){var p=P[i];p.x+=(p.vx+Math.sin(now*.0003*p.sp+p.ph)*4)*dt;p.y+=p.vy*dt;
if(p.x<-4)p.x=W+4;else if(p.x>W+4)p.x=-4;if(p.y<-4){p.y=H+4;p.x=Math.random()*W}}
draw(now);raf=requestAnimationFrame(step)}
function start(){if(!raf&&vis&&!calm){last=performance.now();raf=requestAnimationFrame(step)}}
build();draw(0);
if(calm)return;
if("IntersectionObserver" in window){new IntersectionObserver(function(es){inView=es[0].isIntersecting;vis=inView&&!document.hidden;if(vis)start()},{rootMargin:"80px"}).observe(box)}else{inView=true;vis=true;start()}
document.addEventListener("visibilitychange",function(){vis=inView&&!document.hidden;if(vis)start()});
var rt;window.addEventListener("resize",function(){clearTimeout(rt);rt=setTimeout(function(){build();draw(performance.now())},150)})})();
})();