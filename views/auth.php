<?php
$title = "AUTH";
include "template/header.php";
session_start();
?>

<div class="container p-3 mt-5">
    <div class="d-flex justify-content-center">
        <div class="card p-3" style="width: 28rem;">

            <?php if (isset($_SESSION['ERROR'])):?>
                <div class="alert alert-danger"  role="alert">
                    <?= $_SESSION['ERROR']?>
                </div>
            <?php session_unset(); endif ?>

            <?php if (isset($_SESSION['success'])):?>
                <div class="alert alert-success"  role="alert">
                    <?= $_SESSION['success']?>
                </div>
            <?php session_unset(); endif ?>

            <h1 class="text-center">REGISTER</h1>
            <form method="POST" action="/auth">
                <div class="mb-3">
                    <label for="exampleInputEmail1" class="form-label">Fullname</label>
                    <input type="text" name="full_name" class="form-control" id="exampleInputEmail1" aria-describedby="nameHelp" placeholder="Enter your fullname">
                </div>
                <div class="mb-3">
                    <label for="exampleInputEmail1" class="form-label">Email address</label>
                    <input type="email" name="email" class="form-control" id="exampleInputEmail1" aria-describedby="emailHelp" placeholder="Enter your email">
                    <div id="emailHelp" class="form-text">We'll never share your email with anyone else.</div>
                </div>
                <div class="mb-3">
                    <label for="exampleInputEmail1" class="form-label">Phone</label>
                    <input type="number" name="phone" class="form-control" id="exampleInputEmail1" aria-describedby="phoneHelp" placeholder="Enter your phone number">
                </div>
                <div class="mb-3">
                    <label for="exampleInputPassword1" class="form-label">Password</label>
                    <input type="password" name="password" class="form-control" id="exampleInputPassword1" placeholder="Enter your password">
                </div>
                <div class="mb-3 form-check">
                    <input type="checkbox" class="form-check-input" id="exampleCheck1">
                    <label class="form-check-label" for="exampleCheck1">Check me out</label>
                </div>
                <button type="submit" class="btn btn-primary">Submit</button>
            </form>
        </div>
    </div>
</div>

<?php include "template/footer.php" ?>