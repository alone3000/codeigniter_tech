<?php include 'components/todoHeader.php';?>



    <div class="container">
        <h1>To-Do List</h1>
        <form action="<?= base_url('store')?>" method="post">
        <input type="text" id="new-task" placeholder="Add Task Here"
        value="<?php 
        // (session()->has('ed'))?session()->get('ed')->content:"null" 
        ?>" name="title">
        <button id="add-task-btn">Add Task</button></form>
        
        <ul id="task-list">

        <?php for($i=0;$i<sizeof($todos);$i++){?>
    <li class="<?php if($todos[$i]->status == 1) echo 'checked'; ?>" >
        <span><?php print_r($todos[$i]->id);?></span>
        <input type="checkbox" class="task-check" name="status" <?php if($todos[$i]->status == 1) echo 'checked'; ?>>
        <input type="text" class="task-text" value="<?php print_r($todos[$i]
        ->content);?>" name="title" readonly>
        <button class="edit-btn" name="edit">Edit</button>
        <a href="<?= base_url('remove/' . $todos[$i]->id) ?>"><button class="remove-btn">Remove</button></a> 
    </li>
        <?php }?>
        
        </ul> 
    </div>

<?php include 'components/todoFooter.php';?>
   
