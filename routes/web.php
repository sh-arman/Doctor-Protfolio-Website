<?php

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/


// Route::get('/test', [Controller::class, 'test']);


// Route::get('/', function () {
//     return view('welcome');
// });

Route::get('/', function () {
    return view('site.home');
})->name('home');
Route::get('/about', function () {
    return view('site.doctor-details');
})->name('about');
Route::get('/about-bn', function () {
    return view('site.doctor-details-bn');
})->name('about-bn');
Route::get('/achievements', function () {
    return view('site.achievements');
})->name('achievements');
Route::get('/writeup', function () {
    return view('site.writeup');
})->name('writeup');
Route::get('/lecture', function () {
    return view('site.lecture');
})->name('lecture');


Route::get('/service/diabetes', function () {
    return view('site.service.diabetes');
})->name('diabetes');
Route::get('/service/thyroidHormoneProblems', function () {
    return view('site.service.thyroidHormoneProblems');
})->name('thyroidHormoneProblems');
Route::get('/service/hormonalProblems', function () {
    return view('site.service.hormonalProblems');
})->name('hormonalProblems');
Route::get('/service/menstrualAndBreastProblems', function () {
    return view('site.service.menstrualAndBreastProblems');
})->name('menstrualAndBreastProblems');
Route::get('/service/infertilityDueToHormonalProblems', function () {
    return view('site.service.infertilityDueToHormonalProblems');
})->name('infertilityDueToHormonalProblems');
Route::get('/service/overweightAndObese', function () {
    return view('site.service.overweightAndObese');
})->name('overweightAndObese');
Route::get('/service/cholesterolAndFatProblems', function () {
    return view('site.service.cholesterolAndFatProblems');
})->name('cholesterolAndFatProblems');
Route::get('/service/extraShortForAge', function () {
    return view('site.service.extraShortForAge');
})->name('extraShortForAge');
Route::get('/service/largeMaleBreasts', function () {
    return view('site.service.largeMaleBreasts');
})->name('largeMaleBreasts');
Route::get('/service/excessivePhysicalWeakness', function () {
    return view('site.service.excessivePhysicalWeakness');
})->name('excessivePhysicalWeakness');
Route::get('/service/calciumProblemInTheBody', function () {
    return view('site.service.calciumProblemInTheBody');
})->name('calciumProblemInTheBody');
Route::get('/service/lossOfMemory', function () {
    return view('site.service.lossOfMemory');
})->name('lossOfMemory');
Route::get('/service/highBloodPressure', function () {
    return view('site.service.highBloodPressure');
})->name('highBloodPressure');
Route::get('/service/adolescentProblems', function () {
    return view('site.service.adolescentProblems');
})->name('adolescentProblems');
Route::get('/service/maleTesticularProblems', function () {
    return view('site.service.maleTesticularProblems');
})->name('maleTesticularProblems');
Route::get('/service/maleAndFemaleSexIssues', function () {
    return view('site.service.maleAndFemaleSexIssues');
})->name('maleAndFemaleSexIssues');
Route::get('/service/preventionOfBoneLoss', function () {
    return view('site.service.preventionOfBoneLoss');
})->name('preventionOfBoneLoss');
Route::get('/service/hormonalPsychologicalProblems', function () {
    return view('site.service.hormonalPsychologicalProblems');
})->name('hormonalPsychologicalProblems');
Route::get('/service/adrenalProblems', function () {
    return view('site.service.adrenalProblems');
})->name('adrenalProblems');
Route::get('/service/suddenWeightGainLoss', function () {
    return view('site.service.suddenWeightGainLoss');
})->name('suddenWeightGainLoss');
Route::get('/service/physicalAndMentalRestlessness', function () {
    return view('site.service.physicalAndMentalRestlessness');
})->name('physicalAndMentalRestlessness');
Route::get('/service/deficiencyAndExcessOfSaltInTheBody', function () {
    return view('site.service.deficiencyAndExcessOfSaltInTheBody');
})->name('deficiencyAndExcessOfSaltInTheBody');
Route::get('/service/burningHandsFeet', function () {
    return view('site.service.burningHandsFeet');
})->name('burningHandsFeet');
Route::get('/service/polycysticOvarySyndrome', function () {
    return view('site.service.polycysticOvarySyndrome');
})->name('polycysticOvarySyndrome');
Route::get('/service/excessiveFacialHairInWomen', function () {
    return view('site.service.excessiveFacialHairInWomen');
})->name('excessiveFacialHairInWomen');
Route::get('/service/highCholesterolProblem', function () {
    return view('site.service.highCholesterolProblem');
})->name('highCholesterolProblem');
Route::get('/service/precociousPuberty', function () {
    return view('site.service.precociousPuberty');
})->name('precociousPuberty');
Route::get('/service/delayedPuberty', function () {
    return view('site.service.delayedPuberty');
})->name('delayedPuberty');


Route::get('/service/endocrineDisorders', function () {
    return view('site.endocrineDisorders');
})->name('endocrineDisorders');


Route::get('/gallary', function () {
    return view('site.gallary');
})->name('gallary');

Route::get('/service/recitation', function () {
    return view('site.recitation');
})->name('recitation');

Route::get('/service/song', function () {
    return view('site.song');
})->name('song');

Route::get('/service/seminar', function () {
    return view('site.seminar');
})->name('seminar');


Route::get('/service/appointment', function () {
    return view('site.appointment');
})->name('appointment');


Route::get('/international-activities', function () {
    return view('site.international');
})->name('international');

Route::get('/interview', function () {
    return view('site.interview');
})->name('interview');

Route::get('/lecture', function () {
    return view('site.lecture');
})->name('lecture');



Route::get('/sendAppointmentToMail', [Controller::class, 'sendAppointmentToMail'])->name('sendAppointmentToMail');
