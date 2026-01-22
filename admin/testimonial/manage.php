
<style>
body{
    background: linear-gradient(135deg,#2b1055,#3c1b7a,#5f3dc4);
    font-family: 'Segoe UI', sans-serif;
    padding: 40px;
    color: #fff;
}

/* Table */
table{
    width: 100%;
    border-collapse: collapse;
    background: #1c0f33;
    border-radius: 14px;
    overflow: hidden;
    box-shadow: 0 20px 50px rgba(128,0,255,0.45);
}

/* Head */
table th{
    background: linear-gradient(90deg,#7f5af0,#a78bfa);
    padding: 14px;
    font-size: 15px;
    letter-spacing: 0.5px;
    text-transform: uppercase;
}

/* Body */
table td{
    padding: 14px;
    text-align: center;
    border-bottom: 1px solid #3a2468;
    font-size: 14px;
}

/* Row hover */
table tr:hover{
    background: rgba(127,90,240,0.15);
}

/* Images */
table img{
    border-radius: 8px;
    border: 2px solid #7f5af0;
}

/* Links */
table a{
    text-decoration: none;
    padding: 7px 14px;
    border-radius: 20px;
    font-size: 13px;
    font-weight: 600;
    transition: 0.3s;
}

/* Edit */
table a[href*="update"]{
    background: #22c55e;
    color: #022c22;
}

/* Delete */
table a[href*="delete"]{
    background: #ef4444;
    color: #fff;
}

/* Hover effect */
table a:hover{
    opacity: 0.85;
    transform: scale(1.05);
}

/* Mobile */
@media(max-width:768px){
    table th, table td{
        font-size: 12px;
        padding: 10px;
    }

    table img{
        width: 40px;
    }
}
</style>
<?php
include('../../includes/db.php');


$result = mysqli_query($conn,"SELECT * FROM testimonials");
?>

<table border="1" width="100%">
<tr>
  <th>Image</th>
  <th>Name</th>
  <th>Role</th>
  <th>Stars</th>
  <th>Action</th>
    <th>Action</th>
</tr>

<?php while($row = mysqli_fetch_assoc($result)){ ?>
<tr>
  <td><img src="../images/<?php echo $row['image']; ?>" width="50"></td>
  <td><?php echo $row['name']; ?></td>
  <td><?php echo $row['role']; ?></td>
  <td><?php echo $row['stars']; ?></td>
  <td>
    <a href="delete.php?id=<?php echo $row['id']; ?>">Delete</a>
  </td>
    <td>
    <a href="update.php?id=<?php echo $row['id']; ?>">EDIT</a>
  </td>
</tr>
<?php } ?>
</table>
