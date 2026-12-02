<?php

namespace App\Http\Controllers;
use App\Models\Course;
use App\Models\Lesson;
use App\Models\Enrollment;

use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $totalCourses = Course::count();

        $publishedCourses = Course:: where('status', 'published') ->count();

        $draftCourses = Course:: where('status', 'draft') ->count();

        $totalLessons = Lesson::count();

        $totalEnrollments = Enrollment::count();

        return view('dashboard',compact('totalCourses','publishedCourses','draftCourses','totalLessons','totalEnrollments'));
    }
}
