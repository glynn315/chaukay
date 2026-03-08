<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\PostDetailsModel;
use Carbon\Carbon;

class PostDetailsModelController extends Controller
{
    public function index()
    {
        return response()->json(
            PostDetailsModel::latest()->get()
        );
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'image_posting' => 'nullable|string',
            'image_details' => 'nullable|string',
        ]);

        $validated['date_inserted'] = Carbon::now();
        $validated['date_posted'] = Carbon::now();
        $validated['posting_status'] = 'pending'; // always default

        $data = PostDetailsModel::create($validated);

        return response()->json([
            'message' => 'Created successfully',
            'data' => $data
        ], 201);
    }

    public function show($id)
    {
        $data = PostDetailsModel::find($id);

        if (!$data) {
            return response()->json([
                'message' => 'Not Found'
            ], 404);
        }

        return response()->json($data);
    }

    public function update(Request $request, $id)
    {
        $data = PostDetailsModel::find($id);

        if (!$data) {
            return response()->json([
                'message' => 'Not Found'
            ], 404);
        }

        $validated = $request->validate([
            'image_posting' => 'nullable|string',
            'image_details' => 'nullable|string',
            'date_posted' => 'nullable|date',
            'posting_status' => 'nullable|string',
        ]);

        $data->update($validated);

        return response()->json([
            'message' => 'Updated successfully',
            'data' => $data
        ]);
    }

    public function destroy($id)
    {
        $data = PostDetailsModel::find($id);

        if (!$data) {
            return response()->json([
                'message' => 'Not Found'
            ], 404);
        }

        $data->delete();

        return response()->json([
            'message' => 'Deleted successfully'
        ]);
    }
}
