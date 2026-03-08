<html>

<title>Json Decoder</title>
<meta name="viewport" content="width=device-width">

<style>

body{
background:#ffffff;
font-family:monospace;
margin:0;
padding:20px;
}

.container{
max-width:900px;
margin:auto;
}

textarea{
width:100%;
height:200px;
padding:10px;
border:2px solid #ddd;
border-radius:6px;
font-family:monospace;
}

button{
padding:10px 20px;
margin-top:10px;
background:#007bff;
color:white;
border:none;
border-radius:5px;
}

.output{
margin-top:20px;
padding:15px;
border:2px solid #eee;
background:#fafafa;
border-radius:6px;
max-height:400px;
overflow:auto;
white-space:pre;
}

.title{
font-size:22px;
margin-bottom:15px;
font-weight:bold;
}

</style>

<body>

<div class="container">

<div class="title">JSON Decoder Online</div>

<?php

function generateVars($data,$path='$json'){

foreach($data as $key=>$value){

if(is_numeric($key)){
$newPath = $path."[$key]";
}else{
$newPath = $path."['".$key."']";
}

if(is_array($value)){
generateVars($value,$newPath);
}else{

$var = preg_replace('/[^a-zA-Z0-9]/','',$key);
echo '$'.$var." = ".$newPath.";\n";

}

}

}

if(!isset($_POST['submit'])){

echo '<form method="POST">

<textarea name="json" placeholder="Paste JSON here"></textarea>

<br>

<button type="submit" name="submit">Decode JSON</button>

</form>';

}

if(isset($_POST['submit'])){

$json = $_POST['json'];

$data = json_decode($json,true);

if(json_last_error() !== JSON_ERROR_NONE){

echo "<div class='output'>JSON Error: ".json_last_error_msg()."</div>";

}else{

echo "<h3>JSON Structure:</h3>";
echo "<div class='output'>";
print_r($data);
echo "</div>";

echo "<h3>JSON Variables:</h3>";
echo "<div class='output'>";
generateVars($data);
echo "</div>";

}

}

?>

</div>

</body>

</html>
