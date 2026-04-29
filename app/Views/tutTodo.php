
<?php
// Assuming $todos is passed from the controller containing database records
?>

<header>
    <h1>To-Do List</h1>
    <a href="<?= base_url('tutTodo') ?>" class="btn btn-primary">Home</a>
    <a href="<?= base_url('tutAdd') ?>" class="btn btn-primary">Record add</a>
</header>

<table class="table table-striped">
    <thead>
        <tr>
            <th>ID</th>
            <th>Title</th>
            <th>Status</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
        <?php if (!empty($todos)): ?>
            <?php foreach ($todos as $todo): ?>
                <tr>
                    <td><?= $todo->id ?></td>
                    <td><?= htmlspecialchars($todo->content) ?></td>
                    <td><?= htmlspecialchars($todo->status) ?></td>
                    <td>
                        <a href="<?= base_url('edit/'.$todo->id) ?>" class="btn btn-sm btn-primary">Edit</a>
                        <a href="<?= base_url('delete/'.$todo->id) ?>" class="btn btn-sm btn-danger">Delete</a>
                    </td>
                </tr>
            <?php endforeach; ?>
        <?php else: ?>
            <tr>
                <td colspan="6" class="text-center">No data found</td>
            </tr>
        <?php endif; ?>
    </tbody>
</table>