<!DOCTYPE html>
<html>

<head>
    <title>Login Kasir</title>
    <link rel="stylesheet" href="../assets/css/bootstrap.min.css">
</head>

<body>
    <div class="container col-6">
        <div class="card mt-5">
            <div class="card-body">
                <h2 class="text-center">Login</h2>
                <form class="row g-2" action="proses_login.php" method="POST">
                    <input class="form-control" type="text" name="username" placeholder="Username / Email" required><br><br>
                    <input class="form-control" type="password" name="password" placeholder="Password" required><br><br>
                    <button class="form-control btn btn-success" type="submit">Login</button>
                </form>
            </div>
        </div>
    </div>
</body>

</html>