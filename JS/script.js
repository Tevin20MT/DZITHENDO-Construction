var f=document.getElementById('f');
if(f){f.addEventListener('submit',function(e){e.preventDefault();this.querySelector('button').style.display='none';document.getElementById('sent').style.display='block'});}
var q=document.getElementById('q');
if(q){
  function msg(){
    var d=new FormData(q);
    return "Quote request from the Dzithendo website\n"+
      "Name: "+d.get('name')+"\nPhone: "+d.get('phone')+"\nEmail: "+(d.get('email')||'-')+
      "\nService: "+d.get('service')+"\nLocation: "+d.get('location')+"\nTimeframe: "+d.get('when')+
      "\nDetails: "+(d.get('details')||'-');
  }
  q.addEventListener('submit',function(e){
    e.preventDefault();
    window.open('https://wa.me/27721444923?text='+encodeURIComponent(msg()),'_blank','noopener');
  });
  document.getElementById('mail').addEventListener('click',function(e){
    if(!q.reportValidity()){e.preventDefault();return;}
    this.href='mailto:dzithe27construction@gmail.com?subject='+encodeURIComponent('Quote request')+'&body='+encodeURIComponent(msg());
  });
}
