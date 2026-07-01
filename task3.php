<form method="post">
    Enter Number:
    <input type="number" name="number">
    <input type="submit" value="Generate">
</form>

<?php
if(isset($_POST['number']))
{
    $number = $_POST['number'];

    echo "<h3>Multiplication Table of $number</h3>";

    for($i=1; $i<=10; $i++)
    {
        echo "$number x $i = " . ($number*$i) . "<br>";
    }
}
?>