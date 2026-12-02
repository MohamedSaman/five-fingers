<?php

namespace App\Livewire\Production\Admin;

use App\Models\MasterMold;
use App\Models\ProductionProduct;
use App\Models\ProductionStage;
use App\Models\ProductionStone;
use Illuminate\Support\Facades\DB;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;
use Livewire\WithFileUploads;

class ProductList extends Component
{
    use WithPagination;
    use WithFileUploads;

    // Design Image
    public $design_image;
    public $image_url = '';

    // Filters
    #[Url(as: 'q')]
    public $search = '';

    #[Url(as: 'status')]
    public $statusFilter = '';

    #[Url(as: 'metal')]
    public $metalFilter = '';

    #[Url(as: 'stage')]
    public $stageFilter = '';

    // Modal state
    public $showCreateModal = false;

    // Create Job Form fields
    public $title = '';
    public $sku = '';
    public $category = 'Ring';
    public $metal_type = '18K Yellow Gold';
    public $target_metal_weight = 7.5;
    public $metal_unit_price_per_g = 18500;
    public $markup_percentage = 35;
    public $description = '';

    // Master Mold strategy
    public $is_master_piece_required = false;
    public $mold_source = 'existing'; // 'existing' or 'new'
    public $selected_master_mold_id = '';

    // If creating new master mold
    public $new_mold_code = '';
    public $new_mold_name = '';
    public $new_mold_type = 'Natural Rubber';
    public $new_mold_shelf = 'Vault Cabinet A · Drawer 01';
    public $new_mold_cavities = 1;

    // Dynamic gemstone rows
    public $stones = [];

    // Stage selection checkboxes (keyed by step number 1..16)
    public $selectedStages = [];

    public function mount()
    {
        $this->resetCreationForm();
    }

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function setStatus($status)
    {
        $this->statusFilter = $status;
        $this->resetPage();
    }

    public function resetCreationForm()
    {
        $this->resetErrorBag();
        $nextId = (ProductionProduct::max('id') ?? 0) + 1;
        $this->sku = 'FF-JOB-' . date('Y') . '-' . str_pad($nextId, 3, '0', STR_PAD_LEFT);
        $this->title = '';
        $this->category = 'Ring';
        $this->metal_type = '18K Yellow Gold';
        $this->target_metal_weight = 7.5;
        $this->metal_unit_price_per_g = 18500;
        $this->markup_percentage = 35;
        $this->description = '';
        $this->design_image = null;
        $this->image_url = '';

        // Master Mold defaults
        $this->is_master_piece_required = false;
        $this->mold_source = 'existing';
        $this->selected_master_mold_id = MasterMold::first()?->id ?? '';
        $nextMoldId = (MasterMold::max('id') ?? 0) + 1;
        $this->new_mold_code = 'MOLD-' . date('Y') . '-' . str_pad($nextMoldId, 3, '0', STR_PAD_LEFT);
        $this->new_mold_name = '';
        $this->new_mold_type = 'Natural Rubber';
        $this->new_mold_shelf = 'Vault Cabinet A · Drawer 01';
        $this->new_mold_cavities = 1;

        $this->stones = [[
            'stone_type' => 'Blue Sapphire',
            'cut_shape' => 'Oval',
            'dimensions_mm' => '7x5',
            'quantity' => 1,
            'carat_weight' => 2.15,
            'setting_method' => 'hand_prong',
            'stone_unit_cost' => 125000,
        ]];

        $this->selectedStages = [];
        foreach (ProductionProduct::standardStages() as $num => $stage) {
            $this->selectedStages[$num] = $stage['default_required'];
        }
    }

    public function removeDesignImage()
    {
        $this->design_image = null;
        $this->image_url = '';
    }

    public function updatedIsMasterPieceRequired($value)
    {
        $this->syncMasterMoldStages();
    }

    public function updatedMoldSource($value)
    {
        $this->syncMasterMoldStages();
    }

    protected function syncMasterMoldStages(): void
    {
        if ($this->is_master_piece_required) {
            if ($this->mold_source === 'existing') {
                // Existing master mold already in stock; bypass print & mold vulcanization, shoot wax directly
                $this->selectedStages[2] = false; // 3D Print Master
                $this->selectedStages[3] = false; // Master Mold
                $this->selectedStages[4] = true;  // Wax Injection
            } else {
                // Brand new master piece & mold needed
                $this->selectedStages[2] = true;  // 3D Print Master
                $this->selectedStages[3] = true;  // Master Mold
                $this->selectedStages[4] = true;  // Wax Injection
            }
        } else {
            // One-off direct cast
            $this->selectedStages[2] = false;
            $this->selectedStages[3] = false;
        }
    }

    public function updatedMetalType($value)
    {
        // White gold / silver => rhodium plating (Stage 15)
        $this->selectedStages[15] = str_contains($value, 'White') || str_contains($value, 'Silver');
    }

    public function updatedStones()
    {
        // Wax-set stones => enable wax stone setting step (Stage 5)
        $hasWax = collect($this->stones)->contains(fn ($s) => ($s['setting_method'] ?? '') === 'wax_cast');
        if ($hasWax) {
            $this->selectedStages[5] = true;
        }
    }

    public function addStoneRow()
    {
        $this->stones[] = [
            'stone_type' => 'Diamond',
            'cut_shape' => 'Round Brilliant',
            'dimensions_mm' => '1.5',
            'quantity' => 10,
            'carat_weight' => 0.2,
            'setting_method' => 'pave',
            'stone_unit_cost' => 4500,
        ];
    }

    public function removeStoneRow($index)
    {
        unset($this->stones[$index]);
        $this->stones = array_values($this->stones);
    }

    public function openModal()
    {
        $this->resetCreationForm();
        $this->showCreateModal = true;
    }

    public function closeModal()
    {
        $this->showCreateModal = false;
    }

    /**
     * Live estimate shown in the creation dialog footer.
     */
    public function getEstimateProperty(): array
    {
        $metal = (float) $this->target_metal_weight * (float) $this->metal_unit_price_per_g;
        $stones = collect($this->stones)->sum(fn ($s) => (float) ($s['stone_unit_cost'] ?? 0) * (int) ($s['quantity'] ?? 1));
        $base = $metal + $stones;

        return [
            'metal' => $metal,
            'stones' => $stones,
            'base' => $base,
            'msrp' => $base * (1 + ((float) $this->markup_percentage / 100)),
        ];
    }

    public function createProduct()
    {
        $this->validate([
            'sku' => 'required|string|unique:production_products,sku',
            'title' => 'required|string|max:255',
            'category' => 'required|string',
            'metal_type' => 'required|string',
            'target_metal_weight' => 'required|numeric|min:0.001',
            'metal_unit_price_per_g' => 'required|numeric|min:0',
            'markup_percentage' => 'nullable|numeric|min:0',
            'design_image' => 'nullable|image|max:8192',
        ], [], [
            'title' => 'piece title',
            'target_metal_weight' => 'target weight',
            'metal_unit_price_per_g' => 'gold rate',
            'design_image' => 'design image',
        ]);

        if (count(array_filter($this->selectedStages)) === 0) {
            $this->addError('selectedStages', 'Select at least one stage.');
            return;
        }

        // Store design image if uploaded
        $finalImageUrl = null;
        if ($this->design_image) {
            $path = $this->design_image->store('production/designs', 'public');
            $finalImageUrl = '/storage/' . $path;
        } elseif (!empty($this->image_url)) {
            $finalImageUrl = $this->image_url;
        }

        // Resolve or create Master Mold if requested
        $masterMoldId = null;
        $moldCode = null;

        if ($this->is_master_piece_required) {
            if ($this->mold_source === 'existing' && !empty($this->selected_master_mold_id)) {
                $existingMold = MasterMold::find($this->selected_master_mold_id);
                if ($existingMold) {
                    $masterMoldId = $existingMold->id;
                    $moldCode = $existingMold->mold_code;
                }
            } elseif ($this->mold_source === 'new') {
                $nextMoldId = (MasterMold::max('id') ?? 0) + 1;
                $code = $this->new_mold_code ?: ('MOLD-' . date('Y') . '-' . str_pad($nextMoldId, 3, '0', STR_PAD_LEFT));
                $newMold = MasterMold::create([
                    'mold_code' => $code,
                    'name' => $this->new_mold_name ?: ($this->title . ' Master Mold'),
                    'category' => $this->category,
                    'mold_type' => $this->new_mold_type ?: 'Natural Rubber',
                    'shelf_location' => $this->new_mold_shelf ?: 'Vault Cabinet A · Drawer 01',
                    'cavity_count' => max(1, (int) $this->new_mold_cavities),
                    'status' => 'active',
                    'notes' => "Created for job {$this->sku} · {$this->title}",
                    'created_by' => auth()->id(),
                ]);
                $masterMoldId = $newMold->id;
                $moldCode = $newMold->mold_code;
            }
        }

        $product = DB::transaction(function () use ($finalImageUrl, $masterMoldId, $moldCode) {
            $product = ProductionProduct::create([
                'sku' => $this->sku,
                'title' => $this->title,
                'description' => $this->description,
                'category' => $this->category,
                'metal_type' => $this->metal_type,
                'target_metal_weight' => $this->target_metal_weight,
                'metal_unit_price_per_g' => $this->metal_unit_price_per_g,
                'is_master_piece_required' => $this->is_master_piece_required,
                'master_mold_id' => $masterMoldId,
                'mold_id' => $moldCode,
                'mold_source' => $this->is_master_piece_required ? $this->mold_source : 'none',
                'image_url' => $finalImageUrl,
                'markup_percentage' => $this->markup_percentage ?: 0,
                'status' => 'in_production',
                'current_stage_number' => 1,
                'created_by' => auth()->id(),
            ]);

            foreach ($this->stones as $stone) {
                if (empty($stone['stone_type'])) {
                    continue;
                }
                $qty = max(1, (int) ($stone['quantity'] ?? 1));
                $unit = (float) ($stone['stone_unit_cost'] ?? 0);
                ProductionStone::create([
                    'production_product_id' => $product->id,
                    'stone_type' => $stone['stone_type'],
                    'cut_shape' => $stone['cut_shape'] ?? 'Round Brilliant',
                    'dimensions_mm' => $stone['dimensions_mm'] ?? '',
                    'quantity' => $qty,
                    'carat_weight' => (float) ($stone['carat_weight'] ?? 0),
                    'setting_method' => $stone['setting_method'] ?? 'hand_prong',
                    'stone_unit_cost' => $unit,
                    'total_stone_cost' => $unit * $qty,
                    'is_set' => false,
                ]);
            }

            $first = true;
            foreach (ProductionProduct::standardStages() as $num => $meta) {
                if (empty($this->selectedStages[$num])) {
                    continue;
                }
                ProductionStage::create([
                    'production_product_id' => $product->id,
                    'step_number' => $num,
                    'step_name' => $meta['name'],
                    'is_required' => true,
                    'status' => $first ? 'in_progress' : 'pending',
                    'started_at' => $first ? now() : null,
                    'stage_data' => ($num === 3 && $masterMoldId) ? [
                        'mold_code' => $moldCode,
                        'mold_type' => $this->new_mold_type ?? 'Natural Rubber',
                        'shelf_location' => $this->new_mold_shelf ?? 'Vault Cabinet A · Drawer 01',
                    ] : null,
                ]);
                if ($first) {
                    $product->update(['current_stage_number' => $num]);
                    $first = false;
                }
            }

            $product->recalculateCosts();

            return $product;
        });

        return $this->redirectRoute('production.lifecycle', ['id' => $product->id], navigate: false);
    }

    public function render()
    {
        $query = ProductionProduct::with(['stages', 'stones', 'masterMold']);

        if ($this->search !== '') {
            $s = '%' . $this->search . '%';
            $query->where(fn ($q) => $q->where('title', 'like', $s)
                ->orWhere('sku', 'like', $s)
                ->orWhere('category', 'like', $s));
        }
        if ($this->statusFilter !== '') {
            $query->where('status', $this->statusFilter);
        }
        if ($this->metalFilter !== '') {
            $query->where('metal_type', $this->metalFilter);
        }
        if ($this->stageFilter !== '') {
            $query->where('current_stage_number', $this->stageFilter)->where('status', 'in_production');
        }

        $active = ProductionProduct::where('status', 'in_production');

        return view('livewire.production.admin.product-list', [
            'products' => $query->orderByDesc('id')->paginate(10),
            'standardStages' => ProductionProduct::standardStages(),
            'availableMolds' => MasterMold::with('products')->orderBy('name')->get(),
            'kpi' => [
                'active' => (clone $active)->count(),
                'metal' => (float) (clone $active)->sum('target_metal_weight'),
                'wip' => (float) (clone $active)->sum('total_manufacturing_cost'),
                'qc' => ProductionProduct::where('status', 'qc_review')->count(),
                'done' => ProductionProduct::where('status', 'completed')->count(),
                'value' => (float) ProductionProduct::sum('recommended_selling_price'),
            ],
        ])->layout('components.layouts.production', ['title' => 'Jewellery Jobs']);
    }
}
