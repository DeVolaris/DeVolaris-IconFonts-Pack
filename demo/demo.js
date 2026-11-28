(function(){var M=null,mode='font',q=document.getElementById('q'),g=document.getElementById('grid');
fetch('../dvi-manifest.json').then(function(r){return r.json()}).then(function(m){M=m.icons;draw()}).catch(function(){M=DVI.names.map(function(n){return{name:n,code:'',tags:DVI.tags[n]}});draw()});
function draw(){var s=(q.value||'').toLowerCase().trim(),h='',n=0;M.forEach(function(i){if(s&&i.name.indexOf(s)<0&&i.tags.indexOf(s)<0)return;n++;
h+='<button class="ic" data-n="'+i.name+'" title="'+i.tags+'">'+(mode==='font'?'<i class="dvi dvi-'+i.name+'"></i>':DVI.svg(i.name))+'<b>'+i.name+'</b><small>'+(i.code?'U+'+i.code.toUpperCase():'')+'</small></button>'});
g.innerHTML=h;document.getElementById('none').hidden=n>0}
q.addEventListener('input',draw);document.getElementById('sz').addEventListener('input',function(e){document.body.style.setProperty('--sz',e.target.value+'px')});
document.getElementById('col').addEventListener('input',function(e){document.querySelectorAll('.ic').forEach(function(x){x.style.color=e.target.value});document.documentElement.style.setProperty('--acc',e.target.value)});
document.querySelectorAll('.seg button').forEach(function(b){b.addEventListener('click',function(){document.querySelectorAll('.seg button').forEach(function(x){x.classList.toggle('on',x===b)});mode=b.dataset.mode;draw()})});
document.getElementById('theme').addEventListener('click',function(){document.body.classList.toggle('light')});
g.addEventListener('click',function(e){var b=e.target.closest('.ic');if(!b)return;var t=mode==='font'?'<i class="dvi dvi-'+b.dataset.n+'" aria-hidden="true"></i>':DVI.svg(b.dataset.n);
(navigator.clipboard?navigator.clipboard.writeText(t):Promise.reject()).then(function(){toast('Скопійовано: '+b.dataset.n)},function(){toast(b.dataset.n)})});
function toast(t){var e=document.getElementById('toast');e.textContent=t;e.classList.add('on');clearTimeout(e._t);e._t=setTimeout(function(){e.classList.remove('on')},1400)}})();
