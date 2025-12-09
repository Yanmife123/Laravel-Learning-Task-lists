<?php

// Importing the tools we need from Laravel and Symfony

use App\Http\Requests\TaskRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Symfony\Component\HttpFoundation\Response;
use App\Models\Task;
use Faker\Guesser\Name;

/**
 * Task class (a simple data structure)
 * ------------------------------------
 * This class is used to represent a task.
 * Each task has:
 * - an id
 * - a title
 * - a short description
 * - an optional long description
 * - whether it's completed or not
 * - created and updated timestamps
 *
 * We are using this only for demo purposes.
 */
// class Task
// {
//     public function __construct(
//         public int $id,
//         public string $title,
//         public string $description,
//         public ?string $long_description,
//         public bool $completed,
//         public string $created_at,
//         public string $updated_at
//     ) {}
// }

/**
 * Sample tasks array
 * ------------------
 * Here we manually create some sample tasks using the Task class above.
 * This allows us to display tasks even without a database.
 */
// $tasks = [
//     new Task(1, 'Buy groceries', 'Task 1 description', 'Task 1 long description', false, '2023-03-01 12:00:00', '2023-03-01 12:00:00'),
//     new Task(2, 'Sell old stuff', 'Task 2 description', null, false, '2023-03-02 12:00:00', '2023-03-02 12:00:00'),
//     new Task(3, 'Learn programming', 'Task 3 description', 'Task 3 long description', true, '2023-03-03 12:00:00', '2023-03-03 12:00:00'),
//     new Task(4, 'Take dogs for a walk', 'Task 4 description', null, false, '2023-03-04 12:00:00', '2023-03-04 12:00:00'),
// ];

/**
 * Redirect the homepage to /tasks
 * -------------------------------
 * When a user visits the root URL ("/"),
 * we redirect them to the tasks index page.
 */
Route::get("/", function () {
    return redirect()->route("Tasks.index");
});

/**
 * Tasks Index Route
 * -----------------
 * URL: /tasks
 * This route shows the main page with a list of all tasks.
 *
 * We pass the $tasks array to the "index" view.
 */
Route::get('/tasks', function () {
    // return view("index", ['tasks' => \App\Models\Task::all()]);
    // return view("index", ['tasks' => Task::latest()->get()]); the latest make u get the lastest data first  
    return view("index", ['tasks' => Task::latest()->paginate(10)]); // This returns your data in a paginated format 
    // return view("index", ['tasks' => \App\Models\Task::latest()->where('completed', true)->get()]); // this will give you the completed data in the database
})->name("Tasks.index");

/**
 * Single Task Route
 * -----------------
 * URL: /tasks/{id}
 * The {id} means Laravel will capture the ID from the URL and pass it in.
 *
 * We use Task::findOrFail($id):
 * - If the task exists, show it in the "show" view.
 * - If not, Laravel automatically returns a 404 page.
 */

Route::view('/tasks/create', 'create')->name('Task.create');


// Route::get("/tasks/{id}/edit", function ($id) {
//     return view("edit", [
//         "task" => Task::findOrFail($id)
//     ]);
// })->name("Tasks.edit");

Route::get("/tasks/{task}/edit", function (Task $task) {
    return view('edit', ["task" => $task]);
})->name("Task.edit");



// Route::get("/tasks/{id}", function ($id) {
//     return view("show", [
//         "task" => Task::findOrFail($id)
//     ]);
// })->name("Tasks.show");

Route::get("/tasks/{task}", function (Task $task) {
    return view("show", [
        "task" => $task
    ]);
})->name("Tasks.show");




// Route::post('/tasks', function (Request $resquest) {
Route::post('/tasks', function (TaskRequest $request) {
    // dd('We have reached the store route');
    // dd($resquest->all());
    // $data = $resquest->validate([
    //     "title" => 'required|max:255',
    //     'description' => 'required',
    //     'long_description' => 'required'
    // ]);

    // $data = $resquest->validate();
    // $task = new Task;
    // $task->title = $data['title'];
    // $task->description = $data['description'];
    // $task->long_description = $data['long_description'];
    // $task->save();



    $task = Task::create($request->validated());
    return redirect()->route('Tasks.show', ['task' => $task->id])->with('success', 'Task create sucessfully');
})->name('Task.store');

// Route::put('/tasks/{id}', function ($id, Request $resquest) {
//     // dd('We have reached the store route');
//     // dd($resquest->all());
//     $data = $resquest->validate([
//         "title" => 'required|max:255',
//         'description' => 'required',
//         'long_description' => 'required'
//     ]);

//     $task = Task::findOrFail($id);
//     $task->title = $data['title'];
//     $task->description = $data['description'];
//     $task->long_description = $data['long_description'];
//     $task->save();


//     return redirect()->route('Tasks.show', ['id' => $task->id])->with('success', 'Task Updated sucessfully');
// })->name('Task.update');


// Route::put('/tasks/{task}', function (Task $task, Request $resquest) {
Route::put('/tasks/{task}', function (Task $task, TaskRequest $request) {
    // dd('We have reached the store route');
    // dd($resquest->all());
    // $data = $resquest->validate([
    //     "title" => 'required|max:255',
    //     'description' => 'required',
    //     'long_description' => 'required'
    // ]);

    // $data = $resquest->validate();
    // $task = Task::findOrFail($id);
    // $task->title = $data['title'];
    // $task->description = $data['description'];
    // $task->long_description = $data['long_description'];
    // $task->save();


    $task->update($request->validated());


    return redirect()->route('Tasks.show', ['task' => $task->id])->with('success', 'Task Updated sucessfully');
})->name('Task.update');




Route::delete("/tasks/{task}", function (Task $task) {
    $task->delete();
    return redirect()->route('Tasks.index')->with("Success", "Task deleted successfully");
})->name('Task.destroy');



Route::put('/tasks/{task}/toggle-complete', function (Task $task) {
    $task->toogleComplete();
    return redirect()->back()->with('success', "Task Updated Successfully");
})->name("Task.toggle");

/**
 * Fallback Route
 * --------------
 * This route is triggered when the user visits
 * any URL that does NOT exist in the app.
 *
 * Instead of showing Laravel's default 404 page,
 * we return a custom message.
 */
Route::fallback(function () {
    return "Still got somewhere!";
});

// HTTP Methods Reminder:
// GET    → Retrieve data (like showing a page)
// POST   → Create new data
// PUT    → Update existing data
// DELETE → Remove data
