<!-- <h1> this is main part.</h1> -->


<?= $this->extend('layout') ?>


<?= $this->section('content') ?>
    <h1>Welcome</h1>
    <p>Lorem ipsum dolor sit amet consectetur adipisicing elit. Voluptas et harum cum quaerat placeat eligendi magnam, provident eaque rerum repellendus impedit. Dignissimos eligendi vel, repellendus quas similique quibusdam iure id!</p>
<?= $this->endSection() ?>

<?= $this->section('side') ?>
    <h1>side bar</h1>
    <p>issimos eligendi vel, repellendus quas similique quibusdam iure id!</p>
<?= $this->endSection() ?>