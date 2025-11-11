<?php 

/**
 * Hlper functions
 * Author Hopekell
 * 2025
 */

use App\Models\MealTime;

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
