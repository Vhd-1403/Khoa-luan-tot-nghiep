@php
    $first_variant = $product->variants->first();
    $price = $first_variant->price ?? 0;
    $sale_price = $first_variant->sale_price;
    $discount = 0;
    if ($price > 0 && $sale_price > 0 && $sale_price < $price) {
        $discount = round((($price - $sale_price) / $price) * 100);
    }
    $final_price = ($sale_price > 0) ? $sale_price : $price;
@endphp

<div class="luxury-card group" onclick="location.href='{{ route('product.details', $product->slug) }}'">
    <div class="lc-img-box">
        <img src="{{ $product->thumbnail_url }}" alt="{{ $product->name }}" class="lc-img">
        
        @if($discount > 0)
            <div class="lc-badge">GIẢM {{ $discount }}%</div>
        @elseif($product->is_featured)
            <div class="lc-badge bg-primary">NỔI BẬT</div>
        @endif

        <div class="lc-actions">
            <button class="lc-btn" title="Thêm vào giỏ" onclick="event.stopPropagation(); addToCart({{ $product->variants->first()->id }}, 1)">
                <i class="fas fa-shopping-cart"></i>
            </button>
            <button class="lc-btn lc-btn-white" title="Xem nhanh" onclick="event.stopPropagation(); showQuickView('{{ $product->slug }}')">
                <i class="fas fa-expand-alt"></i>
            </button>
        </div>
    </div>
    
    <div class="lc-body">
        <div class="lc-brand-row">
            <span class="lc-brand">{{ $product->brand->name ?? $siteSettings['company_name'] }}</span>
            <div class="lc-rating">
                <i class="fas fa-star"></i>
                <span>4.8</span>
            </div>
        </div>
        <h3 class="lc-title">{{ $product->name }}</h3>

        @if($product->technicalSpecifications->count() > 0)
            <div class="lc-specs">
                @foreach($product->technicalSpecifications->take(4) as $spec)
                    <div class="lc-spec-item" title="{{ $spec->attribute->name }}: {{ $spec->value }}">
                        @if(Str::contains(Str::lower($spec->attribute->name), 'cpu'))
                            <i class="fas fa-microchip"></i>
                        @elseif(Str::contains(Str::lower($spec->attribute->name), 'ram'))
                            <i class="fas fa-memory"></i>
                        @elseif(Str::contains(Str::lower($spec->attribute->name), 'ssd') || Str::contains(Str::lower($spec->attribute->name), 'ổ cứng'))
                            <i class="fas fa-hdd"></i>
                        @elseif(Str::contains(Str::lower($spec->attribute->name), 'màn hình') || Str::contains(Str::lower($spec->attribute->name), 'vga'))
                            <i class="fas fa-desktop"></i>
                        @else
                            <i class="fas fa-cog"></i>
                        @endif
                        <span>{{ $spec->value }}</span>
                    </div>
                @endforeach
            </div>
        @endif
        
        <div class="lc-price-container">
            <span class="lc-price">{{ number_format($final_price, 0, ',', '.') }}₫</span>
            @if($discount > 0)
                <span class="lc-price-old">{{ number_format($price, 0, ',', '.') }}₫</span>
            @endif
        </div>
    </div>
</div>

<style>
    .luxury-card { background: #fff; border-radius: 16px; overflow: hidden; border: 1px solid #f2f4f7; transition: all 0.4s cubic-bezier(0.165, 0.84, 0.44, 1); cursor: pointer; position: relative; height: 100%; display: flex; flex-direction: column; }
    .luxury-card:hover { border-color: var(--primary); transform: translateY(-8px); box-shadow: 0 20px 40px rgba(0,0,0,0.08); }
    
    .lc-img-box { position: relative; width: 100%; aspect-ratio: 1/1; overflow: hidden; background: #fff; padding: 20px; }
    .lc-img { width: 100%; height: 100%; object-fit: contain; transition: 0.6s cubic-bezier(0.165, 0.84, 0.44, 1); }
    .luxury-card:hover .lc-img { transform: scale(1.08); }

    .lc-badge { position: absolute; top: 12px; left: 12px; background: linear-gradient(135deg, #ff4757, #ff6b81); color: #fff; font-size: 10px; font-weight: 800; padding: 4px 10px; border-radius: 6px; z-index: 10; box-shadow: 0 4px 12px rgba(255,71,87,0.25); text-transform: uppercase; }
    
    .lc-actions { position: absolute; bottom: -50px; left: 0; width: 100%; padding: 15px; display: flex; justify-content: center; gap: 10px; transition: all 0.4s cubic-bezier(0.165, 0.84, 0.44, 1); opacity: 0; z-index: 20; }
    .luxury-card:hover .lc-actions { bottom: 0; opacity: 1; }
    
    .lc-btn { width: 40px; height: 40px; border-radius: 10px; background: var(--primary); color: #fff; border: none; display: flex; align-items: center; justify-content: center; transition: 0.2s; box-shadow: 0 8px 20px rgba(0,102,255,0.2); font-size: 16px; }
    .lc-btn:hover { transform: translateY(-2px); background: #000; }
    .lc-btn-white { background: #fff; color: #111; border: 1px solid #e2e8f0; }
    .lc-btn-white:hover { background: #111; color: #fff; }

    .lc-body { padding: 20px; flex-grow: 1; display: flex; flex-direction: column; background: #fff; }
    .lc-brand-row { display: flex; justify-content: space-between; align-items: center; margin-bottom: 6px; }
    .lc-brand { font-size: 10px; text-transform: uppercase; font-weight: 800; color: #94a3b8; letter-spacing: 0.8px; }
    .lc-rating { font-size: 10px; font-weight: 800; color: #fbbf24; display: flex; align-items: center; gap: 3px; }
    
    .lc-title { font-size: 14px; font-weight: 700; color: #1e293b; margin: 0; line-height: 1.4; display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden; height: 39px; transition: 0.3s; }
    .luxury-card:hover .lc-title { color: var(--primary); }
    
    .lc-specs { display: flex; flex-wrap: wrap; gap: 6px; margin-top: 8px; min-height: 48px; }
    .lc-spec-item { display: flex; align-items: center; gap: 5px; background: #f1f5f9; padding: 3px 8px; border-radius: 6px; transition: 0.2s; border: 1px solid transparent; }
    .lc-spec-item i { font-size: 10px; color: var(--primary); opacity: 0.6; }
    .lc-spec-item span { font-size: 10px; font-weight: 600; color: #475569; white-space: nowrap; }
    .luxury-card:hover .lc-spec-item { background: #fff; border-color: #e2e8f0; transform: translateY(-1px); box-shadow: 0 2px 5px rgba(0,0,0,0.03); }

    .lc-price-container { margin-top: auto; padding-top: 12px; display: flex; align-items: center; gap: 8px; border-top: 1px solid #f8fafc; }
    .lc-price { font-size: 16px; font-weight: 800; color: #ef4444; }
    .lc-price-old { font-size: 11px; font-weight: 600; color: #94a3b8; text-decoration: line-through; }
</style>
