<?php require 'db.php'; need('Student');
$sqd=['I am satisfied with the service that I availed.','I spent a reasonable amount of time on my transaction.',"The office followed the transaction's requirements and steps based on the information provided.",'The steps (including payment) I needed to do for my transaction were easy and simple.','I easily found information about my transaction from the office or its website.','I paid a reasonable amount of fees for my transaction. (If free, choose N/A.)','I feel the office was fair to everyone, or "walang palakasan", during my transaction.','I was treated courteously by the staff, and (if asked for help) the staff was helpful.','I got what I needed from the government office, or (if denied) denial of the request was successfully explained to me.'];
$cc=['CC1 Which best describes your awareness of a CC (Citizen\'s Charter)?'=>['I know what a CC is and I saw this office\'s CC','I know what a CC is but did not see this office\'s CC','I learned of the CC only when I saw this office\'s CC','I do not know what a CC is and did not see one'],
'CC2 If aware of CC, the CC of this office was…'=>['Easy to see','Somewhat easy to see','Difficult to see','Not visible at all','N/A'],
'CC3 If aware of CC, how much did it help you?'=>['Helped very much','Somewhat helped','Did not help','N/A']];
$regions=['NCR','CAR','Region I','Region II','Region III','Region IV-A','MIMAROPA','Region V','Region VI','Region VII','Region VIII','Region IX','Region X','Region XI','Region XII','Region XIII','BARMM'];
$done=false;
if($_POST){$p=$_POST;
 $v=[$p['department_id'],$p['client_type'],$p['visit_date'],$p['sex'],(int)$p['age'],$p['region'],$p['service'],(int)$p['cc1'],(int)$p['cc2'],(int)$p['cc3']];
 for($i=0;$i<9;$i++)$v[]=max(0,min(5,(int)$p["sqd$i"]));
 array_push($v,$p['suggestions'],$p['email']);
 q('INSERT INTO responses(department_id,client_type,visit_date,sex,age,region,service,cc1,cc2,cc3,sqd0,sqd1,sqd2,sqd3,sqd4,sqd5,sqd6,sqd7,sqd8,suggestions,email) VALUES('.str_repeat('?,',20).'?)',$v); $done=true;}
function sel($n,$l,$opts){echo "<label>$l<select name='$n' required><option value=''>Select</option>";foreach($opts as $k=>$o)echo '<option value="'.h($k).'">'.h($o).'</option>';echo '</select></label>';}
$same=fn($a)=>array_combine($a,$a);
top('Survey'); ?>
<header><b>Client Satisfaction Survey</b><a href="index.php?logout">Logout</a></header><main>
<?php if($done)echo '<p class="card">Thank you. Your response was saved.</p>';?>
<form method="post"><?=token()?><div class="card grid">
<?php sel('department_id','Department',q('SELECT id,name FROM departments')->fetchAll(PDO::FETCH_KEY_PAIR));
sel('client_type','Client type',$same(['Citizen','Business','Government']));sel('sex','Sex',$same(['Male','Female']));sel('region','Region',$same($regions));?>
<label>Date<input type="date" name="visit_date" value="<?=date('Y-m-d')?>" required></label><label>Age<input type="number" name="age" min="1" max="120" required></label><label>Service availed<input name="service" required></label></div>
<div class="card"><?php $n=1;foreach($cc as $l=>$o){sel("cc$n",h($l),array_combine(range(1,count($o)),$o));$n++;}?></div>
<div class="card scroll"><table><tr><th>Question</th><th>Strongly disagree</th><th>Disagree</th><th>Neutral</th><th>Agree</th><th>Strongly agree</th><th>N/A</th></tr>
<?php foreach($sqd as $i=>$t){echo "<tr><td>SQD$i. ".h($t)."</td>";foreach([1,2,3,4,5,0] as $r)echo "<td><input type='radio' name='sqd$i' value='$r' required></td>";echo '</tr>';}?></table></div>
<div class="card"><label>Suggestions<textarea name="suggestions"></textarea></label><label>Email (optional)<input type="email" name="email"></label><button>Submit</button></div></form></main>
