<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Food;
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
            $editingFood = Food::find($request->input('edit'));
        }

        return view('admin.foods.create', compact('categories', 'recentFoods', 'editingFood'));
    }

    /**
     * Trang chỉnh sửa sản phẩm.
     */
    public function edit(Food $food): View
    {
        $food->load('options');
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
            'option_group' => ['nullable', 'string', 'max:80'],
            'option_name'  => ['required', 'string', 'max:120'],
            'extra_price'  => ['required', 'numeric', 'min:0'],
        ], [
            'option_name.required' => 'Vui lòng nhập tên tùy chọn / phụ kiện.',
            'extra_price.required' => 'Vui lòng nhập mức phụ thu (0 nếu miễn phí).',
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
        $validated = $request->validate([
            'food_id'     => ['nullable', 'exists:foods,id'],
            'name'        => ['required', 'string', 'max:150'],
            'category_id' => ['required', 'exists:categories,id'],
            'price'       => ['required', 'numeric', 'min:1000'],
            'sale_price'  => ['nullable', 'numeric', 'min:0', 'lt:price'],
            'food_status' => ['required', Rule::in(['available', 'out_of_stock', 'discontinued'])],
            'description' => ['nullable', 'string'],
            'image'       => ['nullable', 'image', 'max:5120'],
        ], [
            'name.required'        => 'Vui lòng nhập tên món bánh.',
            'name.max'             => 'Tên món bánh không được vượt quá 150 ký tự.',
            'category_id.required' => 'Vui lòng chọn danh mục.',
            'category_id.exists'   => 'Danh mục không tồn tại.',
            'price.required'       => 'Vui lòng nhập giá niêm yết.',
            'price.numeric'        => 'Giá niêm yết phải là số.',
            'price.min'            => 'Giá niêm yết tối thiểu 1.000đ.',
            'sale_price.lt'        => 'Giá khuyến mãi phải nhỏ hơn giá niêm yết.',
            'food_status.required' => 'Vui lòng chọn trạng thái phục vụ.',
            'image.image'          => 'Tập tin tải lên phải là hình ảnh.',
            'image.max'            => 'Ảnh không được vượt quá 5MB.',
        ]);

        if (!empty($validated['food_id'])) {
            $food = Food::findOrFail($validated['food_id']);
            return $this->update($request, $food);
        }

        $category = Category::findOrFail($validated['category_id']);

        // Sinh slug không trùng lặp
        $slug = Str::slug($validated['name']);
        if (Food::where('slug', $slug)->exists()) {
            $slug .= '-' . time();
        }

        // Xử lý lưu ảnh vào đúng thư mục nhóm bánh (ưu tiên ảnh đã căn chỉnh từ Popup)
        $imagePath = 'images/cakes/IMG_REMOVE/0c8367b272c977aa14fee33ef6012410-removebg-preview.png';
        if ($request->filled('cropped_image_data')) {
            $croppedPath = $this->storeCroppedBase64Image((string) $request->input('cropped_image_data'), $category);
            if ($croppedPath) {
                $imagePath = $croppedPath;
            }
        } elseif ($request->hasFile('image')) {
            $imagePath = $this->storeFoodImage($request->file('image'), $category);
        }

        Food::create([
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

        return redirect()->route('admin.foods.index')
            ->with('success', 'Đã thêm món bánh "' . $validated['name'] . '" vào thực đơn thành công!');
    }

    /**
     * Cập nhật món bánh.
     */
    public function update(Request $request, Food $food): RedirectResponse
    {
        $validated = $request->validate([
            'name'        => ['required', 'string', 'max:150'],
            'category_id' => ['required', 'exists:categories,id'],
            'price'       => ['required', 'numeric', 'min:1000'],
            'sale_price'  => ['nullable', 'numeric', 'min:0', 'lt:price'],
            'food_status' => ['required', Rule::in(['available', 'out_of_stock', 'discontinued'])],
            'description' => ['nullable', 'string'],
            'image'       => ['nullable', 'image', 'max:5120'],
        ], [
            'name.required'        => 'Vui lòng nhập tên món bánh.',
            'price.required'       => 'Vui lòng nhập giá niêm yết.',
            'sale_price.lt'        => 'Giá khuyến mãi phải nhỏ hơn giá niêm yết.',
            'food_status.required' => 'Vui lòng chọn trạng thái phục vụ.',
            'image.image'          => 'Tập tin tải lên phải là hình ảnh.',
            'image.max'            => 'Ảnh không được vượt quá 5MB.',
        ]);

        $category = Category::findOrFail($validated['category_id']);
        $imagePath = $food->image;

        if ($request->filled('cropped_image_data')) {
            $croppedPath = $this->storeCroppedBase64Image((string) $request->input('cropped_image_data'), $category);
            if ($croppedPath) {
                $imagePath = $croppedPath;
            }
        } elseif ($request->hasFile('image')) {
            // Xóa ảnh cũ nếu là file người dùng upload trước đó
            if ($food->image && !str_starts_with($food->image, 'images/cakes/IMG_REMOVE/') && File::exists(public_path($food->image))) {
                // Chỉ xóa nếu không phải ảnh gốc mặc định
                if (preg_match('/_\d+\./', $food->image) || preg_match('/\d{10,}_/', $food->image)) {
                    File::delete(public_path($food->image));
                }
            }

            $imagePath = $this->storeFoodImage($request->file('image'), $category);
        }

        $food->update([
            'category_id' => $validated['category_id'],
            'name'        => $validated['name'],
            'description' => $validated['description'] ?? $food->description,
            'image'       => $imagePath,
            'price'       => $validated['price'],
            'sale_price'  => !empty($validated['sale_price']) ? $validated['sale_price'] : null,
            'food_status' => $validated['food_status'],
        ]);

        return redirect()->route('admin.foods.index')
            ->with('success', 'Đã cập nhật thông tin món bánh "' . $food->name . '" thành công!');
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
