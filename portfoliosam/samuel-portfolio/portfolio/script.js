document.getElementById('viewBtn').addEventListener('click',function(){
  document.getElementById('intro').scrollIntoView({behavior:'smooth'});
});
var yearElement=document.getElementById('yr');
if(yearElement)yearElement.textContent=new Date().getFullYear();

var revealTargets=document.querySelectorAll('#hero .hero-copy, #hero .hint, #intro .intro-copy, #intro .about-photo, #showcase .label, #showcase .box, #expertise .label, #expertise .exp');

if('IntersectionObserver' in window){
  var revealObserver=new IntersectionObserver(function(entries){
    entries.forEach(function(entry){
      entry.target.classList.toggle('is-visible',entry.isIntersecting);
    });
  },{rootMargin:'-10% 0px -10% 0px',threshold:0});

  revealTargets.forEach(function(target){
    target.classList.add('scroll-reveal');
    revealObserver.observe(target);
  });
}else{
  revealTargets.forEach(function(target){
    target.classList.add('is-visible');
  });
}

var modal=document.getElementById('modal'), lastTrigger=null;
function openCard(card,trigger){
  lastTrigger=trigger;
  document.getElementById('mNum').textContent=card.querySelector('.num').textContent;
  document.getElementById('mTitle').textContent=card.querySelector('h3').textContent;

  var isSchoolProject=card.id==='school-projects';
  var isCertificate=card.id==='certifications';
  var isRecentProject=card.id==='recent-project';
  var certificateList=document.getElementById('mList');
  certificateList.innerHTML='';
  if(isCertificate){
    CERTS.forEach(function(certificate,index){
      var item=document.createElement('li');
      item.className='cert';
      item.dataset.cert=String(index);
      item.tabIndex=0;
      item.setAttribute('role','button');
      item.setAttribute('aria-label','View certificate: '+certificate.t);

      var thumbnail=document.createElement('span');
      thumbnail.className='cert-thumb cert-thumb-'+(index+1);
      thumbnail.setAttribute('aria-hidden','true');
      var title=document.createElement('span');
      title.className='ct';
      title.textContent=certificate.t;
      var date=document.createElement('span');
      date.className='cm';
      date.textContent='Cisco Networking Academy · '+certificate.d;
      var view=document.createElement('span');
      view.className='cv';
      view.textContent='View certificate ↗';

      item.appendChild(thumbnail);
      item.appendChild(title);
      item.appendChild(date);
      item.appendChild(view);
      certificateList.appendChild(item);
    });
  }

  document.getElementById('projectPreview').hidden=!isSchoolProject;
  document.getElementById('clothingProject').hidden=!isRecentProject;
  certificateList.hidden=!isCertificate;
  document.getElementById('mDesc').hidden=true;
  document.getElementById('mMore').hidden=true;
  document.querySelector('.panel').classList.toggle('project-open',isSchoolProject||isRecentProject);
  modal.classList.add('open');modal.setAttribute('aria-hidden','false');
  document.body.style.overflow='hidden';
  document.getElementById('mClose').focus();
}
function closeCard(){
  modal.classList.remove('open');modal.setAttribute('aria-hidden','true');
  document.body.style.overflow='';
  if(lastTrigger)lastTrigger.focus();
}
document.querySelectorAll('.box-cta').forEach(function(button){
  button.addEventListener('click',function(){openCard(button.closest('.box'),button);});
});
document.querySelectorAll('.video-preview img').forEach(function(image){
  image.addEventListener('error',function(){
    image.hidden=true;
    console.warn('Unable to load video preview image: '+image.src);
  });
});
document.getElementById('mClose').addEventListener('click',closeCard);
modal.addEventListener('click',function(e){if(e.target===modal)closeCard();});
document.addEventListener('keydown',function(e){if(e.key==='Escape'&&modal.classList.contains('open'))closeCard();});


var CERTS=[
  {t:'Exploring Networking with Cisco Packet Tracer',d:'22 Aug 2025',src:'assets/exploring-networking.jpg'},
  {t:'Exploring Internet of Things with Cisco Packet Tracer',d:'29 Aug 2025',src:'assets/exploring-iot.jpg'},
  {t:'Introduction to Packet Tracer Exam',d:'29 Aug 2025',src:'assets/intro-packet-tracer.jpg'}
];
var viewer=document.getElementById('viewer');
var viewerTrigger=null;
function openPhoto(src,title,alt,trigger){
  viewerTrigger=trigger;
  document.getElementById('vTitle').textContent=title;
  var image=document.getElementById('vImg');
  image.src=src;
  image.alt=alt;
  viewer.classList.add('open');viewer.setAttribute('aria-hidden','false');
  document.body.style.overflow='hidden';
  document.getElementById('vClose').focus();
}
function openCert(i,trigger){
  var c=CERTS[i]; if(!c)return;
  openPhoto(c.src,c.t+' — '+c.d,'Certificate: '+c.t,trigger);
}
function closeCert(){
  viewer.classList.remove('open');viewer.setAttribute('aria-hidden','true');
  if(!modal.classList.contains('open'))document.body.style.overflow='';
  if(viewerTrigger)viewerTrigger.focus();
}
document.getElementById('mList').addEventListener('click',function(e){
  var li=e.target.closest('li.cert'); if(li)openCert(li.dataset.cert,li);
});
document.getElementById('mList').addEventListener('keydown',function(e){
  var li=e.target.closest('li.cert');
  if(li&&(e.key==='Enter'||e.key===' ')){
    e.preventDefault();
    openCert(li.dataset.cert,li);
  }
});
document.querySelectorAll('.project-card-image').forEach(function(button){
  var image=button.querySelector('img');
  var title=button.closest('.project-card').querySelector('.project-card-title').textContent;
  button.addEventListener('click',function(){
    openPhoto(image.src,title,image.alt,button);
  });
  image.addEventListener('error',function(){
    button.disabled=true;
    button.setAttribute('aria-label','Image unavailable: '+title);
    console.error('Unable to load project image: '+image.src);
  });
});
document.getElementById('vClose').addEventListener('click',closeCert);
viewer.addEventListener('click',function(e){if(e.target===viewer)closeCert();});
document.addEventListener('keydown',function(e){
  if(e.key==='Escape'&&viewer.classList.contains('open')){e.stopImmediatePropagation();closeCert();}
},true);
