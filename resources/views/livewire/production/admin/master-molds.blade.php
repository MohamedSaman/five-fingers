<div class="page">
    <div class="lw-loading" wire:loading.delay></div>

    <!-- Header -->
    <header class="page-head">
        <div>
            <div class="eyebrow"><i class="bi bi-box-seam"></i> Atelier Tooling & Replication</div>
            <h1 class="page-title">Master Molds & Tooling</h1>
            <p class="page-sub">Vulcanized rubber and silicone master molds for serial casting. Supports single-cavity and multi-design molds.</p>
        </div>
        <button type="button" class="btn btn-gold btn-lg" wire:click="openCreateModal" id="btn-create-mold">
            <i class="bi bi-plus-lg"></i> New Master Mold
        </button>
    </header>

    <!-- KPIs -->
    <section class="kpis" aria-label="Molds summary">
        <article class="card kpi" style="--kpi-c: var(--gold); --kpi-glow: rgba(217,180,90,.16)">
            <div class="kpi-top">
                <span class="kpi-label">Master Molds</span>
                <span class="kpi-icon"><i class="bi bi-box-seam"></i></span>
            </div>
            <div class="kpi-value gold-text">{{ $totalMolds }}</div>
            <div class="kpi-foot">Registered in vault catalog</div>
        </article>

        <article class="card kpi" style="--kpi-c: var(--green); --kpi-glow: rgba(94,230,154,.14)">
            <div class="kpi-top">
                <span class="kpi-label">Active & Ready</span>
                <span class="kpi-icon"><i class="bi bi-check2-circle"></i></span>
            </div>
            <div class="kpi-value" style="color:var(--green)">{{ $activeMolds }}</div>
            <div class="kpi-foot">Ready for wax injection</div>
        </article>

        <article class="card kpi" style="--kpi-c: var(--amber); --kpi-glow: rgba(251,191,36,.14)">
            <div class="kpi-top">
                <span class="kpi-label">Multi-Design Molds</span>
                <span class="kpi-icon"><i class="bi bi-layers"></i></span>
            </div>
            <div class="kpi-value" style="color:var(--amber)">{{ $multiCavityMolds }}</div>
            <div class="kpi-foot">Holding 2 or more piece designs</div>
        </article>

        <article class="card kpi" style="--kpi-c: var(--blue); --kpi-glow: rgba(125,211,252,.14)">
            <div class="kpi-top">
                <span class="kpi-label">Linked Designs</span>
                <span class="kpi-icon"><i class="bi bi-gem"></i></span>
            </div>
            <div class="kpi-value" style="color:var(--blue)">{{ $totalLinkedDesigns }}</div>
            <div class="kpi-foot">Production jobs linked to molds</div>
        </article>
    </section>

    <!-- Master Molds Main Card -->
    <section class="card">
        <div class="toolbar">
            <div class="search">
                <i class="bi bi-search"></i>
                <input type="search" class="input" placeholder="Search mold code, name, shelf, or linked design SKU…" wire:model.live.debounce.300ms="search" aria-label="Search molds">
            </div>

            <div class="filter-tabs" role="tablist" aria-label="Filter tabs">
                <button type="button" role="tab" class="{{ $cavityFilter === '' && $typeFilter === '' ? 'is-active' : '' }}" wire:click="$set('cavityFilter', ''); $set('typeFilter', '')">All</button>
                <button type="button" role="tab" class="{{ $cavityFilter === 'multi' ? 'is-active' : '' }}" wire:click="$set('cavityFilter', 'multi')"><i class="bi bi-layers me-1"></i> Multi-Design</button>
                <button type="button" role="tab" class="{{ $cavityFilter === 'single' ? 'is-active' : '' }}" wire:click="$set('cavityFilter', 'single')"><i class="bi bi-square me-1"></i> Single Design</button>
                <button type="button" role="tab" class="{{ $typeFilter === 'Natural Rubber' ? 'is-active' : '' }}" wire:click="$set('typeFilter', 'Natural Rubber')">Rubber</button>
                <button type="button" role="tab" class="{{ $typeFilter === 'High-Temp Silicone' ? 'is-active' : '' }}" wire:click="$set('typeFilter', 'High-Temp Silicone')">Silicone</button>
            </div>
        </div>

        <div class="table-wrap" tabindex="0" role="region" aria-labelledby="molds-caption">
            <table class="tbl">
                <caption id="molds-caption" style="position:absolute;width:1px;height:1px;overflow:hidden;clip:rect(0 0 0 0)">Master molds inventory</caption>
                <thead>
                    <tr>
                        <th scope="col">Mold Code</th>
                        <th scope="col">Mold Name & Material</th>
                        <th scope="col">Vault Storage</th>
                        <th scope="col">Cavity & Architecture</th>
                        <th scope="col">Linked Designs (Pieces)</th>
                        <th scope="col">Status</th>
                        <th scope="col" class="r">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($molds as $mold)
                        <tr>
                            <td>
                                <div style="display:flex;align-items:center;gap:8px">
                                    <span class="chip gold mono" style="font-weight:700">{{ $mold->mold_code }}</span>
                                </div>
                            </td>
                            <td>
                                <div style="font-weight:600;font-size:14px;color:var(--text)">{{ $mold->name }}</div>
                                <div class="dim" style="font-size:12px;display:flex;align-items:center;gap:6px;margin-top:2px">
                                    <span>{{ $mold->mold_type }}</span>
                                    <span>·</span>
                                    <span>Shrinkage: {{ $mold->shrinkage_rate }}%</span>
                                    @if ($mold->rubber_hardness)
                                        <span>·</span>
                                        <span class="mono">{{ $mold->rubber_hardness }}</span>
                                    @endif
                                </div>
                            </td>
                            <td>
                                <div style="display:flex;align-items:center;gap:6px">
                                    <i class="bi bi-geo-alt" style="color:var(--gold);font-size:12px"></i>
                                    <span style="font-size:13px">{{ $mold->shelf_location ?: 'Vault Unassigned' }}</span>
                                </div>
                                <div class="dim" style="font-size:11.5px;margin-top:2px">Category: {{ $mold->category }}</div>
                            </td>
                            <td>
                                @if ($mold->cavity_count > 1 || $mold->products->count() > 1)
                                    <span class="chip gold" style="font-size:11.5px;height:24px">
                                        <i class="bi bi-layers-fill"></i> Multi-Design ({{ max($mold->cavity_count, $mold->products->count()) }} cavities)
                                    </span>
                                @else
                                    <span class="chip" style="font-size:11.5px;height:24px">
                                        <i class="bi bi-square"></i> Single Design
                                    </span>
                                @endif
                            </td>
                            <td>
                                <div style="display:flex;flex-direction:column;gap:5px;max-width:320px">
                                    @forelse ($mold->products as $p)
                                        <div style="display:flex;align-items:center;justify-content:space-between;gap:8px;background:rgba(255,255,255,0.03);padding:4px 8px;border-radius:6px;border:1px solid var(--line)">
                                            <div style="display:flex;align-items:center;gap:6px;overflow:hidden">
                                                <i class="bi bi-gem" style="color:var(--gold);font-size:11px;flex-shrink:0"></i>
                                                <a href="{{ route('production.lifecycle', $p->id) }}" class="mono" style="font-size:11.5px;color:var(--gold);text-decoration:none;font-weight:600" title="Open lifecycle">
                                                    {{ $p->sku }}
                                                </a>
                                                <span class="dim" style="font-size:11.5px;white-space:nowrap;overflow:hidden;text-overflow:ellipsis" title="{{ $p->title }}">
                                                    {{ $p->title }}
                                                </span>
                                            </div>
                                            <button type="button" class="btn btn-ghost btn-sm" wire:click="unlinkProductFromMold({{ $p->id }})" wire:confirm="Unlink design {{ $p->sku }} from this master mold?" title="Unlink design" style="color:var(--rose);padding:0 4px;height:20px;font-size:11px">
                                                <i class="bi bi-x"></i>
                                            </button>
                                        </div>
                                    @empty
                                        <span class="dim" style="font-size:12px;font-style:italic">No design linked yet</span>
                                    @endforelse
                                    <button type="button" class="btn btn-ghost btn-sm" wire:click="openLinkModal({{ $mold->id }})" style="font-size:11px;padding:2px 8px;align-self:flex-start;color:var(--gold);border-color:var(--gold-line)">
                                        <i class="bi bi-plus-lg"></i> Add design to mold
                                    </button>
                                </div>
                            </td>
                            <td>
                                <span class="chip {{ $mold->status === 'active' ? 'green' : ($mold->status === 'maintenance' ? 'amber' : '') }}" style="height:22px;font-size:11px">
                                    <span class="dot"></span>{{ ucfirst(str_replace('_', ' ', $mold->status)) }}
                                </span>
                            </td>
                            <td class="r">
                                <div style="display:flex;justify-content:flex-end;gap:4px">
                                    <button type="button" class="btn btn-ghost btn-sm" wire:click="viewDossier({{ $mold->id }})" title="View Mold Dossier">
                                        <i class="bi bi-eye"></i>
                                    </button>
                                    <button type="button" class="btn btn-ghost btn-sm" wire:click="editMold({{ $mold->id }})" title="Edit Mold Specifications">
                                        <i class="bi bi-pencil"></i>
                                    </button>
                                    <button type="button" class="btn btn-ghost btn-sm" wire:click="deleteMold({{ $mold->id }})" wire:confirm="Are you sure you want to remove this master mold from vault registry?" title="Delete" style="color:var(--rose)">
                                        <i class="bi bi-trash3"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7">
                                <div class="empty">
                                    <div class="empty-icon"><i class="bi bi-box-seam"></i></div>
                                    <h3>No master molds found</h3>
                                    <p class="dim">Create vulcanized rubber or silicone master molds to enable serial wax replication.</p>
                                    <button type="button" class="btn btn-gold btn-sm" wire:click="openCreateModal" style="margin-top:12px">
                                        <i class="bi bi-plus-lg"></i> Create First Master Mold
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{ $molds->links('livewire.production.partials.pager') }}
    </section>

    <!-- ======================================================== -->
    <!-- MODAL: CREATE / EDIT MASTER MOLD                         -->
    <!-- ======================================================== -->
    @if ($showMoldModal)
        <div class="dlg-backdrop" wire:click="closeModal"></div>
        <div class="dlg-modal" role="dialog" aria-modal="true" style="max-width:680px">
            <header class="dlg-head">
                <div>
                    <h2 class="dlg-title">{{ $moldId ? 'Edit Master Mold' : 'New Master Mold & Tooling' }}</h2>
                    <p class="dlg-sub">Register vulcanized rubber, silicone, or metal master tooling for repeat casting.</p>
                </div>
                <button type="button" class="dlg-close" wire:click="closeModal" aria-label="Close dialog"><i class="bi bi-x-lg"></i></button>
            </header>

            <form wire:submit.prevent="saveMold">
                <div class="dlg-body" style="display:flex;flex-direction:column;gap:18px">
                    <div style="display:grid;grid-template-columns:1fr 1fr;gap:14px">
                        <div class="field">
                            <label>Mold Reference Code <b style="color:var(--gold)">*</b></label>
                            <input type="text" class="input mono" wire:model="mold_code" placeholder="MOLD-2026-001" required>
                            @error('mold_code') <span class="error">{{ $message }}</span> @enderror
                        </div>
                        <div class="field">
                            <label>Category <b style="color:var(--gold)">*</b></label>
                            <select class="select" wire:model="category" required>
                                <option value="Ring">Rings</option>
                                <option value="Pendant">Pendants & Necklaces</option>
                                <option value="Earrings">Earrings</option>
                                <option value="Bangle">Bangles & Bracelets</option>
                                <option value="Mixed">Mixed Set (Multi-piece)</option>
                                <option value="Other">Other Atelier Finding</option>
                            </select>
                        </div>
                    </div>

                    <div class="field">
                        <label>Master Mold Name / Label <b style="color:var(--gold)">*</b></label>
                        <input type="text" class="input" wire:model="name" placeholder="e.g. Royal Solitaire & Pavé Guard Mold" required>
                        @error('name') <span class="error">{{ $message }}</span> @enderror
                    </div>

                    <div style="display:grid;grid-template-columns:1fr 1fr;gap:14px">
                        <div class="field">
                            <label>Mold Material / Type <b style="color:var(--gold)">*</b></label>
                            <select class="select" wire:model="mold_type" required>
                                <option value="Natural Rubber">Natural Rubber (Vulcanized)</option>
                                <option value="High-Temp Silicone">High-Temp Silicone (Vulcanized)</option>
                                <option value="Cold RTV">Cold Cure RTV Silicone</option>
                                <option value="Cast Bronze / Silver">Cast Metal / Bronze Master</option>
                            </select>
                        </div>
                        <div class="field">
                            <label>Cavity Count (Architecture) <b style="color:var(--gold)">*</b></label>
                            <input type="number" min="1" max="12" class="input" wire:model="cavity_count" required>
                            <small class="dim" style="font-size:11px">1 = Single Design, 2+ = Multi-Design Mold (e.g. Ring + Matching Band)</small>
                        </div>
                    </div>

                    <div style="display:grid;grid-template-columns:1fr 1fr;gap:14px">
                        <div class="field">
                            <label>Vault Shelf / Storage Location</label>
                            <input type="text" class="input" wire:model="shelf_location" placeholder="e.g. Vault Cabinet A · Drawer 03">
                        </div>
                        <div class="field">
                            <label>Rubber Hardness (Durometer)</label>
                            <input type="text" class="input" wire:model="rubber_hardness" placeholder="e.g. Gold Label 38-40 Duro">
                        </div>
                    </div>

                    <div style="display:grid;grid-template-columns:1fr 1fr;gap:14px">
                        <div class="field">
                            <label>Shrinkage Rate (%)</label>
                            <input type="number" step="0.01" min="0" max="10" class="input" wire:model="shrinkage_rate" placeholder="2.20">
                            <small class="dim" style="font-size:11px">Calculates CAD dimension enlargement allowance</small>
                        </div>
                        <div class="field">
                            <label>Status</label>
                            <select class="select" wire:model="status">
                                <option value="active">Active & Ready</option>
                                <option value="in_use">In Use at Injector</option>
                                <option value="maintenance">Maintenance / Re-cut</option>
                                <option value="archived">Archived</option>
                            </select>
                        </div>
                    </div>

                    <!-- Associated Designs Picker -->
                    <div class="field">
                        <label>Link Existing Designs / Production Jobs to this Mold</label>
                        <div style="max-height:160px;overflow-y:auto;border:1px solid var(--line);border-radius:8px;padding:8px;background:rgba(0,0,0,0.2);display:flex;flex-direction:column;gap:6px">
                            @foreach ($allProducts as $prod)
                                <label style="display:flex;align-items:center;gap:10px;padding:4px 8px;border-radius:4px;cursor:pointer;background:rgba(255,255,255,0.02)">
                                    <input type="checkbox" value="{{ $prod->id }}" wire:model="link_product_ids">
                                    <span class="mono gold" style="font-size:12px;font-weight:600">{{ $prod->sku }}</span>
                                    <span style="font-size:12.5px;color:var(--text)">{{ $prod->title }}</span>
                                    <span class="dim" style="font-size:11px;margin-left:auto">({{ $prod->category }})</span>
                                </label>
                            @endforeach
                        </div>
                        <small class="dim" style="font-size:11px">A master mold can house 1, 2, or more piece designs simultaneously.</small>
                    </div>

                    <div class="field">
                        <label>Technical Notes & Sprue Instructions</label>
                        <textarea class="textarea" rows="2" wire:model="notes" placeholder="Parting lines, injection pressure setting, or special handling notes…"></textarea>
                    </div>
                </div>

                <footer class="dlg-foot">
                    <button type="button" class="btn btn-ghost" wire:click="closeModal">Cancel</button>
                    <button type="submit" class="btn btn-gold">
                        <i class="bi bi-check-lg"></i> {{ $moldId ? 'Update Master Mold' : 'Save & Register Mold' }}
                    </button>
                </footer>
            </form>
        </div>
    @endif

    <!-- ======================================================== -->
    <!-- MODAL: QUICK LINK DESIGN TO MOLD                         -->
    <!-- ======================================================== -->
    @if ($showLinkModal && $targetMold)
        <div class="dlg-backdrop" wire:click="closeModal"></div>
        <div class="dlg-modal" role="dialog" aria-modal="true" style="max-width:520px">
            <header class="dlg-head">
                <div>
                    <h2 class="dlg-title">Add Design to Mold</h2>
                    <p class="dlg-sub">{{ $targetMold->mold_code }} · {{ $targetMold->name }}</p>
                </div>
                <button type="button" class="dlg-close" wire:click="closeModal"><i class="bi bi-x-lg"></i></button>
            </header>

            <form wire:submit.prevent="linkProductToMold">
                <div class="dlg-body" style="display:flex;flex-direction:column;gap:14px">
                    <div class="card" style="padding:12px;background:rgba(217,180,90,0.06);border-color:var(--gold-line)">
                        <div style="font-size:12px;color:var(--gold);font-weight:700">MULTI-DESIGN MOLD CAVITY</div>
                        <p class="dim" style="font-size:12px;margin:4px 0 0">
                            Currently holds <b>{{ $targetMold->products->count() }}</b> design(s). Attaching another design shares this physical rubber mold for casting runs.
                        </p>
                    </div>

                    <div class="field">
                        <label>Select Production Piece / Design <b style="color:var(--gold)">*</b></label>
                        <select class="select" wire:model="selectedProductIdToAdd" required>
                            <option value="">-- Choose unlinked design --</option>
                            @foreach ($unlinkedProducts as $up)
                                <option value="{{ $up->id }}">[{{ $up->sku }}] {{ $up->title }} ({{ $up->metal_type }})</option>
                            @endforeach
                        </select>
                        @error('selectedProductIdToAdd') <span class="error">{{ $message }}</span> @enderror
                    </div>
                </div>

                <footer class="dlg-foot">
                    <button type="button" class="btn btn-ghost" wire:click="closeModal">Cancel</button>
                    <button type="submit" class="btn btn-gold">
                        <i class="bi bi-link-45deg"></i> Attach to Mold
                    </button>
                </footer>
            </form>
        </div>
    @endif

    <!-- ======================================================== -->
    <!-- MODAL: MASTER MOLD DOSSIER                               -->
    <!-- ======================================================== -->
    @if ($showDossierModal && $dossierMold)
        <div class="dlg-backdrop" wire:click="closeModal"></div>
        <div class="dlg-modal" role="dialog" aria-modal="true" style="max-width:680px">
            <header class="dlg-head">
                <div>
                    <span class="chip gold mono" style="margin-bottom:6px">{{ $dossierMold->mold_code }}</span>
                    <h2 class="dlg-title">{{ $dossierMold->name }}</h2>
                    <p class="dlg-sub">Master Mold Dossier & Tooling Specifications</p>
                </div>
                <button type="button" class="dlg-close" wire:click="closeModal"><i class="bi bi-x-lg"></i></button>
            </header>

            <div class="dlg-body" style="display:flex;flex-direction:column;gap:18px">
                <!-- Spec Grid -->
                <div style="display:grid;grid-template-columns:repeat(3, 1fr);gap:12px">
                    <div class="card" style="padding:10px">
                        <div class="dim" style="font-size:11px">MATERIAL</div>
                        <div style="font-weight:700;font-size:13px;margin-top:2px">{{ $dossierMold->mold_type }}</div>
                    </div>
                    <div class="card" style="padding:10px">
                        <div class="dim" style="font-size:11px">VAULT SHELF</div>
                        <div style="font-weight:700;font-size:13px;margin-top:2px">{{ $dossierMold->shelf_location ?: 'N/A' }}</div>
                    </div>
                    <div class="card" style="padding:10px">
                        <div class="dim" style="font-size:11px">SHRINKAGE</div>
                        <div style="font-weight:700;font-size:13px;margin-top:2px;color:var(--gold)">{{ $dossierMold->shrinkage_rate }}%</div>
                    </div>
                </div>

                <!-- Linked Designs -->
                <div>
                    <h3 style="font-size:13.5px;font-weight:700;margin-bottom:8px;display:flex;align-items:center;justify-content:space-between">
                        <span>Housed Designs ({{ $dossierMold->products->count() }})</span>
                        <span class="chip {{ $dossierMold->cavity_count > 1 ? 'gold' : '' }}" style="font-size:11px">
                            {{ $dossierMold->cavity_count > 1 ? 'Multi-Cavity' : 'Single Design' }}
                        </span>
                    </h3>

                    <div style="display:flex;flex-direction:column;gap:8px">
                        @forelse ($dossierMold->products as $dp)
                            <div class="card" style="padding:10px 14px;display:flex;align-items:center;justify-content:space-between">
                                <div>
                                    <a href="{{ route('production.lifecycle', $dp->id) }}" class="mono gold" style="font-weight:700;text-decoration:none">
                                        {{ $dp->sku }}
                                    </a>
                                    <div style="font-weight:600;font-size:13px">{{ $dp->title }}</div>
                                    <div class="dim" style="font-size:11.5px">{{ $dp->category }} · {{ $dp->metal_type }} · {{ $dp->target_metal_weight }}g</div>
                                </div>
                                <span class="chip" style="font-size:11px">{{ ucfirst(str_replace('_', ' ', $dp->status)) }}</span>
                            </div>
                        @empty
                            <p class="dim" style="font-size:12px;font-style:italic">No design linked to this mold yet.</p>
                        @endforelse
                    </div>
                </div>

                @if ($dossierMold->notes)
                    <div class="card" style="padding:12px;background:rgba(255,255,255,0.02)">
                        <div class="dim" style="font-size:11px;font-weight:700">TECHNICAL NOTES</div>
                        <p style="font-size:12.5px;margin:4px 0 0;color:var(--text-2)">{{ $dossierMold->notes }}</p>
                    </div>
                @endif
            </div>

            <footer class="dlg-foot">
                <button type="button" class="btn btn-ghost" wire:click="closeModal">Close</button>
                <button type="button" class="btn btn-gold" wire:click="editMold({{ $dossierMold->id }})">
                    <i class="bi bi-pencil"></i> Edit Mold
                </button>
            </footer>
        </div>
    @endif

</div>
