<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\MenuItemRequest;
use App\Models\MenuItem;
use App\Services\AuditLogService;
use App\Services\GoogleTranslationService;
use Illuminate\Http\Request;

class MenuController extends Controller
{
    public function __construct(
        protected GoogleTranslationService $translationService,
        protected AuditLogService $auditLog
    ) {}

    /**
     * Display a listing of hierarchical menus.
     */
    public function index(Request $request)
    {
        $location = $request->get('location', 'header');

        $mainMenus = MenuItem::where('location', $location)
            ->parents()
            ->with(['children' => function ($q) {
                $q->orderBy('sort_order', 'asc');
            }])
            ->orderBy('sort_order', 'asc')
            ->get();

        $allParents = MenuItem::where('location', $location)
            ->parents()
            ->orderBy('sort_order', 'asc')
            ->get();

        $stats = [
            'total_main'   => MenuItem::where('location', $location)->parents()->count(),
            'total_sub'    => MenuItem::where('location', $location)->whereNotNull('parent_id')->count(),
            'total_active' => MenuItem::where('location', $location)->where('is_active', true)->count(),
        ];

        return view('admin.menus.index', compact('mainMenus', 'allParents', 'stats', 'location'));
    }

    /**
     * Show form to create a new menu item.
     */
    public function create(Request $request)
    {
        $location = $request->get('location', 'header');
        $preselectedParentId = $request->get('parent_id');

        $parentMenus = MenuItem::where('location', $location)
            ->parents()
            ->orderBy('sort_order', 'asc')
            ->get();

        // Compute next sort order
        $maxOrder = MenuItem::where('location', $location)
            ->when($preselectedParentId, fn($q) => $q->where('parent_id', $preselectedParentId), fn($q) => $q->whereNull('parent_id'))
            ->max('sort_order') ?? 0;

        return view('admin.menus.create', compact('parentMenus', 'location', 'preselectedParentId', 'maxOrder'));
    }

    /**
     * Store a newly created menu item.
     */
    public function store(MenuItemRequest $request)
    {
        $data = $request->validated();
        $data['is_active'] = $request->has('is_active');
        $data['sort_order'] = $data['sort_order'] ?? 0;

        // Auto translation if requested
        if ($request->boolean('auto_translate', true) && !empty($data['title_en'])) {
            $translations = $this->translationService->autoTranslateFields([
                'title' => $data['title_en']
            ]);
            foreach (['title_tet', 'title_pt', 'title_id'] as $col) {
                if (empty($data[$col]) && !empty($translations[$col])) {
                    $data[$col] = $translations[$col];
                }
            }
        }

        $menu = MenuItem::create($data);

        $typeDesc = $menu->parent_id ? "Submenu under parent #{$menu->parent_id}" : "Main Menu";
        $this->auditLog->log('create', 'menu_items', "Created {$typeDesc}: '{$menu->title_en}'", MenuItem::class, $menu->id, $data);

        return redirect()->route('admin.menus.index', ['location' => $menu->location])
            ->with('success', "Menu '{$menu->title_en}' created successfully as {$typeDesc}.");
    }

    /**
     * Show form to edit existing menu item.
     */
    public function edit(int $id)
    {
        $menu = MenuItem::with('children')->findOrFail($id);

        // Disallow selecting itself or any of its direct children as parent
        $excludedIds = array_merge([$menu->id], $menu->children->pluck('id')->toArray());

        $parentMenus = MenuItem::where('location', $menu->location)
            ->parents()
            ->whereNotIn('id', $excludedIds)
            ->orderBy('sort_order', 'asc')
            ->get();

        return view('admin.menus.edit', compact('menu', 'parentMenus'));
    }

    /**
     * Update existing menu item.
     */
    public function update(MenuItemRequest $request, int $id)
    {
        $menu = MenuItem::findOrFail($id);
        $data = $request->validated();
        $data['is_active'] = $request->has('is_active');
        $data['sort_order'] = $data['sort_order'] ?? 0;

        // Validate circular reference
        if (!empty($data['parent_id'])) {
            if ($data['parent_id'] == $menu->id) {
                return back()->withInput()->with('error', 'A menu item cannot be a parent of itself.');
            }
            if ($menu->children()->where('id', $data['parent_id'])->exists()) {
                return back()->withInput()->with('error', 'Cannot assign a child submenu as the parent of this menu.');
            }
        }

        // Auto translation if requested
        if ($request->boolean('auto_translate', false) && !empty($data['title_en'])) {
            $translations = $this->translationService->autoTranslateFields([
                'title' => $data['title_en']
            ]);
            foreach (['title_tet', 'title_pt', 'title_id'] as $col) {
                if (empty($data[$col]) && !empty($translations[$col])) {
                    $data[$col] = $translations[$col];
                }
            }
        }

        $oldData = $menu->toArray();
        $menu->update($data);

        $typeDesc = $menu->parent_id ? "Submenu" : "Main Menu";
        $this->auditLog->log('update', 'menu_items', "Updated {$typeDesc}: '{$menu->title_en}'", MenuItem::class, $menu->id, [
            'old' => $oldData,
            'new' => $data,
        ]);

        return redirect()->route('admin.menus.index', ['location' => $menu->location])
            ->with('success', "Menu '{$menu->title_en}' updated successfully.");
    }

    /**
     * Delete a menu item.
     */
    public function destroy(int $id)
    {
        $menu = MenuItem::withCount('children')->findOrFail($id);
        $title = $menu->title_en;
        $childCount = $menu->children_count;
        $location = $menu->location;

        $menu->delete();

        $this->auditLog->log('delete', 'menu_items', "Deleted menu '{$title}' and {$childCount} submenus", MenuItem::class, $id);

        $msg = "Menu '{$title}' deleted successfully.";
        if ($childCount > 0) {
            $msg .= " Along with {$childCount} child submenu(s).";
        }

        return redirect()->route('admin.menus.index', ['location' => $location])
            ->with('success', $msg);
    }

    /**
     * Fast reordering / hierarchy updating endpoint.
     */
    public function reorder(Request $request)
    {
        $request->validate([
            'items' => 'required|array',
            'items.*.id' => 'required|exists:menu_items,id',
            'items.*.sort_order' => 'required|integer',
            'items.*.parent_id' => 'nullable|exists:menu_items,id',
        ]);

        foreach ($request->input('items') as $itemData) {
            MenuItem::where('id', $itemData['id'])->update([
                'sort_order' => $itemData['sort_order'],
                'parent_id'  => $itemData['parent_id'] ?? null,
            ]);
        }

        return response()->json(['status' => 'success', 'message' => 'Menu order updated successfully.']);
    }
}
