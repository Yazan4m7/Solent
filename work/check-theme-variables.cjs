const fs=require('fs'),postcss=require('postcss'),parse=require('postcss-value-parser');
const defs=new Set(), refs=[], invalid=[];
for(const name of fs.readdirSync('resources/css/solent').filter(f=>f.endsWith('.css'))){
 const ast=postcss.parse(fs.readFileSync('resources/css/solent/'+name,'utf8'));
 ast.walkDecls(d=>{
  if(d.prop.startsWith('--'))defs.add(d.prop);
  parse(d.value).walk(node=>{
   if(node.type!=='function' || node.value!=='var')return;
   const args=node.nodes.filter(n=>n.type!=='space' && n.type!=='comment');
   const first=args[0];
   const context={name,selector:d.parent.selector,property:d.prop};
   if(!first || first.type!=='word' || !/^--[\w-]+$/.test(first.value) || (args.length>1 && !(args[1].type==='div' && args[1].value===','))){
    invalid.push({...context,value:parse.stringify(node)});return;
   }
   if(args.length===1)refs.push({...context,variable:first.value});
  });
 });
}
const missing=refs.filter(r=>!defs.has(r.variable));
console.log(JSON.stringify({missing,invalid},null,2));if(missing.length || invalid.length)process.exitCode=1;
