use App\Http\Controllers\Api\AlumniApiController;
use Illuminate\Support\Facades\Route;

Route::get('/alumni', [AlumniApiController::class,'index']); // ?nama=John
Route::get('/alumni/{id}', [AlumniApiController::class,'show']);
Route::post('/alumni', [AlumniApiController::class,'store']);
Route::put('/alumni/{id}', [AlumniApiController::class,'update']);
Route::delete('/alumni/{id}',[AlumniApiController::class,'destroy']);