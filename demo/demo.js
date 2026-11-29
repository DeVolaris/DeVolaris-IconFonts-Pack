(function(){var M=null,mode='font',cat='',q=document.getElementById('q'),out=document.getElementById('out'),sys=document.getElementById('sys');
Object.keys(DVI_SYS).forEach(function(k){var o=document.createElement('option');o.value=k;o.textContent=DVI_SYS[k].title;sys.appendChild(o)});
fetch('../dvi-manifest.json').then(function(r){return r.json()}).then(function(m){M=m.icons;nav();draw()}).catch(function(){M=DVI.names.map(function(n){return{name:n,code:'',tags:DVI.tags[n],category:DVI.category[n],aliases:Object.keys(DVI.aliases).filter(function(a){return DVI.aliases[a]===n}),since:''}});nav();draw()});
function nav(){var c=document.getElementById('cats'),h='<button data-c="" class="on">Усі<b>'+M.length+'</b></button>';DVI_CATS.forEach(function(x){var n=M.filter(function(i){return i.category===x.id}).length;h+='<button data-c="'+x.id+'">'+x.label+'<b>'+n+'</b></button>'});c.innerHTML=h;
c.addEventListener('click',function(e){var b=e.target.closest('button');if(!b)return;cat=b.dataset.c;c.querySelectorAll('button').forEach(function(x){x.classList.toggle('on',x===b)});draw()})}
function match(i,s){if(!s)return true;return i.name.indexOf(s)>=0||i.tags.toLowerCase().indexOf(s)>=0||(i.aliases||[]).some(function(a){return a.indexOf(s)>=0})}
function card(i){return '<button class="ic" data-n="'+i.name+'" title="'+i.tags+((i.aliases||[]).length?' · аліаси: '+i.aliases.join(', '):'')+'">'+(i.since==='1.2.0'?'<i class="new">NEW</i>':'')+(mode==='font'?'<i class="dvi dvi-'+i.name+'"></i>':DVI.svg(i.name))+'<b>'+i.name+'</b><small>'+(i.code?'U+'+i.code.toUpperCase():'')+'</small></button>'}
function draw(){var s=(q.value||'').toLowerCase().trim(),only=sys.value?DVI_SYS[sys.value].icons:null,h='',n=0;
DVI_CATS.forEach(function(c){if(cat&&c.id!==cat)return;var L=M.filter(function(i){return i.category===c.id&&match(i,s)&&(!only||only.indexOf(i.name)>=0)});if(!L.length)return;n+=L.length;h+='<h3>'+c.label+' <span>· '+L.length+'</span></h3><div class="grid">'+L.map(card).join('')+'</div>'});
out.innerHTML=h;document.getElementById('none').hidden=n>0;applyColor()}
function applyColor(){var v=document.getElementById('col').value;out.querySelectorAll('.ic').forEach(function(x){x.style.color=v})}
q.addEventListener('input',draw);sys.addEventListener('change',draw);document.getElementById('sz').addEventListener('input',function(e){document.body.style.setProperty('--sz',e.target.value+'px')});
document.getElementById('col').addEventListener('input',function(e){applyColor();document.documentElement.style.setProperty('--acc',e.target.value)});
document.querySelectorAll('.seg button').forEach(function(b){b.addEventListener('click',function(){document.querySelectorAll('.seg button').forEach(function(x){x.classList.toggle('on',x===b)});mode=b.dataset.mode;draw()})});
document.getElementById('theme').addEventListener('click',function(){document.body.classList.toggle('light')});
out.addEventListener('click',function(e){var b=e.target.closest('.ic');if(!b)return;var n=b.dataset.n,t=e.shiftKey?DVI.svg(n):e.altKey?"dvi('"+n+"')":'<i class="dvi dvi-'+n+'" aria-hidden="true"></i>';
(navigator.clipboard?navigator.clipboard.writeText(t):Promise.reject()).then(function(){toast('Скопійовано: '+(e.shiftKey?'SVG ':e.altKey?'PHP ':'')+n)},function(){toast(n)})});
function toast(t){var e=document.getElementById('toast');e.textContent=t;e.classList.add('on');clearTimeout(e._t);e._t=setTimeout(function(){e.classList.remove('on')},1400)}})();
