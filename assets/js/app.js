const buttons = document.querySelectorAll('button');
buttons.forEach(btn=>{
    btn.addEventListener('mouseenter',()=>{ btn.style.transform='scale(1.1)'; });
    btn.addEventListener('mouseleave',()=>{ btn.style.transform='scale(1)'; });
});

window.addEventListener('load',()=>{
    const posts = document.querySelectorAll('.post');
    posts.forEach((p,i)=>{
        p.style.opacity = 0;
        setTimeout(()=>{ p.style.transition='opacity 0.6s'; p.style.opacity=1; }, i*150);
    });
});

if('serviceWorker' in navigator){
    window.addEventListener('load',()=>{
        navigator.serviceWorker.register('assets/sw.js')
        .then(reg=>console.log('SW registrado',reg))
        .catch(err=>console.log('Error SW',err));
    });
}