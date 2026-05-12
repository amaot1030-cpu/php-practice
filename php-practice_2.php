<?php
// Q1 tic-tac問題
foreach(range(1,100) as $i){
  if($i % 4 == 0 && $i % 5 == 0){
    echo 'tic-tac'."<br>";
  }elseif($i % 5 == 0){
    echo 'tac'."<br>";
  }elseif($i % 4 == 0){
    echo 'tic' ."<br>";
  }else{
    echo $i. "<br>"; 
  }
}


// Q2 多次元連想配列
$personalInfos = [
    [
        'name' => 'Aさん',
        'mail' => 'aaa@mail.com',
        'tel'  => '09011112222'
    ],
    [
        'name' => 'Bさん',
        'mail' => 'bbb@mail.com',
        'tel'  => '08033334444'
    ],
    [
        'name' => 'Cさん',
        'mail' => 'ccc@mail.com',
        'tel'  => '09055556666'
    ],
];

// Q2-Q1
echo $personalInfos[1]['name'].'の電話番号は'.$personalInfos[1]['tel'].'です。';

// Q2-Q2
foreach($personalInfos as $info => $y){
  echo ($info+1).'番目の'.$y['name'].'のメールアドレスは'.$y['mail'].'で、電話番号は'.$y['tel'].'です。'."<br>";
}

// Q2-Q3
$agelist = [25,30,18];
foreach($agelist as $age => $val){
  $personalInfos[$age]["age"] = $val;
}

var_dump($personalInfos);
// Q3 オブジェクト-1
class Student
{
    public $studentId;
    public $studentName;

    public function __construct($id, $name)
    {
        $this->studentId = $id;
        $this->studentName = $name;
    }

    public function attend()
    {
        echo '授業に出席しました。';
    }

    public function check(){
      echo '学籍番号'.$this->studentId.'番の生徒は'.$this->studentName.'です。';
    }

}
 $yamada = new Student(120,'山田');
    $yamada->check();

// Q4 オブジェクト-2

class Student
{
    public $studentId;
    public $studentName;

    public function __construct($id, $name)
    {
        $this->studentId = $id;
        $this->studentName = $name;
    }

    public function attend()
    {
        echo $this->studentName.'はの授業に参加しました。学籍番号：'.$this->studentId;
    }

    public function check(){
      echo '学籍番号'.$this->studentId.'番の生徒は'.$this->studentName.'です。';
    }

}
 $yamada = new Student(120,'山田');
    $yamada->attend('PHP');


// Q5 定義済みクラス

// Q5-Q1
$date = new DateTime();
$date->modify('-1 month');
 echo $date->format('20y-m-d');

// Q5-Q2
$date1 = new Datetime('now');
$date2 = new Datetime('1992-04-25');

$diff = $date1->diff($date2);

echo 'あの日から'.$diff->days.'日経過しました。';
?>