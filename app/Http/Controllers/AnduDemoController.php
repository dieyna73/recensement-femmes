<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;

class AnduDemoController extends Controller
{
    private function modules(): array { return config('andu_demo.modules'); }

    private function seed(): array
    {
        $data = array_fill_keys(array_keys($this->modules()), []);
        $regions = ['Dakar','Diourbel','Fatick','Kaffrine','Kaolack','Kédougou','Kolda','Louga','Matam','Saint-Louis','Sédhiou','Tambacounda','Thiès','Ziguinchor'];
        foreach ($regions as $i => $name) {
            $id = $i + 1;
            $data['regions'][$id] = ['id'=>$id, 'name'=>$name, 'code'=>sprintf('DEMO-%02d',$id)];
            foreach (['departements'=>'Département','arrondissements'=>'Arrondissement','communes'=>'Commune','quartiers'=>'Quartier'] as $m=>$label) {
                $parent = ['departements'=>'region_id','arrondissements'=>'departement_id','communes'=>'arrondissement_id','quartiers'=>'commune_id'][$m];
                $data[$m][$id] = ['id'=>$id,'name'=>"$label démo $id",$parent=>$id];
                if ($m==='quartiers') $data[$m][$id]['type']='Quartier';
            }
            $data['organisations'][$id]=['id'=>$id,'name'=>"Collectif Démo $id",'commune_id'=>$id,'type'=>'Association','description'=>'Organisation fictive.'];
        }
        $data['roles']=[1=>['id'=>1,'name'=>'Administrateur démo','description'=>'Gestion globale (non appliquée).'],2=>['id'=>2,'name'=>'Agent recenseur démo','description'=>'Saisie des fiches (non appliquée).']];
        $data['utilisateurs']=[1=>['id'=>1,'name'=>'Agent Démo','email'=>'agent@example.test','role_id'=>2,'region_id'=>1,'statut'=>'Actif']];
        for ($i=1;$i<=84;$i++) {
            $r=($i*7+intdiv($i,5))%14+1;
            $data['femmes'][$i]=['id'=>$i,'prenom'=>'Prénom fictif','name'=>sprintf('Démo %03d',$i),
                'date_naissance'=>sprintf('%04d-06-15',1973+($i%33)),'region_id'=>$r,'departement_id'=>$r,'arrondissement_id'=>$r,'commune_id'=>$r,'quartier_id'=>$r,
                'telephone'=>'','profession'=>['Commerce','Artisanat','Agriculture','Autre'][$i%4],'organisation_id'=>$r,
                'statut'=>$i%11===0?'À vérifier':($i%5===0?'En attente':'Validée'),
                'created_at'=>now()->subMonthsNoOverflow($i%6)->format('Y-m-d H:i:s')];
        }
        return $data;
    }

    private function data(Request $request): array
    {
        if (!$request->session()->has('andu_demo.data')) $request->session()->put('andu_demo.data',$this->seed());
        return $request->session()->get('andu_demo.data');
    }
    private function save(Request $request,array $data): void { $request->session()->put('andu_demo.data',$data); }
    private function module(string $module): array { abort_unless(isset($this->modules()[$module]),404); return $this->modules()[$module]; }
    private function record(array $data,string $m,int $id): array { abort_unless(isset($data[$m][$id]),404); return $data[$m][$id]; }
    private function base(Request $r): array { return ['modules'=>$this->modules(),'data'=>$this->data($r)]; }

    public function login() { return view('andu.auth.login'); }
    public function enter(Request $r) { $r->session()->put('andu_demo.entered',true); return redirect()->route('andu.demo.dashboard')->with('success','Mode démonstration activé. Aucune authentification réelle.'); }
    public function logout(Request $r) { $r->session()->forget('andu_demo.entered'); return redirect()->route('andu.demo.login'); }
    public function reset(Request $r) { $r->session()->forget('andu_demo.data'); return redirect()->route('andu.demo.dashboard')->with('success','Jeu fictif réinitialisé.'); }

    private function stats(array $d, array $women): array
    {
        $regions=[]; foreach($d['regions'] as $id=>$row) $regions[$row['name']]=count(array_filter($women,fn($w)=>(string)$w['region_id']===(string)$id));
        arsort($regions);
        $status=array_fill_keys(['Validée','En attente','À vérifier'],0);
        $months=[]; for($i=5;$i>=0;$i--) $months[now()->subMonthsNoOverflow($i)->format('Y-m')]=0;
        $ages=array_fill_keys(['Moins de 25','25–34','35–44','45–54','55 et plus','Non renseigné'],0);
        foreach($women as $w){
            $status[$w['statut']]++;
            $month=substr($w['created_at']??'',0,7); if(isset($months[$month])) $months[$month]++;
            $age=empty($w['date_naissance'])?null:\Illuminate\Support\Carbon::parse($w['date_naissance'])->age;
            $key=$age===null?'Non renseigné':($age<25?'Moins de 25':($age<35?'25–34':($age<45?'35–44':($age<55?'45–54':'55 et plus'))));
            $ages[$key]++;
        }
        return compact('regions','status','months','ages');
    }
    public function dashboard(Request $r) {
        $base=$this->base($r); $d=$base['data']; $women=array_values($d['femmes']);
        usort($women,fn($a,$b)=>strcmp($b['created_at']??'', $a['created_at']??''));
        return view('andu.dashboard.index',$base+['stats'=>$this->stats($d,$women),'recent'=>array_slice($women,0,6)]);
    }
    private function filtered(Request $r,array $d,string $m): array
    {
        $q=mb_strtolower(trim((string)$r->query('q',''))); $region=(string)$r->query('region_id',''); $status=(string)$r->query('statut','');
        return array_values(array_filter($d[$m],function($row) use($q,$region,$status,$d,$m){
            if($m==='femmes' && (($region!=='' && (string)$row['region_id']!==$region)||($status!=='' && $row['statut']!==$status))) return false;
            if($q==='') return true;
            $values=[]; foreach($this->module($m)['fields'] as $key=>$field) {
                $v=$row[$key]??''; $values[]=isset($field['ref'])?($d[$field['ref']][$v]['name']??''):$v;
            }
            return str_contains(mb_strtolower(implode(' ',$values)),$q);
        }));
    }
    public function index(Request $r,string $module) {
        $base=$this->base($r); $meta=$this->module($module);
        $rows=$this->filtered($r,$base['data'],$module);
        $page=max(1,(int)$r->query('page',1));
        $items=new \Illuminate\Pagination\LengthAwarePaginator(array_slice($rows,($page-1)*10,10),count($rows),10,$page,['path'=>$r->url(),'query'=>$r->query()]);
        return view('andu.records.index',$base+compact('module','meta','items'));
    }
    private function form(Request $r,string $module,?int $id=null) {
        $base=$this->base($r); $meta=$this->module($module); $row=$id===null?[]:$this->record($base['data'],$module,$id);
        return view('andu.records.form',$base+compact('module','meta','row','id'));
    }
    public function create(Request $r,string $module) { return $this->form($r,$module); }
    public function edit(Request $r,string $module,int $id) { return $this->form($r,$module,$id); }
    public function show(Request $r,string $module,int $id) {
        $base=$this->base($r); $meta=$this->module($module); $row=$this->record($base['data'],$module,$id);
        return view('andu.records.show',$base+compact('module','meta','row'));
    }

    private function validateFields(Request $r,string $module,array $d,?int $currentId=null): array
    {
        $fields=$this->module($module)['fields']; $rules=[]; $names=[];
        foreach($fields as $key=>$f){
            $names[$key]=$f['label']; $rule=[!empty($f['required'])?'required':'nullable'];
            if(isset($f['ref'])) $rule=array_merge($rule,['integer',Rule::in(array_keys($d[$f['ref']]))]);
            elseif(isset($f['options'])) $rule=array_merge($rule,['string',Rule::in($f['options'])]);
            elseif(($f['type']??'')==='date') $rule=array_merge($rule,['date','before_or_equal:today']);
            elseif(($f['type']??'')==='email') $rule=array_merge($rule,['email','max:180']);
            else $rule=array_merge($rule,['string','max:'.(($f['type']??'')==='textarea'?1000:180)]);
            $rules[$key]=$rule;
        }
        $v=Validator::make($r->all(),$rules,[],$names);
        $v->after(function($v) use($r,$fields,$d,$module,$currentId){
            if($module==='regions' && is_string($r->input('name'))) {
                foreach($d['regions'] as $existing) if($existing['id']!==$currentId && mb_strtolower(trim($existing['name']))===mb_strtolower(trim($r->input('name')))) $v->errors()->add('name','Cette région existe déjà.');
            }
            foreach($fields as $key=>$f) if(isset($f['parent']) && $r->filled($key)){
                $choice=$r->input($key); $parent=$r->input($f['parent']);
                if(!is_scalar($choice) || !is_scalar($parent)) return;
                $row=$d[$f['ref']][$choice]??null;
                if(!$row || (string)($row[$f['parent']]??'')!==(string)$parent) $v->errors()->add($key,'Ce choix ne correspond pas au territoire parent.');
            }
        });
        return $v->validate();
    }
    public function store(Request $r,string $module) {
        $d=$this->data($r); $row=$this->validateFields($r,$module,$d);
        $id=max([0,...array_keys($d[$module])])+1;
        $d[$module][$id]=['id'=>$id,'created_at'=>now()->format('Y-m-d H:i:s')]+$row;
        $this->save($r,$d);
        return redirect()->route('andu.demo.show',[$module,$id])->with('success','Fiche fictive ajoutée à la session.');
    }
    private function referenced(array $d,string $module,int $id): bool {
        foreach($this->modules() as $m=>$meta) foreach($meta['fields'] as $key=>$f) if(($f['ref']??null)===$module)
            foreach($d[$m] as $row) if((string)($row[$key]??'')===(string)$id) return true;
        return false;
    }
    public function update(Request $r,string $module,int $id) {
        $d=$this->data($r); $old=$this->record($d,$module,$id); $row=$this->validateFields($r,$module,$d,$id);
        // Affected descendants must not silently become inconsistent.
        foreach($this->module($module)['fields'] as $key=>$f) if(isset($f['ref']) && (string)($old[$key]??'')!==(string)($row[$key]??'') && in_array($module,['departements','arrondissements','communes','quartiers','organisations'],true) && $this->referenced($d,$module,$id))
            return back()->withInput()->withErrors([$key=>'Impossible de changer le rattachement : cette fiche est référencée.']);
        $d[$module][$id]=array_replace($old,$row); $this->save($r,$d);
        return redirect()->route('andu.demo.show',[$module,$id])->with('success','Fiche fictive modifiée.');
    }
    public function destroy(Request $r,string $module,int $id) {
        $d=$this->data($r); $this->record($d,$module,$id);
        if($this->referenced($d,$module,$id)) return back()->withErrors(['delete'=>'Suppression impossible : cette fiche est référencée.']);
        unset($d[$module][$id]); $this->save($r,$d);
        return redirect()->route('andu.demo.index',$module)->with('success','Fiche fictive supprimée.');
    }
    public function reports(Request $r) {
        $base=$this->base($r); $women=$this->filtered($r,$base['data'],'femmes');
        return view('andu.reports.index',$base+['stats'=>$this->stats($base['data'],$women),'total'=>count($women)]);
    }
    public function export(Request $r) {
        $d=$this->data($r); $women=$this->filtered($r,$d,'femmes'); $stats=$this->stats($d,$women);
        return response()->streamDownload(function() use($stats){
            $out=fopen('php://output','w'); fwrite($out,"\xEF\xBB\xBF"); fputcsv($out,['Région (démonstration)','Femmes recensées fictives'],';','"','');
            foreach($stats['regions'] as $region=>$n) { if(preg_match('/^[=+\-@\t\r\n]/u',$region)) $region="'".$region; fputcsv($out,[$region,$n],';','"',''); }
            fclose($out);
        },'andu-statistiques-demo.csv',['Content-Type'=>'text/csv; charset=UTF-8']);
    }
}
