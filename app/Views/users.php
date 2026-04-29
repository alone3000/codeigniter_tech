<h1>Users</h1>

<table>
    <thead>
        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Email</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($users as $user) : ?>
            <tr>
                <td><?= $user['id'] ?></td>
                <td><?= $user['name'] ?></td>
                <td><?= $user['email'] ?></td>
                <td>
                    <a href="<?= base_url('users/view/' . $user['id']) ?>">View</a>
                    <a href="<?= base_url('users/edit/' . $user['id']) ?>">Edit</a>
                    <a href="<?= base_url('users/delete/' . $user['id']) ?>" onclick="return confirm('Are you sure you want to delete this user?')">Delete</a>
                </td>
            </tr>
        <?php endforeach; ?>
    </tbody>
</table>

<p><a href="<?= base_url('users/create') ?>">Create New User</a></p>