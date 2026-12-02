(function(){
var rm=window.matchMedia('(prefers-reduced-motion: reduce)').matches;
/* Words light up while scrolling */
var w=document.querySelector('[data-words]'),spans=[];
if(w){var keys=(w.getAttribute('data-keys')||'corner., tea,, smile,').split(/,\s+/).map(function(k){return k.trim();});
w.innerHTML=w.textContent.trim().split(/\s+/).map(function(t){return '<span class="w'+(keys.indexOf(t)>-1?' is-key':'')+'">'+t+'</span>';}).join(' ');
spans=w.querySelectorAll('.w');}
/* Story */
var story=document.querySelector('[data-story]');
if(story){var ms=story.querySelectorAll('.h3-moment'),imgs=story.querySelectorAll('.h3-story__frame img'),dots=story.querySelectorAll('.h3-story__dots i');
function set(i){[ms,imgs,dots].forEach(function(l){l.forEach(function(e,k){e.classList.toggle('is-on',k===i);});});}
if('IntersectionObserver' in window){var io=new IntersectionObserver(function(es){es.forEach(function(e){if(e.isIntersecting){set(Array.prototype.indexOf.call(ms,e.target));}});},{rootMargin:'-45% 0px -45% 0px'});ms.forEach(function(m){io.observe(m);});}}
/* Heart draws as the last section arrives */
var hs=document.querySelector('[data-heart]');
function tick(){var vh=window.innerHeight;
if(spans.length){var r=w.getBoundingClientRect(),p=rm?1:Math.max(0,Math.min(1,(vh*.85-r.top)/(r.height+vh*.3))),n=Math.round(p*spans.length);
spans.forEach(function(s,i){s.classList.toggle('is-lit',i<n);});}
if(hs){var h=hs.getBoundingClientRect(),q=rm?1:Math.max(0,Math.min(1,(vh-h.top)/(vh*.85)));
hs.style.setProperty('--draw',(1-q).toFixed(3));hs.classList.toggle('is-full',q>.98);}}
/* Steps: thread draws between the numbers, a heart travels along it */
var sw=document.querySelector('[data-steps-heart]');
if(sw){var ns=sw.querySelectorAll('.h3-step__n'),stp=sw.querySelectorAll('.h3-step'),base=sw.querySelector('.h3-steps__base'),love=sw.querySelector('.h3-steps__love'),trav=sw.querySelector('.h3-steps__traveller'),A,B;
function measure(){var w=sw.getBoundingClientRect();function c(e){var r=e.getBoundingClientRect();return [r.left-w.left+r.width/2,r.top-w.top+r.height/2];}
A=c(ns[0]);B=c(ns[ns.length-1]);[base,love].forEach(function(l){l.setAttribute('x1',A[0]);l.setAttribute('y1',A[1]);l.setAttribute('x2',B[0]);l.setAttribute('y2',B[1]);});}
function stepsTick(){if(!A)measure();var vh=window.innerHeight,r=sw.getBoundingClientRect(),p=rm?1:Math.max(0,Math.min(1,(vh*.8-r.top)/(r.height*.9+vh*.15)));
love.style.strokeDashoffset=(1-p).toFixed(3);trav.style.transform='translate('+(A[0]+(B[0]-A[0])*p)+'px,'+(A[1]+(B[1]-A[1])*p)+'px)';
var n=ns.length;if(window.innerWidth<=900){var last=false;stp.forEach(function(s,i){var on=rm||s.getBoundingClientRect().top<vh*.72;s.classList.toggle('is-lit',on);if(i===n-1)last=on;});sw.classList.toggle('is-done',last);sw.classList.remove('is-moving');return;}
stp.forEach(function(s,i){s.classList.toggle('is-lit',p>=i/(n-1)-.001&&p>0.02||i===0&&p>0.02);});sw.classList.toggle('is-done',p>=.999);sw.classList.toggle('is-moving',p>0.02&&p<.999);}
window.addEventListener('resize',function(){measure();stepsTick();});window.addEventListener('scroll',function(){requestAnimationFrame(stepsTick);},{passive:true});
window.addEventListener('load',function(){measure();stepsTick();});measure();stepsTick();}
/* Floating hearts in every section, like the banner */
if(!rm){document.querySelectorAll('.h3 > section:not(.h3-hero)').forEach(function(sec){
var n=Math.max(5,Math.min(14,Math.round(sec.offsetHeight/220))),box=document.createElement('div');box.className='h3-hearts h3-hearts--section';box.setAttribute('aria-hidden','true');
for(var i=0;i<n;i++){var s=document.createElementNS('http://www.w3.org/2000/svg','svg');s.setAttribute('viewBox','0 0 24 22');
s.innerHTML='<use href="#h3-heart"/>';if(i%2)s.setAttribute('class','is-sky');
s.style.cssText='--x:'+(3+Math.random()*94).toFixed(1)+'%;--y:'+(15+Math.random()*85).toFixed(1)+'%;--s:'+(8+Math.random()*9).toFixed(0)+'px;--t:'+(15+Math.random()*10).toFixed(1)+'s;--dl:-'+(Math.random()*20).toFixed(1)+'s';
box.appendChild(s);}sec.insertBefore(box,sec.firstChild);});}
var raf;window.addEventListener('scroll',function(){cancelAnimationFrame(raf);raf=requestAnimationFrame(tick);},{passive:true});
window.addEventListener('resize',tick);tick();
})();
/* Service cards on tablets and phones: glide sideways while the page scrolls down */
(function(){if(window.__icsPanelsAuto)return;window.__icsPanelsAuto=1;
var mq=window.matchMedia('(max-width: 1140px)');if(window.matchMedia('(prefers-reduced-motion: reduce)').matches)return;
[].slice.call(document.querySelectorAll('.h3-panels')).forEach(function(row){var user=false,cur=null,raf=0;
function target(){var r=row.getBoundingClientRect(),vh=window.innerHeight,p=(vh*0.85-r.top)/(vh*0.7);p=Math.max(0,Math.min(1,p));return p*(row.scrollWidth-row.clientWidth);}
function tick(){raf=0;if(!mq.matches||user)return;var t=target();if(cur===null)cur=row.scrollLeft;cur+=(t-cur)*0.18;row.scrollLeft=cur;if(Math.abs(t-cur)>0.5)raf=requestAnimationFrame(tick);}
function onScroll(){if(!mq.matches)return;var r=row.getBoundingClientRect();if(r.bottom<0||r.top>window.innerHeight){if(user){user=false;cur=null;}return;}if(!user){row.style.scrollSnapType='none';if(!raf)raf=requestAnimationFrame(tick);}}
['touchstart','pointerdown'].forEach(function(ev){row.addEventListener(ev,function(){user=true;cur=null;row.style.scrollSnapType='';},{passive:true});});
window.addEventListener('scroll',onScroll,{passive:true});onScroll();});})();
