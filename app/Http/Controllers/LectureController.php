<?php

namespace App\Http\Controllers;

use App\Models\Lecture;
use App\Http\Requests\StoreLectureRequest;
use App\Http\Requests\UpdateLectureRequest;
use App\Models\Course;
use App\Models\MediaFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Inertia\Inertia;
use App\Services\FileAnalyzerService;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class LectureController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $lectures = Lecture::all();
        return Inertia::render('Lectures/Index', [
            'lectures' => $lectures
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(Course $course)
    {
        // dd($request->input('course'));
        $courses = Course::all();
        return Inertia::render('Lectures/Create', [
            'courses' => $courses,
            'course_id' => $course->id ? $course->id : null
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreLectureRequest $request, FileAnalyzerService $analyzer)
    {
        // dd($request);
        $validated = $request->validated();
        try {
            $lecture = new Lecture();
            DB::beginTransaction();
            $lecture->course_id = $request->course;
            $lecture->theme = $request->theme;
            $lecture->teacher = $request->teacher;
            $lecture->order = (Lecture::where('course_id', $request->course)->max('order') ?? 0) + 1;
            $lecture->save();
            $newLecture = $lecture;
            if ($request->hasFile('files')) {
                foreach ($request->file('files') as $file) {
                    // Сохраняем каждый файл в storage/app/public/uploads
                    $result = $analyzer->analyze($file);
                    $mime = null;
                    if ($result['type'] != 'other') {
                        $mime = $result['type'];
                    }
                    $video_time = null;
                    if ($result['type'] == 'audio' || $result['type'] == 'video') {
                        $video_time = $result['meta']['duration_formatted'];
                    }
                    $pageQty = null;
                    if ($result['type'] == 'pdf' || $result['type'] == 'word') {
                        $pageQty = $result['meta']['pages'];
                    }
                    if ($result['type'] == 'excel') {
                        $pageQty = $result['meta']['sheets'];
                    }
                    $path = $file->store('uploads', 'local');
                    $originalName = $file->getClientOriginalName();
                    $nameOnly = pathinfo($originalName, PATHINFO_FILENAME);
                    $extension = $file->extension();
                    $sizeInBytes  = $file->getSize();
                    $order = (MediaFile::where('lecture_id', $newLecture->id)->max('order') ?? 0) + 1;
                    $lecture->files()->create([
                        'lecture_id' => $newLecture->id,
                        'file_path' => $path,
                        'original_name' => $nameOnly,
                        'extension' => $extension,
                        'size' => $sizeInBytes,
                        'video_time' => $video_time,
                        'page_qty' => $pageQty,
                        'mime' => $mime,
                        'order' => $order
                    ]);

                    // Здесь можно сохранить $path в базу данных
                }
            }
            DB::commit();
            Inertia::flash('toast', ['type' => 'success', 'message' => "Новая лекция успешно создана"]);
            return redirect(route('course_lectures', ['course' => $newLecture->course_id]));
        } catch (\Throwable $e) {
            DB::rollBack();

            // 3. Если произошла ошибка БД — удаляем загруженный файл из хранилища
            Storage::disk('local')->delete($path);

            throw $e;
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(Lecture $lecture)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Course $course, Lecture $lecture)
    {
        $lecture->load('files');
        $courses = Course::all();
        return Inertia::render('Lectures/Edit', [
            'lecture' => $lecture,
            'courses' => $courses,
            'course' => $course
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateLectureRequest $request, Course $course, Lecture $lecture, FileAnalyzerService $analyzer)
    {

        $validated = $request->validated();
        // dd($validated);
        DB::transaction(function () use ($lecture, $validated, $request, $analyzer) {
            $oldCourseId = $lecture->course_id;
            $newCourseId = (int) $validated['course_id'];
            $oldOrder = $lecture->order;
            $validated['order'] = $oldOrder;
            if ($oldCourseId !== $newCourseId) {
                // 1. В старом курсе сдвигаем на -1 все лекции, которые шли после перенесенной
                Lecture::where('course_id', $oldCourseId)
                    ->where('order', '>', $oldOrder)
                    ->decrement('order');
                // 2. Для нового курса вычисляем следующую позицию (в конец списка)
                $maxOrder = Lecture::where('course_id', $newCourseId)->max('order') ?? 0;
                $validated['order'] = $maxOrder + 1;
            }


            $lecture->course_id = $validated['course_id'];
            $lecture->theme = $validated['theme'];
            $lecture->teacher = $validated['teacher'];
            $lecture->order = $validated['order'];
            $lecture->save();
            if ($request->hasFile('files')) {
                foreach ($request->file('files') as $file) {
                    // Сохраняем каждый файл в storage/app/public/uploads
                    $result = $analyzer->analyze($file);
                    $mime = null;
                    if ($result['type'] != 'other') {
                        $mime = $result['type'];
                    }
                    $video_time = null;
                    if ($result['type'] == 'audio' || $result['type'] == 'video') {
                        $video_time = $result['meta']['duration_formatted'];
                    }
                    $pageQty = null;
                    if ($result['type'] == 'pdf' || $result['type'] == 'word') {
                        $pageQty = $result['meta']['pages'];
                    }
                    if ($result['type'] == 'excel') {
                        $pageQty = $result['meta']['sheets'];
                    }
                    $path = $file->store('uploads', 'local');
                    $originalName = $file->getClientOriginalName();
                    $nameOnly = pathinfo($originalName, PATHINFO_FILENAME);
                    $extension = $file->extension();
                    $sizeInBytes  = $file->getSize();
                    $order = (MediaFile::where('lecture_id', $lecture->id)->max('order') ?? 0) + 1;
                    $lecture->files()->create([
                        'lecture_id' => $lecture->id,
                        'file_path' => $path,
                        'original_name' => $nameOnly,
                        'extension' => $extension,
                        'size' => $sizeInBytes,
                        'video_time' => $video_time,
                        'page_qty' => $pageQty,
                        'mime' => $mime,
                        'order' => $order
                    ]);

                    // Здесь можно сохранить $path в базу данных
                }
            }
        });




        Inertia::flash('toast', ['type' => 'success', 'message' => "Лекция успешно изменена"]);
        return redirect(route('course_lectures', ['course' => $lecture->course_id]));
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Course $course, Lecture $lecture)
    {
        $lecture->load('files');
        DB::transaction(function () use ($lecture) {
            $deletedOrder = $lecture->order;
            $courseId = $lecture->course_id;
            foreach ($lecture->files as $file) {
                if (!empty($file->file_path) && Storage::disk('local')->exists($file->file_path)) {
                    Storage::disk('local')->delete($file->file_path);
                }
                $file->delete();
            }
            $lecture->delete();
            Lecture::where('course_id', $courseId)
                ->where('order', '>', $deletedOrder)
                ->decrement('order');
        });

        Inertia::flash('toast', ['type' => 'success', 'message' => "Лекция успешно удалена"]);
        return back();
    }

    public function reorder(Request $request, Course $course)
    {
        $request->validate([
            'ids' => ['required', 'array'],
            // Проверяем, что каждый ID существует И принадлежит текущей лекции
            'ids.*' => [
                'integer',
                Rule::exists('lectures', 'id')->where('course_id', $course->id),
            ],
        ]);

        DB::transaction(function () use ($request, $course) {
            foreach ($request->ids as $index => $id) {
                $course->lectures()
                    ->where('id', $id)
                    ->update(['order' => $index + 1]);
            }
        });
        Inertia::flash('toast', ['type' => 'success', 'message' => "Порядок лекций изменен"]);
        return back();
    }
}
