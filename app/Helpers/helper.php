<?php

use Intervention\Image\ImageManager;
use Intervention\Image\Drivers\Gd\Driver;
use Intervention\Image\Drivers\Imagick\Driver as ImagickDriver;

if (! function_exists('storeImage')) {
    /**
     * Store and compress uploaded image with original filename
     * 
     * @param \Illuminate\Http\UploadedFile $file
     * @param string $folder
     * @param int $quality (0-100, lower = more compression)
     * @param int $maxWidth (optional max width for resizing)
     * @param int $maxHeight (optional max height for resizing)
     * @return string|null
     */
    // function storeImage($file, $folder, $quality = 60, $maxWidth = 1200, $maxHeight = 1200)
    // {
    //     if (!$file) {
    //         return null; 
    //     }

    //     try {
    //         $directoryPath = public_path($folder);
            
    //         // Create directory if it doesn't exist
    //         if (!file_exists($directoryPath)) {
    //             mkdir($directoryPath, 0755, true);
    //         }

    //         // Get original filename and extension
    //         $originalName = $file->getClientOriginalName();
    //         $pathInfo = pathinfo($originalName);
    //         $nameWithoutExt = $pathInfo['filename'];
    //         $originalExt = strtolower($pathInfo['extension'] ?? '');

    //         // Handle file conflicts by adding number if file exists
    //         $filename = $originalName;
    //         $counter = 1;
    //         while (file_exists($directoryPath . '/' . $filename)) {
    //             if ($originalExt) {
    //                 $filename = $nameWithoutExt . '_' . $counter . '.' . $originalExt;
    //             } else {
    //                 $filename = $originalName . '_' . $counter;
    //             }
    //             $counter++;
    //         }

    //         $filePath = $directoryPath . '/' . $filename;

    //         // Create ImageManager instance
    //         $manager = null;
    //         if (extension_loaded('imagick')) {
    //             $manager = new ImageManager(new ImagickDriver());
    //         } else {
    //             $manager = new ImageManager(new Driver());
    //         }

    //         // Read the image
    //         $image = $manager->read($file->getRealPath());
            
    //         // Get original dimensions
    //         $originalWidth = $image->width();
    //         $originalHeight = $image->height();
            
    //         // Resize if image is larger than max dimensions (maintain aspect ratio)
    //         if ($originalWidth > $maxWidth || $originalHeight > $maxHeight) {
    //             $image->scale(width: $maxWidth, height: $maxHeight);
    //         }

    //         // Save based on original format with compression 
    //         switch ($originalExt) {
    //             case 'jpg':
    //             case 'jpeg':
    //                 $image->toJpeg($quality)->save($filePath);
    //                 break;
                    
    //             case 'png':
    //                 // For PNG, we can still compress by converting to JPEG if you want maximum compression
    //                 // Or keep as PNG with optimization
    //                 if ($quality < 70) {
    //                     // Convert PNG to JPEG for better compression
    //                     $newFilename = $nameWithoutExt . '.jpg';
    //                     $counter = 1;
    //                     while (file_exists($directoryPath . '/' . $newFilename)) {
    //                         $newFilename = $nameWithoutExt . '_' . $counter . '.jpg';
    //                         $counter++;
    //                     }
    //                     $filePath = $directoryPath . '/' . $newFilename;
    //                     $image->toJpeg($quality)->save($filePath);
    //                     $filename = $newFilename;
    //                 } else {
    //                     // Keep as PNG but optimize
    //                     $image->toPng()->save($filePath);
    //                 }
    //                 break;
                    
    //             case 'webp':
    //                 $image->toWebp($quality)->save($filePath);
    //                 break;
                    
    //             default:
    //                 // Convert unknown formats to JPEG
    //                 $newFilename = $nameWithoutExt . '.jpg';
    //                 $counter = 1;
    //                 while (file_exists($directoryPath . '/' . $newFilename)) {
    //                     $newFilename = $nameWithoutExt . '_' . $counter . '.jpg';
    //                     $counter++;
    //                 }
    //                 $filePath = $directoryPath . '/' . $newFilename;
    //                 $image->toJpeg($quality)->save($filePath);
    //                 $filename = $newFilename;
    //         }

    //         // Log the compression result
    //         $originalSize = $file->getSize();
    //         $compressedSize = filesize($filePath);
    //         $compressionRatio = round((($originalSize - $compressedSize) / $originalSize) * 100, 2);
            
    //         \Log::info('Image compressed with original name', [
    //             'original_name' => $originalName,
    //             'final_name' => $filename,
    //             'original_size' => number_format($originalSize / 1024 / 1024, 2) . ' MB',
    //             'compressed_size' => number_format($compressedSize / 1024 / 1024, 2) . ' MB',
    //             'compression_ratio' => $compressionRatio . '%',
    //             'quality' => $quality,
    //             'dimensions' => $image->width() . 'x' . $image->height()
    //         ]);

    //         return $filename;
 
    //     } catch (\Exception $e) {
    //         \Log::error('Image compression with original name failed: ' . $e->getMessage());
    //         return null;
    //     }
    // }
    
    function storeImage($file, $folder, $quality = 60, $maxWidth = 1200, $maxHeight = 1200)
    {
        if (!$file) {
            return null; 
        }
    
        try {
            $directoryPath = public_path($folder);
    
            // Create directory if it doesn't exist
            if (!file_exists($directoryPath)) {
                mkdir($directoryPath, 0755, true);
            }
    
            // Get original filename and extension
            $originalName = $file->getClientOriginalName();
            $pathInfo = pathinfo($originalName);
            $nameWithoutExt = $pathInfo['filename'];
            $originalExt = strtolower($pathInfo['extension'] ?? '');
    
            // Normalize extensions
            if ($originalExt === 'jfif') {
                $originalExt = 'jpg';
            }
    
            if ($file->getMimeType() === 'image/webp') {
                $originalExt = 'webp';
            }
    
            // ------------------------------
            // Handle WebP → Store as-is
            // ------------------------------
            if ($originalExt === 'webp') {
                $originalSize = $file->getSize(); // get size BEFORE moving
    
                $filename = $originalName;
                $counter = 1;
                while (file_exists($directoryPath . '/' . $filename)) {
                    $filename = $nameWithoutExt . '_' . $counter . '.webp';
                    $counter++;
                }
    
                $file->move($directoryPath, $filename);
    
                \Log::info('WebP stored without compression', [
                    'original_name'   => $originalName,
                    'final_name'      => $filename,
                    'original_size'   => number_format($originalSize / 1024 / 1024, 2) . ' MB',
                    'dimensions'      => 'kept original',
                ]);
    
                return $filename;
            }
    
            // ------------------------------
            // Non-WebP processing
            // ------------------------------
    
            // Handle file conflicts
            $filename = $originalName;
            $counter = 1;
            while (file_exists($directoryPath . '/' . $filename)) {
                if ($originalExt) {
                    $filename = $nameWithoutExt . '_' . $counter . '.' . $originalExt;
                } else {
                    $filename = $originalName . '_' . $counter;
                }
                $counter++;
            }
    
            $filePath = $directoryPath . '/' . $filename;
    
            // Create ImageManager instance
            $manager = extension_loaded('imagick') 
                ? new ImageManager(new ImagickDriver()) 
                : new ImageManager(new Driver());
    
            // Read the image
            $image = $manager->read($file->getRealPath());
    
            // Get original dimensions
            $originalWidth = $image->width();
            $originalHeight = $image->height();
    
            // Resize if larger than max dimensions
            if ($originalWidth > $maxWidth || $originalHeight > $maxHeight) {
                $image->scale(width: $maxWidth, height: $maxHeight);
            }
    
            // Save based on format
            switch ($originalExt) {
                case 'jpg':
                case 'jpeg':
                    $image->toJpeg($quality)->save($filePath);
                    break;
    
                case 'png':
                    if ($quality < 70) {
                        // Convert PNG → JPEG
                        $newFilename = $nameWithoutExt . '.jpg';
                        $counter = 1;
                        while (file_exists($directoryPath . '/' . $newFilename)) {
                            $newFilename = $nameWithoutExt . '_' . $counter . '.jpg';
                            $counter++;
                        }
                        $filePath = $directoryPath . '/' . $newFilename;
                        $image->toJpeg($quality)->save($filePath);
                        $filename = $newFilename;
                    } else {
                        $image->toPng()->save($filePath);
                    }
                    break;
    
                default:
                    // Convert unknown → JPEG
                    $newFilename = $nameWithoutExt . '.jpg';
                    $counter = 1;
                    while (file_exists($directoryPath . '/' . $newFilename)) {
                        $newFilename = $nameWithoutExt . '_' . $counter . '.jpg';
                        $counter++;
                    }
                    $filePath = $directoryPath . '/' . $newFilename;
                    $image->toJpeg($quality)->save($filePath);
                    $filename = $newFilename;
            }
    
            // Log compression result
            $originalSize = $file->getSize();
            $compressedSize = filesize($filePath);
            $compressionRatio = round((($originalSize - $compressedSize) / $originalSize) * 100, 2);
    
            \Log::info('Image compressed', [
                'original_name'   => $originalName,
                'final_name'      => $filename,
                'original_size'   => number_format($originalSize / 1024 / 1024, 2) . ' MB',
                'compressed_size' => number_format($compressedSize / 1024 / 1024, 2) . ' MB',
                'compression'     => $compressionRatio . '%',
                'quality'         => $quality,
                'dimensions'      => $image->width() . 'x' . $image->height()
            ]);
    
            return $filename;
    
        } catch (\Exception $e) {
            \Log::error('Image storage failed: ' . $e->getMessage());
            return null;
        }
    }
    
}

// this is for compress pdf and i working 
// if (! function_exists('storePDFWithCompression')) {
//     /**
//      * Store uploaded PDF with original name and compress using Ghostscript.
//      *
//      * @param \Illuminate\Http\UploadedFile $file
//      * @param string $folder
//      * @param string $quality (Ghostscript PDFSETTINGS: /screen, /ebook, /printer, /prepress)
//      * @return string|null
//      */
//     function storePDFWithCompression($file, $folder, $quality = '/ebook')
//     {
//         if (!$file || !$file->isValid()) {
//             return null;
//         }

//         try {
//             // Create directory if not exists
//             $directoryPath = public_path($folder);
//             if (!file_exists($directoryPath)) {
//                 mkdir($directoryPath, 0755, true);
//             }

//             // Get original filename
//             $filename = $file->getClientOriginalName();
//             $filePath = $directoryPath . '/' . $filename;

//             // Move uploaded file first (overwrite if exists)
//             $file->move($directoryPath, $filename);

//             // Compressed file path (temporary)
//             $compressedFilePath = $directoryPath . '/compressed_' . $filename;

//             // Path to ghostscript executable (adjust if necessary)
//             $gsPath = 'gs';

//             // Build compression command
//             $command = "$gsPath -sDEVICE=pdfwrite -dCompatibilityLevel=1.4 -dPDFSETTINGS=$quality -dNOPAUSE -dQUIET -dBATCH -sOutputFile=\"$compressedFilePath\" \"$filePath\"";

//             exec($command, $output, $returnVar);

//             if ($returnVar === 0 && file_exists($compressedFilePath)) {
//                 // Replace original file with compressed one
//                 unlink($filePath); // Delete original
//                 rename($compressedFilePath, $filePath); // Rename compressed file
//                 return $filename;
//             } else {
//                 \Log::error('PDF compression failed', [
//                     'command' => $command,
//                     'output' => $output,
//                     'return_code' => $returnVar
//                 ]);
//                 // Optionally, remove temporary file if exists
//                 if (file_exists($compressedFilePath)) {
//                     unlink($compressedFilePath);
//                 }
//                 return null;
//             }

//         } catch (\Exception $e) {
//             \Log::error('PDF storage with compression failed: ' . $e->getMessage());
//             return null;
//         }
//     }
// }

if (! function_exists('storePDFWithOriginalName')) {
    /**
     * Store uploaded PDF with its original name without compression.
     *
     * @param \Illuminate\Http\UploadedFile $file
     * @param string $folder
     * @return string|null
     */
    function storePDFWithOriginalName($file, $folder)
    {
        if (!$file || !$file->isValid()) {
            return null;
        }

        try {
            // Create directory if it doesn't exist
            $directoryPath = public_path($folder);
            if (!file_exists($directoryPath)) {
                mkdir($directoryPath, 0755, true);
            }

            // Get original filename
            $filename = $file->getClientOriginalName();
            $filePath = $directoryPath . '/' . $filename;

            // Move uploaded file (overwrite if exists)
            $file->move($directoryPath, $filename);

            return $filename;

        } catch (\Exception $e) {
            \Log::error('PDF storage without compression failed: ' . $e->getMessage());
            return null;
        }
    }
}
