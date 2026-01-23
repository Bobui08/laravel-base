<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\ImageService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class UploadController extends Controller
{
    public function __construct(
        protected ImageService $imageService
    ) {}

    /**
     * Upload image
     */
    public function image(Request $request): JsonResponse
    {
        $request->validate([
            'image' => ['required', 'image', 'mimes:jpeg,png,gif,webp', 'max:5120'], // 5MB max
            'path' => ['nullable', 'string', 'max:100'],
            'width' => ['nullable', 'integer', 'min:1', 'max:3000'],
            'height' => ['nullable', 'integer', 'min:1', 'max:3000'],
        ], [
            'image.required' => 'Vui lòng chọn ảnh.',
            'image.image' => 'File phải là ảnh.',
            'image.mimes' => 'Định dạng ảnh không hợp lệ. Chấp nhận: jpeg, png, gif, webp.',
            'image.max' => 'Kích thước ảnh không được vượt quá 5MB.',
        ]);

        try {
            $path = $request->input('path', 'uploads');
            $width = $request->input('width');
            $height = $request->input('height');

            $filePath = $this->imageService->upload(
                $request->file('image'),
                $path,
                $width,
                $height
            );

            return response()->json([
                'success' => true,
                'message' => 'Tải ảnh lên thành công.',
                'data' => [
                    'path' => $filePath,
                    'url' => $this->imageService->getUrl($filePath),
                ],
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Có lỗi xảy ra khi tải ảnh lên.',
                'error' => config('app.debug') ? $e->getMessage() : null,
            ], 500);
        }
    }

    /**
     * Upload multiple images
     */
    public function images(Request $request): JsonResponse
    {
        $request->validate([
            'images' => ['required', 'array', 'max:10'],
            'images.*' => ['required', 'image', 'mimes:jpeg,png,gif,webp', 'max:5120'],
            'path' => ['nullable', 'string', 'max:100'],
        ], [
            'images.required' => 'Vui lòng chọn ảnh.',
            'images.max' => 'Tối đa 10 ảnh.',
            'images.*.image' => 'File phải là ảnh.',
            'images.*.mimes' => 'Định dạng ảnh không hợp lệ.',
            'images.*.max' => 'Kích thước mỗi ảnh không được vượt quá 5MB.',
        ]);

        try {
            $path = $request->input('path', 'uploads');
            $uploadedFiles = [];

            foreach ($request->file('images') as $file) {
                $filePath = $this->imageService->upload($file, $path);
                $uploadedFiles[] = [
                    'path' => $filePath,
                    'url' => $this->imageService->getUrl($filePath),
                ];
            }

            return response()->json([
                'success' => true,
                'message' => 'Tải ' . count($uploadedFiles) . ' ảnh lên thành công.',
                'data' => $uploadedFiles,
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Có lỗi xảy ra khi tải ảnh lên.',
                'error' => config('app.debug') ? $e->getMessage() : null,
            ], 500);
        }
    }

    /**
     * Delete image
     */
    public function delete(Request $request): JsonResponse
    {
        $request->validate([
            'path' => ['required', 'string', 'max:255'],
        ], [
            'path.required' => 'Đường dẫn ảnh là bắt buộc.',
        ]);

        try {
            $deleted = $this->imageService->delete($request->input('path'));

            if ($deleted) {
                return response()->json([
                    'success' => true,
                    'message' => 'Xóa ảnh thành công.',
                ]);
            }

            return response()->json([
                'success' => false,
                'message' => 'Không tìm thấy ảnh để xóa.',
            ], 404);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Có lỗi xảy ra khi xóa ảnh.',
                'error' => config('app.debug') ? $e->getMessage() : null,
            ], 500);
        }
    }
}
