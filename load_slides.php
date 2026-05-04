<?php
include('config/db.php');

$tab_id = $_POST['tab_id'];

$slides = $conn->query("SELECT * FROM slides WHERE tab_id=$tab_id");

echo '<button id="prev">Prev</button>
<button id="next">Next</button>';

while($row=$slides->fetch_assoc()){
    echo "<div class='slide' data-img='".$row['image']."' style='display:none'>
    <h4>".$row['title']."</h4>
    <p>".$row['description']."</p>
    </div>";
}
?>