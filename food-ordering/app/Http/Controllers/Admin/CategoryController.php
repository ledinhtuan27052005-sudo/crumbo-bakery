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
     * Thêm danh mục bánh mới.
     */
    public function store(Request $request): RedirectResponse
    {
        $slug = $request->filled('slug')
            ? Str::slug($request->input('slug'))
            : Str::slug($request->input('name', ''));

        $request->merge(['slug' => $slug]);

        $validated = $request->validate([
            'name'        => ['required', 'string', 'max:120'],
            'slug'        => ['required', 'string', 'max:140', 'alpha_dash', 'unique:categories,slug'],
            'description' => ['nullable', 'string', 'max:500'],
            'sort_order'  => ['required', 'integer', 'min:0'],
            'status'      => ['required', Rule::in(['active', 'hidden'])],
        ], [
            'name.required'       => 'Vui lòng nhập tên danh mục bánh.',
            'name.max'            => 'Tên danh mục không được vượt quá 120 ký tự.',
            'slug.required'       => 'Vui lòng nhập tên danh mục hợp lệ để tạo slug.',
            'slug.unique'         => 'Đường dẫn tĩnh (slug) này đã tồn tại.',
            'slug.alpha_dash'     => 'Slug chỉ được chứa chữ cái, số và dấu gạch ngang.',
            'sort_order.required' => 'Vui lòng nhập thứ tự hiển thị.',
            'sort_order.integer'  => 'Thứ tự hiển thị phải là số nguyên.',
            'sort_order.min'      => 'Thứ tự hiển thị không được âm.',
            'status.required'     => 'Vui lòng chọn trạng thái hiển thị.',
        ]);

        Category::create($validated);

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
            'name'        => ['required', 'string', 'max:120'],
            'slug'        => ['required', 'string', 'max:140', 'alpha_dash', Rule::unique('categories', 'slug')->ignore($category->id)],
            'description' => ['nullable', 'string', 'max:500'],
            'sort_order'  => ['required', 'integer', 'min:0'],
            'status'      => ['required', Rule::in(['active', 'hidden'])],
        ], [
            'name.required'       => 'Vui lòng nhập tên danh mục bánh.',
            'slug.required'       => 'Vui lòng nhập tên danh mục hợp lệ để tạo slug.',
            'slug.unique'         => 'Đường dẫn tĩnh (slug) này đã được sử dụng.',
            'slug.alpha_dash'     => 'Slug chỉ được chứa chữ cái, số và dấu gạch ngang.',
            'sort_order.required' => 'Vui lòng nhập thứ tự hiển thị.',
            'status.required'     => 'Vui lòng chọn trạng thái hiển thị.',
        ]);

        $category->update($validated);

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

        return back()->with('success', 'Đã xóa danh mục "' . $name . '" thành công!');
    }
}
