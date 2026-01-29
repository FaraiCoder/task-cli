<?php

$tasksFile = "task.json";

if (!file_exists($tasksFile)) {
    file_put_contents($tasksFile, json_encode([]));
}
$tasks = json_decode(file_get_contents($tasksFile), true);

function saveTasks($tasksFile, $tasks) {
    file_put_contents($tasksFile, json_encode($tasks, JSON_PRETTY_PRINT));
}

//CLI Arguments
$action = $argv[1] ?? null;
$input = $argv[2] ??  null;

//Add tasks
if ($action === "add" && $input) {
    $tasks[] = [
        "id" => time(),
        "title" => $input,
        "status" => "pending"
    ];
    saveTasks($tasksFile, $tasks);
    echo "task addeed\n";
}

//List Tasks
elseif ($action === "list") {
    foreach ($tasks as $task) {
         $status = $task["status"] ?? "pending";
        echo "{$task["id"]} | {$task["title"]} | {$task["status"]}\n";
    }
}

//Mark Done
elseif ($action === "done" && $input) {
    foreach ($tasks as &$task) {
     if ((string)$task["id"] === (string)$input) {
        $task["status"] = "done";
      }
    }
    saveTasks($tasksFile, $tasks);
    echo "Task marked as done\n";
}

//In Progress
elseif ($action === "progress" && $input) {
    foreach ($tasks as &$task) {
      if ((string)$task["id"] === (string)$input) {
            $task["status"] = "in-progress";
        }
    }
    saveTasks($tasksFile, $tasks);
    echo "Task marked in progress\n";
}

//Delete Task
elseif ($action === "delete" &&$input) {
    $tasks = array_values(array_filter($tasks, fn($t) => (string)$t["id"] !== (string)$input));
    saveTasks($tasksFile, $tasks);
    echo "Task deleted\n";
}

//filters
elseif ($action === "list-done") {
    foreach ($tasks as $task) {
         $status = $task["status"] ?? "pending";
        if ($task["status"] === "done") {
            echo "{$task["id"]} | {$task["title"]}\n";
        }
    }
}


elseif ($action === "list-pending") {
    foreach ($tasks as $task) {
        $status = $task["status"] ?? "pending";
        if ($status !== "done") {
            echo "{$task["id"]} | {$task["title"]} | {$status}\n";
        }
    }
}

else {
    echo "Commands:\n";
     echo "add\"task name\"\n";
      echo "list\n";
       echo "done ID\n";
        echo "progress ID\n";
         echo "delete ID\n";
          echo "list-done\n";
           echo "list-pending\n";
}
?>