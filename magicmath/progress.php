<?php
session_start();require_once __DIR__.'/db.php';header('Content-Type: application/json; charset=utf-8');header('Cache-Control: no-store');
if(!isset($_SESSION['user'])){http_response_code(401);echo json_encode(['error'=>'login']);exit;}
$id=(int)$_SESSION['user']['id'];$pdo->prepare('INSERT OR IGNORE INTO progress(user_id) VALUES(?)')->execute([$id]);
if($_SERVER['REQUEST_METHOD']==='POST'){
 $data=json_decode(file_get_contents('php://input'),true)??[];
 if(isset($data['attempt'])) { $a=$data['attempt'];$grade=min(6,max(1,(int)($a['grade']??1)));$score=min(100,max(0,(int)($a['score']??0)));$correct=min(10,max(0,(int)($a['correct']??0)));$total=10;
  $pdo->prepare('INSERT INTO attempts(user_id,grade,score,correct,total) VALUES(?,?,?,?,?)')->execute([$id,$grade,$score,$correct,$total]);
  $pdo->prepare('UPDATE progress SET points=points+?,completed_quizzes=completed_quizzes+1,stars=stars+?,unlocked_grade=MAX(unlocked_grade,?),updated_at=CURRENT_TIMESTAMP WHERE user_id=?')->execute([$score,(int)floor($correct/2),min(6,$grade+1),$id]);
 } else { $points=max(0,(int)($data['points']??0));$quiz=max(0,(int)($data['completed_quizzes']??0));$grade=min(6,max(1,(int)($data['unlocked_grade']??1)));$stars=max(0,(int)($data['stars']??0));$st=$pdo->prepare('UPDATE progress SET points=MAX(points,?),completed_quizzes=MAX(completed_quizzes,?),unlocked_grade=MAX(unlocked_grade,?),stars=MAX(stars,?),updated_at=CURRENT_TIMESTAMP WHERE user_id=?');$st->execute([$points,$quiz,$grade,$stars,$id]); }
}
$st=$pdo->prepare('SELECT * FROM progress WHERE user_id=?');$st->execute([$id]);echo json_encode($st->fetch());
