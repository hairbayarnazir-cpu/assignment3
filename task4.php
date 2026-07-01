<form method="post">
    Enter a Positive Number:
    <input type="number" name="number">
    <input type="submit" value="Calculate">
</form>

<?php
if(isset($_POST['number']))
{
    $number = $_POST['number'];
    $sum = 0;

    for($i=1; $i<=$number; $i++)
    {
        $sum = $sum + $i;
    }

    echo "Sum of Natural Numbers = $sum";
}
?>