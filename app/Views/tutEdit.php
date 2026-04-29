<form action="<?= base_url('tutEdit/'.$id) ?>" method="post">

    <input type="text" name="title" placeholder="Enter Title" value="<?php
    foreach($todos as $todo){
        if($todo->id == $id){
            echo $todo->content;
        }
    }
    ?>" >
    <button type="submit">Submit</button>

</form>