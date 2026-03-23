<x-mail::message>
# Appointment Status Updated

Hello **{{ $appointment->user->name }}**,

Your appointment status has been updated to **{{ ucfirst($appointment->status) }}**.

**Appointment Details:**
- **Doctor:** {{ $appointment->doctor->user->name }}
- **Department:** {{ $appointment->doctor->department->name }}
- **Date:** {{ \Carbon\Carbon::parse($appointment->date)->format('l, F j, Y') }}
- **Time:** {{ \Carbon\Carbon::parse($appointment->time)->format('h:i A') }}

<x-mail::button :url="url('/patient/bookings')">
View Your Appointments
</x-mail::button>

Thanks,<br>
{{ config('app.name') }}
</x-mail::message>
