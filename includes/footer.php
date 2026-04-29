</div>
<script>
function toggleTheme(){
  const isDark=document.getElementById('htmlEl').classList.toggle('dark');
  localStorage.setItem('tfTheme',isDark?'dark':'light');
  const b=document.getElementById('thBtn');
  if(b) b.textContent=isDark?'☀️':'🌙';
}
(function(){
  const b=document.getElementById('thBtn');
  if(b) b.textContent=document.getElementById('htmlEl').classList.contains('dark')?'☀️':'🌙';
})();
function toast(msg,type='ok'){
  const a=document.getElementById('toasts');
  const el=document.createElement('div');
  el.className='toast '+(type==='ok'?'tok':'terr');
  el.innerHTML=(type==='ok'?'✅':'❌')+' '+msg;
  a.appendChild(el);
  setTimeout(()=>{el.style.opacity='0';el.style.transform='translateX(10px)';el.style.transition='all .2s';setTimeout(()=>el.remove(),220);},3500);
}
const _p=new URLSearchParams(window.location.search);
if(_p.get('success')) toast(decodeURIComponent(_p.get('success')),'ok');
if(_p.get('error'))   toast(decodeURIComponent(_p.get('error')),'err');
function openModal(id){document.getElementById(id).classList.add('open');document.body.style.overflow='hidden'}
function closeModal(id){document.getElementById(id).classList.remove('open');document.body.style.overflow=''}
document.addEventListener('keydown',e=>{
  if(e.key==='Escape'){
    document.querySelectorAll('.bkd.open').forEach(m=>{m.classList.remove('open');document.body.style.overflow=''});
  }
});
</script>
</body>
</html>