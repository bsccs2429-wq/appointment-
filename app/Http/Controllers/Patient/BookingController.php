<?php

namespace App\Http\Controllers\Patient;

use App\Http\Controllers\Controller;
use App\Models\Appointment;
use App\Models\Department;
use App\Models\Schedule;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class BookingController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $appointments = Appointment::where('user_id', Auth::id())
            ->with(['doctor.user', 'doctor.department'])
            ->orderBy('date', 'desc')
            ->orderBy('time', 'desc')
            ->get();

        return view('patient.bookings.index', compact('appointments'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $departments = Department::with('doctors.user')->get();

        return view('patient.bookings.create', compact('departments'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'doctor_id' => 'required|exists:doctors,id',
            'date' => 'required|date|after_or_equal:today',
            'time' => 'required',
            'notes' => 'nullable|string',
        ]);

        // Double check availability
        $exists = Appointment::where('doctor_id', $request->doctor_id)
            ->where('date', $request->date)
            ->where('time', $request->time)
            ->exists();

        if ($exists) {
            return back()->withErrors(['time' => 'This time slot has just been booked. Please choose another.']);
        }

        $appointment = Appointment::create([
            'user_id' => Auth::id(),
            'doctor_id' => $request->doctor_id,
            'date' => $request->date,
            'time' => $request->time,
            'status' => 'pending',
            'notes' => $request->notes,
        ]);

        try {
            Auth::user()->notify(new \App\Notifications\AppointmentBooked($appointment));
        } catch (\Exception $e) {
            // Log error or ignore if mail server not set up
        }

        return redirect()->route('bookings.index')->with('status', 'Appointment booked successfully!');
    }

    public function getSlots(Request $request)
    {
        $doctorId = $request->doctor_id;
        $date = $request->date;

        if (! $doctorId || ! $date) {
            return response()->json([]);
        }

        $dayOfWeek = Carbon::parse($date)->format('l'); // Monday, Tuesday...

        $schedule = Schedule::where('doctor_id', $doctorId)
            ->where('day', $dayOfWeek)
            ->where('is_available', true)
            ->first();

        if (! $schedule) {
            return response()->json([]);
        }

        // Generate slots
        $startTime = Carbon::parse($schedule->start_time);
        $endTime = Carbon::parse($schedule->end_time);
        $slots = [];

        while ($startTime->lt($endTime)) {
            $slotTime = $startTime->format('H:i:00');
            $slots[] = $slotTime;
            $startTime->addMinutes(30); // 30 minute intervals
        }

        // Get booked slots
        $bookedSlots = Appointment::where('doctor_id', $doctorId)
            ->where('date', $date)
            ->whereIn('status', ['pending', 'confirmed'])
            ->pluck('time')
            ->toArray();

        // Filter available slots
        $availableSlots = array_values(array_diff($slots, $bookedSlots));

        // Format for display
        $formattedSlots = array_map(function ($time) {
            return [
                'value' => $time,
                'display' => Carbon::parse($time)->format('h:i A'),
            ];
        }, $availableSlots);

        return response()->json($formattedSlots);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Appointment $booking)
    {
        if ($booking->user_id !== Auth::id()) {
            abort(403);
        }

        if ($booking->status !== 'canceled') {
            $booking->update(['status' => 'canceled']);

            return redirect()->route('bookings.index')->with('status', 'Appointment canceled successfully.');
        }

        return back()->with('error', 'Appointment is already canceled.');
    }
}
