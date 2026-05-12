<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\AppSlider;
use Illuminate\Http\Request;

class AppSliderController extends Controller
{
    public $route = 'admin.appslider';

    public function index()
    {
        $sliders = AppSlider::orderByDesc('id')->get();
        return view('admin.pages.appslider.index', compact('sliders'));
    }

    public function create($id = null)
    {
        $data = null;
        if ($id) {
            $data = AppSlider::find($id);
        }
        return view('admin.pages.appslider.insert', compact('data'));
    }

    public function insert_or_update(Request $request)
    {
        $this->validate($request, [
            'title'  => 'nullable|string|max:255',
            'link'   => 'nullable|string|max:255',
            'status' => 'required|in:active,inactive',
        ]);

        if ($request->id) {
            $model = AppSlider::findOrFail($request->id);
        } else {
            $model = new AppSlider();
        }

        // Handle image upload
        if ($request->hasFile('photo')) {
            $file     = $request->file('photo');
            $filename = 'appslider_' . time() . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('upload/appslider'), $filename);
            $model->photo = 'upload/appslider/' . $filename;
        }

        // Handle screenshots
        foreach (['screenshot_1', 'screenshot_2', 'screenshot_3', 'screenshot_4', 'screenshot_5'] as $screenshot) {
            if ($request->hasFile($screenshot)) {
                $file     = $request->file($screenshot);
                $filename = 'appslider_' . $screenshot . '_' . time() . '.' . $file->getClientOriginalExtension();
                $file->move(public_path('upload/appslider'), $filename);
                $model->$screenshot = 'upload/appslider/' . $filename;
            }
        }

        $model->title  = $request->title;
        $model->link   = $request->link;
        $model->status = $request->status;
        $model->save();

        return redirect()->route($this->route . '.index')
            ->with('success', $request->id ? 'Slider Updated Successfully.' : 'Slider Created Successfully.');
    }

    public function delete($id)
    {
        $model = AppSlider::find($id);
        if ($model) {
            deleteImage($model->photo);
            $model->delete();
        }
        return redirect()->route($this->route . '.index')->with('success', 'Slider Deleted Successfully.');
    }
}
