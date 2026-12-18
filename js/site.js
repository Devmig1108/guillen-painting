const menu = document.querySelector('.menu'), nav = document.querySelector('nav');
function toggle(open){
    nav.classList.toggle('open',open);
    menu.setAttribute('aria-expanded',String(open));
    menu.textContent=open?'Close ×':'Menu ☰';
}
menu.onclick=()=>toggle(!nav.classList.contains('open'));
document.addEventListener('keydown',e=>{
    if(e.key==='Escape' && nav.classList.contains('open')){toggle(false);menu.focus()}
});
const cover=document.querySelector('.home .cover');
if(cover){
    const slides=[
        [cover.src,'Kitchen remodel',cover.alt],
        ['/images/steps.webp','Entryway tile','Patterned tile risers at a front entry'],
        ['/images/commercial.webp','Commercial doors','Crew installing a large metal door']
    ];
    let index=0;
    document.querySelectorAll('.controls button').forEach((btn,n)=>btn.onclick=()=>{
        index=(index+(n?1:-1)+slides.length)%slides.length;
        const [url,title,alt]=slides[index];
        cover.src=url;
        cover.alt=alt;
        document.querySelector('#caption').textContent=title;
        document.querySelector('#counter').textContent='0'+(index+1)+' / 03';
        if(!matchMedia('(prefers-reduced-motion: reduce)').matches)cover.animate([{opacity:.45},{opacity:1}],300);
    });
}
const modal=document.querySelector('dialog');
if(modal){
    const links=[...document.querySelectorAll('.gallery a[href^="/images/"]')];
    let current=0;
    function show(n){
        current=(n+links.length)%links.length;
        const photo=links[current].querySelector('img');
        modal.querySelector('img').src=photo.src;
        modal.querySelector('img').alt=photo.alt;
        modal.querySelector('span').textContent=links[current].closest('article').querySelector('h3').textContent;
    }
    links.forEach((a,i)=>a.onclick=e=>{e.preventDefault();show(i);modal.showModal()});
    modal.querySelector('button').onclick=()=>modal.close();
    modal.querySelectorAll('.row button').forEach((b,i)=>b.onclick=()=>show(current+(i?1:-1)));
    modal.onkeydown=e=>{
        if(e.key==='ArrowRight')show(current+1);
        if(e.key==='ArrowLeft')show(current-1);
    };
}
const form=document.querySelector('form');
if(form)form.onsubmit=e=>{
    e.preventDefault();
    const body=Array.from(new FormData(form),([k,v])=>k+': '+v).join('\n\n');
    location.href=form.action+'?subject=Project%20estimate&body='+encodeURIComponent(body);
};
