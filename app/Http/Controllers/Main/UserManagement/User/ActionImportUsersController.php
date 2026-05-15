<?php

namespace App\Http\Controllers\Main\UserManagement\User;

use App\Http\Controllers\Controller;
use App\Models\Group;
use App\Models\User;
use App\Models\UserBioData;
use App\Models\UserEducationCollege;
use App\Models\UserEducationElementary;
use App\Models\UserEducationJuniorHigh;
use App\Models\UserEducationSeniorHigh;
use App\Models\UserForeignerData;
use App\Models\UserJobData;
use App\Models\UserMarriageData;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;
use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\Shared\Date;

class ActionImportUsersController extends Controller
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
                    $errors[] = "Row {$rowNumber}: ".$e->getMessage();
                    Log::error("Import error on row {$rowNumber}", [
                        'error' => $e->getMessage(),
                        'row' => $row,
                    ]);
                }
            }

            DB::commit();

            // Prepare success message
            $message = __('user.import.completed');
            if ($successCount > 0) {
                $message .= __('user.import.created_count', ['count' => $successCount]);
            }
            if ($updateCount > 0) {
                $message .= __('user.import.updated_count', ['count' => $updateCount]);
            }
            if (count($errors) > 0) {
                $message .= __('user.import.failed_count', ['count' => count($errors)]);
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
                ->with('error', __('user.import.failed', ['error' => $e->getMessage()]));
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
        $originProvinceName = trim($row[14] ?? '');
        $originRegencyName = trim($row[15] ?? '');
        $originRegionName = trim($row[16] ?? '');
        $originVillageName = trim($row[17] ?? '');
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

        if ($nickname) {
            $bioData['nickname'] = $nickname;
        }
        if ($birthCity) {
            $bioData['birth_city'] = $birthCity;
        }
        if ($dateOfBirth) {
            $bioData['date_of_birth'] = $dateOfBirth;
        }
        if ($gender && in_array($gender, ['male', 'female'])) {
            $bioData['gender'] = $gender;
        }
        if ($talent) {
            $bioData['talent'] = $talent;
        }
        if ($interests) {
            $bioData['interests'] = $interests;
        }
        if ($fatherName) {
            $bioData['father_name'] = $fatherName;
        }
        if ($fatherPhone) {
            $bioData['father_phone'] = $fatherPhone;
        }
        if ($motherName) {
            $bioData['mother_name'] = $motherName;
        }
        if ($motherPhone) {
            $bioData['mother_phone'] = $motherPhone;
        }

        UserBioData::updateOrCreate(['user_id' => $user->id], $bioData);

        // Foreigner Data
        if ($originProvinceName || $originRegencyName || $originRegionName || $originVillageName || $originGroupName) {
            UserForeignerData::updateOrCreate(['user_id' => $user->id], [
                'province' => $originProvinceName,
                'regency' => $originRegencyName,
                'region' => $originRegionName,
                'village' => $originVillageName,
                'group' => $originGroupName,
            ]);
        }

        // Education - Elementary
        if ($elementaryName || $elementaryAddress || $elementaryYear) {
            $elementaryData = [];
            if ($elementaryName) {
                $elementaryData['name'] = $elementaryName;
            }
            if ($elementaryAddress) {
                $elementaryData['address'] = $elementaryAddress;
            }
            if ($elementaryYear) {
                $this->validateYear($elementaryYear, $rowNumber, 'Elementary year');
                $elementaryData['year_entered'] = $elementaryYear;
            }
            if (! empty($elementaryData)) {
                UserEducationElementary::updateOrCreate(['user_id' => $user->id], $elementaryData);
            }
        }

        // Education - Junior High
        if ($juniorName || $juniorAddress || $juniorYear) {
            $juniorData = [];
            if ($juniorName) {
                $juniorData['name'] = $juniorName;
            }
            if ($juniorAddress) {
                $juniorData['address'] = $juniorAddress;
            }
            if ($juniorYear) {
                $this->validateYear($juniorYear, $rowNumber, 'Junior high year');
                $juniorData['year_entered'] = $juniorYear;
            }
            if (! empty($juniorData)) {
                UserEducationJuniorHigh::updateOrCreate(['user_id' => $user->id], $juniorData);
            }
        }

        // Education - Senior High
        if ($seniorName || $seniorAddress || $isSmk !== null || $smkMajor || $seniorYear || $seniorStatus) {
            $seniorData = [];
            if ($seniorName) {
                $seniorData['name'] = $seniorName;
            }
            if ($seniorAddress) {
                $seniorData['address'] = $seniorAddress;
            }
            if ($isSmk !== null) {
                $seniorData['is_smk'] = $isSmk;
            }
            if ($smkMajor) {
                $seniorData['smk_major'] = $smkMajor;
            }
            if ($seniorYear) {
                $this->validateYear($seniorYear, $rowNumber, 'Senior high year');
                $seniorData['year_entered'] = $seniorYear;
            }
            if ($seniorStatus && in_array($seniorStatus, ['enrolled', 'graduated', 'dropped'])) {
                $seniorData['status'] = $seniorStatus;
            }

            // If is_smk is false, remove smk_major
            if (isset($seniorData['is_smk']) && ! $seniorData['is_smk']) {
                $seniorData['smk_major'] = null;
            }

            if (! empty($seniorData)) {
                UserEducationSeniorHigh::updateOrCreate(['user_id' => $user->id], $seniorData);
            }
        }

        // Education - College
        if ($collegeName || $faculty || $studyProgram || $collegeYear || $semester || $collegeStatus) {
            $collegeData = [];
            if ($collegeName) {
                $collegeData['name'] = $collegeName;
            }
            if ($faculty) {
                $collegeData['faculty'] = $faculty;
            }
            if ($studyProgram) {
                $collegeData['study_program'] = $studyProgram;
            }
            if ($collegeYear) {
                $this->validateYear($collegeYear, $rowNumber, 'College year');
                $collegeData['year_entered'] = $collegeYear;
            }
            if ($semester && $semester >= 1) {
                $collegeData['semester'] = $semester;
            }
            if ($collegeStatus && in_array($collegeStatus, ['enrolled', 'leave', 'graduated', 'dropped'])) {
                $collegeData['status'] = $collegeStatus;
            }
            if (! empty($collegeData)) {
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
            if ($jobTitle) {
                $jobData['job_title'] = $jobTitle;
            }
            if ($jobAddress) {
                $jobData['address'] = $jobAddress;
            }
            if (! empty($jobData)) {
                UserJobData::updateOrCreate(['user_id' => $user->id], $jobData);
            }
        }

        // Marriage Data
        if ($marriageStatus || $candidateCriteria || $targetMarriageAge) {
            $marriageData = [];
            if ($marriageStatus && in_array($marriageStatus, ['ready_to_marry', 'not_ready', 'open_to_guidance'])) {
                $marriageData['status'] = $marriageStatus;
            }
            if ($candidateCriteria) {
                $marriageData['candidate_criteria'] = $candidateCriteria;
            }
            if ($targetMarriageAge && $targetMarriageAge >= 15 && $targetMarriageAge <= 80) {
                $marriageData['target_marriage_age'] = $targetMarriageAge;
            }
            if (! empty($marriageData)) {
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
                $date = Date::excelToDateTimeObject($value);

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
            throw new \Exception("{$fieldName} must be between 1950 and ".($currentYear + 1));
        }
    }
}
