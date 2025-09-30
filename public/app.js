async function poll(){
  let r=await fetch('../api/alerts.php');
  let alerts=await r.json();
  let c=document.getElementById('alerts');
  c.innerHTML='';
  if(!alerts.length){c.innerHTML='<p>No alerts</p>';return;}
  alerts.forEach(a=>{
    let d=document.createElement('div');
    d.className='alert '+(a.days_left<=7?'urgent':'normal');
    d.innerHTML=`<b>${a.host}</b> - ${a.days_left} days left (valid to ${a.valid_to})`;
    c.appendChild(d);
  });
  if(alerts.length && Notification.permission==='granted'){
    new Notification('SSL Alert',{body:alerts.map(a=>a.host+': '+a.days_left+' days').join('\n')});
  }
}
if(window.Notification && Notification.permission!=='granted'){Notification.requestPermission();}
setInterval(poll,60000);poll();