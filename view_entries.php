<?php
session_start();
require_once "DBConfig.php";

$user_id = $_SESSION['user_id'];

$sql = "SELECT * FROM journal_entries
        WHERE user_id='$user_id'
        ORDER BY created_at DESC";

$result = mysqli_query($link,$sql);
?>

<h2>My Journal Entries</h2>

<?php
while($row = mysqli_fetch_assoc($result))
{
?>
    <hr>

    <h3><?php echo $row['title']; ?></h3>

    <strong><?php echo $row['mood']; ?></strong>

    <br><br>

    <?php echo nl2br($row['content']); ?>

    <br><br>

    <small>
        <?php echo $row['created_at']; ?>
    </small>

<?php
}
?>