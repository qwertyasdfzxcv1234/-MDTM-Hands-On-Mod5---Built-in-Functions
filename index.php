<!DOCTYPE html>
<?php
$hau = "Holy Angel University";
$name = "Rafael Macasio";
$dweb = "Dynamic Web Applications and Development Tools";
?>
<html>
<head>
<style>
@import url('https://fonts.googleapis.com/css?family=Abel');
body {
    background: #F0EDED;
    font-family: "Abel", sans-serif;
    margin: 0;
    padding: 20px;
}
#wrapper {
    width: 100%;
    max-width: 1100px;
    margin: 0 auto;
}

#pricing-tables {
    display: flex;
    flex-wrap: wrap;
    justify-content: center;
    gap: 20px;
}

.pricing-table {
    background: #fff;
    width: 300px;
    transition: transform 0.3s ease, background-color 0.3s ease;
    box-shadow: 0 4px 6px rgba(0,0,0,0.1);
}

.pricing-table:hover {
    transform: scale(1.05);
    background-color: #fcfcfc;
    box-shadow: 0 10px 20px rgba(0,0,0,0.15);
}

.header .title {
    text-align: center;
    text-transform: uppercase;
    padding: 15px 0;
    background: #e4e4e4;
    color: #000;
    font-size: 16px;
    transition: background 0.3s ease;
}

.pricing-table:hover .header .title {
    background: #FC4445;
    color: #fff;
}

.features ul {
    list-style: none;
    margin: 0;
    padding: 15px;
}

.features li {
    padding: 8px 5px;
    text-align: center;
    border-bottom: 1px solid #eee;
}

.features li:last-child {
    border-bottom: none;
}

.features span {
    color: #999;
    display: block;
    font-weight: bold;
}
</style>
</head>
<body>

<div id="wrapper">
    <div id="pricing-tables"> 
    <div class="pricing-table">
        <div class="header">
        <div class="title">Changing Case</div>
            </div>
        <div class="features">
            <ul>
            <li>Lowercase: <span><?= strtolower($hau) ?></span></li>
            <li>Uppercase: <span><?= strtoupper($hau) ?></span></li>
            <li>Capitalize: <span><?= ucwords($hau) ?></span></li>
            </ul>
            </div>
    </div>

        <div class="pricing-table">
            <div class="header">
  <div class="title">Counting Characters and Words</div>
            </div>
            <div class="features">
             <ul>
       <li>Counting Characters and Words: <span><?= strlen($name) ?></span></li>
                    <li>Number of Words: <span><?= str_word_count($name) ?></span></li>
           </ul>
            </div>
        </div>
    
        <div class="pricing-table">
      <div class="header">
                <div class="title">Modifying Strings</div>
            </div>
      <div class="features">
                <ul>
          <li>Remove whitespaces from left <span><?= ltrim($dweb,"Dynamic")?></span></li>
          <li>Remove whitespaces from right <span><?= trim($dweb, "DynamicTools")  ?></span></li>
          <li>String replace <span><?= str_replace("Dynamic", "Intro", $dweb) 	?></span></li>
          <li>String ireplace <span><?= str_ireplace("Development", "Deployment", $dweb) ?></span></li>
          <li>Repeat <span><?= str_repeat($dweb, 3)  ?>/span></li>
                </ul>
            </div>
        </div>
<div class="pricing-table">
            <div class="header">
                <div class="title">Other Built-in Functions</div>
            </div>
            <div class="features">
                <ul>
                    <li>Absolute Value: <span><?= abs(-45) ?></span></li>
                    <li>Round to Nearest: <span><?= round(15.7) ?></span></li>
                    <li>Square Root: <span><?= sqrt(144) ?></span></li>
                    <li>Check if String: <span><?= is_string($hau) ? "True" : "False" ?></span></li>
                    <li>Find Position: <span><?= strpos($hau, "Angel") ?></span></li>
                    <li>Get Data Type: <span><?= gettype($hau) ?></span></li>
                    <li>Current Year: <span><?= date("Y") ?></span></li>
                    <li>MD5 Hash: <span><?= substr(md5($hau), 0, 10) ?></span></li>
                    <li>Number Format: <span><?= number_format(1250.50, 2) ?></span></li>
                </ul>
            </div>
        </div>
    </div>
</div>

</body>
</html>