(()=>{
  const box=document.querySelector('.pq-box');
  if(!box) return;
  const find=s=>box.querySelector(s);
  const products=JSON.parse(document.getElementById('pq-data').textContent);
  const t=JSON.parse(document.getElementById('pq-text').textContent);
  const colors={
    satin:['f5ecd5','dec6ad','b2e2ce','a9d7ee','e5b7b7','88cec8','999ba1'],
    lyocell:['f5ecd5','dec6ad','69b4cf','e5b7b7','26766a','5267a3'],
    silk:[null,'f5ecd5','dec6ad','b2e2ce','e5b7b7','c4b5dc','535661'],
    setT:[null,'f5ecd5','dec6ad','a9d7ee','e5b7b7','26766a','5267a3']
  };
  colors.setS=colors.silk;
  const fabrics={silk:t.silk.split('|')[1],lyocell:t.lyocell.split('|')[1],satin:t.satin.split('|')[1]};
  fabrics.setT=fabrics.lyocell;
  fabrics.setS=fabrics.silk;
  const reasons={
    mother:t.motherWhy,
    seat:t.seatWhy,
    car:t.carWhy,
    back:t.backWhy,
    school:t.schoolWhy,
    travel:t.travelWhy,
    legs:t.legsWhy,
    lash:t.lashWhy
  };
  const money=n=>n.toLocaleString(document.documentElement.lang,{style:'currency',currency:'EUR'});
  const result=find('.pq-result');
  const el=(parent,tag,text='',cls='')=>{
    const node=document.createElement(tag);
    node.className=cls;
    node.textContent=text;
    parent.append(node);
    return node;
  };
  let path=[],chosen=[],busy=false;
  const last=()=>path.at(-1);
  const step=()=>!path.length?'start':Object.hasOwn(fabrics,last())?'shade':
    [...box.querySelectorAll('[data-step]')].some(s=>s.dataset.step===last())?last():'result';
  const track=(event,model)=>{
    const params={branch:path[0],model};
    (window.dataLayer=window.dataLayer||[]).push({event,...params});
    window.gtag?.('event',event,params);
    window.fbq?.('trackCustom',event,params);
  };
  let addressTimer,shareUrl;
  function address(){
    const url=new URL(location.href);
    if(step()==='result') url.searchParams.set('result',path.join('.')+'~'+chosen.join('.'));
    else url.searchParams.delete('result');
    shareUrl=url.href;
    clearTimeout(addressTimer);
    if(shareUrl!==location.href) addressTimer=setTimeout(()=>history.replaceState(history.state,'',url),80);
  }
  function renderResult(restored=[]){
    result.replaceChildren();
    const family=path[0]==='sleep', beauty=path[0]==='beauty',kit=last().endsWith('Kit');
    const key=family||beauty?path.at(-2).replace(/^teen/,''):last().replace(/Kit$/,'');
    const main=products[key]||[];
    const school=key==='school';
    const options=school?main.concat(products.schoolBig||[]):main;
    const extras=family?['case'+key,key]:({
      lyocell:['silkCase'],satin:['silkCase'],silk:['tenCase','mask'],setS:['faceTen','mask'],setT:['faceSilk'],
      mother:['legs','lumbar'],legs:['lumbar'],seat:['back'],car:['back'],back:path[1]==='auto'?['car']:['seat']
    })[key]||[];
    const fallback=last()==='hr'||(key==='mother'&&!options.length);
    if(fallback){
      el(result,'p',key==='mother'?'Mother’s Dream · '+t.empty:'Family Dream® '+key+' · '+t.noHr);
      const alt=el(result,'button',key==='mother'?t.see+' Sleep Comfort':t.see+' Memory Foam','pq-opt');
      alt.onclick=()=>{path[path.length-1]=key==='mother'?'legs':'memory';show()};
      address();
      return;
    }
    const groups=kit?[options,products.back]:[options];
    if(groups.some(g=>!g?.length)){
      el(result,'p',t.empty);
      address();return;
    }
    const selection=groups.map((g,i)=>g.find(p=>p.id===Number(beauty?last():restored[i]))||g[0]);
    chosen=selection.map(p=>p.id);
    address();
    const why=family?'Family Dream® '+key+' · '+t.a2+' '+t.interlock.split('|')[1]:
      beauty?(path[1]==='set'?t.tummyA+' ':t.linesA+' ')+fabrics[key]:
      reasons[key]+(kit?' '+reasons.back:'');
    const prices=[];
    selection.forEach((p,i)=>{
      const link=el(result,'a','','pq-item');
      link.href=p.url;
      const img=el(link,'img');img.src=p.image;img.alt='';
      const info=el(link,'span',p.title);
      prices.push(el(info,'small'));
      if(!beauty && groups[i].length>1){
        const label=el(result,'label',school?t.ageColor:t.color);
        const select=el(label,'select');
        groups[i].forEach(v=>select.add(new Option((school?(main.includes(v)?'5–10 '+t.years+' · ':'10–15 '+t.years+' · '):'')+v.color,v.id,false,v===p)));
        select.onchange=()=>{
          const checked=[...result.querySelectorAll(':checked[type=checkbox]')].map(c=>c.value);
          chosen[i]=Number(select.value);
          renderResult(chosen);
          result.querySelectorAll('input').forEach(c=>{if(checked.includes(c.name)!==c.checked) c.click()});
          result.querySelectorAll('select')[i].focus();
        };
      }
    });
    el(result,'b',t.why);
    el(result,'p',why);
    const offers=[];
    const eligible=selection.some(p=>p.promo!=null);
    const promo=document.createElement('input');
    promo.type='checkbox';promo.checked=eligible;promo.name='EU30';
    if(eligible){
      const row=el(result,'label','','pq-extra pq-promo');
      row.append(promo);
      el(row,'b',t.apply);
      promo.onchange=total;
    }
    const price=p=>promo.checked?(p.promo??p.price):p.price;
    if(!kit) for(const extra of extras){
      const p=extra===key?selection[0]:products[extra]?.[0];
      if(!p) continue;
      const row=el(result,'label','','pq-extra');
      const check=el(row,'input');check.type='checkbox';check.name=check.value=extra;
      el(row,'span',(extra===key?t.second:p.title)+' · +');
      const amount=el(row.lastChild,'strong');
      offers.push({check,p,amount});
      check.onchange=total;
    }
    const buy=el(result,'button','','pq-buy');
    const status=el(result,'div');status.setAttribute('role','status');
    function total(){
      prices.forEach((line,i)=>{
        const p=selection[i];
        line.textContent=p.sku+' · ';
        if(price(p)<p.price) el(line,'del',money(p.price)+' ');
        el(line,'strong',money(price(p)));
      });
      offers.forEach(o=>o.amount.textContent=money(price(o.p)));
      buy.textContent=t.buy+' · '+money(selection.reduce((s,p)=>s+price(p),0)+offers.reduce((s,o)=>s+(o.check.checked?price(o.p):0),0));
    }
    total();
    buy.onclick=async()=>{
      if(busy)return;
      track('quiz_add_to_cart',selection[0].sku);
      busy=true;box.inert=true;status.textContent='…';
      const body=new URLSearchParams({nonce:box.dataset.nonce,promo:promo.checked?'1':'0'});
      for(const id of chosen.concat(offers.filter(o=>o.check.checked).map(o=>o.p.id))) body.append('items[]',id);
      try{
        const response=await fetch(box.dataset.endpoint,{method:'POST',body});
        const json=await response.json();
        if(!json.success)throw Error(json.data);
        if(!window.pillowayCartModal){location.assign(json.data);return}
        status.textContent='';
        busy=false;
        box.inert=false;
        document.body.dispatchEvent(new CustomEvent('wc-blocks_added_to_cart',{bubbles:true}));
        document.body.dispatchEvent(new CustomEvent('pilloway-cart-updated'));
      }catch(e){
        busy=false;box.inert=false;status.textContent=e.message==='promo'?t.promoError:t.error;
      }
    };
    const share=el(result,'button',t.copy,'pq-share');
    share.onclick=async()=>{
      try{await navigator.clipboard.writeText(shareUrl);share.textContent=t.copied}
      catch{window.prompt(t.result,shareUrl)}
    };
  }
  function show(focus=true,restored=[]){
    const id=step(),done=id==='result';
    const n=Math.min(path.length+1,4);
    find('.pq-line span').textContent=done?t.result:t.progress.replace('%d',n);
    find('progress').value=done?4:n;
    find('.pq-back').disabled=!path.length;
    find('.pq-reset').hidden=!path.length;
    box.querySelectorAll('[data-step]').forEach(s=>s.hidden=s.dataset.step!==id);
    box.querySelectorAll('[data-shades]').forEach(s=>s.hidden=s.dataset.shades!==last());
    chosen=[];
    if(done){
      renderResult(restored);
      track('quiz_complete',chosen.length?Object.values(products).flat().find(p=>p.id===chosen[0]).sku:last());
    }else address();
    if(focus){
      find('section:not([hidden]) h2').focus({preventScroll:true});
      if(box.getBoundingClientRect().top<80 || box.getBoundingClientRect().bottom>innerHeight) box.scrollIntoView({block:'start'});
    }
  }
  box.querySelectorAll('[data-next]').forEach(b=>{
    const k=b.dataset.next;
    if(Object.hasOwn(fabrics,k)&&!products[k]?.length){b.disabled=true;b.append(t.empty)}
    if(b.matches('.pq-chip')){
      const group=b.parentElement.dataset.shades;
      const variant=products[group].find(p=>p.id===Number(k));
      b.style.setProperty('--shade','#'+colors[group][Number(variant.sku.at(-1))]);
    }
    b.onclick=()=>{
      path.push(k);
      if(path.length<=3)track(path.length===1?'quiz_start':'quiz_step_'+path.length);
      show();
    };
  });
  find('.pq-back').onclick=()=>{path.pop();show()};
  find('.pq-reset').onclick=()=>{path=[];show()};
  const [route,ids='']=new URL(location.href).searchParams.get('result')?.split('~')||[];
  if(route){
    for(const k of route.split('.')){
      const buttons=find('[data-step="'+step()+'"]').querySelectorAll('[data-next]');
      if(![...buttons].some(b=>!b.disabled && b.dataset.next===k && (!b.closest('[data-shades]')||b.parentElement.dataset.shades===last()))){path=[];break}
      path.push(k);
    }
    if(step()!=='result')path=[];
  }
  show(!!path.length,ids.split('.'));
  window.addEventListener('pageshow',e=>{if(e.persisted&&busy){busy=false;box.inert=false;show(false,chosen)}});
})();
