<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Http\Requests\StoreCourseRequest;
use App\Http\Requests\UpdateCourseRequest;
use App\Models\Lecture;
use Inertia\Inertia;

class CourseController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $courses = Course::all();
        return Inertia::render('Courses/Index', [
            'courses' => $courses
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return Inertia::render('Courses/Create', []);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreCourseRequest $request)
    {
        $validated = $request->validated();
        $course = new Course();
        $course->name = $request->name;
        $course->save();
        Inertia::flash('toast', ['type' => 'success', 'message' => "Новый курс создан"]);
        return redirect('admin/courses');
    }

    /**
     * Display the specified resource.
     */
    public function show(Course $course)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Course $course)
    {

        return Inertia::render('Courses/Edit', [
            'course' => $course
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateCourseRequest $request, Course $course)
    {
        $validated = $request->validated();
        $course->name = $request->name;
        $course->save();
        Inertia::flash('toast', ['type' => 'success', 'message' => "Курс успешно изменен"]);
        return redirect('admin/courses');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Course $course)
    {
        $course->delete();
        return redirect('admin/courses');
    }

    public function lectures(Course $course)
    {
        $lectures = Lecture::where('course_id', $course->id)->orderBy('order', 'asc')->get();
        return Inertia::render('Courses/Lectures', [
            'lectures' => $lectures,
            'course' => $course
        ]);
    }
}
