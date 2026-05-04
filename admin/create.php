<?php include('../config/db.php'); include('../includes/header.php'); ?>

<div class="container mt-4">
<form method="POST" enctype="multipart/form-data">

<input type="text" name="tab" class="form-control mb-2" placeholder="Tab Name" required>

<input type="text" name="title" class="form-control mb-2" placeholder="Slide Title">

<textarea name="description" class="form-control mb-2"></textarea>

<input type="file" name="image" class="form-control mb-2">

<button name="submit" class="btn btn-success">Save</button>

</form>
</div>

<?php
if(isset($_POST['submit'])){
    $tab = $_POST['tab'];
    $title = $_POST['title'];
    $desc = $_POST['description'];

    $img = time().'_'.$_FILES['image']['name'];
    move_uploaded_file($_FILES['image']['tmp_name'], "../assets/images/".$img);

    $conn->query("INSERT INTO tabs(title) VALUES('$tab')");
    $tab_id = $conn->insert_id;

    $conn->query("INSERT INTO slides(tab_id,title,description,image)
    VALUES('$tab_id','$title','$desc','$img')");

    header("Location: index.php");
}
?>

<?php include('../includes/footer.php'); ?>