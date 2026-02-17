<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Galeri Foto</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <style>
        .batas{
            margin: 5% 31% 5% 31%;
            border: 1px solid black;
            padding: 10px;
            border-radius: 8px;
            text-align: center;

        }

        .login{
            width: 90%;
        }

        .input{
            padding-left: 10%;
            padding-right: 5px;
        }

        .btn{
            width: 80%;
        }

        .footer{
            padding: 20px;
        }

        .link_login{
            text-decoration: none;
        }

    </style>
</head>

<body class="text-bg-light">
    <div class="batas shadow">
        <form action="proses.php" method="POST">
            <b><h1>Sign Up</h1></b>
            <br>
            <br>
            <div class="input">
                <div class="form-floating">
                    <input id="email" name="email" type="email" class="login form-control " placeholder="Email" required><br>
                    <label for="email">Email</label>
                </div>
                <div class="form-floating">
                    <input id="name" name="nama" type="text" class="login form-control " placeholder="Nama" required><br>
                    <label for="name">Nama</label>
                </div>
                <div class="form-floating">
                    <input id="alamat" name="alamat" type="text" class="login form-control " placeholder="Alamat" required><br>
                    <label for="alamat">Alamat</label>
                </div>
                <div class="form-floating">
                    <input id="user" name="username" type="text" class="login form-control " placeholder="Username" required><br>
                    <label for="user">Username</label>
                </div>
                <div class="form-floating">
                    <input id="password" name="password" type="password" class="login form-control " placeholder="password" required><br>
                    <label for="password">Password</label>
                </div>
            </div>
            <div class="masuk">
                <button class="btn btn-primary" name="daftar">Daftar</button>
            </div>
            <hr>
            <div>
                <label>Sudah Daftar?</label>
                <a class="link_login" href="login.php">Login</a>
            </div><br>
        </form>

        
    </div>
    <div align="center" class="footer text-bg-secondary">
        <footer>
                &copy; UKK XII-RPL | Muhammad Rifqi Ashidiq
        </footer>
    </div>
    

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>

    </body>
</html>
