<?php

// Controllers

use App\Http\Controllers\AdminLoginDeviceController;
use App\Http\Controllers\AdminLoginHistoryController;
use App\Http\Controllers\BannerSliderController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\Security\RolePermission;
use App\Http\Controllers\Security\RoleController;
use App\Http\Controllers\Security\PermissionController;
use App\Http\Controllers\SettingController;
use App\Http\Controllers\LanguageController;

use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Artisan;
// Packages
use Illuminate\Support\Facades\Route;

use App\Http\Controllers\EquipmentController;
use App\Http\Controllers\CategoryDietController;
use App\Http\Controllers\WorkoutTypeController;
use App\Http\Controllers\DietController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\TagsController;
use App\Http\Controllers\LevelController;
use App\Http\Controllers\BodyPartController;
use App\Http\Controllers\ClassScheduleController;
use App\Http\Controllers\WorkoutController;
use App\Http\Controllers\WorkoutSectionController;
use App\Http\Controllers\ResistanceTechniqueController;
use App\Http\Controllers\ResistanceCategoryController;
use App\Http\Controllers\ResistanceKeyController;
use App\Http\Controllers\FitnessCategoryController;
use App\Http\Controllers\MobilityCategoryController;
use App\Http\Controllers\InjureController;
use App\Http\Controllers\ClientInjuryController;
use App\Http\Controllers\ClientReminderController;
use App\Http\Controllers\ClientGroupController;
use App\Http\Controllers\ClientTypeController;
use App\Http\Controllers\CallTypeController;
use App\Http\Controllers\ReminderTypeController;
use App\Http\Controllers\ClientAppRequestController;
use App\Http\Controllers\ClientGeneralFileController;
use App\Http\Controllers\FollowUpController;
use App\Http\Controllers\AppointmentController;
use App\Http\Controllers\ClientCheckInController;
use App\Http\Controllers\ClientObservationController;
use App\Http\Controllers\ClientInbodyController;
use App\Http\Controllers\PlanEndController;
use App\Http\Controllers\ClientWeightLogController;
use App\Http\Controllers\ClientMedicalCaseController;
use App\Http\Controllers\CheckInTypeController;
use App\Http\Controllers\CheckInLabelController;
use App\Http\Controllers\CheckInQuestionController;
use App\Http\Controllers\CheckInFormController;
use App\Http\Controllers\CheckInController;
use App\Http\Controllers\CheckInAnswerController;
use App\Http\Controllers\ExerciseJointController;
use App\Http\Controllers\ExerciseMovementController;
use App\Http\Controllers\WorkoutSettingsController;
use App\Http\Controllers\ExerciseController;
use App\Http\Controllers\VideoGalleryController;
use App\Http\Controllers\FoodController;
use App\Http\Controllers\PostController;
use App\Http\Controllers\PackageController;

use App\Http\Controllers\ProductCategoryController;
use App\Http\Controllers\ProductController;

use App\Http\Controllers\PushNotificationController;

use App\Http\Controllers\SubscriptionController;

use App\Http\Controllers\QuotesController;
use App\Http\Controllers\ScreenController;
use App\Http\Controllers\DefaultkeywordController;
use App\Http\Controllers\LanguageListController;
use App\Http\Controllers\LanguageWithKeywordListController;
use App\Http\Controllers\SubAdminController;

use App\Http\Controllers\PostingController;
use App\Http\Controllers\CommunityController;
use App\Http\Controllers\IngredientCategoryController;
use App\Http\Controllers\IngredientController;
use App\Http\Controllers\MeasurementUnitController;
use App\Http\Controllers\IngredientUnitConversionController;
use App\Http\Controllers\RecipeCategoryContoller;
use App\Http\Controllers\RecipeController;
use App\Http\Controllers\RecipeTagContoller;
use App\Http\Controllers\AdviceController;
use App\Http\Controllers\AdviceOptionController;
use App\Http\Controllers\ProgramController;
/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

require __DIR__.'/auth.php';

Route::get('/storage', function () {
    Artisan::call('storage:link');
});

Route::get('optimize', function () {
    Artisan::call('optimize:clear');
});

use Illuminate\Support\Facades\Schema;
Route::get('migrate', function(){
    try {
        // check user table exist or not
        $schema = Schema::hasTable('users');
        // Run migrations
        Artisan::call('migrate', ['--force' => true]);

        // if users table not exit than run seeder command
        if( !$schema ) {
            // Run seeders
            Artisan::call('db:seed', ['--force' => true]);
        }

        return redirect()->route('dashboard');
    } catch (\Exception $e) {
        return 'Migration failed: ' . $e->getMessage();
    }
});

Route::get('language/{locale}', [ HomeController::class, 'changeLanguage'])->name('change.language');

Route::group(['middleware' => [ 'auth', 'useractive' ]], function () {
    // Dashboard Routes
    Route::get('/', [HomeController::class, 'index']);

  Route::group(['prefix' => 'admin'], function () {
    // Permission Module
    Route::resource('permission', PermissionController::class);
    Route::get('permission/add/{type}',[ PermissionController::class, 'addPermission' ])->name('permission.add');
    Route::post('permission/save',[ PermissionController::class, 'savePermission' ])->name('permission.save');

	Route::resource('role', RoleController::class);

    Route::get('/dashboard', [HomeController::class, 'index'])->name('dashboard');
	Route::get('changeStatus', [ HomeController::class, 'changeStatus'])->name('changeStatus');

    // Users Module
    Route::resource('users', UserController::class)->except(['show']);
    Route::post('users/{id}/deactivate', [UserController::class, 'deactivate'])->name('users.deactivate');
    Route::get('download-user-report/{fileType?}', [UserController::class, 'downloadUserReport'])->where('fileType', 'xlsx|xls|csv|ods|html')->name('download.user.report');
    Route::get('download-user-report-pdf', [UserController::class, 'downloadUserReportPdf'])->name('download.user.report.pdf');
    Route::get('search-client', [UserController::class, 'searchClient'])->name('user.search');
    Route::get('users/{id}/{tab?}/', [UserController::class, 'show'])->name('users.show');
    Route::post('users/{id}/toggle-blacklist', [UserController::class, 'toggleBlacklist'])->name('users.toggle-blacklist');
    Route::post('users/{user}/observations', [ClientObservationController::class, 'store'])->name('client-observation.store');
    Route::put('users/{user}/observations/{id}', [ClientObservationController::class, 'update'])->name('client-observation.update');
    Route::delete('users/{user}/observations/{id}', [ClientObservationController::class, 'destroy'])->name('client-observation.destroy');
    Route::post('users/{user}/inbody', [ClientInbodyController::class, 'store'])->name('client-inbody.store');
    Route::delete('users/{user}/inbody/{id}', [ClientInbodyController::class, 'destroy'])->name('client-inbody.destroy');
    Route::post('users/{user}/weight-log', [ClientWeightLogController::class, 'store'])->name('client-weight-log.store');
    Route::delete('users/{user}/weight-log/{id}', [ClientWeightLogController::class, 'destroy'])->name('client-weight-log.destroy');
    Route::resource('client-reminder', ClientReminderController::class)->except(['show']);
    Route::resource('client-group', ClientGroupController::class)->except(['show']);
    Route::resource('client-type', ClientTypeController::class)->except(['show']);
    Route::resource('call-type', CallTypeController::class)->except(['show']);
    Route::resource('reminder-type', ReminderTypeController::class)->except(['show']);
    Route::resource('client-general-file', ClientGeneralFileController::class)->except(['show']);
    Route::resource('client-app-request', ClientAppRequestController::class)->except(['show']);
    Route::post('client-app-request/{id}/mark-read', [ClientAppRequestController::class, 'markRead'])->name('client-app-request.mark-read');
    Route::get('follow-up', [FollowUpController::class, 'index'])->name('follow-up.index');
    Route::post('follow-up/{user}/send', [FollowUpController::class, 'send'])->name('follow-up.send');
    Route::post('follow-up/note', [FollowUpController::class, 'storeNote'])->name('follow-up.note.store');
    Route::post('follow-up/call', [FollowUpController::class, 'storeCall'])->name('follow-up.call.store');
    Route::get('follow-up/{user}/calls', [FollowUpController::class, 'calls'])->name('follow-up.calls');
    Route::delete('follow-up/{follow_up}', [FollowUpController::class, 'destroy'])->name('follow-up.destroy');

    Route::get('appointment', [AppointmentController::class, 'index'])->name('appointment.index');
    Route::get('appointment/events', [AppointmentController::class, 'events'])->name('appointment.events');
    Route::get('appointment/next', [AppointmentController::class, 'next'])->name('appointment.next');
    Route::get('appointment/available', [AppointmentController::class, 'available'])->name('appointment.available');
    Route::get('appointment/report', [AppointmentController::class, 'report'])->name('appointment.report');
    Route::post('appointment', [AppointmentController::class, 'store'])->name('appointment.store');
    Route::put('appointment/{appointment}', [AppointmentController::class, 'update'])->name('appointment.update');
    Route::delete('appointment/{appointment}', [AppointmentController::class, 'destroy'])->name('appointment.destroy');

    Route::resource('check-in-type', CheckInTypeController::class)->except(['show']);
    Route::resource('check-in-label', CheckInLabelController::class)->except(['show']);
    Route::resource('check-in-question', CheckInQuestionController::class)->except(['show']);
    Route::resource('check-in-form', CheckInFormController::class)->except(['show']);
    Route::resource('check-in', CheckInController::class)->except(['show']);
    Route::get('check-in-answer-export', [CheckInAnswerController::class, 'export'])->name('check-in-answer.export');
    Route::resource('check-in-answer', CheckInAnswerController::class)->only(['index', 'destroy']);

    Route::get('client-check-in/all', [ClientCheckInController::class, 'all'])->name('client-check-in.all');
    Route::get('client-check-in/quick', [ClientCheckInController::class, 'quick'])->name('client-check-in.quick');
    Route::get('client-check-in/{tab?}', [ClientCheckInController::class, 'client'])->name('client-check-in.client')->where('tab', 'submitted|upcoming|unsubmitted');
    Route::post('client-check-in', [ClientCheckInController::class, 'store'])->name('client-check-in.store');
    Route::post('client-check-in/{id}/mark-submitted', [ClientCheckInController::class, 'markSubmitted'])->name('client-check-in.mark-submitted');
    Route::delete('client-check-in/{id}', [ClientCheckInController::class, 'destroy'])->name('client-check-in.destroy');
    Route::post('client-medical-case', [ClientMedicalCaseController::class, 'store'])->name('client-medical-case.store');

    Route::get('plan-end/upcoming', [PlanEndController::class, 'upcoming'])->name('plan-end.upcoming');
    Route::get('plan-end/submitted', [PlanEndController::class, 'submitted'])->name('plan-end.submitted');
    Route::get('plan-end/settings', [PlanEndController::class, 'settings'])->name('plan-end.settings');
    Route::post('plan-end/settings', [PlanEndController::class, 'updateSettings'])->name('plan-end.settings.update');

    Route::resource('equipment', EquipmentController::class);

    Route::resource('subadmin', SubAdminController::class);

    Route::get('users-graph',[ UserController::class, 'fetchUserGraph' ])->name('user.fetchGraph');

    //assign deit
    Route::get('assigndiet/{user_id}',[ UserController::class, 'assignDietForm' ])->name('add.assigndiet');
    Route::post('assigndiet',[ UserController::class, 'assignDietSave' ])->name('save.assigndiet');
    Route::post('assigndiet-delete',[ UserController::class, 'assignDietDestroy' ])->name('delete.assigndiet');

    Route::get('assigndiet-list',[ UserController::class, 'getAssignDietList'])->name('get.assigndietlist');
    //assign workout
    Route::get('assignworkout/{user_id}',[ UserController::class, 'assignWorkoutForm' ])->name('add.assignworkout');
    Route::post('assignworkout',[ UserController::class, 'assignWorkoutSave' ])->name('save.assignworkout');
    Route::post('assignworkout-delete',[ UserController::class, 'assignWorkoutDestroy' ])->name('delete.assignworkout');

    Route::get('assignworkout-list',[ UserController::class, 'getAssignWorkoutList'])->name('get.assignworkoutlist');
    Route::get('food-recognition-list',[ UserController::class, 'getFoodRecognitionList'])->name('get.foodrecognitionlist');
    Route::get('food-recognition',[ UserController::class, 'foodRecognitionIndex'])->name('food-recognition.index');

    //Fitness CategoryDiet
    Route::resource('categorydiet', CategoryDietController::class);

    //Fitness Workout
    Route::resource('workouttype', WorkoutTypeController::class);

    Route::resource('diet', DietController::class);
    Route::get('diet/{id}/duplicate', [DietController::class, 'duplicate'])->name('diet.duplicate');
    Route::get('diet/{id}/pdf', [DietController::class, 'pdf'])->name('diet.pdf');

    Route::resource('foodgallery', FoodController::class)->except(['show', 'create', 'edit']);
    Route::get('foodgallery-list-json', [FoodController::class, 'listJson'])->name('foodgallery.list.json');
    Route::resource('advice', AdviceController::class);
    Route::resource('adviceoption', AdviceOptionController::class);
    Route::resource('program', ProgramController::class);
    Route::resource('category', CategoryController::class);

    //FitnessTags
    Route::resource('tags', TagsController::class);
    //Fitnessleval
    Route::resource('level', LevelController::class);

    Route::resource('bodypart', BodyPartController::class);

    Route::resource('exercise', ExerciseController::class);

    Route::resource('videogallery', VideoGalleryController::class)->except(['show', 'create', 'edit']);
    Route::get('videogallery-list-json', [VideoGalleryController::class, 'listJson'])->name('videogallery.list.json');

    Route::resource('workout', WorkoutController::class);
    Route::get('workout/{id}/duplicate', [WorkoutController::class, 'duplicate'])->name('workout.duplicate');
    Route::get('workout/{id}/pdf', [WorkoutController::class, 'pdf'])->name('workout.pdf');
    Route::get('workout-exercise-gallery-json', [WorkoutController::class, 'exerciseGalleryJson'])->name('workout.exercise.gallery.json');

    Route::post('workoutdays-exercise-delete', [ WorkoutController::class , 'workoutDaysExerciseDelete'])->name('workoutdays.exercise.delete');

    Route::get('workout-settings', [WorkoutSettingsController::class, 'index'])->name('workout-settings.index');
    Route::post('workout-settings', [WorkoutSettingsController::class, 'update'])->name('workout-settings.update');

    Route::resource('resistance-technique', ResistanceTechniqueController::class)->except(['show']);
    Route::resource('resistance-category', ResistanceCategoryController::class)->except(['show']);
    Route::resource('resistance-key', ResistanceKeyController::class)->except(['show']);
    Route::resource('fitness-category', FitnessCategoryController::class)->except(['show']);
    Route::resource('mobility-category', MobilityCategoryController::class)->except(['show']);
    Route::resource('injure', InjureController::class)->except(['show']);
    Route::resource('client-injury', ClientInjuryController::class)->except(['show']);
    Route::get('client-injury-export', [ClientInjuryController::class, 'export'])->name('client-injury.export');
    Route::resource('exercise-joint', ExerciseJointController::class)->except(['show']);
    Route::resource('exercise-movement', ExerciseMovementController::class)->except(['show']);
    Route::get('fitness-plan', [WorkoutController::class, 'fitnessIndex'])->name('fitness-plan.index');
    Route::get('fitness-plan/create', [WorkoutController::class, 'fitnessCreate'])->name('fitness-plan.create');
    Route::get('fitness-plan/{id}/edit', [WorkoutController::class, 'fitnessEdit'])->name('fitness-plan.edit');
    Route::get('mobility-plan', [WorkoutController::class, 'mobilityIndex'])->name('mobility-plan.index');
    Route::get('mobility-plan/create', [WorkoutController::class, 'mobilityCreate'])->name('mobility-plan.create');
    Route::get('mobility-plan/{id}/edit', [WorkoutController::class, 'mobilityEdit'])->name('mobility-plan.edit');

    Route::resource('post', PostController::class);

    //product
    Route::resource('product',ProductController::class);
    Route::resource('productcategory',ProductCategoryController::class);

    Route::resource('package',PackageController::class);
    Route::post('remove-file',[ HomeController::class, 'removeFile' ])->name('remove.file');

    Route::get('setting/{page?}', [ SettingController::class, 'settings'])->name('setting.index');
    Route::post('layout-page', [ SettingController::class, 'layoutPage'])->name('layout_page');
    Route::post('settings/save', [ SettingController::class , 'settingsUpdates'])->name('settingsUpdates');
    Route::post('mobile-config-save',[ SettingController::class , 'settingUpdate'])->name('settingUpdate');
	Route::post('env-setting', [ SettingController::class , 'envChanges'])->name('envSetting');
    Route::post('payment-settings/save',[ SettingController::class , 'paymentSettingsUpdate'])->name('paymentSettingsUpdate');
    Route::post('subscription-settings/save',[ SettingController::class , 'subscriptionSettingsUpdate'])->name('subscriptionSettingsUpdate');
    Route::post('login-enable-setting/save',[ SettingController::class, 'loginEnableSettingsUpdate'])->name('login.enable.setting.save');

    Route::post('get-lang-file', [ LanguageController::class, 'getFile' ] )->name('getLanguageFile');
    Route::post('save-lang-file', [ LanguageController::class, 'saveFileContent' ] )->name('saveLangContent');

    Route::post('update-profile', [ SettingController::class , 'updateProfile'])->name('updateProfile');
    Route::post('change-password', [ SettingController::class , 'changePassword'])->name('changePassword');

    Route::get('pages/term-condition',[ SettingController::class, 'termAndCondition'])->name('pages.term_condition');
    Route::post('term-condition-save',[ SettingController::class, 'saveTermAndCondition'])->name('pages.term_condition_save');

    Route::get('pages/privacy-policy',[ SettingController::class, 'privacyPolicy'])->name('pages.privacy_policy');
    Route::post('privacy-policy-save',[ SettingController::class, 'savePrivacyPolicy'])->name('pages.privacy_policy_save');

    Route::post('mail-alert-settings/save',[ SettingController::class , 'mailAlertSettingsUpdate'])->name('mailAlertSettingsUpdate');

    Route::resource('pushnotification', PushNotificationController::class);
    Route::get('resend-pushnotification/{id}',[ PushNotificationController::class, 'edit'])->name('resend.pushnotification');

    Route::resource('subscription', SubscriptionController::class);

    Route::resource('quotes', QuotesController::class);

    Route::resource('classschedule', ClassScheduleController::class);
    Route::resource('bannerslider', BannerSliderController::class);

    // Language Setting Route
    Route::resource('screen', ScreenController::class);
    Route::resource('defaultkeyword', DefaultkeywordController::class);
    Route::resource('languagelist', LanguageListController::class);
    Route::resource('languagewithkeyword', LanguageWithKeywordListController::class);
    Route::get('download-language-with-keyword-list', [ LanguageWithKeywordListController::class, 'downloadLanguageWithKeywordList'])->name('download.language.with,keyword.list');

    Route::post('import-language-keyword', [ LanguageWithKeywordListController::class,'importlanguagewithkeyword' ])->name('import.languagewithkeyword');
    Route::get('bulklanguagedata', [ LanguageWithKeywordListController::class,'bulklanguagedata' ])->name('bulk.language.data');
    Route::get('help', [ LanguageWithKeywordListController::class,'help' ])->name('help');
    Route::get('download-template', [ LanguageWithKeywordListController::class,'downloadtemplate' ])->name('download.template');

    Route::resource('posting', PostingController::class);
    Route::get('reported-posting', [ PostingController::class, 'reportPostingList' ])->name('posting.reported');

    Route::post('save-comment-reply', [ CommunityController::class, 'saveCommentReply' ])->name('save.comment.reply');
    Route::get('edit-comment-reply/{id}', [ CommunityController::class, 'editCommentReply' ])->name('edit.comment.reply');
    Route::post('delete-comment/{id}', [ CommunityController::class, 'deleteComment' ])->name('delete.comment');
    Route::post('delete-comment-reply/{id}', [ CommunityController::class, 'deleteCommentReply' ])->name('delete.comment.reply');

    Route::resource('admin-login-history', AdminLoginHistoryController::class);
    Route::resource('admin-login-device', AdminLoginDeviceController::class);
    Route::get('admin/device/logout/{id}',[ AdminLoginDeviceController::class, 'logoutDevice' ])->name('admin.device.logout');

    Route::resource('recipe-category', RecipeCategoryContoller::class);
    Route::resource('recipe-tag', RecipeTagContoller::class);

    Route::resource('ingredientcategory', IngredientCategoryController::class);
    Route::resource('ingredient', IngredientController::class);
    Route::resource('measurementunit', MeasurementUnitController::class);
    Route::resource('ingredient-unit-conversion', IngredientUnitConversionController::class);

    Route::resource('recipe', RecipeController::class);
    Route::post('recipe/steps/reorder', [RecipeController::class, 'reorderSteps'])->name('recipe.steps.reorder');  
  });
});
Route::get('/ajax-list',[ HomeController::class, 'getAjaxList' ])->name('ajax-list');

//Auth pages Routs
Route::group(['prefix' => 'auth'], function() {
    Route::get('signin', [HomeController::class, 'signin'])->name('auth.signin');
    Route::get('signup', [HomeController::class, 'signup'])->name('auth.signup');
    Route::get('confirmmail', [HomeController::class, 'confirmmail'])->name('auth.confirmmail');
    Route::get('lockscreen', [HomeController::class, 'lockscreen'])->name('auth.lockscreen');
    Route::get('recover-password', [HomeController::class, 'recoverpw'])->name('auth.recover-password');
    Route::get('userprivacysetting', [HomeController::class, 'userprivacysetting'])->name('auth.userprivacysetting');
});

//Error Page Route
Route::group(['prefix' => 'errors'], function() {
    Route::get('error404', [HomeController::class, 'error404'])->name('errors.error404');
    Route::get('error500', [HomeController::class, 'error500'])->name('errors.error500');
    Route::get('maintenance', [HomeController::class, 'maintenance'])->name('errors.maintenance');
});

//Extra Page Route
Route::get('privacy-policy', [HomeController::class, 'privacyPolicy'])->name('privacy.policy');
Route::get('terms-condition', [HomeController::class, 'termsCondition'])->name('terms.condition');

// Workout PDF deep link: open exercise video (same source as the mobile app)
Route::get('app/exercise/{id}/video', [ExerciseController::class, 'appVideo'])->name('app.exercise.video');

Route::post('post-delete/{id}',[ CommunityController::class, 'deletePosting'])->name('postdelete');

Route::get('post-report',[ CommunityController::class, 'reportPosting'])->name('postreport');
Route::get('post-comment',[ CommunityController::class, 'postComment'])->name('post.comment');
Route::get('comment-reply',[ CommunityController::class, 'commentReply'])->name('comment.reply');
Route::post('report-posting', [CommunityController::class, 'reportOnPosting'])->name('posting.report');
Route::get('post-likes', [CommunityController::class, 'postLikes'])->name('postlikes');
