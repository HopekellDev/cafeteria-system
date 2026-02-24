<?php 

/**
 * Hlper functions
 * Author Hopekell
 * 2025
 */
 
use Carbon\Carbon;
use App\Models\MealTime;
use App\Models\Menu;

if(!function_exists('mealTime'))
{
    function mealTime($level, $mealType)
    {
        $time = MealTime::whereLevel($level)
            ->first();

        return $time->{strtolower($mealType)};
    }
}

/**
 * Handle file upload to the specified directory.
 *
 * @param $file
 * @param string $directory
 * @param string|null $name
 * @return string|false The path of the uploaded file or false on failure.
 */
if (!function_exists('fileUpload'))
{
    function fileUpload($file, $directory = "uploads/", $name = null)
    {
        // Validate file type and size if necessary
        if (
            !$file->isValid() ||
            !in_array($file->getClientOriginalExtension(), ['jpg', 'png', 'pdf','webp'])
        ) {
            return false; // or throw an exception
        }

        // Determine the file extension
        $extension = $file->getClientOriginalExtension();

        // Use the hashed name if no name is provided
        if (is_null($name)) {
            $name = $file->hashName();
        } else {
            // Ensure the custom name includes the extension
            if (!str_ends_with($name, ".{$extension}")) {
                $name .= ".{$extension}";
            }
        }

        // Create the full path
        $fullPath = rtrim($directory, '/') . '/' . $name;

        // Move the file to the desired location
        if ($file->move($directory, $name)) {
            return $fullPath; // Return the path of the uploaded file
        }

        return false; // Return false if the move failed
    }
}

if (!function_exists('deleteFile')) {
    /**
     * Delete a file from the public directory without using the Storage facade.
     *
     * @param string $relativePath Path relative to the public directory (e.g. 'uploads/image.jpg').
     * @return bool True if deleted successfully, false if file doesn't exist or fails.
     */
    function deleteFile(string $filePath): bool
    {
        $fullPath = public_path($filePath);

        if (file_exists($fullPath)) {
            return unlink($fullPath);
        }

        return false;
    }
}

if (!function_exists('planData')) {
    function planData(): array
    {
        $user = request()->user();

        if (!$user) {
            return [
                'tarrif' => null,
                'meal' => ['breakfast' => false, 'lunch' => false, 'dinner' => false],
                'menu' => collect(),
                'day' => null,
                'date' => null,
            ];
        }

        // mealPlan() may be a relation or method that returns a model
        $tarrif = $user->mealPlan();
        if ($tarrif instanceof \Illuminate\Database\Eloquent\Relations\Relation) {
            $tarrif = $tarrif->first();
        }

        $tarrifName = $tarrif->name ?? null;

        // What meals user is allowed to take
        switch ($tarrifName) {
            case '2 Square':
                $meal = ['breakfast' => false, 'lunch' => true, 'dinner' => true];
                break;

            case '3 Square':
                $meal = ['breakfast' => true, 'lunch' => true, 'dinner' => true];
                break;

            default:
                $meal = ['breakfast' => false, 'lunch' => false, 'dinner' => false];
                break;
        }

        // Tomorrow
        $tomorrow = Carbon::tomorrow();
        $tomorrowDay = $tomorrow->format('l'); // Monday, Tuesday...
        $tomorrowDate = $tomorrow->toDateString(); // YYYY-MM-DD

        // Get menu items available tomorrow.
        // Supports:
        // - JSON column "days_available" (array) OR
        // - comma-separated string in days_available
        $menu = Menu::query()
            ->get()
            ->filter(function ($item) use ($tomorrowDay) {
                $days = data_get($item, 'days_available');

                if (is_string($days)) {
                    $days = array_map('trim', explode(',', $days));
                }

                if (!is_array($days)) {
                    $days = [];
                }

                // Normalize comparisons
                $days = array_map(fn ($d) => ucfirst(strtolower(trim($d))), $days);
                $day  = ucfirst(strtolower($tomorrowDay));

                return in_array($day, $days, true);
            })
            ->values();

        return [
            'tarrif' => $tarrifName,
            'meal' => $meal,         // breakfast/lunch/dinner allowed
            'menu' => $menu,         // available for tomorrow
            'day' => $tomorrowDay,   // e.g. "Friday"
            'date' => $tomorrowDate, // e.g. "2026-02-20"
        ];
    }
}
