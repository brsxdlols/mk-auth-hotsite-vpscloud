const fs=require('fs'),vm=require('vm'),assert=require('assert');
const source=fs.readFileSync(__dirname+'/../theme/midias_vpscloud/js/signup-picker.js','utf8');
function setup(mode){
 const events={};
 class Element {
  constructor(tag){this.tag=tag;this.children=[];this.handlers={};this.style={};}
  setAttribute(){} addEventListener(type,fn){this.handlers[type]=fn;}
  append(...nodes){this.children.push(...nodes);} replaceChildren(...nodes){this.children=nodes;}
  showModal(){this.open=true;} close(){this.open=false;this.handlers.close?.();} focus(){}
 }
 const trigger=new Element('a'),list=new Element('div'),button=new Element('button'),dialog=new Element('dialog');
 dialog.querySelector=selector=>selector==='button'?button:list;
 const location={pathname:'/'},history={state:null,pushState(state,title,url){this.state=state;location.pathname=url;},back(){this.state=null;location.pathname='/';events.popstate?.();}};
 const document={body:new Element('body'),querySelectorAll:()=>[trigger],querySelector:()=>null,createElement:tag=>tag==='dialog'?dialog:new Element(tag)};
 const window={addEventListener(type,fn){events[type]=fn;}};
 vm.runInNewContext(source,{document,window,history,location,fetch:async()=>({ok:true,json:async()=>({ok:true,planos:[{nome:'Fibra 100',valor:'99.90'}],config:{cadastro_modo:mode}})})});
 return {trigger,dialog,list,button,history,location,events};
}
(async()=>{
 for(const mode of ['whatsapp','sistema']){
  const state=setup(mode);let prevented=false;
  state.trigger.handlers.click({button:0,preventDefault(){prevented=true;}});
  await new Promise(setImmediate);
  assert(prevented && state.dialog.open && state.location.pathname==='/cadastro');
  const card=state.list.children[0],link=card.children[1];
  assert(link.href===(mode==='whatsapp'?'/cadastro-whatsapp.hhvm':'/cadastro-sistema.php')+'?plano=Fibra%20100');
  state.button.handlers.click();assert(!state.dialog.open && state.location.pathname==='/');
  prevented=false;state.trigger.handlers.click({button:0,ctrlKey:true,preventDefault(){prevented=true;}});
  assert(!prevented && !state.dialog.open);
  state.trigger.handlers.click({button:0,preventDefault(){}});
  state.history.back();assert(!state.dialog.open);
 }
 const root=__dirname+'/../';
 const apache=fs.readFileSync(root+'installer/integrate-apache.sh','utf8');
 const rule=apache.match(/RewriteRule (\^cadastro\S+)/)[1];
 const pattern=new RegExp(rule);
 for(const path of ['cadastro','cadastro/','cadastro.hhvm','cadastro.php','cadastro.html'])assert(pattern.test(path));
 for(const path of ['admin/cadastro.hhvm','cadastro-sistema.php','cadastro-whatsapp.hhvm','cadastro-outra'])assert(!pattern.test(path));
 assert(fs.readFileSync(root+'theme/layout/vpscloud/index.html','utf8').includes('href="/cadastro" data-signup-picker'));
 const rootFiles=fs.readFileSync(root+'installer/install.sh','utf8').match(/^ROOT_FILES='([^']+)'/m)[1].split(/\s+/);
 assert(rootFiles.includes('vpscloud-cadastro.php'));
 console.log('PASS shareable URL, both signup modes, modal/back, modified clicks and route aliases');
})().catch(error=>{console.error(error);process.exitCode=1;});
