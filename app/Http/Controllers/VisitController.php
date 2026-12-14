<?php

namespace App\Http\Controllers;

use App\Models\Visit;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class VisitController extends Controller
{
    private const LETTERS = [
        'Surat permohonan keringanan UKT/SPP',
        'Surat permohonan Kerja Praktik (KP) / Magang / Internship Program',
        'Surat permohonan pengambilan data Tugas Akhir (TA)',
        'Surat permohonan dispensasi tidak mengikuti kuliah',
        'Surat permohonan kegiatan MBKM (Konversi Nilai)',
        'Surat permohonan penambahan/penghapusan mata kuliah',
        'Surat permohonan surat keterangan tidak pernah terkena sanksi',
        'Surat permohonan mengundurkan diri mahasiswa',
        'Surat permohonan surat keterangan lulus Tugas Akhir (TA)',
        'Surat permohonan peminjaman ruang dan fasilitas lainnya di DPT dan di luar DPT',
        'Surat permohonan kunjungan ke perusahaan',
        'Permohonan surat lainnya',
    ];

    public function home()
    {
        return view('visitor.home');
    }

    public function studentForm()
    {
        return view('visitor.form', ['type' => 'mahasiswa']);
    }

    public function guestForm()
    {
        return view('visitor.form', ['type' => 'tamu']);
    }

    public function success()
    {
        return view('visitor.success');
    }

    public function store(Request $request)
    {
        $type = $request->input('visitor_type');

        abort_unless(
            in_array($type, ['mahasiswa', 'tamu'], true),
            422
        );

        $rules = [
            'visitor_type' => ['required', 'in:mahasiswa,tamu'],
            'name' => ['required', 'string', 'max:150'],
            'purpose' => ['required', 'string', 'max:180'],
            'notes' => ['nullable', 'string', 'max:1000'],
            'phone' => ['required', 'string', 'max:30'],
            'photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:10240'],
            'meeting_with' => ['nullable', 'string', 'max:150'],
        ];

        if ($type === 'mahasiswa') {

            $rules['nrp'] = ['required', 'string', 'max:30'];

            $rules['department'] = [
                'required',
                'string',
                'max:120'
            ];

            $rules['study_program'] = [
                'nullable',
                'string',
                'max:120'
            ];

            if ($request->input('purpose') === 'Mengurus surat') {

                $rules['letter_level'] = [
                    'required',
                    Rule::in(['S1', 'S2', 'S3']),
                ];

                $rules['letter_type'] = [
                    'required',
                    'string',
                    Rule::in(self::LETTERS),
                ];

                $rules['other_letter_description'] = [
                    'required_if:letter_type,Permohonan surat lainnya',
                    'nullable',
                    'string',
                    'max:1000',
                ];
            }

        } else {

            $rules['origin'] = [
                'required',
                'string',
                'max:180'
            ];

            $rules['photo'] = ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:10240'];
        }

        $data = $request->validate($rules);

        if (
            $type === 'mahasiswa' &&
            $data['purpose'] === 'Mengurus surat'
        ) {
            if ($data['letter_type'] !== 'Permohonan surat lainnya') {
                $data['other_letter_description'] = null;
            }
        } else {
            $data['letter_level'] = null;
            $data['letter_type'] = null;
            $data['other_letter_description'] = null;
        }

        if ($request->hasFile('photo')) {
            $data['photo'] = $request->file('photo')->store('visitor-photos', 'public');
        }

        $data['visited_at'] = now();

        Visit::create($data);

        return redirect()->route('visit.success');
    }
}
