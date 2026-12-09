<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Food;
use App\Models\FoodImage;
use App\Models\FoodOption;
use App\Models\OrderItem;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class FoodController extends Controller
{
    /**
     * Danh sách sản phẩm trong hệ thống Admin.
     */
    public function index(Request $request): View
    {
        $query = Food::with('category')->orderByDesc('id');

        if ($request->filled('keyword')) {
            $kw = trim((string) $request->input('keyword'));
            $query->where(function ($q) use ($kw) {
                $q->where('name', 'like', '%' . $kw . '%')
                  ->orWhere('description', 'like', '%' . $kw . '%');
            });
        }

        if ($request->filled('category_id')) {
            $query->where('category_id', $request->input('category_id'));
        }

        if ($request->filled('food_status')) {
            $query->where('food_status', $request->input('food_status'));
        }

        $foods = $query->get();
        $categories = Category::withCount('foods')->orderBy('sort_order')->orderBy('id')->get();

        return view('admin.foods.index', compact('foods', 'categories'));
    }

    /**
     * Trang riêng: Thêm hàng hóa / sản phẩm mới vào Menu.
     */
    public function create(Request $request): View
    {
        $categories = Category::withCount('foods')->orderBy('sort_order')->orderBy('id')->get();
        $recentFoods = Food::with('category')->orderByDesc('id')->take(5)->get();

        $editingFood = null;
        if ($request->filled('edit')) {
            $editingFood = Food::with(['options', 'images' => fn($q) => $q->orderBy('sort_order')->orderBy('id')])
                ->find($request->input('edit'));
        }

        return view('admin.foods.create', compact('categories', 'recentFoods', 'editingFood'));
    }

    /**
     * Trang chỉnh sửa sản phẩm.
     */
    public function edit(Food $food): View
    {
        $food->load(['options', 'images' => fn($q) => $q->orderBy('sort_order')->orderBy('id')]);
        $categories = Category::withCount('foods')->orderBy('sort_order')->orderBy('id')->get();
        $recentFoods = Food::with('category')->orderByDesc('id')->take(5)->get();
        $editingFood = $food;

        return view('admin.foods.create', compact('categories', 'recentFoods', 'editingFood'));
    }

    /**
     * Thêm tùy chọn Kích cỡ / Phụ kiện bánh (food_options).
     */
    public function storeOption(Request $request, Food $food): RedirectResponse
    {
        $validated = $request->validate([
            'option_group' => ['nullable', 'string', 'max:60'],
            'option_name'  => ['required', 'string', 'max:100'],
            'extra_price'  => ['required', 'numeric', 'min:0', 'max:999999999'],
        ], [
            'option_group.max'     => 'Nhóm tùy chọn không được vượt quá 60 ký tự.',
            'option_name.required' => 'Vui lòng nhập tên tùy chọn / phụ kiện.',
            'option_name.max'      => 'Tên tùy chọn / phụ kiện không được vượt quá 100 ký tự.',
            'extra_price.required' => 'Vui lòng nhập mức phụ thu (0 nếu miễn phí).',
            'extra_price.numeric'  => 'Mức phụ thu phải là số hợp lệ.',
            'extra_price.min'      => 'Mức phụ thu phải lớn hơn hoặc bằng 0.',
            'extra_price.max'      => 'Mức phụ thu không được vượt quá 999.999.999đ.',
        ]);

        FoodOption::create([
            'food_id'      => $food->id,
            'option_group' => $validated['option_group'] ?: 'Phụ kiện & Kích cỡ',
            'option_name'  => $validated['option_name'],
            'extra_price'  => $validated['extra_price'],
        ]);

        return back()->with('success', 'Đã thêm tùy chọn "' . $validated['option_name'] . '" cho món ' . $food->name . '!');
    }

    /**
     * Xóa tùy chọn Kích cỡ / Phụ kiện bánh.
     */
    public function destroyOption(FoodOption $option): RedirectResponse
    {
        $name = $option->option_name;
        $option->delete();

        return back()->with('success', 'Đã xóa tùy chọn "' . $name . '"!');
    }

    /**
     * Thêm mới hoặc cập nhật món bánh qua form.
     */
    public function store(Request $request): RedirectResponse
    {
        $editingId = $request->filled('food_id') ? (int) $request->input('food_id') : null;
        $validated = $request->validate([
            'food_id'     => ['nullable', 'exists:foods,id'],
            'name'        => ['required', 'string', 'max:150', $editingId ? Rule::unique('foods', 'name')->ignore($editingId) : Rule::unique('foods', 'name')],
            'category_id' => ['required', 'exists:categories,id'],
            'price'          => ['required', 'regex:/^[1-9][0-9]*$/', 'integer', 'min:1', 'max:999999999'],
            'sale_price'     => ['nullable', 'regex:/^[1-9][0-9]*$/', 'integer', 'min:1', 'max:999999999', 'lt:price'],
            'food_status'    => ['required', Rule::in(['available', 'out_of_stock', 'discontinued'])],
            'description'    => ['nullable', 'string'],
            'image'          => ['nullable', 'image', 'max:5120'],
            'upload_files'   => ['nullable', 'array', 'max:3'],
            'upload_files.*' => ['nullable', 'image', 'max:5120'],
            'gallery_slots'  => ['nullable', 'array', 'max:3'],
        ], [
            'name.required'        => 'Vui lòng nhập tên món bánh.',
            'name.unique'          => 'Tên món bánh này đã tồn tại trong thực đơn.',
            'name.max'             => 'Tên món bánh không được vượt quá 150 ký tự.',
            'category_id.required' => 'Vui lòng chọn danh mục.',
            'category_id.exists'   => 'Danh mục không tồn tại.',
            'price.required'       => 'Vui lòng nhập giá niêm yết.',
            'price.regex'          => 'Giá niêm yết chỉ được nhập số nguyên dương (không chứa dấu âm hoặc ký tự đặc biệt).',
            'price.integer'        => 'Giá niêm yết phải là số nguyên dương hợp lệ (tối đa 999.999.999đ).',
            'price.min'            => 'Giá niêm yết phải là số dương lớn hơn 0.',
            'price.max'            => 'Giá niêm yết không được vượt quá 999.999.999đ.',
            'sale_price.regex'     => 'Giá khuyến mãi chỉ được nhập số nguyên dương (không chứa dấu âm hoặc ký tự đặc biệt).',
            'sale_price.integer'   => 'Giá khuyến mãi phải là số nguyên dương hợp lệ (tối đa 999.999.999đ).',
            'sale_price.min'       => 'Giá khuyến mãi phải là số dương lớn hơn 0.',
            'sale_price.max'       => 'Giá khuyến mãi không được vượt quá 999.999.999đ.',
            'sale_price.lt'        => 'Giá khuyến mãi phải nhỏ hơn giá niêm yết.',
            'food_status.required' => 'Vui lòng chọn trạng thái phục vụ.',
            'image.image'          => 'Tập tin tải lên phải là hình ảnh.',
            'image.max'            => 'Ảnh không được vượt quá 5MB.',
            'upload_files.max'     => 'Chỉ được tải lên tối đa 3 ảnh cho mỗi sản phẩm.',
            'upload_files.*.image' => 'Tất cả tập tin tải lên phải là hình ảnh hợp lệ.',
            'upload_files.*.max'   => 'Mỗi ảnh tải lên không được vượt quá 5MB.',
            'gallery_slots.max'    => 'Mỗi sản phẩm chỉ được tối đa 3 hình ảnh.',
        ]);

        if (!empty($validated['food_id'])) {
            $food = Food::findOrFail($validated['food_id']);
            return $this->update($request, $food);
        }

        $category = Category::findOrFail($validated['category_id']);

        // Sinh slug không trùng lặp
        $slug = Str::slug($validated['name']);
        if ($slug === '') {
            return back()->withInput()->withErrors([
                'name' => 'Tên món bánh phải chứa ít nhất một chữ cái hoặc chữ số hợp lệ để tạo đường dẫn.',
            ]);
        }
        if (Food::where('slug', $slug)->exists()) {
            $slug .= '-' . time();
        }

        // Xử lý tối đa 3 hình ảnh (1 ảnh chính + tối đa 2 ảnh phụ trong food_images)
        $resolvedImages = $this->resolveGalleryImages($request, $category);
        $imagePath = $resolvedImages[0] ?? 'images/cakes/IMG_REMOVE/0c8367b272c977aa14fee33ef6012410-removebg-preview.png';

        $food = Food::create([
            'category_id' => $validated['category_id'],
            'name'        => $validated['name'],
            'slug'        => $slug,
            'description' => $validated['description'] ?? 'Bánh ngọt thủ công nướng mới mỗi ngày tại CRUMBO Patisserie.',
            'image'       => $imagePath,
            'price'       => $validated['price'],
            'sale_price'  => !empty($validated['sale_price']) ? $validated['sale_price'] : null,
            'food_status' => $validated['food_status'],
            'is_featured' => $request->boolean('is_featured', false),
        ]);

        $extraImages = array_slice($resolvedImages, 1, 2);
        foreach ($extraImages as $idx => $extraPath) {
            FoodImage::create([
                'food_id'    => $food->id,
                'image_path' => $extraPath,
                'sort_order' => $idx + 1,
            ]);
        }

        return redirect()->route('admin.foods.index')
            ->with('success', 'Đã thêm món bánh "' . $validated['name'] . '" vào thực đơn thành công!');
    }

    /**
     * Cập nhật món bánh.
     */
    public function update(Request $request, Food $food): RedirectResponse
    {
        $validated = $request->validate([
            'name'           => ['required', 'string', 'max:150', Rule::unique('foods', 'name')->ignore($food->id)],
            'category_id'    => ['required', 'exists:categories,id'],
            'price'          => ['required', 'regex:/^[1-9][0-9]*$/', 'integer', 'min:1', 'max:999999999'],
            'sale_price'     => ['nullable', 'regex:/^[1-9][0-9]*$/', 'integer', 'min:1', 'max:999999999', 'lt:price'],
            'food_status'    => ['required', Rule::in(['available', 'out_of_stock', 'discontinued'])],
            'description'    => ['nullable', 'string'],
            'image'          => ['nullable', 'image', 'max:5120'],
            'upload_files'   => ['nullable', 'array', 'max:3'],
            'upload_files.*' => ['nullable', 'image', 'max:5120'],
            'gallery_slots'  => ['nullable', 'array', 'max:3'],
        ], [
            'name.required'        => 'Vui lòng nhập tên món bánh.',
            'name.unique'          => 'Tên món bánh này đã tồn tại trong thực đơn.',
            'price.required'       => 'Vui lòng nhập giá niêm yết.',
            'price.regex'          => 'Giá niêm yết chỉ được nhập số nguyên dương (không chứa dấu âm hoặc ký tự đặc biệt).',
            'price.integer'        => 'Giá niêm yết phải là số nguyên dương hợp lệ (tối đa 999.999.999đ).',
            'price.min'            => 'Giá niêm yết phải là số dương lớn hơn 0.',
            'price.max'            => 'Giá niêm yết không được vượt quá 999.999.999đ.',
            'sale_price.regex'     => 'Giá khuyến mãi chỉ được nhập số nguyên dương (không chứa dấu âm hoặc ký tự đặc biệt).',
            'sale_price.integer'   => 'Giá khuyến mãi phải là số nguyên dương hợp lệ (tối đa 999.999.999đ).',
            'sale_price.min'       => 'Giá khuyến mãi phải là số dương lớn hơn 0.',
            'sale_price.max'       => 'Giá khuyến mãi không được vượt quá 999.999.999đ.',
            'sale_price.lt'        => 'Giá khuyến mãi phải nhỏ hơn giá niêm yết.',
            'food_status.required' => 'Vui lòng chọn trạng thái phục vụ.',
            'image.image'          => 'Tập tin tải lên phải là hình ảnh.',
            'image.max'            => 'Ảnh không được vượt quá 5MB.',
            'upload_files.max'     => 'Chỉ được tải lên tối đa 3 ảnh cho mỗi sản phẩm.',
            'upload_files.*.image' => 'Tất cả tập tin tải lên phải là hình ảnh hợp lệ.',
            'upload_files.*.max'   => 'Mỗi ảnh tải lên không được vượt quá 5MB.',
            'gallery_slots.max'    => 'Mỗi sản phẩm chỉ được tối đa 3 hình ảnh.',
        ]);

        $category = Category::findOrFail($validated['category_id']);
        $imagePath = $food->image;

        if ($request->has('gallery_submitted')) {
            $resolvedImages = $this->resolveGalleryImages($request, $category, $food);
            if (!empty($resolvedImages)) {
                $imagePath = $resolvedImages[0];
                $extraImages = array_slice($resolvedImages, 1, 2);
                $food->images()->delete();
                foreach ($extraImages as $idx => $extraPath) {
                    FoodImage::create([
                        'food_id'    => $food->id,
                        'image_path' => $extraPath,
                        'sort_order' => $idx + 1,
                    ]);
                }
            }
        } else {
            if ($request->filled('cropped_image_data')) {
                $croppedPath = $this->storeCroppedBase64Image((string) $request->input('cropped_image_data'), $category);
                if ($croppedPath) {
                    $imagePath = $croppedPath;
                }
            } elseif ($request->hasFile('image')) {
                if ($food->image && !str_starts_with($food->image, 'images/cakes/IMG_REMOVE/') && File::exists(public_path($food->image))) {
                    if (preg_match('/_\d+\./', $food->image) || preg_match('/\d{10,}_/', $food->image)) {
                        File::delete(public_path($food->image));
                    }
                }
                $imagePath = $this->storeFoodImage($request->file('image'), $category);
            }
        }

        $food->update([
            'category_id' => $validated['category_id'],
            'name'        => $validated['name'],
            'description' => $validated['description'] ?? $food->description,
            'image'       => $imagePath,
            'price'       => $validated['price'],
            'sale_price'  => !empty($validated['sale_price']) ? $validated['sale_price'] : null,
            'food_status' => $validated['food_status'],
            'is_featured' => $request->boolean('is_featured', false),
        ]);

        return redirect()->route('admin.foods.index')
            ->with('success', 'Đã cập nhật thông tin món bánh "' . $food->name . '" thành công!');
    }

    /**
     * Giải mã danh sách tối đa 3 hình ảnh từ form (hỗ trợ ảnh cắt/tách nền base64, file upload và ảnh cũ giữ nguyên).
     *
     * @return array<int, string>
     */
    private function resolveGalleryImages(Request $request, Category $category, ?Food $existingFood = null): array
    {
        $slots = $request->input('gallery_slots', []);
        $uploadedFiles = $request->file('upload_files', []);
        if (!is_array($uploadedFiles)) {
            $uploadedFiles = [];
        }

        $allowedExistingPaths = [];
        if ($existingFood) {
            if ($existingFood->image) {
                $allowedExistingPaths[] = $existingFood->image;
            }
            foreach ($existingFood->images as $exImg) {
                $allowedExistingPaths[] = $exImg->image_path;
            }
        }

        $resolved = [];
        if (is_array($slots) && count($slots) > 0) {
            foreach (array_slice($slots, 0, 3) as $slot) {
                if (!is_array($slot)) {
                    continue;
                }
                $mode = (string) ($slot['mode'] ?? '');
                if ($mode === 'cropped' && !empty($slot['data'])) {
                    $saved = $this->storeCroppedBase64Image((string) $slot['data'], $category);
                    if ($saved) {
                        $resolved[] = $saved;
                    }
                } elseif ($mode === 'upload' && isset($slot['file_index'])) {
                    $fileIdx = (int) $slot['file_index'];
                    if (isset($uploadedFiles[$fileIdx]) && $uploadedFiles[$fileIdx] instanceof UploadedFile) {
                        $resolved[] = $this->storeFoodImage($uploadedFiles[$fileIdx], $category);
                    }
                } elseif ($mode === 'existing' && !empty($slot['path'])) {
                    $path = (string) $slot['path'];
                    if (in_array($path, $allowedExistingPaths, true)) {
                        $resolved[] = $path;
                    }
                }
            }
        }

        // Dự phòng tương thích ngược nếu form cũ gửi trực tiếp cropped_image_data / image
        if (empty($resolved)) {
            if ($request->filled('cropped_image_data')) {
                $croppedPath = $this->storeCroppedBase64Image((string) $request->input('cropped_image_data'), $category);
                if ($croppedPath) {
                    $resolved[] = $croppedPath;
                }
            } elseif ($request->hasFile('image')) {
                $resolved[] = $this->storeFoodImage($request->file('image'), $category);
            } elseif (!empty($uploadedFiles)) {
                foreach (array_slice($uploadedFiles, 0, 3) as $file) {
                    if ($file instanceof UploadedFile) {
                        $resolved[] = $this->storeFoodImage($file, $category);
                    }
                }
            }
        }

        return array_slice($resolved, 0, 3);
    }

    /**
     * Xác định thư mục lưu ảnh theo danh mục bánh (tự động hóa linh hoạt).
     */
    private function getCategoryFolder(Category $category): string
    {
        $folders = [
            'banh-sinh-nhat'     => 'BANH_SINH_NHAT',
            'banh-cat-mieng'     => 'BANH_CAT_MIENG',
            'banh-tart'          => 'BANH_TART',
            'banh-tren-dia'      => 'DIA',
            'banh-dac-biet'      => 'BANH_DAC_BIET',
            'banh-croissant'     => 'BANH_COSSOR',
            'banh-new-york-roll' => 'BANH_TRON',
            'banh-macaron'       => 'BANH_MACARON',
        ];

        // Nếu có trong danh mục cố định thì lấy, nếu danh mục mới tạo thì chuyển slug thành VIET_HOA
        return $folders[$category->slug] ?? strtoupper(str_replace('-', '_', $category->slug));
    }

    /**
     * Lưu ảnh vào đúng thư mục nhóm bánh, chuẩn hóa tên file và tránh ghi đè.
     */
    private function storeFoodImage(UploadedFile $file, Category $category): string
    {
        $folderName = $this->getCategoryFolder($category);
        $directory = public_path('images/cakes/' . $folderName);

        File::ensureDirectoryExists($directory);

        $originalName = pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME);
        $originalName = preg_replace('/[^\pL\pN._-]+/u', '_', $originalName);
        $originalName = trim((string) $originalName, '._-');

        if (empty($originalName)) {
            $originalName = 'cake_' . time();
        }

        $extension = strtolower($file->getClientOriginalExtension());
        $filename = $originalName . '.' . $extension;

        $counter = 1;
        while (File::exists($directory . DIRECTORY_SEPARATOR . $filename)) {
            $filename = $originalName . '_' . $counter . '.' . $extension;
            $counter++;
        }

        $file->move($directory, $filename);

        return 'images/cakes/' . $folderName . '/' . $filename;
    }

    /**
     * Lưu ảnh Base64 đã căn chỉnh từ Popup Chỉnh vị trí hình ảnh.
     */
    private function storeCroppedBase64Image(string $base64Data, Category $category): ?string
    {
        if (!preg_match('/^data:image\/(png|jpeg|jpg|webp);base64,(.+)$/s', $base64Data, $matches)) {
            return null;
        }

        $ext = $matches[1] === 'jpeg' ? 'jpg' : strtolower($matches[1]);
        $binary = base64_decode($matches[2], true);
        if ($binary === false || strlen($binary) === 0) {
            return null;
        }

        $folderName = $this->getCategoryFolder($category);
        $directory = public_path('images/cakes/' . $folderName);
        File::ensureDirectoryExists($directory);

        $filename = 'cropped_' . time() . '_' . Str::random(6) . '.' . $ext;
        File::put($directory . DIRECTORY_SEPARATOR . $filename, $binary);

        return 'images/cakes/' . $folderName . '/' . $filename;
    }

    /**
     * Đổi nhanh trạng thái phục vụ (3 mức).
     */
    public function updateStatus(Request $request, Food $food): RedirectResponse
    {
        $validated = $request->validate([
            'food_status' => ['required', Rule::in(['available', 'out_of_stock', 'discontinued'])],
        ]);

        $food->update(['food_status' => $validated['food_status']]);

        $labels = [
            'available'    => '🟢 Đang bán',
            'out_of_stock' => '🟡 Tạm hết hàng',
            'discontinued' => '🔴 Ngừng bán',
        ];
        $statusLabel = $labels[$validated['food_status']] ?? $validated['food_status'];

        return back()->with('success', 'Đã chuyển trạng thái món "' . $food->name . '" sang: ' . $statusLabel);
    }

    /**
     * Xóa món bánh (kiểm tra đơn hàng để bảo toàn lịch sử hóa đơn).
     */
    public function destroy(Food $food): RedirectResponse
    {
        if (OrderItem::where('food_id', $food->id)->exists()) {
            $food->update(['food_status' => 'discontinued']);
            return back()->with('error', 'Món bánh "' . $food->name . '" đã có trong lịch sử đơn hàng nên hệ thống tự động chuyển sang trạng thái "Ngừng bán" để bảo toàn dữ liệu hóa đơn.');
        }

        $name = $food->name;
        $food->delete();

        return back()->with('success', 'Đã xóa món bánh "' . $name . '" khỏi thực đơn!');
    }
}
