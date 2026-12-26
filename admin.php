<?php require 'db.php'; need('Admin');
$pages=['dashboard'=>'Dashboard','account'=>'Account','department'=>'Department','records'=>'Client Records','ratings'=>'View Ratings','report'=>'View Report'];
$p=isset($pages[$_GET['p']??''])?$_GET['p']:'dashboard'; $msg='';
if($_POST) try{ $d=$_POST; $id=(int)($d['id']??0); $del=isset($d['delete']);
 if($p=='department'){ if($del)q('DELETE FROM departments WHERE id=?',[$id]);
  elseif($id)q('UPDATE departments SET name=?,head=? WHERE id=?',[$d['name'],$d['head'],$id]);
  else q('INSERT INTO departments(name,head) VALUES(?,?)',[$d['name'],$d['head']]); }
 if($p=='account'){ if($del){ if($id==$_SESSION['id'])$msg='You cannot delete your own account.'; else q('DELETE FROM accounts WHERE id=?',[$id]); }
  else{ $v=[$d['fullname'],$d['username'],$d['role'],$d['status']];
   if($id==$_SESSION['id']){$v[2]='Admin';$v[3]='Active';}
   if($id){q('UPDATE accounts SET fullname=?,username=?,role=?,status=? WHERE id=?',[...$v,$id]); if($d['password']!=='')q('UPDATE accounts SET password=? WHERE id=?',[password_hash($d['password'],PASSWORD_DEFAULT),$id]);}
   elseif($d['password']==='')$msg='A password is required.';
   else q('INSERT INTO accounts(fullname,username,role,status,password) VALUES(?,?,?,?,?)',[...$v,password_hash($d['password'],PASSWORD_DEFAULT)]); } }
}catch(PDOException $e){$msg='Could not save. That name may already exist.';}
function table($rows){ if(!$rows){echo '<p>No records yet.</p>';return;} echo '<div class="scroll"><table><tr>';foreach(array_keys($rows[0]) as $k)echo '<th>'.h($k).'</th>';echo '</tr>';
 foreach($rows as $r){echo '<tr>';foreach($r as $v)echo '<td>'.h($v).'</td>';echo '</tr>';}echo '</table></div>';}
$all=implode(' UNION ALL ',array_map(fn($i)=>"SELECT department_id,sqd$i s FROM responses",range(0,8)));
top($pages[$p]); ?>
<header><b>School Administrator / Admin</b><a href="index.php?logout">Logout</a></header>
<div class="shell"><nav><?php foreach($pages as $k=>$n)echo "<a class='".($k==$p?'on':'')."' href='?p=$k'>$n</a>";?></nav><main><h2><?=$pages[$p]?></h2><p class="err"><?=h($msg)?></p>
<?php if($p=='dashboard'){ echo '<div class="grid">';
 foreach(['Total Clients'=>'SELECT COUNT(*) FROM responses','Departments'=>'SELECT COUNT(*) FROM departments','Accounts'=>'SELECT COUNT(*) FROM accounts','Average Rating'=>"SELECT ROUND(AVG(NULLIF(s,0)),2) FROM ($all) a"] as $l=>$s)echo "<div class='card stat'>$l<b>".h(q($s)->fetchColumn()??'—').'</b></div>'; echo '</div>'; }
if($p=='department'||$p=='account'){ $tb=$p=='account'?'accounts':'departments';
 $e=q("SELECT * FROM $tb WHERE id=?",[(int)($_GET['edit']??0)])->fetch()?:[];
 echo "<form method='post' action='?p=$p' class='card grid'>".token()."<input type='hidden' name='id' value='".h($e['id']??'')."'>";
 foreach($p=='account'?['fullname','username','password']:['name','head'] as $f)echo "<label>".ucfirst($f)."<input name='$f' type='".($f=='password'?'password':'text')."' value='".($f=='password'?'':h($e[$f]??''))."' ".($f=='password'?'':'required')."></label>";
 if($p=='account')foreach(['role'=>['Admin','Student'],'status'=>['Active','Inactive']] as $f=>$os){echo "<label>".ucfirst($f)."<select name='$f'>";foreach($os as $o)echo '<option'.(($e[$f]??'')==$o?' selected':'').">$o</option>";echo '</select></label>';}
 echo "<div><button>".($e?'Update':'Add')."</button> ".($e?"<button name='delete' class='alt'>Delete</button> ":'')."<a href='?p=$p'>Clear</a></div></form>";
 $rows=q($p=='account'?'SELECT id,fullname,username,role,status FROM accounts':'SELECT id,name,head FROM departments')->fetchAll();
 echo '<div class="scroll"><table>';foreach($rows as $r){echo '<tr>';foreach(array_slice($r,1) as $v)echo '<td>'.h($v).'</td>';echo "<td><a href='?p=$p&edit={$r['id']}'>Edit</a></td></tr>";}echo '</table></div>'; }
if($p=='records')table(q('SELECT r.visit_date Date,d.name Department,client_type Client,sex Sex,age Age,region Region,service Service,suggestions Suggestions,email Email FROM responses r LEFT JOIN departments d ON d.id=department_id ORDER BY r.id DESC')->fetchAll());
if($p=='ratings')table(q("SELECT d.name Department,ROUND(AVG(NULLIF(s,0)),2) 'Average rating (1-5)' FROM departments d LEFT JOIN ($all) a ON a.department_id=d.id GROUP BY d.id,d.name")->fetchAll());
if($p=='report'){ $rows=[];for($i=0;$i<9;$i++)$rows[]=q("SELECT 'SQD$i' Question,COUNT(NULLIF(sqd$i,0)) Answers,ROUND(AVG(NULLIF(sqd$i,0)),2) Average,SUM(sqd$i>=4) 'Agree or strongly agree',SUM(sqd$i=0) 'N/A' FROM responses")->fetch();
 table($rows); echo '<p>Press Ctrl+P to print or save as PDF.</p>'; } ?>
</main></div>
