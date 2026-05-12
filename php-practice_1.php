<?php
// Q1 変数と文字列
$name = '中島';
echo '私の名前は｢' . $name . '｣です。';

// Q2 四則演算
$num = 1;
echo  $num = $num * 5 * 4 ."\n";

$num = 1;
echo $num = $num * 5 * 4 / 2 ; 

// Q3 日付操作
date_default_timezone_set("Asia/Tokyo");

$date = date("Y年m月d日 H時m分s秒") . "\n" ;

echo ' 現在時刻は、 ' . $date . ' です。';

// Q4 条件分岐-1 if文
$device = 'windows';

if ($device === 'windows' OR $device === 'mac') {
  echo '使用OSは、' . $device .'です。';
} else {
  echo 'どちらでもありません。';
}

// Q5 条件分岐-2 三項演算子
$age = 20;
$message = ($age > 18) ? '成人です。': '未成年です。';
echo $message;

// Q6 配列
$a = ['東京都','神奈川県','栃木県','茨城県','千葉県','埼玉県','群馬県'];
$str = $a[2];
$str1 = $a[3];
echo $str.'と'.$str1.'は関東地方の都道府県です。';
// echo  $array[2]."と".$array[3].'は関東地方の都道府県です。';

// Q7 連想配列-1
$array = ['東京都'=>'新宿区','神奈川県'=>'横浜市','栃木県'=>'宇都宮市','茨城県'=>'水戸市','千葉県'=>'千葉市','埼玉県'=>'さいたま市','群馬県'=>'前橋市'];
foreach($array as $x => $y) {
  echo $y. '<br>';
}
// Q8 連想配列-2
if($array = '埼玉県' AND $array = 'さいたま市'){
  echo $array.'の県庁所在地は、'.$array.'です。';}

// Q9 連想配列-3
$array += ['愛知県'=>'名古屋市','大阪府'=>'大阪市'];
$k=['東京都','神奈川県','栃木県','茨城県','千葉県','埼玉県','群馬県'];

foreach($array as $x => $y){
  if(in_array($x,$k,true)){  
echo $x.'の県庁所在地は、' .$y. 'です。'. '<br>';
}
else
  {echo $x.'は関東地方ではありません';}
}
// Q10 関数-1
function hello($name){
  return $name .'さん、こんにちは。';
}

echo hello('安藤');
// echo hello('谷') ;

// Q11 関数-2
function calcTaxInPrice($TaxInPrice){
  $price = $TaxInPrice ;
  $TaxInPrice = $price * 1.1; 
  return $price.'円の商品の税込価格は' .$TaxInPrice. '円です' ;
  }

  echo calcTaxInPrice(2000);
// Q12 関数とif文
function distinguishNum($int){
  if ($int % 2 == 0)
  return $int.'は偶数です。';
  return $int. 'は奇数です。';
}

echo distinguishNum(9);
// Q13 関数とswitch文
function evaluateGrade($test){
  switch($test){
    case $test == 'A' || $test == 'B':
     return '合格です。';
  
    case $test == 'C':
     return '合格ですが追加課題があります。';
    
    case $test == 'D':
     return '不合格です。';

    case isset($test):
     return '判定不明です。講師に問い合わせてください。';
  }
}

echo evaluateGrade('A');
echo evaluateGrade(3);

?>