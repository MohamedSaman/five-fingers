<?php

namespace App\Livewire\Production\Admin;

use App\Models\MasterMold;
use App\Models\ProductionProduct;
use Illuminate\Support\Facades\DB;
use Livewire\Component;
use Livewire\WithPagination;

class MasterMoldList extends Component
{
    use WithPagination;

    // Filters
    public $search = '';
    public $statusFilter = '';
    public $typeFilter = '';
    public $cavityFilter = '';

    // Modals
    public $showMoldModal = false;
    public $showLinkModal = false;
    public $showDossierModal = false;

    // Mold Form
    public $moldId = null;
    public $mold_code = '';
    public $name = '';
    public $category = 'Ring';
    public $mold_type = 'Natural Rubber';
    public $cavity_count = 1;
    public $shelf_location = 'Vault Cabinet A · Drawer 01';
    public $rubber_hardness = 'Gold Label 38-40 Duro';
    public $shrinkage_rate = 2.20;
    public $status = 'active';
    public $notes = '';
    public $link_product_ids = [];

    // Link Design Quick Action
    public $targetMoldId = null;
    public $targetMold = null;
    public $selectedProductIdToAdd = '';

    // Dossier Viewer
    public $dossierMold = null;

    protected $paginationTheme = 'bootstrap';

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function updatingStatusFilter()
    {
        $this->resetPage();
    }

    public function updatingTypeFilter()
    {
        $this->resetPage();
    }

    public function updatingCavityFilter()
    {
        $this->resetPage();
    }

    public function openCreateModal()
    {
        $this->resetErrorBag();
        $this->moldId = null;
        $nextId = (MasterMold::max('id') ?? 0) + 1;
        $this->mold_code = 'MOLD-' . date('Y') . '-' . str_pad($nextId, 3, '0', STR_PAD_LEFT);
        $this->name = '';
        $this->category = 'Ring';
        $this->mold_type = 'Natural Rubber';
        $this->cavity_count = 1;
        $this->shelf_location = 'Vault Cabinet A · Drawer 01';
        $this->rubber_hardness = 'Gold Label 38-40 Duro';
        $this->shrinkage_rate = 2.20;
        $this->status = 'active';
        $this->notes = '';
        $this->link_product_ids = [];

        $this->showMoldModal = true;
    }

    public function editMold($id)
    {
        $this->resetErrorBag();
        $mold = MasterMold::with('products')->findOrFail($id);
        $this->moldId = $mold->id;
        $this->mold_code = $mold->mold_code;
        $this->name = $mold->name;
        $this->category = $mold->category;
        $this->mold_type = $mold->mold_type;
        $this->cavity_count = $mold->cavity_count;
        $this->shelf_location = $mold->shelf_location ?? '';
        $this->rubber_hardness = $mold->rubber_hardness ?? '';
        $this->shrinkage_rate = (float) $mold->shrinkage_rate;
        $this->status = $mold->status;
        $this->notes = $mold->notes ?? '';
        $this->link_product_ids = $mold->products->pluck('id')->map(fn ($v) => (string) $v)->toArray();

        $this->showMoldModal = true;
    }

    public function saveMold()
    {
        $this->validate([
            'mold_code' => 'required|string|max:50|unique:master_molds,mold_code,' . ($this->moldId ?: 'NULL'),
            'name' => 'required|string|max:255',
            'category' => 'required|string',
            'mold_type' => 'required|string',
            'cavity_count' => 'required|integer|min:1',
            'shelf_location' => 'nullable|string|max:100',
            'shrinkage_rate' => 'nullable|numeric|min:0|max:10',
            'status' => 'required|string|in:active,in_use,maintenance,archived',
        ]);

        DB::transaction(function () {
            if ($this->moldId) {
                $mold = MasterMold::findOrFail($this->moldId);
                $mold->update([
                    'mold_code' => $this->mold_code,
                    'name' => $this->name,
                    'category' => $this->category,
                    'mold_type' => $this->mold_type,
                    'cavity_count' => max(1, (int) $this->cavity_count),
                    'shelf_location' => $this->shelf_location,
                    'rubber_hardness' => $this->rubber_hardness,
                    'shrinkage_rate' => $this->shrinkage_rate ?: 2.20,
                    'status' => $this->status,
                    'notes' => $this->notes,
                ]);

                // Unlink designs that were unchecked
                ProductionProduct::where('master_mold_id', $mold->id)
                    ->whereNotIn('id', $this->link_product_ids)
                    ->update(['master_mold_id' => null, 'mold_id' => null]);

                // Link newly checked designs
                if (!empty($this->link_product_ids)) {
                    ProductionProduct::whereIn('id', $this->link_product_ids)
                        ->update(['master_mold_id' => $mold->id, 'mold_id' => $mold->mold_code]);
                }

                $this->dispatch('toast', type: 'success', message: "Master mold {$mold->mold_code} updated successfully.");
            } else {
                $mold = MasterMold::create([
                    'mold_code' => $this->mold_code,
                    'name' => $this->name,
                    'category' => $this->category,
                    'mold_type' => $this->mold_type,
                    'cavity_count' => max(1, (int) $this->cavity_count),
                    'shelf_location' => $this->shelf_location,
                    'rubber_hardness' => $this->rubber_hardness,
                    'shrinkage_rate' => $this->shrinkage_rate ?: 2.20,
                    'status' => $this->status,
                    'notes' => $this->notes,
                    'created_by' => auth()->id(),
                ]);

                if (!empty($this->link_product_ids)) {
                    ProductionProduct::whereIn('id', $this->link_product_ids)
                        ->update(['master_mold_id' => $mold->id, 'mold_id' => $mold->mold_code]);
                }

                $this->dispatch('toast', type: 'success', message: "New master mold {$mold->mold_code} registered in vault.");
            }
        });

        $this->showMoldModal = false;
    }

    public function deleteMold($id)
    {
        $mold = MasterMold::findOrFail($id);
        ProductionProduct::where('master_mold_id', $mold->id)->update(['master_mold_id' => null, 'mold_id' => null]);
        $mold->delete();
        $this->dispatch('toast', type: 'info', message: "Master mold removed from registry.");
    }

    public function openLinkModal($moldId)
    {
        $this->targetMoldId = $moldId;
        $this->targetMold = MasterMold::with('products')->findOrFail($moldId);
        $this->selectedProductIdToAdd = '';
        $this->showLinkModal = true;
    }

    public function linkProductToMold()
    {
        if (empty($this->selectedProductIdToAdd)) {
            $this->addError('selectedProductIdToAdd', 'Please select a design to link.');
            return;
        }

        $mold = MasterMold::findOrFail($this->targetMoldId);
        $product = ProductionProduct::findOrFail($this->selectedProductIdToAdd);

        $product->update([
            'master_mold_id' => $mold->id,
            'mold_id' => $mold->mold_code,
            'is_master_piece_required' => true,
            'mold_source' => 'existing',
        ]);

        // Auto-increase cavity count if attached designs exceed current count
        $designCount = $mold->products()->count();
        if ($designCount > $mold->cavity_count) {
            $mold->update(['cavity_count' => $designCount]);
        }

        $this->showLinkModal = false;
        $this->dispatch('toast', type: 'success', message: "Design {$product->sku} attached to mold {$mold->mold_code}.");
    }

    public function unlinkProductFromMold($productId)
    {
        $product = ProductionProduct::findOrFail($productId);
        $moldId = $product->master_mold_id;
        $product->update([
            'master_mold_id' => null,
            'mold_id' => null,
        ]);

        if ($this->showDossierModal && $this->dossierMold && $this->dossierMold->id === $moldId) {
            $this->dossierMold = MasterMold::with('products')->find($moldId);
        }

        $this->dispatch('toast', type: 'info', message: "Design unlinked from master mold.");
    }

    public function viewDossier($id)
    {
        $this->dossierMold = MasterMold::with(['products.stages', 'creator'])->findOrFail($id);
        $this->showDossierModal = true;
    }

    public function closeModal()
    {
        $this->showMoldModal = false;
        $this->showLinkModal = false;
        $this->showDossierModal = false;
    }

    public function render()
    {
        $query = MasterMold::with(['products']);

        if (!empty($this->search)) {
            $query->where(function ($q) {
                $q->where('mold_code', 'like', '%' . $this->search . '%')
                  ->orWhere('name', 'like', '%' . $this->search . '%')
                  ->orWhere('shelf_location', 'like', '%' . $this->search . '%')
                  ->orWhereHas('products', function ($pq) {
                      $pq->where('sku', 'like', '%' . $this->search . '%')
                         ->orWhere('title', 'like', '%' . $this->search . '%');
                  });
            });
        }

        if (!empty($this->statusFilter)) {
            $query->where('status', $this->statusFilter);
        }

        if (!empty($this->typeFilter)) {
            $query->where('mold_type', $this->typeFilter);
        }

        if ($this->cavityFilter === 'single') {
            $query->where('cavity_count', '<=', 1);
        } elseif ($this->cavityFilter === 'multi') {
            $query->where('cavity_count', '>', 1);
        }

        $molds = $query->orderBy('id', 'desc')->paginate(12);

        // Stats
        $totalMolds = MasterMold::count();
        $activeMolds = MasterMold::where('status', 'active')->count();
        $multiCavityMolds = MasterMold::where('cavity_count', '>', 1)->count();
        $totalLinkedDesigns = ProductionProduct::whereNotNull('master_mold_id')->count();

        // Available products for linking modal
        $unlinkedProducts = ProductionProduct::whereNull('master_mold_id')
            ->orderBy('id', 'desc')
            ->get(['id', 'sku', 'title', 'category', 'metal_type']);

        $allProducts = ProductionProduct::orderBy('id', 'desc')->get(['id', 'sku', 'title', 'category']);

        return view('livewire.production.admin.master-molds', [
            'molds' => $molds,
            'totalMolds' => $totalMolds,
            'activeMolds' => $activeMolds,
            'multiCavityMolds' => $multiCavityMolds,
            'totalLinkedDesigns' => $totalLinkedDesigns,
            'unlinkedProducts' => $unlinkedProducts,
            'allProducts' => $allProducts,
        ])->layout('components.layouts.production', [
            'title' => 'Master Molds & Tooling Registry'
        ]);
    }
}
