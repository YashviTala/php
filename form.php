<!DOCTYPE html>
<html>
<body>
    <table border='1' cellpadding='10'>
<center>
    <tr>
  <h2>Registration Form</h2>
    </tr>
  
  <form>
    <tr>
   <td> Name: <input type="text" name="username"></td><br>
    <td>City: <input type="text" name="city"></td><br>
    <td>Mob:  <input type="tel" name="mobile"></td><br>
    </tr>

    <tr>
        <td>
    Gender:</td>
    <td><input type="radio" name="gender" value="male"> Male</td>
    <td><input type="radio" name="gender" value="female"> Female</td>
   
    </tr>

    <tr>
        <td>
    Subjects:</td>
    <td><input type="checkbox" name="subjects" value="java"> Java</td>
    <td><input type="checkbox" name="subjects" value="php"> PHP</td>
    <td><input type="checkbox" name="subjects" value="python"> Python</td>
    <br>
    </tr>

    <tr>
        
   <td> state:
    <td>
    <select>
    <option value="gujarat">gujarat</option>
    <option value="rajasthan">rajasthan</option>
    <option value="delhi">delhi</option>
 </td>
 </select> 
 </td>
 </tr>
<tr>
    <td>
    <button type="submit">Submit</button>
    </td>
</tr>
</center>
</tr>
  </form>
</table>
</body>
</html>