<form method="post">
    Enter a Number:
    <input type="number" name="number">
    <input type="submit" value="Find Factorial">
</form>

<?php
if(isset($_POST['number']))
{
    $number = $_POST['number'];
    $factorial = 1;

    for($i=1; $i<=$number; $i++)
    {
        $factorial = $factorial * $i;
    }

    echo "Factorial of $number = $factorial";
}
?>
