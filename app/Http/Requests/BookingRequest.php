<?php

namespace App\Http\Requests;

use App\Models\Booking;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Validator;

class BookingRequest extends FormRequest
{
    protected function getRedirectUrl(): string
    {
        if (! $this->isMethod('POST')) {
            return parent::getRedirectUrl();
        }

        return route('mahasiswa.dashboard').'#booking';
    }

    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        $endTimeRules = ['required', 'date_format:H:i'];

        if ($this->input('start_date') === $this->input('end_date')) {
            $endTimeRules[] = 'after:start_time';
        }

        return [
            'room_id' => ['required', 'integer', 'exists:rooms,id,status,active'],
            'activity_name' => ['required', 'string', 'max:120'],
            'activity_description' => ['required', 'string', 'max:2000'],
            'start_date' => ['required', 'date_format:Y-m-d'],
            'end_date' => ['required', 'date_format:Y-m-d', 'after_or_equal:start_date'],
            'start_time' => ['required', 'date_format:H:i'],
            'end_time' => $endTimeRules,
            'participant_count' => ['required', 'integer', 'min:1', 'max:300'],
            'document' => $this->isMethod('PUT')
                ? ['sometimes', 'nullable', 'file', 'mimes:pdf,doc,docx']
                : ['required', 'file', 'mimes:pdf,doc,docx'],
            'applicant_note' => ['nullable', 'string', 'max:1000'],
        ];
    }

    public function withValidator(Validator $validator): void
    {
        $validator->after(function (Validator $validator): void {
            if ($validator->errors()->hasAny(['room_id', 'start_date', 'end_date', 'start_time', 'end_time', 'participant_count'])) {
                return;
            }

            $room = DB::table('rooms')->where('id', $this->input('room_id'))->first();

            if ($room !== null && (int) $this->input('participant_count') > (int) $room->capacity) {
                $validator->errors()->add(
                    'participant_count',
                    "Jumlah peserta melebihi kapasitas ruangan ({$room->capacity} orang)."
                );
            }

            $requestedStart = strtotime("{$this->input('start_date')} {$this->input('start_time')}:00");
            $requestedEnd = strtotime("{$this->input('end_date')} {$this->input('end_time')}:00");

            $overlappingBooking = Booking::query()
                ->where('room_id', $this->input('room_id'))
                ->whereIn('status', ['pending', 'approved'])
                ->get()
                ->first(function (Booking $booking) use ($requestedStart, $requestedEnd): bool {
                    $bookingStart = strtotime("{$booking->start_date} {$booking->start_time}");
                    $bookingEnd = strtotime("{$booking->end_date} {$booking->end_time}");

                    return $bookingStart < $requestedEnd && $bookingEnd > $requestedStart;
                });

            if ($overlappingBooking !== null) {
                $validator->errors()->add(
                    'start_time',
                    'Ruangan sudah memiliki jadwal pada rentang waktu yang dipilih.'
                );
            }
        });
    }

    /**
     * Get the validation messages for the request.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'room_id.required' => 'Ruangan wajib dipilih.',
            'room_id.exists' => 'Ruangan yang dipilih tidak tersedia.',

            'activity_name.required' => 'Nama kegiatan wajib diisi.',
            'activity_name.max' => 'Nama kegiatan maksimal 120 karakter.',

            'activity_description.required' => 'Deskripsi kegiatan wajib diisi.',
            'activity_description.max' => 'Deskripsi kegiatan maksimal 2000 karakter.',

            'start_date.required' => 'Tanggal mulai wajib diisi.',
            'start_date.date_format' => 'Format tanggal mulai tidak valid.',

            'end_date.required' => 'Tanggal selesai wajib diisi.',
            'end_date.date_format' => 'Format tanggal selesai tidak valid.',
            'end_date.after_or_equal' => 'Tanggal selesai harus sama atau setelah tanggal mulai.',

            'start_time.required' => 'Waktu mulai wajib diisi.',
            'start_time.date_format' => 'Format waktu mulai tidak valid.',

            'end_time.required' => 'Waktu selesai wajib diisi.',
            'end_time.date_format' => 'Format waktu selesai tidak valid.',
            'end_time.after' => 'Waktu selesai harus setelah waktu mulai pada tanggal yang sama.',

            'participant_count.required' => 'Jumlah peserta wajib diisi.',
            'participant_count.integer' => 'Jumlah peserta harus berupa bilangan bulat.',
            'participant_count.min' => 'Jumlah peserta minimal 1 orang.',
            'participant_count.max' => 'Jumlah peserta maksimal 300 orang.',

            'document.required' => 'Dokumen pendukung wajib diunggah.',
            'document.file' => 'Dokumen pendukung harus berupa file.',
            'document.mimes' => 'Dokumen harus berformat PDF, DOC, atau DOCX.',

            'applicant_note.max' => 'Catatan tambahan maksimal 1000 karakter.',
        ];
    }
}
