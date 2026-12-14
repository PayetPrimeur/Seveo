(function(){
var frame=document.getElementById("vs-frame"),sel=document.getElementById("vs-page"),stage=document.getElementById("vs-stage"),view=document.getElementById("vs-view");
function url(u){return u+(u.indexOf("?")>-1?"&":"?")+"edit=1"}
sel.addEventListener("change",function(){frame.src=url(sel.value)});
frame.addEventListener("load",function(){
var p="/";
try{p=frame.contentWindow.location.pathname}catch(e){return}
view.href=p;
for(var i=0;i<sel.options.length;i++){if(sel.options[i].value===p){sel.selectedIndex=i;return}}
});
[].forEach.call(document.querySelectorAll("[data-dev]"),function(b){
b.addEventListener("click",function(){
[].forEach.call(document.querySelectorAll("[data-dev]"),function(x){x.setAttribute("aria-pressed",String(x===b))});
stage.className="vs-stage"+(b.dataset.dev==="mobile"?" is-mobile":"")})});
})();
