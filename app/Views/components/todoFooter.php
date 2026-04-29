<script src="<?= base_url('assets/js/jquery.min.js')?>"></script>
    <script >
    
    	$(document).ready(function() {

    $('#task-list').on('change', '.task-check', function() {
        $(this).closest('li').toggleClass('checked');
    });

    $('#task-list').on('click', '.edit-btn', function(e) {
        e.preventDefault();
        const $taskText = $(this).siblings('.task-text');
        if ($(this).text() === 'Edit') {
            $taskText.prop('readonly', false).focus();
            $(this).text('Update');
        } 
        else {
            $taskText.prop('readonly', true);
            $(this).text('Edit');
            const taskId = $(this).siblings('span').text();
            const taskStatus = $(this).siblings('.task-check').is(':checked') ? 1 : 0;
            const taskContent = $taskText.val();
            console.log(taskContent,taskId,taskStatus);
            $.ajax({
                type: 'POST',
                url: '<?= base_url('edit') ?>',
                data: {id:taskId,status: taskStatus, content: taskContent},
                success: function() {
                    console.log('Task updated successfully');
                }
            });
        }
    });
});
   

    </script>
</body>
</html>


