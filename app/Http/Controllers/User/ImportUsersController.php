<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Group;
use App\Models\Province;
use App\Models\Regency;
use App\Models\Region;
use App\Models\User;
use App\Models\UserBioData;
use App\Models\UserEducationCollege;
use App\Models\UserEducationElementary;
use App\Models\UserEducationJuniorHigh;
use App\Models\UserEducationSeniorHigh;
use App\Models\UserForeignerData;
use App\Models\UserJobData;
use App\Models\UserMarriageData;
use App\Models\Village;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;
use Maatwebsite\Excel\Facades\Excel;
use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ImportUsersController extends Controller
{
    /**
     * Handle the import of users from an Excel file
     */
    public function __invoke(Request $request): RedirectResponse
    {
        $request->validate([
            'file' => ['required', 'file', 'mimes:xlsx,xls', 'max:10240'], // 10MB max
        ]);

        $file = $request->file('file');
        $errors = [];
        $successCount = 0;
        $updateCount = 0;

        try {
            $spreadsheet = IOFactory::load($file->getPathname());
            $worksheet = $spreadsheet->getActiveSheet();
            $rows = $worksheet->toArray();

            // Remove header row
            $headers = array_shift($rows);

            DB::beginTransaction();

            foreach ($rows as $index => $row) {
                $rowNumber = $index + 2; // +2 because we removed header and Excel rows start at 1

                // Skip empty rows
                if (empty(array_filter($row))) {
                    continue;
                }

                try {
                    $this->processUserRow($row, $rowNumber);

                    // Check if user exists to determine if it's an update or create
                    $phoneNumber = trim($row[1] ?? '');
                    $existingUser = User::where('phone_number', $phoneNumber)->exists();

                    if ($existingUser) {
                        $updateCount++;
                    } else {
                        $successCount++;
                    }
                } catch (\Exception $e) {
                    $errors[] = "Row {$rowNumber}: " . $e->getMessage();
                    Log::error("Import error on row {$rowNumber}", [
                        'error' => $e->getMessage(),
                        'row' => $row,
                    ]);
                }
            }

            DB::commit();

            // Prepare success message
            $message = "Import completed. ";
            if ($successCount > 0) {
                $message .= "{$successCount} user(s) created. ";
            }
            if ($updateCount > 0) {
                $message .= "{$updateCount} user(s) updated. ";
            }
            if (count($errors) > 0) {
                $message .= count($errors) . " row(s) failed.";
            }

            if (count($errors) > 0) {
                return redirect()->route('master-data.users.index')
                    ->with('warning', $message)
                    ->with('import_errors', $errors);
            }

            return redirect()->route('master-data.users.index')
                ->with('success', $message);
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Import failed', ['error' => $e->getMessage()]);
            return redirect()->route('master-data.users.index')
                ->with('error', 'Import failed: ' . $e->getMessage());
        }
    }

    /**
     * Process a single user row from the import file
     */
    private function processUserRow(array $row, int $rowNumber): void
    {
        // Map columns based on template
        $name = trim($row[0] ?? '');
        $phoneNumber = trim($row[1] ?? '');
        $password = trim($row[2] ?? '');
        $groupName = trim($row[3] ?? '');

        // Bio data
        $nickname = trim($row[4] ?? '');
        $birthCity = trim($row[5] ?? '');
        $dateOfBirth = $this->parseDate($row[6] ?? '');
        $gender = trim($row[7] ?? '');
        $talent = trim($row[8] ?? '');
        $interests = trim($row[9] ?? '');
        $fatherName = trim($row[10] ?? '');
        $fatherPhone = trim($row[11] ?? '');
        $motherName = trim($row[12] ?? '');
        $motherPhone = trim($row[13] ?? '');

        // Foreigner data
        $provinceName = trim($row[14] ?? '');
        $regencyName = trim($row[15] ?? '');
        $regionName = trim($row[16] ?? '');
        $villageName = trim($row[17] ?? '');
        $originGroupName = trim($row[18] ?? '');

        // Education - Elementary
        $elementaryName = trim($row[19] ?? '');
        $elementaryAddress = trim($row[20] ?? '');
        $elementaryYear = $this->parseInteger($row[21] ?? '');

        // Education - Junior High
        $juniorName = trim($row[22] ?? '');
        $juniorAddress = trim($row[23] ?? '');
        $juniorYear = $this->parseInteger($row[24] ?? '');

        // Education - Senior High
        $seniorName = trim($row[25] ?? '');
        $seniorAddress = trim($row[26] ?? '');
        $isSmk = $this->parseBoolean($row[27] ?? '');
        $smkMajor = trim($row[28] ?? '');
        $seniorYear = $this->parseInteger($row[29] ?? '');
        $seniorStatus = trim($row[30] ?? '');

        // Education - College
        $collegeName = trim($row[31] ?? '');
        $faculty = trim($row[32] ?? '');
        $studyProgram = trim($row[33] ?? '');
        $collegeYear = $this->parseInteger($row[34] ?? '');
        $semester = $this->parseInteger($row[35] ?? '');
        $collegeStatus = trim($row[36] ?? '');

        // Job data
        $employmentStatus = trim($row[37] ?? '');
        $employmentType = trim($row[38] ?? '');
        $jobTitle = trim($row[39] ?? '');
        $jobAddress = trim($row[40] ?? '');

        // Marriage data
        $marriageStatus = trim($row[41] ?? '');
        $candidateCriteria = trim($row[42] ?? '');
        $targetMarriageAge = $this->parseInteger($row[43] ?? '');

        // Validate required fields
        $validator = Validator::make([
            'name' => $name,
            'phone_number' => $phoneNumber,
            'password' => $password,
        ], [
            'name' => ['required', 'string', 'max:255'],
            'phone_number' => ['required', 'string', 'max:255'],
            'password' => ['required', 'string'],
        ]);

        if ($validator->fails()) {
            throw new \Exception($validator->errors()->first());
        }

        // Find or resolve IDs
        $groupId = null;
        if ($groupName) {
            $group = Group::where('name', $groupName)->first();
            if ($group) {
                $groupId = $group->id;
            }
        }

        // Check if user exists by phone number
        $user = User::where('phone_number', $phoneNumber)->first();

        if ($user) {
            // Update existing user
            $user->update([
                'name' => $name,
                'group_id' => $groupId,
            ]);

            // Only update password if provided
            if ($password) {
                $user->update(['password' => Hash::make($password)]);
            }
        } else {
            // Create new user
            $user = User::create([
                'name' => $name,
                'phone_number' => $phoneNumber,
                'password' => Hash::make($password),
                'group_id' => $groupId,
            ]);
        }

        // Bio Data
        $bioData = [
            'full_name' => $name,
            'phone_number' => $phoneNumber,
        ];

        if ($nickname) $bioData['nickname'] = $nickname;
        if ($birthCity) $bioData['birth_city'] = $birthCity;
        if ($dateOfBirth) $bioData['date_of_birth'] = $dateOfBirth;
        if ($gender && in_array($gender, ['male', 'female'])) $bioData['gender'] = $gender;
        if ($talent) $bioData['talent'] = $talent;
        if ($interests) $bioData['interests'] = $interests;
        if ($fatherName) $bioData['father_name'] = $fatherName;
        if ($fatherPhone) $bioData['father_phone'] = $fatherPhone;
        if ($motherName) $bioData['mother_name'] = $motherName;
        if ($motherPhone) $bioData['mother_phone'] = $motherPhone;

        UserBioData::updateOrCreate(['user_id' => $user->id], $bioData);

        // Foreigner Data
        if ($provinceName || $regencyName || $regionName || $villageName || $originGroupName) {
            $foreignerData = [];

            if ($provinceName) {
                $province = Province::where('province', 'LIKE', "%{$provinceName}%")->first();
                if ($province) $foreignerData['province_id'] = $province->id;
            }

            if ($regencyName) {
                $regency = Regency::where('regency', 'LIKE', "%{$regencyName}%")->first();
                if ($regency) $foreignerData['regency_id'] = $regency->id;
            }

            if ($regionName) {
                $region = Region::where('name', 'LIKE', "%{$regionName}%")->first();
                if ($region) $foreignerData['region_id'] = $region->id;
            }

            if ($villageName) {
                $village = Village::where('name', 'LIKE', "%{$villageName}%")->first();
                if ($village) $foreignerData['village_id'] = $village->id;
            }

            if ($originGroupName) {
                $originGroup = Group::where('name', $originGroupName)->first();
                if ($originGroup) $foreignerData['group_id'] = $originGroup->id;
            }

            if (!empty($foreignerData)) {
                UserForeignerData::updateOrCreate(['user_id' => $user->id], $foreignerData);
            }
        }

        // Education - Elementary
        if ($elementaryName || $elementaryAddress || $elementaryYear) {
            $elementaryData = [];
            if ($elementaryName) $elementaryData['name'] = $elementaryName;
            if ($elementaryAddress) $elementaryData['address'] = $elementaryAddress;
            if ($elementaryYear) {
                $this->validateYear($elementaryYear, $rowNumber, 'Elementary year');
                $elementaryData['year_entered'] = $elementaryYear;
            }
            if (!empty($elementaryData)) {
                UserEducationElementary::updateOrCreate(['user_id' => $user->id], $elementaryData);
            }
        }

        // Education - Junior High
        if ($juniorName || $juniorAddress || $juniorYear) {
            $juniorData = [];
            if ($juniorName) $juniorData['name'] = $juniorName;
            if ($juniorAddress) $juniorData['address'] = $juniorAddress;
            if ($juniorYear) {
                $this->validateYear($juniorYear, $rowNumber, 'Junior high year');
                $juniorData['year_entered'] = $juniorYear;
            }
            if (!empty($juniorData)) {
                UserEducationJuniorHigh::updateOrCreate(['user_id' => $user->id], $juniorData);
            }
        }

        // Education - Senior High
        if ($seniorName || $seniorAddress || $isSmk !== null || $smkMajor || $seniorYear || $seniorStatus) {
            $seniorData = [];
            if ($seniorName) $seniorData['name'] = $seniorName;
            if ($seniorAddress) $seniorData['address'] = $seniorAddress;
            if ($isSmk !== null) $seniorData['is_smk'] = $isSmk;
            if ($smkMajor) $seniorData['smk_major'] = $smkMajor;
            if ($seniorYear) {
                $this->validateYear($seniorYear, $rowNumber, 'Senior high year');
                $seniorData['year_entered'] = $seniorYear;
            }
            if ($seniorStatus && in_array($seniorStatus, ['enrolled', 'graduated', 'dropped'])) {
                $seniorData['status'] = $seniorStatus;
            }

            // If is_smk is false, remove smk_major
            if (isset($seniorData['is_smk']) && !$seniorData['is_smk']) {
                $seniorData['smk_major'] = null;
            }

            if (!empty($seniorData)) {
                UserEducationSeniorHigh::updateOrCreate(['user_id' => $user->id], $seniorData);
            }
        }

        // Education - College
        if ($collegeName || $faculty || $studyProgram || $collegeYear || $semester || $collegeStatus) {
            $collegeData = [];
            if ($collegeName) $collegeData['name'] = $collegeName;
            if ($faculty) $collegeData['faculty'] = $faculty;
            if ($studyProgram) $collegeData['study_program'] = $studyProgram;
            if ($collegeYear) {
                $this->validateYear($collegeYear, $rowNumber, 'College year');
                $collegeData['year_entered'] = $collegeYear;
            }
            if ($semester && $semester >= 1) $collegeData['semester'] = $semester;
            if ($collegeStatus && in_array($collegeStatus, ['enrolled', 'leave', 'graduated', 'dropped'])) {
                $collegeData['status'] = $collegeStatus;
            }
            if (!empty($collegeData)) {
                UserEducationCollege::updateOrCreate(['user_id' => $user->id], $collegeData);
            }
        }

        // Job Data
        if ($employmentStatus || $employmentType || $jobTitle || $jobAddress) {
            $jobData = [];
            if ($employmentStatus && in_array($employmentStatus, ['working', 'open_to_work', 'not_working'])) {
                $jobData['employment_status'] = $employmentStatus;
            }
            if ($employmentType && in_array($employmentType, ['full_time', 'freelance', 'part_time', 'contract', 'volunteer', 'internship'])) {
                $jobData['employment_type'] = $employmentType;
            }
            if ($jobTitle) $jobData['job_title'] = $jobTitle;
            if ($jobAddress) $jobData['address'] = $jobAddress;
            if (!empty($jobData)) {
                UserJobData::updateOrCreate(['user_id' => $user->id], $jobData);
            }
        }

        // Marriage Data
        if ($marriageStatus || $candidateCriteria || $targetMarriageAge) {
            $marriageData = [];
            if ($marriageStatus && in_array($marriageStatus, ['ready_to_marry', 'not_ready', 'open_to_guidance'])) {
                $marriageData['status'] = $marriageStatus;
            }
            if ($candidateCriteria) $marriageData['candidate_criteria'] = $candidateCriteria;
            if ($targetMarriageAge && $targetMarriageAge >= 15 && $targetMarriageAge <= 80) {
                $marriageData['target_marriage_age'] = $targetMarriageAge;
            }
            if (!empty($marriageData)) {
                UserMarriageData::updateOrCreate(['user_id' => $user->id], $marriageData);
            }
        }
    }

    /**
     * Parse date from various formats
     */
    private function parseDate($value): ?string
    {
        if (empty($value)) {
            return null;
        }

        // If it's already a date string
        if (is_string($value)) {
            try {
                $date = new \DateTime($value);
                return $date->format('Y-m-d');
            } catch (\Exception $e) {
                return null;
            }
        }

        // If it's an Excel date number
        if (is_numeric($value)) {
            try {
                $date = \PhpOffice\PhpSpreadsheet\Shared\Date::excelToDateTimeObject($value);
                return $date->format('Y-m-d');
            } catch (\Exception $e) {
                return null;
            }
        }

        return null;
    }

    /**
     * Parse integer from string
     */
    private function parseInteger($value): ?int
    {
        if (empty($value)) {
            return null;
        }

        if (is_numeric($value)) {
            return (int) $value;
        }

        return null;
    }

    /**
     * Parse boolean from string
     */
    private function parseBoolean($value): ?bool
    {
        if ($value === '' || $value === null) {
            return null;
        }

        $value = strtolower(trim($value));

        if (in_array($value, ['yes', 'true', '1', 'ya'])) {
            return true;
        }

        if (in_array($value, ['no', 'false', '0', 'tidak'])) {
            return false;
        }

        return null;
    }

    /**
     * Validate year is within acceptable range
     */
    private function validateYear(?int $year, int $rowNumber, string $fieldName): void
    {
        if ($year === null) {
            return;
        }

        $currentYear = (int) date('Y');
        if ($year < 1950 || $year > ($currentYear + 1)) {
            throw new \Exception("{$fieldName} must be between 1950 and " . ($currentYear + 1));
        }
    }

    /**
     * Download import template
     */
    public function downloadTemplate(): StreamedResponse
    {
        $spreadsheet = new Spreadsheet();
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
                'fillType' => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID,
                'startColor' => ['rgb' => 'E2E8F0'],
            ],
        ];
        $sheet->getStyle('A1:AS1')->applyFromArray($headerStyle);

        // Auto-size columns (44 columns from A to AS)
        $highestColumn = $sheet->getHighestColumn();
        $highestColumnIndex = \PhpOffice\PhpSpreadsheet\Cell\Coordinate::columnIndexFromString($highestColumn);
        for ($col = 1; $col <= $highestColumnIndex; $col++) {
            $columnLetter = \PhpOffice\PhpSpreadsheet\Cell\Coordinate::stringFromColumnIndex($col);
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
