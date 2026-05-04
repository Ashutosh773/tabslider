<?php include('../config/db.php'); include('../includes/header.php'); ?>

<div class="container mt-4">
<a href="create.php" class="btn btn-success mb-3">Add New</a>

<?php
$tabs = $conn->query("SELECT * FROM tabs");

while($tab = $tabs->fetch_assoc()){
    echo "<h4>".$tab['title']."</h4>";

    $slides = $conn->query("SELECT * FROM slides WHERE tab_id=".$tab['id']);

    while($slide = $slides->fetch_assoc()){
?>
    <div>
        <?= $slide['title']; ?>
        <a href="edit.php?id=<?= $slide['id']; ?>" class="btn btn-sm btn-primary">Edit</a>
        <a href="delete.php?id=<?= $slide['id']; ?>" class="btn btn-sm btn-danger">Delete</a>
    </div>
<?php
    }
}
?>
</div>

<?php include('../includes/footer.php'); ?>