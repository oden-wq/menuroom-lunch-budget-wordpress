/* Local-only MenuRoom Lunch Budget. No network, cookies or browser storage. */
(() => {
'use strict';
function init() {
 document.querySelectorAll('.menuroom_lunch_budget-tool').forEach(root=>{
  if(root.dataset.ready)return;root.dataset.ready='true';
  const form=root.querySelector('form'), output=root.querySelector('[data-result]'), error=root.querySelector('[data-error]'),status=root.querySelector('[data-status]'),download=root.querySelector('[data-action="download"]'),t=JSON.parse(root.dataset.messages);
  const field=k=>form.querySelector('[data-field="'+k+'"]');
  const number=k=>{const n=Number(field(k).value);if(field(k).value.trim()===''||!Number.isFinite(n))throw new Error(t.invalid);return n;};
  let result='';
  function fit(){if(output.hidden)return;output.style.height='auto';output.style.height=Math.min(output.scrollHeight,window.innerHeight*0.65)+'px';}
  window.addEventListener('resize',fit);
  function clear(){result='';download.disabled=true;output.hidden=true;output.value='';error.textContent='';status.textContent=t.empty;}
  form.addEventListener('input',clear);
  form.addEventListener('submit',event=>{event.preventDefault();clear();try{let lines;
const days=number('days'), out=number('out'), restaurant=number('restaurant'), packed=number('packed');
 if(!Number.isInteger(days)||!Number.isInteger(out)||days<1||days>366||out<0||out>days||restaurant<0||packed<0||restaurant>100000||packed>100000) throw new Error(t.invalid);
 const currency=field('currency').value, r=Math.round(restaurant*100), p=Math.round(packed*100), mix=out*r+(days-out)*p, all=days*r;
 const money=n=>(n/100).toFixed(2)+' '+currency;
 lines=[t.mixed+': '+money(mix),t.all+': '+money(all),t.difference+': '+money(all-mix),t.packedDays+': '+(days-out),t.average+': '+money(mix/days)];
   result=lines.join('\n');output.value=result;output.hidden=false;fit();download.disabled=false;status.textContent=t.ready;
  }catch(e){error.textContent=e.message||t.invalid;}});
  download.addEventListener('click',()=>{if(!result)return;const blob=new Blob([result+'\n'],{type:'text/plain;charset=utf-8'}),url=URL.createObjectURL(blob),a=document.createElement('a');a.href=url;a.download='menuroom-lunch-budget.txt';a.click();setTimeout(()=>URL.revokeObjectURL(url),1000);});
 });
}
if(document.readyState==='loading')document.addEventListener('DOMContentLoaded',init);else init();
})();
