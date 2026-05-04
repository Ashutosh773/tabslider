<?php 
include('../config/db.php'); 
include('../includes/header.php');

$id = $_GET['id'];

$row = $conn->query("SELECT * FROM slides WHERE id=$id")->fetch_assoc();
$tabs = $conn->query("SELECT * FROM tabs");

if(isset($_POST['update'])){

    $tab_id = $_POST['tab_id'];
    $title = $_POST['title'];
    $desc = $_POST['description'];

    if($_FILES['image']['name']){
        $img = time().'_'.$_FILES['image']['name'];
        move_uploaded_file($_FILES['image']['tmp_name'], "../assets/images/".$img);

        $conn->query("UPDATE slides SET tab_id='$tab_id',title='$title',
        description='$desc',image='$img' WHERE id=$id");

    } else {
        $conn->query("UPDATE slides SET tab_id='$tab_id',title='$title',
        description='$desc' WHERE id=$id");
    }

    header("Location: index.php");
}
?>

<div class="container mt-4">

<form method="POST" enctype="multipart/form-data">

<select name="tab_id" class="form-control mb-2">
<?php while($tab = $tabs->fetch_assoc()){ ?>
<option value="<?= $tab['id']; ?>" <?= ($tab['id']==$row['tab_id'])?'selected':''; ?>>
<?= $tab['title']; ?>
</option>
<?php } ?>
</select>

<input type="text" name="title" class="form-control mb-2" value="<?= $row['title']; ?>">

<textarea name="description" class="form-control mb-2"><?= $row['description']; ?></textarea>

<img src="../assets/images/<?= $row['image']; ?>" width="100">

<input type="file" name="image" class="form-control mb-2">

<button name="update" class="btn btn-primary">Update</button>

</form>

</div>

<?php include('../includes/footer.php'); ?>