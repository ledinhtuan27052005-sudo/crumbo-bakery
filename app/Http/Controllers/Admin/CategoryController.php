<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class CategoryController extends Controller
{
    /**
     * Danh sách danh mục trong hệ thống Admin.
     */
    public function index(Request $request): View
    {
        $this->reindexSortOrders();

        $categories = Category::withCount('foods')
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get();

        $editingCategory = null;
        if ($request->filled('edit')) {
            $editingCategory = Category::find($request->edit);
        }

        return view('admin.categories.index', compact('categories', 'editingCategory'));
    }

    /**
     * Đồng bộ lại toàn bộ thứ tự hiển thị (sort_order) liên tiếp từ 1..N (không bị nhảy số khi thêm/sửa/xóa).
     */
    private function reindexSortOrders(?int $movedCategoryId = null, ?int $desiredPosition = null): void
    {
        $categories = Category::orderBy('sort_order')
            ->orderBy('id')
            ->get();

        if ($movedCategoryId !== null && $desiredPosition !== null) {
            $moved = $categories->firstWhere('id', $movedCategoryId);
            if ($moved) {
                $others = $categories->reject(fn($c) => (int) $c->id === (int) $movedCategoryId)->values();
                $targetIndex = max(0, min($others->count(), $desiredPosition - 1));
                $others->splice($targetIndex, 0, [$moved]);
                $categories = $others;
            }
        }

        foreach ($categories->values() as $idx => $cat) {
            $expectedOrder = $idx + 1;
            if ((int) $cat->sort_order !== $expectedOrder) {
                $cat->update(['sort_order' => $expectedOrder]);
            }
        }
    }

    /**
     * Thêm danh mục bánh mới.
     */
    public function store(Request $request): RedirectResponse
    {
        $slug = $request->filled('slug')
            ? Str::slug($request->input('slug'))
            : Str::slug($request->input('name', ''));

        $request->merge(['slug' => $slug]);

        $validated = $request->validate([
            'name'        => ['required', 'string', 'max:120', 'unique:categories,name'],
            'slug'        => ['required', 'string', 'max:140', 'alpha_dash', 'unique:categories,slug'],
            'description' => ['nullable', 'string', 'max:500'],
            'sort_order'  => ['required', 'integer', 'min:0'],
            'status'      => ['required', Rule::in(['active', 'hidden'])],
        ], [
            'name.required'       => 'Vui lòng nhập tên danh mục bánh.',
            'name.unique'         => 'Tên danh mục bánh này đã tồn tại.',
            'name.max'            => 'Tên danh mục không được vượt quá 120 ký tự.',
            'slug.required'       => 'Vui lòng nhập tên danh mục hợp lệ để tạo slug.',
            'slug.unique'         => 'Đường dẫn tĩnh (slug) này đã tồn tại.',
            'slug.alpha_dash'     => 'Slug chỉ được chứa chữ cái, số và dấu gạch ngang.',
            'sort_order.required' => 'Vui lòng nhập thứ tự hiển thị.',
            'sort_order.integer'  => 'Thứ tự hiển thị phải là số nguyên.',
            'sort_order.min'      => 'Thứ tự hiển thị không được âm.',
            'status.required'     => 'Vui lòng chọn trạng thái hiển thị.',
        ]);

        $category = Category::create($validated);
        $this->reindexSortOrders($category->id, max(1, (int) $validated['sort_order']));

        return redirect()->route('admin.categories.index')
            ->with('success', 'Đã thêm danh mục bánh "' . $validated['name'] . '" thành công!');
    }

    /**
     * Cập nhật danh mục bánh.
     */
    public function update(Request $request, Category $category): RedirectResponse
    {
        $slug = $request->filled('slug')
            ? Str::slug($request->input('slug'))
            : Str::slug($request->input('name', ''));

        $request->merge(['slug' => $slug]);

        $validated = $request->validate([
            'name'        => ['required', 'string', 'max:120', Rule::unique('categories', 'name')->ignore($category->id)],
            'slug'        => ['required', 'string', 'max:140', 'alpha_dash', Rule::unique('categories', 'slug')->ignore($category->id)],
            'description' => ['nullable', 'string', 'max:500'],
            'sort_order'  => ['required', 'integer', 'min:0'],
            'status'      => ['required', Rule::in(['active', 'hidden'])],
        ], [
            'name.required'       => 'Vui lòng nhập tên danh mục bánh.',
            'name.unique'         => 'Tên danh mục bánh này đã tồn tại.',
            'slug.required'       => 'Vui lòng nhập tên danh mục hợp lệ để tạo slug.',
            'slug.unique'         => 'Đường dẫn tĩnh (slug) này đã được sử dụng.',
            'slug.alpha_dash'     => 'Slug chỉ được chứa chữ cái, số và dấu gạch ngang.',
            'sort_order.required' => 'Vui lòng nhập thứ tự hiển thị.',
            'sort_order.integer'  => 'Thứ tự hiển thị phải là số nguyên.',
            'sort_order.min'      => 'Thứ tự hiển thị phải lớn hơn hoặc bằng 0.',
            'status.required'     => 'Vui lòng chọn trạng thái hiển thị.',
        ]);

        $category->update($validated);
        $this->reindexSortOrders($category->id, max(1, (int) $validated['sort_order']));

        return redirect()->route('admin.categories.index')
            ->with('success', 'Đã cập nhật danh mục "' . $category->name . '" thành công!');
    }

    /**
     * Xóa danh mục nếu không còn bánh (ràng buộc khóa ngoại an toàn).
     */
    public function destroy(Category $category): RedirectResponse
    {
        if ($category->foods()->exists()) {
            return back()->with('error', 'Không thể xóa danh mục "' . $category->name . '" vì vẫn còn ' . $category->foods()->count() . ' món bánh thuộc danh mục này!');
        }

        $name = $category->name;
        $category->delete();
        $this->reindexSortOrders();

        return back()->with('success', 'Đã xóa danh mục "' . $name . '" thành công!');
    }
}
