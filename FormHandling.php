<?php
$exercise = isset($_GET['ex']) ? (int)$_GET['ex'] : 1;
?>
<!DOCTYPE html>
<html>
<head>
  <title>PHP Exercises with Forms</title>
  <style>
    body {font-family: Arial; background:#f0f2f5; margin:0; padding:0;}
    .nav {background:#333; padding:10px; display:flex; flex-wrap:wrap; justify-content:center;}
    .nav a {color:white; margin:5px; padding:6px 10px; text-decoration:none; background:#555; border-radius:4px;}
    .nav a.active {background:#007bff;}
    .card {background:#fff; max-width:600px; margin:30px auto; padding:20px; border-radius:10px; box-shadow:0 2px 10px rgba(0,0,0,0.1);}
    h1 {font-size:20px; text-align:center; margin-top:0;}
    form {margin-bottom:10px;}
    input, select {padding:6px; margin:5px 0; width:100%; border:1px solid #ccc; border-radius:5px;}
    button {background:#007bff; color:white; border:none; padding:8px 12px; border-radius:5px; cursor:pointer;}
    .output {background:#f7f7f7; padding:10px; border-radius:5px; font-family:Consolas; white-space:pre-line;}
  </style>
</head>
<body>

<div class="nav">
  <?php for($i=1;$i<=12;$i++): ?>
    <a href="?ex=<?=$i?>" class="<?=($exercise==$i)?'active':''?>">Exercise <?=$i?></a>
  <?php endfor; ?>
</div>

<div class="card">
<h1>Exercise <?=$exercise?></h1>

<form method="post">
<?php
switch($exercise){
  case 1:
    echo '<input name="name" placeholder="Enter your name">';
    echo '<input name="age" type="number" placeholder="Enter your age">';
    echo '<input name="color" placeholder="Favorite color">';
    break;

  case 2:
    echo '<input name="a" type="number" placeholder="Enter number A">';
    echo '<input name="b" type="number" placeholder="Enter number B">';
    break;

  case 3:
    echo '<input name="length" type="number" placeholder="Enter length">';
    echo '<input name="width" type="number" placeholder="Enter width">';
    break;

  case 4:
    echo '<input name="c" type="number" placeholder="Enter Celsius temperature">';
    break;

  case 5:
    echo '<input name="x" type="number" placeholder="Enter X">';
    echo '<input name="y" type="number" placeholder="Enter Y">';
    break;

  case 6:
    echo '<input name="basic" type="number" placeholder="Basic Salary">';
    echo '<input name="allow" type="number" placeholder="Allowance">';
    echo '<input name="deduct" type="number" placeholder="Deduction">';
    break;

  case 7:
    echo '<input name="w" type="number" placeholder="Weight (kg)" step="0.1">';
    echo '<input name="h" type="number" placeholder="Height (m)" step="0.01">';
    break;

  case 8:
    echo '<input name="s" placeholder="Enter a sentence">';
    break;

  case 9:
    echo '<input name="bal" type="number" placeholder="Balance">';
    echo '<input name="dep" type="number" placeholder="Deposit">';
    echo '<input name="wd" type="number" placeholder="Withdraw">';
    break;

  case 10:
    echo '<input name="m" type="number" placeholder="Math score">';
    echo '<input name="e" type="number" placeholder="English score">';
    echo '<input name="sci" type="number" placeholder="Science score">';
    break;

  case 11:
    echo '<input name="php" type="number" placeholder="Amount in PHP">';
    echo '<select name="currency">
            <option value="USD">USD</option>
            <option value="EUR">EUR</option>
            <option value="JPY">JPY</option>
          </select>';
    break;

  case 12:
    echo '<input name="dist" type="number" placeholder="Distance (km)">';
    echo '<input name="cons" type="number" placeholder="Fuel Consumption (km/L)">';
    echo '<input name="price" type="number" placeholder="Fuel Price (₱/L)">';
    break;
}
?>
<br><button type="submit">Submit</button>
</form>

<div class="output">
<?php
if($_SERVER['REQUEST_METHOD']=='POST'){
  switch($exercise){
    case 1:
      echo "Hi, I'm ".$_POST['name'].", ".$_POST['age']." years old, and my favorite color is ".$_POST['color'].".";
      break;
    case 2:
      $a=$_POST['a'];$b=$_POST['b'];
      echo "Sum:".($a+$b)."\nDiff:".($a-$b)."\nProd:".($a*$b)."\nQuot:".($b!=0?$a/$b:"∞");
      break;
    case 3:
      $l=$_POST['length'];$w=$_POST['width'];
      echo "Area:".($l*$w)."\nPerimeter:".(2*($l+$w));
      break;
    case 4:
      $c=$_POST['c'];$f=($c*9/5)+32;
      echo "$c °C = $f °F";
      break;
    case 5:
      $x=$_POST['x'];$y=$_POST['y'];$t=$x;$x=$y;$y=$t;
      echo "After swap: x=$x, y=$y";
      break;
    case 6:
      $net=$_POST['basic']+$_POST['allow']-$_POST['deduct'];
      echo "Net Salary: ₱$net";
      break;
    case 7:
      $bmi=$_POST['w']/($_POST['h']*$_POST['h']);
      echo "BMI = ".round($bmi,2);
      break;
    case 8:
      $s=$_POST['s'];
      echo "Chars:".strlen($s)."\nWords:".str_word_count($s)."\nUpper:".strtoupper($s)."\nLower:".strtolower($s);
      break;
    case 9:
      $bal=$_POST['bal']+$_POST['dep']-$_POST['wd'];
      echo "Final Balance: $bal";
      break;
    case 10:
      $avg=($_POST['m']+$_POST['e']+$_POST['sci'])/3;
      if($avg>=90)$g="A";elseif($avg>=80)$g="B";elseif($avg>=70)$g="C";elseif($avg>=60)$g="D";else $g="F";
      echo "Average:".round($avg,2)."\nGrade:$g";
      break;
    case 11:
      $php=$_POST['php'];$cur=$_POST['currency'];
      $rates=['USD'=>0.018,'EUR'=>0.016,'JPY'=>2.7];
      echo "$php PHP = ".number_format($php*$rates[$cur],2)." $cur";
      break;
    case 12:
      $cost=($_POST['dist']/$_POST['cons'])*$_POST['price'];
      echo "Travel Cost: ₱".number_format($cost,2);
      break;
  }
}
?>
</div>
</div>

</body>
</html>
