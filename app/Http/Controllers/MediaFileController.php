<?php

namespace App\Http\Controllers;

use App\Models\Lecture;
use App\Models\MediaFile;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Inertia\Inertia;
use Symfony\Component\HttpFoundation\StreamedResponse;

class MediaFileController extends Controller
{
    public function download(MediaFile $file)
    {
        // Опционально: проверка, что файл принадлежит текущему пользователю
        // Gate::authorize('view', $file);

        if (! Storage::disk('local')->exists($file->file_path)) {
            abort(404);
        }

        return Storage::disk('local')->download($file->file_path, $file->original_name . '.' . $file->extension);
    }
    public function delete(MediaFile $file)
    {
        if (!empty($file->file_path) && Storage::disk('local')->exists($file->file_path)) {
            Storage::disk('local')->delete($file->file_path);
        }
        $file->delete();
        Inertia::flash('toast', ['type' => 'success', 'message' => "Файл успешно удален"]);
    }

    public function reorder(Request $request, Lecture $lecture)
    {
        $request->validate([
            'ids' => ['required', 'array'],
            // Проверяем, что каждый ID существует И принадлежит текущей лекции
            'ids.*' => [
                'integer',
                Rule::exists('lectures_files', 'id')->where('lecture_id', $lecture->id),
            ],
        ]);

        DB::transaction(function () use ($request, $lecture) {
            foreach ($request->ids as $index => $id) {
                $lecture->files()
                    ->where('id', $id)
                    ->update(['order' => $index + 1]);
            }
        });
        Inertia::flash('toast', ['type' => 'success', 'message' => "Порядок файлов изменен"]);
        return back();
    }
}
