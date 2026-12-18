const menu=document.querySelector('button'),nav=document.querySelector('nav');
document.documentElement.classList.add('js');
function toggle(open){
 nav.classList.toggle('open',open);
 menu.setAttribute('aria-expanded',String(open));
 menu.textContent=open?'Close':'Menu';
}
menu.onclick=()=>toggle(!nav.classList.contains('open'));
document.addEventListener('keydown',e=>{if(e.key==='Escape'&&nav.classList.contains('open')){toggle(false);menu.focus()}});
