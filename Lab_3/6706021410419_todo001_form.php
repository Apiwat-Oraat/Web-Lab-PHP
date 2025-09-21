<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Document</title>
</head>
<body>
  <form method="get" action="6706021410419_todo001_exec.php">
    <table border="1" cellpadding="5" cellspacing="0">
      <tr>
        <td colspan="2" align="center"><big>ทดสอบการใช้งาน Arithmatic Operator</big></td>
      </tr>

      <tr>
        <td>Enter Number 1:</td>
        <td><input type="text" name="number1" size="15" value="" required></td>
      </tr>
      <tr>
        <td>Enter Number 2:</td>
        <td><input type="text" name="number2" size="15" value="" required></td>
      </tr>

      <tr>
        <td>Operator:</td>
        <td align="center">
          <input type="radio" name="operator" id="" value="+">+<br>
          <input type="radio" name="operator" id="" value="-">-<br>
          <input type="radio" name="operator" id="" value="*">*</br>
          <input type="radio" name="operator" id="" value="/">/<br>
          <input type="radio" name="operator" id="" value="%">%<br>
        </td>
      </tr>

      <tr>
        <td colspan="2" align="center">
          <input type="submit" value="OK"/>
          <input type="reset" value="Clear"/>

        </td>
      </tr>
    </table>
  </form>
</body>
</html>