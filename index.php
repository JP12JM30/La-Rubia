
<!DOCTYPE html>
<html lang="en">
<head>
    <title>La Rubia</title>
    <link rel="stylesheet" href="style.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-LN+7fdVzj6u52u30Kp6M/trliBMCMKTyK833zpbD+pXdCLuTusPj697FH4R/5mcr" crossorigin="anonymous">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Mea+Culpa&display=swap" rel="stylesheet">
</head>
<body>
    <div class="container1">
        <form action="login.php" method="post">
            <h1 style="text-align: center;">La Rubia</h1>
            <h4 style="text-align: center;" class="mb-5" >Login</h4>
            <div>
                <label for="user" class="form-label" style="text-align: center;">Usuario</label>
                <input type="text" id="user" class="form-control" name="user" placeholder="Usuario" required>
                <label for="pass" class="form-label">Contraseña</label>
                <input type="password" id="inputPassword5" class="form-control mb-5" name="pass" aria-describedby="passwordHelpBlock" required>
            </div>

            <button type="submit" class="btn btn-info mt-3 ms-5 btn-md mb-4" style="width: 75%;">Login</button> 
        </form>
    </div>
    
</body>
</html>
