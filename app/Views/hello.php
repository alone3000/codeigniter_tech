
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <style>

        body{
            /* background-image : url('http://localhost/advancephp/PHP_FRAMEWORK/code9/public/assets/images/cover.jpg');  */
            background-image : url(<?= base_url('/assets/images/cover.jpg')?>);
        }
        .box{
            display:flex;
            justify-content:center;
            align-items:center;
            font-size :50px;
            color:red;
        }
    </style>
</head>
<body>
    <?= $session_data; ?>
<h1>hello this is codeiginter file </h1>

<a href="<?= base_url('/hello2')?>"> about</a>

<a href="http://localhost/advancephp/PHP_FRAMEWORK/code9/public/hello1"> hello</a>

<div class="box">
    <h2>Welcome <?= $name ?> </h2>
    <h1><?= $age ?></h1>
    <a href="<?= base_url('/hello1/sanjeev')?>"> user1</a>
    <a href="<?= base_url('/hello1/rahul')?>">user2</a>
    <a href="<?= base_url('/hello1/kajol')?>">user3</a>
</div>
</body>
</html>

