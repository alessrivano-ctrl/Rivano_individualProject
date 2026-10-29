   <?php

   use App\Http\Controllers\Api\V1\AuthController;
   use App\Http\Controllers\Api\V1\ScheduleController;
   use Illuminate\Support\Facades\Route;
   use App\Http\Controllers\Api\V1\AuthorsController;
   use App\Http\Controllers\Api\V1\UserSchedulesController;

   // Public routes: no token needed
   Route::prefix('auth')->group(function () {
       Route::post('register', [AuthController::class, 'register']);
       Route::post('login', [AuthController::class, 'login']);
   });

   // Protected routes: the auth:api middleware rejects requests without a valid token (401)
   Route::middleware('auth:api')->group(function () {
       Route::prefix('auth')->group(function () {
           Route::post('logout', [AuthController::class, 'logout']);
           Route::get('me', [AuthController::class, 'me']);
           Route::post('refresh', [AuthController::class, 'refresh']);
       });

       // GET /schedules (list), GET /schedules/{schedule} (one), POST /schedules (create)
       Route::apiResource('schedules', ScheduleController::class)->only(['index', 'show', 'store']);

       // Authors are read only: list and show
       Route::apiResource('authors', AuthorsController::class)->only(['index', 'show']);

       // Schedules of one user: GET /users/{user}/schedules
       Route::apiResource('users.schedules', UserSchedulesController::class)->only(['index']);
       Route::apiResource('schedules', ScheduleController::class)->only(['index', 'show', 'store', 'destroy']);
       Route::put('schedules/{schedule}', [ScheduleController::class, 'replace']);
       // PUT replaces the whole schedule (our own method name: replace)
       Route::put('schedules/{schedule}', [ScheduleController::class, 'replace']);
       // PATCH updates only the fields that were sent
      Route::patch('schedules/{schedule}', [ScheduleController::class, 'update']);
       
   });