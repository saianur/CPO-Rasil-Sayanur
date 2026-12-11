<?php
declare(strict_types=1);
require __DIR__.'/../app/functions.php';
$checks = 0;
function check(bool $condition, string $message): void {
    global $checks; $checks++; if (!$condition) throw new RuntimeException($message);
}
foreach ([0=>'F',59=>'F',60=>'D',69=>'D',70=>'C',79=>'C',80=>'B',89=>'B',90=>'A',100=>'A'] as $score=>$expected) check(grade($score)===$expected, 'grade');
foreach ([-1,101] as $score) { try { grade($score); throw new RuntimeException('Шек тексерілмеді'); } catch(InvalidArgumentException $e) { $checks++; } }
check(factorial(0)===1,'0!'); check(factorial(5)===120,'5!'); check(factorial(20)===2432902008176640000,'20!');
check(abs(averageScore(sampleStudents())-87.8)<0.001,'average');
check(bestStudent(sampleStudents())['full_name']==='Дана Серік','best');
check(bestStudent([])===null,'empty'); check(averageScore([])===0.0,'empty average');
check(sortStudents(sampleStudents())[4]['average_score']===79,'sort');
check(e('<script>')==='&lt;script&gt;','XSS');
check(count(registrationErrors([]))===4,'required');
$valid=['full_name'=>'Саянұр','email'=>'test@example.com','password'=>'Secret123','birth_year'=>'2004'];
check(registrationErrors($valid)===[],'valid');
foreach(['email'=>'bad','password'=>'short','birth_year'=>'1899'] as $key=>$value) { $bad=$valid; $bad[$key]=$value; check(isset(registrationErrors($bad)[$key]),$key); }
check(studentErrors(['full_name'=>'Студент','course'=>'1','average_score'=>'100'])===[],'student');
check(count(studentErrors(['full_name'=>'','course'=>'7','average_score'=>'101']))===3,'student invalid');
check(input(['q'=>['x']],'q')==='','array');
echo "OK: $checks checks\n";
