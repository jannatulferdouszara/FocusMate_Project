


const taskList = document.getElementById('taskList');
const messageBox = document.getElementById('ajaxMessage');
const csrfInput = document.getElementById('taskCsrfToken');

function showAjaxMessage(message, type = 'success') {
    if (!messageBox) return;

    messageBox.textContent = message;
    messageBox.className = 'alert alert-' + type;
    messageBox.classList.remove('d-none');
}

async function sendTaskRequest(formData) {
    try {
        const response = await fetch('task_ajax.php', {
            method: 'POST',
            body: formData
        });

        const data = await response.json();
        return data;

    } catch (error) {
        return {
            success: false,
            message: 'Server connection error. Please try again.'
        };
    }
}



if (taskList) {

    taskList.addEventListener('click', async function (event) {

        const toggleButton = event.target.closest('.toggle-task');
        const deleteButton = event.target.closest('.delete-task');

        if (!toggleButton && !deleteButton) return;

        const card = event.target.closest('.task-row');

        if (!card) return;

        const taskId = card.dataset.taskId;

        const csrfToken = csrfInput ? csrfInput.value : '';

        

        if (toggleButton) {

            toggleButton.disabled = true;

            const formData = new FormData();

            formData.append('action', 'toggle');
            formData.append('id', taskId);
            formData.append('csrf_token', csrfToken);

            const result = await sendTaskRequest(formData);

            toggleButton.disabled = false;

            if (!result.success) {
                showAjaxMessage(result.message, 'danger');
                return;
            }

            const task = result.task;

            const title = card.querySelector('.task-title');
            const status = card.querySelector('.task-status');

            title.classList.toggle(
                'task-done',
                task.status === 'Completed'
            );

            status.textContent = 'Status: ' + task.status;

            toggleButton.textContent =
                task.status === 'Completed' ? 'Undo' : 'Complete';

            showAjaxMessage(result.message, 'success');
        }


        if (deleteButton) {

            if (!confirm('Delete this task?')) return;

            deleteButton.disabled = true;

            const formData = new FormData();

            formData.append('action', 'delete');
            formData.append('id', taskId);
            formData.append('csrf_token', csrfToken);

            const result = await sendTaskRequest(formData);

            deleteButton.disabled = false;

            if (!result.success) {
                showAjaxMessage(result.message, 'danger');
                return;
            }

            card.remove();


            if (!taskList.querySelector('.task-row')) {

                const empty = document.createElement('div');

                empty.id = 'emptyMessage';
                empty.className = 'custom-card text-center py-5';

                const heading = document.createElement('h4');
                heading.textContent = 'No tasks yet';

                const paragraph = document.createElement('p');
                paragraph.className = 'text-muted';
                paragraph.textContent =
                    'Your task list is empty.';

                empty.append(heading, paragraph);

                taskList.append(empty);
            }

            showAjaxMessage(result.message, 'success');
        }

    });

}
