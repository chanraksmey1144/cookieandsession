<?php include "../page/header.php" ?>
<a href="../index.php" class="btn btn-outline-danger mb-3"><-Back</a>
    <div class="container mt-5 p-4 shadow rounded-3 w-50">
        <h1 class="text-center ">Register</h1>
        <form action="insert.php" method="post">
            <div class="mb-3">
                <label for="username" class="form-label">Username</label>
                <input type="text" class="form-control" id="name" name="name">
            </div>
            <div class="mb-3">
                <label for="email" class="form-label">Email address</label>
                <input type="email" class="form-control" id="email" name="email">
            </div>
            <div class="mb-3">
                <label for="password" class="form-label">Password</label>
                <input type="password" class="form-control" id="password" name="password">
            </div>
            <div class="mb-3">
                <label for="confirm_password" class="form-label">Confirm Password</label>
                <input type="password" class="form-control" id="confirm_password" name="confirm_password">
            </div>
            <div class="mb-3 text-center">
                <small class="text-muted">Already have an account? <a href="login.php">Login here</a></small>
            </div>
            <button type="submit" name="register" class="btn btn-primary w-100">Register</button>
        </form>
    </div>
<?php include '../page/footer.php' ?>