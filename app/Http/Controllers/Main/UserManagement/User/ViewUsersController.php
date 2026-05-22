<?php

namespace App\Http\Controllers\Main\UserManagement\User;

use App\Constant\UserCategory;
use App\Http\Controllers\Controller;
use App\Http\Resources\UserResource;
use App\Models\Group;
use App\Models\Region;
use App\Models\User;
use App\Models\Village;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Inertia\Inertia;
use Inertia\Response;
use PhpOffice\PhpSpreadsheet\Cell\Coordinate;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ViewUsersController extends Controller
{
    public function index(Request $request): Response
    {
        $search = $request->input('search');

        $users = User::with(['group', 'group.village'])
            ->when($search, fn($query) => $query->where('name', 'like', "%{$search}%")
                ->orWhere('phone_number', 'like', "%{$search}%"))
            ->latest('id')
            ->paginate(15)
            ->withQueryString();

        return Inertia::render('Main/UserManagement/User/Index', [
            'users' => UserResource::collection($users),
            'can' => [
                'create' => Gate::allows('master-data.users:create'),
                'edit' => Gate::allows('master-data.users:edit'),
                'delete' => Gate::allows('master-data.users:delete'),
                'detail' => Gate::allows('master-data.users:detail'),
            ],
        ]);
    }

    public function create(): Response
    {
        $regions = Region::orderBy('name')->get(['id', 'name']);
        $villages = Village::orderBy('name')->get(['id', 'region_id', 'name']);
        $groups = Group::orderBy('name')->get(['id', 'village_id', 'name']);
        $userCategories = UserCategory::list();

        return Inertia::render('Main/UserManagement/User/Create', [
            'userCategories' => $userCategories,
            'groups' => $groups,
            'villages' => $villages,
            'regions' => $regions,
        ]);
    }

    public function edit(User $user): Response
    {
        $user->load('group', 'group.village');
        $userCategories = UserCategory::list();
        $regions = Region::orderBy('name')->get(['id', 'name']);
        $villages = Village::orderBy('name')->get(['id', 'region_id', 'name']);
        $groups = Group::orderBy('name')->get(['id', 'village_id', 'name']);

        return Inertia::render('Main/UserManagement/User/Edit', [
            'user' => new UserResource($user),
            'userCategories' => $userCategories,
            'regions' => $regions,
            'villages' => $villages,
            'groups' => $groups,
        ]);
    }

    public function show(User $user): Response
    {
        $user->load(['group', 'group.village', 'bioData', 'foreignerData', 'educationElementary', 'educationJuniorHigh', 'educationSeniorHigh', 'educationCollege', 'jobData', 'marriageData']);
        $userCategories = UserCategory::list();

        return Inertia::render('Main/UserManagement/User/Show', [
            'user' => new UserResource($user),
            'userCategories' => $userCategories,
            'can' => [
                'edit' => Gate::allows('master-data.users:edit'),
                'data' => Gate::allows('master-data.users:edit'),
            ],
        ]);
    }

    /**
     * Download import template
     */
    public function downloadTemplate(): StreamedResponse
    {
        $spreadsheet = new Spreadsheet;
        $sheet = $spreadsheet->getActiveSheet();

        // Set headers
        $headers = [
            'Name*',
            'Phone Number*',
            'Password*',
            'Group',
            'Nickname',
            'Birth City',
            'Date of Birth',
            'Gender',
            'Talent',
            'Interests',
            'Father Name',
            'Father Phone',
            'Mother Name',
            'Mother Phone',
            'Origin Province',
            'Origin Regency',
            'Origin Region',
            'Origin Village',
            'Origin Group',
            'Elementary School Name',
            'Elementary School Address',
            'Elementary Year Entered',
            'Junior High Name',
            'Junior High Address',
            'Junior High Year Entered',
            'Senior High Name',
            'Senior High Address',
            'Is SMK',
            'SMK Major',
            'Senior High Year Entered',
            'Senior High Status',
            'College Name',
            'Faculty',
            'Study Program',
            'College Year Entered',
            'Semester',
            'College Status',
            'Employment Status',
            'Employment Type',
            'Job Title',
            'Job Address',
            'Marriage Status',
            'Candidate Criteria',
            'Target Marriage Age',
        ];

        $sheet->fromArray($headers, null, 'A1');

        // Add example row
        $example = [
            'John Doe',
            '081234567890',
            'password123',
            'Group A',
            'Johnny',
            'Jakarta',
            '2000-01-15',
            'male',
            'Singing, Dancing',
            'Music, Sports',
            'John Doe Sr.',
            '081234567891',
            'Jane Doe',
            '081234567892',
            'DKI Jakarta',
            'Jakarta Selatan',
            'Kebayoran Baru',
            'Senayan',
            'Group B',
            'SD Negeri 1',
            'Jl. Pendidikan No. 1',
            '2006',
            'SMP Negeri 1',
            'Jl. Pendidikan No. 2',
            '2012',
            'SMA Negeri 1',
            'Jl. Pendidikan No. 3',
            'no',
            '',
            '2015',
            'graduated',
            'Universitas Indonesia',
            'Engineering',
            'Computer Science',
            '2018',
            '8',
            'enrolled',
            'working',
            'full_time',
            'Software Engineer',
            'Jl. Kantor No. 1',
            'ready_to_marry',
            'Smart, kind, religious',
            '25',
        ];

        $sheet->fromArray($example, null, 'A2');

        // Add notes sheet
        $notesSheet = $spreadsheet->createSheet();
        $notesSheet->setTitle('Instructions');

        $instructions = [
            ['IMPORT INSTRUCTIONS'],
            [''],
            ['Required Fields (marked with *):'],
            ['- Name: Full name of the user'],
            ['- Phone Number: Unique phone number (will be used for login)'],
            ['- Password: User password'],
            [''],
            ['Optional Fields:'],
            ['- All other fields are optional and can be left empty'],
            [''],
            ['Field Validations:'],
            ['- Gender: male or female'],
            ['- Date of Birth: Format YYYY-MM-DD (e.g., 2000-01-15)'],
            ['- Year Fields: Between 1950 and ' . (date('Y') + 1)],
            ['- Is SMK: yes/no or true/false'],
            ['- Senior High Status: enrolled, graduated, or dropped'],
            ['- College Status: enrolled, leave, graduated, or dropped'],
            ['- Employment Status: working, open_to_work, or not_working'],
            ['- Employment Type: full_time, freelance, part_time, contract, volunteer, or internship'],
            ['- Marriage Status: ready_to_marry, not_ready, or open_to_guidance'],
            ['- Target Marriage Age: Between 15 and 80'],
            [''],
            ['Import Behavior:'],
            ['- If phone number exists: User data will be updated'],
            ['- If phone number is new: New user will be created'],
            ['- Empty cells will be skipped (existing data will not be cleared)'],
            [''],
            ['Tips:'],
            ['- Remove the example row before importing your data'],
            ['- Make sure phone numbers are unique'],
            ['- Use the exact values for dropdown fields (e.g., gender, status)'],
            ['- Group names, provinces, regencies, etc. must match existing data'],
        ];

        $notesSheet->fromArray($instructions, null, 'A1');

        // Style the headers
        $headerStyle = [
            'font' => ['bold' => true],
            'fill' => [
                'fillType' => Fill::FILL_SOLID,
                'startColor' => ['rgb' => 'E2E8F0'],
            ],
        ];
        $sheet->getStyle('A1:AS1')->applyFromArray($headerStyle);

        // Auto-size columns (44 columns from A to AS)
        $highestColumn = $sheet->getHighestColumn();
        $highestColumnIndex = Coordinate::columnIndexFromString($highestColumn);
        for ($col = 1; $col <= $highestColumnIndex; $col++) {
            $columnLetter = Coordinate::stringFromColumnIndex($col);
            $sheet->getColumnDimension($columnLetter)->setAutoSize(true);
        }

        // Create response
        $writer = new Xlsx($spreadsheet);
        $fileName = 'users_import_template_' . date('Y-m-d') . '.xlsx';

        return response()->streamDownload(function () use ($writer) {
            $writer->save('php://output');
        }, $fileName, [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
        ]);
    }
}
