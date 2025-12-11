<?php

namespace App\Http\Controllers;

use App\Services\ChunkUploadService;
use App\Services\FileUploadService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Pion\Laravel\ChunkUpload\Handler\HandlerFactory;
use Pion\Laravel\ChunkUpload\Receiver\FileReceiver;
use Pion\Laravel\ChunkUpload\Storage\ChunkStorage;

class ChunkUploadController extends Controller
{
    //
    // use \Pion\Laravel\ChunkUpload\Traits\ChunkUploadTrait;
    // public function upload(Request $request)
    // {
    //     // 1. Create a receiver instance
    //     // Pass the desired disk (Storage::disk('local')) directly 
    //     // as the third argument (replacing the ChunkStorage class name).
    //     $receiver = new FileReceiver(
    //         HandlerFactory::classFromRequest($request),
    //         $request,
    //         Storage::disk('local') // CORRECTED: Pass the disk instance here
    //     );

    //     // 2. Check if the upload is incomplete
    //     if (!$receiver->isUploaded()) {
    //         return $receiver->receive();
    //     }

    //     // 3. All chunks received - get the file and merge
    //     $save = $receiver->receive(); // The receiver handles the final merging

    //     // Check if the file has been merged
    //     if ($save->isFinished()) {
    //         $file = $save->getFile();
    //         $fileName = time() . '_' . $file->getClientOriginalName();
            
    //         // Move the final file to your desired storage location
    //         $disk = Storage::disk('public');
    //         $path = $disk->putFileAs('uploads/videos', $file, $fileName);
            
    //         // Delete the temporary file created by the chunk handler
    //         // Note: Use $file->delete() if using the standard Laravel UploadedFile
    //         unlink($file->getPathname()); 

    //         return response()->json([
    //             'status' => 'complete',
    //             'path'   => $disk->url($path),
    //             'name'   => $fileName
    //         ]);
    //     }

    //     // Still processing chunks, return success for the current chunk
    //     return response()->json([
    //         'status' => 'success',
    //         'percentage' => $save->handler()->getPercentageDone()
    //     ]);
    // }

    // public function upload(Request $request)
    // {
    //     $receiver = new FileReceiver("file", $request, HandlerFactory::classFromRequest($request));

    //     if (!$receiver->isUploaded()) {
    //         return response()->json(['error' => 'No file uploaded'], 400);
    //     }

    //     $save = $receiver->receive();
        
    //     if($save->isFinished()) {
    //         return $this->saveFile($save->getfile());
    //     }

    //     $handler = $save->handler();
    //     return response()->json([
    //         "done" => $handler->getPercentageDone(),
    //         "status" => true
    //     ]);
    // }
    
    // private function saveFile($file)
    // {
    //     $fileName = $file->getClientOriginalName();
    //     $newFileName = time() . "-" . uniqid() . "." . $file->getClientOriginalExtension();

    //     $disk = Storage::disk("upload");
    //     $dist = $disk->putFileAs("/", $file, $newFileName);

    //     unlink($file->getPathname());

    //     return response()->json([
    //         "message" => "File Uploaded Successfully",
    //         // "path" => $disk->url($newFileName),
    //         "filename" => $newFileName
    //     ]);
    // }

    public function __construct(
        private readonly ChunkUploadService $chunkUploadService,
        private readonly FileUploadService $fileUploadService
    ) {}

    public function __invoke(Request $request): JsonResponse
    {
        if($request->method() === "PATCH" || $request->hasHeader('Upload-Length') || $request->hasHeader('Upload-Name') || $request->hasHeader('Upload-Offset')) {
            return $this->chunkUploadService->handleChunkUpload($request);
        }

        if ($request->hasFile('file')) {
            return $this->fileUploadService->handleRegularUpload($request);
        }

        return response()->json(['error' => 'No file uploaded'], 400);
    }
}
