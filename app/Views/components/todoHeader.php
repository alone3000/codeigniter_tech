
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>To-Do List</title>
    <style>
    	body {
    font-family: Arial, sans-serif;
}

.container {
    width: 50%;
    margin: 0 auto;
    text-align: center;
}

#new-task {
    width: 70%;
    padding: 10px;
}

button {
    padding: 10px 15px;
}

ul {
    list-style-type: none;
    padding: 0;
}

li {
    background-color: #f4f4f4;
    padding: 10px;
    margin: 10px 0;
    display: flex;
    justify-content: space-between;
    align-items: center;
}

li  form{
    width: 100%;
}

li.checked {
    background-color: #aaccff;
}

li input[type="text"] {
    border: none;
    background-color: transparent;
    width: 50%;
    padding: 5px;
}

li button {
    margin-left: 10px;
}


    </style>
</head>
<body>