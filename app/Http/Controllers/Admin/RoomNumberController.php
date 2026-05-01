<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\RoomNumber;
use App\Models\RoomType;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class RoomNumberController extends Controller
{
    public function index()
    {
        return view('admin.room-numbers.index', [
            'numbers' => RoomNumber::with('roomType')->orderBy('number')->paginate(30),
            'roomTypes' => RoomType::orderBy('sort_order')->get(),
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'room_type_id' => ['required', 'exists:room_types,id'],
            'number' => ['required', 'string', 'max:20', Rule::unique('room_numbers')->where('room_type_id', $request->input('room_type_id'))],
            'floor_label' => ['required', 'string', 'max:60'],
        ]);

        $data['is_available'] = $request->boolean('is_available');
        RoomNumber::create($data);

        return redirect()->route('admin.room-numbers.index')->with('status', 'Oda numarası eklendi.');
    }

    public function update(Request $request, RoomNumber $roomNumber)
    {
        $data = $request->validate([
            'room_type_id' => ['required', 'exists:room_types,id'],
            'number' => ['required', 'string', 'max:20', Rule::unique('room_numbers')->where('room_type_id', $request->input('room_type_id'))->ignore($roomNumber)],
            'floor_label' => ['required', 'string', 'max:60'],
        ]);

        $data['is_available'] = $request->boolean('is_available');
        $roomNumber->update($data);

        return redirect()->route('admin.room-numbers.index')->with('status', 'Oda numarası güncellendi.');
    }

    public function destroy(RoomNumber $roomNumber)
    {
        $roomNumber->delete();

        return redirect()->route('admin.room-numbers.index')->with('status', 'Oda numarası silindi.');
    }
}
