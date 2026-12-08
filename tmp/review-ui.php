<?php
require __DIR__.'/../vendor/autoload.php';
$app=require __DIR__.'/../bootstrap/app.php';$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();
config(['cache.default'=>'array','session.driver'=>'array','app.debug'=>false]);app()->setLocale('en');Illuminate\Support\Facades\URL::forceRootUrl('http://solent.test');
$u=new App\User(['name'=>'Preview','is_admin'=>1]);$u->id=1;Illuminate\Support\Facades\Auth::setUser($u);
$shared=['errors'=>new Illuminate\Support\ViewErrorBag(),'clients'=>collect(),'from'=>'2026-11-01','to'=>'2026-11-30','status'=>1,'users'=>collect(),'materials'=>collect(),'jobTypes'=>collect(),'tags'=>collect(),'implants'=>collect(),'causes'=>collect(),'invoices'=>collect(),'payments'=>collect(),'totalAmount'=>0];
$case=(object)['id'=>1,'case_id'=>1,'patient_name'=>'Preview patient','client'=>(object)['name'=>'Preview doctor'],'initial_delivery_date'=>'2026-11-18 14:00','jobs'=>collect(),'notes'=>collect()];
$stages=[];foreach(['Design','Printing','Milling','Sintering','Pressing','MetalWork','Finishing','QC','Delivery'] as $s){$stages['a'.$s]=collect();$stages['w'.$s]=collect();}$stages['aDesign']=collect([$case]);
$views=['operations'=>['cases.production-control-v2',$stages], 'invoices'=>['generic.invoices-list',[]],'payments'=>['generic.payments-list',[]],'users'=>['users.index',[]],'tags'=>['tags.index',[]]];
@mkdir(__DIR__.'/ui-review',0777,true);foreach($views as $n=>[$v,$d]){try{file_put_contents(__DIR__.'/ui-review/'.$n.'.html',view($v,$d+$shared)->render());echo "$n rendered\n";}catch(Throwable $e){echo "$n: ".$e->getMessage()."\n";}}
